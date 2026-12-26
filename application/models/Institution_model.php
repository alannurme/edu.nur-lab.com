<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Institution_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get all registered institutions with joined plan details
     */
    public function get_all_institutions() {
        $this->db->select('institutions.*, plans.name as plan_name, plans.price as plan_price');
        $this->db->from('institutions');
        $this->db->join('plans', 'plans.id = institutions.plan_id', 'left');
        $this->db->order_by('institutions.id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get single institution by ID
     */
    public function get_by_id($id) {
        return $this->db->get_where('institutions', array('id' => intval($id)))->row();
    }

    /**
     * Create new institution
     */
    public function insert_institution($data) {
        $this->db->insert('institutions', $data);
        return $this->db->insert_id();
    }

    /**
     * Update institution by ID
     */
    public function update_institution($id, $data) {
        $this->db->where('id', intval($id));
        return $this->db->update('institutions', $data);
    }

    /**
     * Delete institution by ID
     */
    public function delete_institution($id) {
        return $this->delete_institution_completely($id, true);
    }

    /**
     * Completely wipe an institution or branch and all its associated data across the entire database.
     * @param int $inst_id The institution or branch ID
     * @param bool $include_branches If TRUE, also wipes all child branches attached to this institution. If FALSE, wipes only this specific branch ID.
     * @return int Number of institutions/branches wiped
     */
    public function delete_institution_completely($inst_id, $include_branches = true) {
        $inst_id = intval($inst_id);
        if ($inst_id <= 0) return 0;

        $target_ids = array($inst_id);

        if ($include_branches) {
            // Find all child branches
            $child_branches = $this->db->select('id')->where('parent_id', $inst_id)->get('institutions')->result();
            if (!empty($child_branches)) {
                foreach ($child_branches as $cb) {
                    $target_ids[] = intval($cb->id);
                }
            }
        }

        $target_ids = array_unique(array_filter($target_ids));
        if (empty($target_ids)) return 0;

        // Clean up uploaded files (logo, favicon, student/employee photos, institution folder) safely
        $uploads_root = realpath(FCPATH . 'uploads');
        $safe_unlink_upload = function($rel) use ($uploads_root) {
            if (empty($rel) || !$uploads_root) return;
            $clean = ltrim(str_replace(array('\\', '/'), DIRECTORY_SEPARATOR, (string)$rel), DIRECTORY_SEPARATOR);
            if (stripos($clean, 'uploads' . DIRECTORY_SEPARATOR) === 0) {
                $clean = substr($clean, strlen('uploads' . DIRECTORY_SEPARATOR));
            }
            $candidate = realpath($uploads_root . DIRECTORY_SEPARATOR . $clean);
            if ($candidate && is_file($candidate) && strpos($candidate, $uploads_root . DIRECTORY_SEPARATOR) === 0) {
                @unlink($candidate);
            }
        };

        $insts = $this->db->where_in('id', $target_ids)->get('institutions')->result();
        foreach ($insts as $ins) {
            $safe_unlink_upload($ins->logo ?? '');
            $safe_unlink_upload($ins->favicon ?? '');
        }

        if ($this->db->table_exists('admissions')) {
            $students = $this->db->select('photo, guardian_photo')->where_in('institution_id', $target_ids)->get('admissions')->result();
            foreach ($students as $stu) {
                $safe_unlink_upload($stu->photo ?? '');
                $safe_unlink_upload($stu->guardian_photo ?? '');
            }
        }

        if ($this->db->table_exists('employees')) {
            $employees = $this->db->select('photo')->where_in('institution_id', $target_ids)->where('photo IS NOT NULL', NULL, FALSE)->get('employees')->result();
            foreach ($employees as $emp) {
                $safe_unlink_upload($emp->photo ?? '');
            }
        }

        // Remove per-institution upload folders
        if ($uploads_root) {
            foreach ($target_ids as $tid) {
                $inst_dir = realpath($uploads_root . DIRECTORY_SEPARATOR . 'institution_' . intval($tid));
                if ($inst_dir && is_dir($inst_dir) && strpos($inst_dir, $uploads_root . DIRECTORY_SEPARATOR) === 0) {
                    $it = new RecursiveIteratorIterator(
                        new RecursiveDirectoryIterator($inst_dir, RecursiveDirectoryIterator::SKIP_DOTS),
                        RecursiveIteratorIterator::CHILD_FIRST
                    );
                    foreach ($it as $finfo) {
                        $finfo->isDir() ? @rmdir($finfo->getRealPath()) : @unlink($finfo->getRealPath());
                    }
                    @rmdir($inst_dir);
                }
            }
        }

        // Automatically discover and delete records from all tables having 'institution_id' column
        $all_tables = $this->db->list_tables();
        foreach ($all_tables as $table) {
            if ($table === 'institutions') continue; // Delete institutions table at the end
            
            $fields = $this->db->list_fields($table);
            if (in_array('institution_id', $fields)) {
                $this->db->where_in('institution_id', $target_ids)->delete($table);
            }
        }

        // Finally wipe all targeted institution and branch rows
        $this->db->where_in('id', $target_ids)->delete('institutions');
        return count($target_ids);
    }

    /**
     * Count total active institutions
     */
    public function count_active() {
        return $this->db->where('status', 'active')->count_all_results('institutions');
    }

    /**
     * Authenticate institution user
     */
    public function authenticate($username, $password) {
        $username = trim((string)$username);
        $password = (string)$password;
        if ($username === '' || $password === '') {
            return FALSE;
        }

        $this->db->group_start();
        $this->db->where('admin_username', $username);
        $this->db->or_where('email', $username);
        $this->db->group_end();
        $candidates = $this->db->get('institutions')->result();

        foreach ($candidates as $inst) {
            if (!in_array((string)($inst->status ?? ''), array('active', 'expired', ''), TRUE)) {
                continue;
            }
            $check = app_verify_password_compat($password, $inst->admin_password ?? '');
            if ($check['valid']) {
                if ($check['needs_rehash']) {
                    $new_hash = password_hash($password, PASSWORD_DEFAULT);
                    $this->db->where('id', $inst->id)->update('institutions', array('admin_password' => $new_hash));
                    $inst->admin_password = $new_hash;
                }
                return $inst;
            }
        }
        return FALSE;
    }

    /**
     * Get main campuses (institutions where parent_id is 0 or NULL)
     */
    public function get_main_campuses() {
        $this->db->group_start();
        $this->db->where('parent_id', 0);
        $this->db->or_where('parent_id IS NULL', NULL, FALSE);
        $this->db->group_end();
        $this->db->order_by('school_name', 'ASC');
        return $this->db->get('institutions')->result();
    }

    /**
     * Get all branches linked to a main institution/branch network
     * If the passed $inst_id is a child branch, find the parent first, then get all sibling branches.
     */
    public function get_institution_branches($inst_id) {
        $inst = $this->get_by_id($inst_id);
        if (!$inst) {
            return array();
        }

        // Determine the root/main institution ID
        $root_id = (!empty($inst->parent_id) && $inst->parent_id > 0) ? intval($inst->parent_id) : intval($inst->id);

        // Fetch the main institution plus all its branches
        $this->db->group_start();
        $this->db->where('id', $root_id);
        $this->db->or_where('parent_id', $root_id);
        $this->db->group_end();
        $this->db->order_by('parent_id', 'ASC'); // Main campus first
        $this->db->order_by('branch_name', 'ASC');
        return $this->db->get('institutions')->result();
    }

    /**
     * Get single institution by alias URL
     */
    public function get_by_alias($alias) {
        if (empty($alias)) return NULL;
        $clean_alias = strtolower(trim($alias));
        return $this->db->get_where('institutions', array('alias_url' => $clean_alias))->row();
    }

    /**
     * Get single institution by custom domain
     */
    public function get_by_custom_domain($domain) {
        if (empty($domain)) return NULL;
        $clean_domain = strtolower(trim((string)$domain));
        $clean_domain = preg_replace('/^https?:\/\//i', '', $clean_domain);
        $clean_domain = explode('/', $clean_domain)[0];
        $clean_domain = explode(':', $clean_domain)[0];
        return $this->db->get_where('institutions', array('custom_domain' => $clean_domain))->row();
    }
}
