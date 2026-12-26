<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Institution_backup_model extends CI_Model {

    protected $backup_dir;

    public function __construct() {
        parent::__construct();
        $this->backup_dir = FCPATH . 'uploads/backups/';
        if (!file_exists($this->backup_dir)) {
            @mkdir($this->backup_dir, 0755, TRUE);
        }
        if (is_dir($this->backup_dir) && !file_exists($this->backup_dir . '.htaccess')) {
            @file_put_contents($this->backup_dir . '.htaccess', "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder allow,deny\nDeny from all\n</IfModule>\nOptions -Indexes\n");
        }
        $this->load->model('Institution_model');
    }

    /**
     * Create a 1-Click standalone backup ZIP containing all DB data and document files for an institution.
     *
     * @param int $institution_id
     * @param bool $include_branches
     * @return array
     */
    public function create_backup($institution_id, $include_branches = true) {
        $institution_id = intval($institution_id);
        $inst = $this->Institution_model->get_by_id($institution_id);
        if (!$inst) {
            return array('status' => false, 'message' => 'Institution not found with ID: ' . $institution_id);
        }

        if (!class_exists('ZipArchive')) {
            return array('status' => false, 'message' => 'ZipArchive PHP extension is not installed or enabled.');
        }

        $target_ids = array($institution_id);
        if ($include_branches) {
            $child_branches = $this->db->select('id')->where('parent_id', $institution_id)->get('institutions')->result();
            if (!empty($child_branches)) {
                foreach ($child_branches as $cb) {
                    $target_ids[] = intval($cb->id);
                }
            }
        }
        $target_ids = array_unique(array_filter($target_ids));

        // 1. Gather Database Records
        $all_tables = $this->db->list_tables();
        $db_data = array();
        $total_records = 0;

        // Parent institution record(s)
        $inst_rows = $this->db->where_in('id', $target_ids)->get('institutions')->result_array();
        $db_data['institutions'] = $inst_rows;
        $total_records += count($inst_rows);

        // All related tables having 'institution_id'
        foreach ($all_tables as $table) {
            if ($table === 'institutions') continue;
            $fields = $this->db->list_fields($table);
            if (in_array('institution_id', $fields)) {
                $rows = $this->db->where_in('institution_id', $target_ids)->get($table)->result_array();
                if (!empty($rows)) {
                    $db_data[$table] = $rows;
                    $total_records += count($rows);
                }
            }
        }

        // 2. Discover Associated Document & Upload Files
        $files_to_pack = array(); // [ 'zip_relative_path' => 'disk_absolute_path' ]

        // A. Folders: uploads/institution_{id}/
        foreach ($target_ids as $tid) {
            $inst_folder = FCPATH . 'uploads/institution_' . $tid;
            if (is_dir($inst_folder)) {
                $this->_collect_dir_files($inst_folder, 'uploads/institution_' . $tid, $files_to_pack);
            }
        }

        // B. Files referenced in database columns
        $file_candidate_fields = array(
            'logo', 'favicon', 'photo', 'guardian_photo', 'birth_cert_doc', 
            'transfer_cert_doc', 'prev_marksheet_doc', 'slip_attachment', 
            'file_path', 'background_image', 'hero_image', 'about_image', 'image', 'resume'
        );

        foreach ($db_data as $tbl => $rows) {
            foreach ($rows as $r) {
                foreach ($r as $key => $val) {
                    if (empty($val) || !is_string($val)) continue;
                    $trimmed = trim($val);
                    if (in_array($key, $file_candidate_fields) || preg_match('/\.(jpg|jpeg|png|gif|webp|svg|pdf|docx?|xlsx?|txt|zip)$/i', $trimmed)) {
                        $clean_rel = ltrim(str_replace(array('\\', '/'), DIRECTORY_SEPARATOR, $trimmed), DIRECTORY_SEPARATOR);
                        
                        $real_uploads = realpath(FCPATH . 'uploads');
                        $check_path1 = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . $clean_rel;
                        $check_path2 = FCPATH . $clean_rel;
                        $real1 = is_file($check_path1) ? realpath($check_path1) : false;
                        $real2 = is_file($check_path2) ? realpath($check_path2) : false;

                        if ($real_uploads !== false && $real1 !== false && strpos($real1, $real_uploads . DIRECTORY_SEPARATOR) === 0) {
                            $rel_from_uploads = substr($real1, strlen($real_uploads) + 1);
                            $zip_path = 'uploads/' . str_replace('\\', '/', $rel_from_uploads);
                            $files_to_pack[$zip_path] = $real1;
                        } elseif ($real_uploads !== false && $real2 !== false && strpos($real2, $real_uploads . DIRECTORY_SEPARATOR) === 0) {
                            $rel_from_fcpath = substr($real2, strlen(realpath(FCPATH)) + 1);
                            $zip_path = str_replace('\\', '/', $rel_from_fcpath);
                            $files_to_pack[$zip_path] = $real2;
                        }
                    }
                }
            }
        }

        // 3. Prepare ZIP Archive
        $slug_clean = !empty($inst->alias_url) ? preg_replace('/[^a-zA-Z0-9_\-]/', '', $inst->alias_url) : 'inst_' . $inst->id;
        $timestamp = date('Y-m-d_His');
        $zip_filename = 'inst_backup_' . $inst->id . '_' . $slug_clean . '_' . $timestamp . '.zip';
        $zip_filepath = $this->backup_dir . $zip_filename;

        $zip = new ZipArchive();
        if ($zip->open($zip_filepath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
            return array('status' => false, 'message' => 'Failed to initialize ZIP file on disk.');
        }

        // Create Manifest
        $manifest = array(
            'backup_type'             => 'single_institution',
            'version'                 => '1.0',
            'created_at'              => date('Y-m-d H:i:s'),
            'primary_institution_id'  => $inst->id,
            'school_name'             => $inst->school_name,
            'branch_name'             => $inst->branch_name,
            'alias_url'               => $inst->alias_url,
            'custom_domain'           => $inst->custom_domain,
            'included_target_ids'     => $target_ids,
            'tables_count'            => count($db_data),
            'total_records'           => $total_records,
            'total_files'             => count($files_to_pack)
        );
        $zip->addFromString('manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // Create database_data.json
        $zip->addFromString('database_data.json', json_encode($db_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // Create human-readable database.sql
        $sql_content = $this->_generate_sql_dump($db_data, $inst);
        $zip->addFromString('database.sql', $sql_content);

        // Add Document Files
        foreach ($files_to_pack as $zip_rel_path => $abs_disk_path) {
            if (is_file($abs_disk_path)) {
                $zip->addFile($abs_disk_path, $zip_rel_path);
            }
        }

        if (!$zip->close() || !file_exists($zip_filepath)) {
            return array('status' => false, 'message' => 'Failed to finalize backup ZIP archive on disk.');
        }

        $file_size = file_exists($zip_filepath) ? filesize($zip_filepath) : 0;
        $formatted_size = ($file_size >= 1048576) ? number_format($file_size / 1048576, 2) . ' MB' : number_format($file_size / 1024, 2) . ' KB';

        return array(
            'status'         => true,
            'message'        => 'Institute backup ZIP archive generated successfully!',
            'file_name'      => $zip_filename,
            'file_path'      => $zip_filepath,
            'file_size'      => $formatted_size,
            'records_count'  => $total_records,
            'tables_count'   => count($db_data),
            'files_count'    => count($files_to_pack),
            'institution'    => $inst
        );
    }

    /**
     * Restore or import an institute from an uploaded backup ZIP archive.
     *
     * @param string $uploaded_file_path Absolute path to the uploaded ZIP file
     * @param string $mode 'overwrite' (restore back to institute ID) or 'new' (import as new institution)
     * @param int|null $target_inst_id Specific institute ID to overwrite if mode is overwrite
     * @return array
     */
    public function restore_backup($uploaded_file_path, $mode = 'overwrite', $target_inst_id = null) {
        if (!file_exists($uploaded_file_path)) {
            return array('status' => false, 'message' => 'Uploaded ZIP archive not found on server.');
        }

        if (!class_exists('ZipArchive')) {
            return array('status' => false, 'message' => 'ZipArchive PHP extension is not installed or enabled.');
        }

        $temp_dir = $this->backup_dir . 'temp_restore_' . uniqid() . '/';
        @mkdir($temp_dir, 0755, TRUE);

        $zip = new ZipArchive();
        if ($zip->open($uploaded_file_path) !== TRUE) {
            @$this->_rrmdir($temp_dir);
            return array('status' => false, 'message' => 'Failed to open or extract ZIP file.');
        }

        // Prevent Zip Slip directory traversal in archive entries
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry_name = (string)$zip->getNameIndex($i);
            $normalized_entry = str_replace('\\', '/', $entry_name);
            if ($normalized_entry === '' || $normalized_entry[0] === '/' || preg_match('/^[A-Za-z]:/', $normalized_entry) || strpos($normalized_entry, '../') !== false || $normalized_entry === '..' || substr($normalized_entry, -3) === '/..') {
                $zip->close();
                @$this->_rrmdir($temp_dir);
                return array('status' => false, 'message' => 'Blocked unsafe archive entry path: ' . htmlspecialchars($entry_name, ENT_QUOTES, 'UTF-8'));
            }
        }

        if (!$zip->extractTo($temp_dir)) {
            $zip->close();
            @$this->_rrmdir($temp_dir);
            return array('status' => false, 'message' => 'Failed to extract backup archive.');
        }
        $zip->close();

        // Check for manifest & database_data.json
        $manifest_file = $temp_dir . 'manifest.json';
        $db_data_file  = $temp_dir . 'database_data.json';

        if (!file_exists($db_data_file)) {
            @$this->_rrmdir($temp_dir);
            return array('status' => false, 'message' => 'Invalid backup archive: missing database_data.json inside ZIP.');
        }

        $manifest = file_exists($manifest_file) ? json_decode(file_get_contents($manifest_file), true) : array();
        $db_data  = json_decode(file_get_contents($db_data_file), true);

        if (empty($db_data) || !isset($db_data['institutions']) || empty($db_data['institutions'])) {
            @$this->_rrmdir($temp_dir);
            return array('status' => false, 'message' => 'Backup archive has corrupted or empty institution records.');
        }

        $orig_inst_rows = $db_data['institutions'];
        $primary_orig_id = $manifest['primary_institution_id'] ?? $orig_inst_rows[0]['id'];

        $id_map = array(); // [ old_id => new_id ]
        $records_restored = 0;
        $tables_restored  = 0;
        $files_restored   = 0;
        $role_id_map      = array();

        try {
            $this->db->query('SET FOREIGN_KEY_CHECKS = 0');

            if ($mode === 'overwrite') {
                $effective_target_id = $target_inst_id ? intval($target_inst_id) : intval($primary_orig_id);
                $existing_inst = $this->Institution_model->get_by_id($effective_target_id);

                if ($existing_inst) {
                    $this->Institution_model->delete_institution_completely($effective_target_id, true);
                }

                $id_map[intval($primary_orig_id)] = $effective_target_id;
                foreach ($orig_inst_rows as $row) {
                    $rid = intval($row['id']);
                    if (!isset($id_map[$rid])) {
                        $id_map[$rid] = $rid;
                    }
                }
            } else {
                // Sort so main institution(s) are inserted before child branches
                usort($orig_inst_rows, function($a, $b) {
                    $pa = intval($a['parent_id'] ?? 0);
                    $pb = intval($b['parent_id'] ?? 0);
                    return $pa - $pb;
                });

                foreach ($orig_inst_rows as $row) {
                    $old_id = intval($row['id']);
                    $new_inst_row = $row;
                    unset($new_inst_row['id']);

                    if (!empty($new_inst_row['parent_id']) && isset($id_map[intval($new_inst_row['parent_id'])])) {
                        $new_inst_row['parent_id'] = $id_map[intval($new_inst_row['parent_id'])];
                    }

                    if (!empty($new_inst_row['alias_url'])) {
                        $new_inst_row['alias_url'] = $this->_generate_unique_slug($new_inst_row['alias_url']);
                        $new_inst_row['requested_alias_url'] = $new_inst_row['alias_url'];
                    }
                    if (!empty($new_inst_row['custom_domain'])) {
                        $new_inst_row['custom_domain'] = NULL;
                        $new_inst_row['requested_custom_domain'] = NULL;
                        $new_inst_row['custom_domain_status'] = 'none';
                    }

                    $this->db->insert('institutions', $new_inst_row);
                    $new_id = $this->db->insert_id();
                    if ($new_id) {
                        $id_map[$old_id] = $new_id;
                        $records_restored++;
                    }
                }
            }

            if (isset($db_data['institution_roles'])) {
                $roles_data = $db_data['institution_roles'];
                unset($db_data['institution_roles']);
                $db_data = array('institution_roles' => $roles_data) + $db_data;
            }

            foreach ($db_data as $table => $rows) {
                if (empty($rows)) continue;

                if ($table === 'institutions') {
                    if ($mode === 'overwrite') {
                        foreach ($rows as $i_row) {
                            $old_rid = intval($i_row['id'] ?? 0);
                            if (isset($id_map[$old_rid])) {
                                $i_row['id'] = $id_map[$old_rid];
                            }
                            if (!empty($i_row['parent_id']) && isset($id_map[intval($i_row['parent_id'])])) {
                                $i_row['parent_id'] = $id_map[intval($i_row['parent_id'])];
                            }
                            $this->db->replace('institutions', $i_row);
                            $records_restored++;
                        }
                        $tables_restored++;
                    }
                    continue;
                }

                if (!$this->db->table_exists($table)) continue;

                $fields = $this->db->list_fields($table);
                $has_inst_id = in_array('institution_id', $fields);

                if ($mode === 'overwrite' && $has_inst_id && !empty($id_map)) {
                    $this->db->where_in('institution_id', array_values($id_map))->delete($table);
                }

                if ($table === 'institution_roles' && $mode === 'new') {
                    foreach ($rows as $r) {
                        $old_rid = $r['id'] ?? 0;
                        unset($r['id']);
                        if (isset($r['institution_id']) && isset($id_map[$r['institution_id']])) {
                            $r['institution_id'] = $id_map[$r['institution_id']];
                        }
                        $this->db->insert('institution_roles', $r);
                        $new_rid = $this->db->insert_id();
                        if ($old_rid && $new_rid) {
                            $role_id_map[$old_rid] = $new_rid;
                        }
                        $records_restored++;
                    }
                    $tables_restored++;
                    continue;
                }

                $batch_to_insert = array();
                foreach ($rows as $r) {
                    if ($mode === 'new') {
                        unset($r['id']);
                        if ($has_inst_id && isset($r['institution_id']) && isset($id_map[$r['institution_id']])) {
                            $r['institution_id'] = $id_map[$r['institution_id']];
                        }
                        if (isset($r['role_id']) && isset($role_id_map[$r['role_id']])) {
                            $r['role_id'] = $role_id_map[$r['role_id']];
                        }
                    } elseif ($has_inst_id && isset($r['institution_id']) && isset($id_map[$r['institution_id']])) {
                        $r['institution_id'] = $id_map[$r['institution_id']];
                    }
                    $batch_to_insert[] = $r;
                }

                $inserted = $this->_safe_batch_insert($table, $batch_to_insert);
                $records_restored += $inserted;
                $tables_restored++;
            }

            $extracted_uploads = $temp_dir . 'uploads';
            if (is_dir($extracted_uploads)) {
                $files_restored = $this->_restore_files_recursive($extracted_uploads, FCPATH . 'uploads', $id_map, $mode);
            }
        } finally {
            $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
            @$this->_rrmdir($temp_dir);
        }

        $final_inst_id = !empty($id_map) ? reset($id_map) : $primary_orig_id;
        $restored_inst = $this->Institution_model->get_by_id($final_inst_id);
        $school_name   = $restored_inst ? $restored_inst->school_name : ($manifest['school_name'] ?? 'Institution #' . $final_inst_id);

        return array(
            'status'           => true,
            'message'          => "ইনস্টিটিউট '{$school_name}' সফলভাবে রিস্টোর ও ইমপোর্ট সম্পন্ন হয়েছে!",
            'institution_id'   => $final_inst_id,
            'school_name'      => $school_name,
            'tables_restored'  => $tables_restored,
            'records_restored' => $records_restored,
            'files_restored'   => $files_restored
        );
    }

    /**
     * Get list of all institute-specific backup files in uploads/backups/
     */
    public function get_institute_backups() {
        $backups = array();
        if (is_dir($this->backup_dir)) {
            $files = array_diff(scandir($this->backup_dir), array('.', '..'));
            foreach ($files as $f) {
                if (strpos($f, 'inst_backup_') === 0 && strrchr($f, '.') === '.zip') {
                    $full_path = $this->backup_dir . $f;
                    if (is_file($full_path)) {
                        $size = filesize($full_path);
                        $formatted_size = ($size >= 1048576) ? number_format($size / 1048576, 2) . ' MB' : number_format($size / 1024, 2) . ' KB';
                        
                        // Parse info from filename: inst_backup_{id}_{slug}_{datetime}.zip
                        $parts = explode('_', $f);
                        $inst_id = isset($parts[2]) ? intval($parts[2]) : 0;

                        // Check zip manifest if possible
                        $school_name = 'Institution #' . $inst_id;
                        $records = 0;
                        $files_cnt = 0;
                        $zip = new ZipArchive();
                        if ($zip->open($full_path) === TRUE) {
                            $manifest_content = $zip->getFromName('manifest.json');
                            if ($manifest_content) {
                                $man = json_decode($manifest_content, true);
                                if (!empty($man['school_name'])) {
                                    $school_name = $man['school_name'];
                                }
                                $records = $man['total_records'] ?? 0;
                                $files_cnt = $man['total_files'] ?? 0;
                            }
                            $zip->close();
                        }

                        $backups[] = array(
                            'filename'       => $f,
                            'path'           => $full_path,
                            'filepath'       => $full_path,
                            'size'           => $formatted_size,
                            'mtime'          => filemtime($full_path),
                            'institution_id' => $inst_id,
                            'school_name'    => $school_name,
                            'records_count'  => $records,
                            'files_count'    => $files_cnt
                        );
                    }
                }
            }
            usort($backups, function($a, $b) {
                return $b['mtime'] - $a['mtime'];
            });
        }
        return $backups;
    }

    // ==========================================
    // Internal Helper Methods
    // ==========================================

    private function _safe_batch_insert($table, $rows) {
        if (empty($rows) || !$this->db->table_exists($table)) return 0;

        $valid_columns = $this->db->list_fields($table);
        if (empty($valid_columns)) return 0;

        $count = 0;
        $safe_table = str_replace('`', '', (string)$table);
        $chunks = array_chunk($rows, 50);
        foreach ($chunks as $chunk) {
            if (empty($chunk)) continue;
            $first = reset($chunk);
            $fields = array_values(array_intersect(array_keys($first), $valid_columns));
            if (empty($fields)) continue;

            $escaped_fields = array_map(function($f) {
                return '`' . str_replace('`', '', (string)$f) . '`';
            }, $fields);

            $val_clauses = array();
            foreach ($chunk as $row) {
                $vals = array();
                foreach ($fields as $f) {
                    $val = $row[$f] ?? null;
                    if (is_null($val)) {
                        $vals[] = "NULL";
                    } else {
                        $vals[] = $this->db->escape($val);
                    }
                }
                $val_clauses[] = "(" . implode(', ', $vals) . ")";
            }

            $sql = "INSERT IGNORE INTO `{$safe_table}` (" . implode(', ', $escaped_fields) . ") VALUES " . implode(', ', $val_clauses);
            $this->db->query($sql);
            $affected = $this->db->affected_rows();
            $count += ($affected > 0) ? $affected : count($chunk);
        }
        return $count;
    }

    private function _collect_dir_files($dir, $rel_base, &$files_to_pack) {
        if (!is_dir($dir)) return;
        $items = array_diff(scandir($dir), array('.', '..'));
        foreach ($items as $item) {
            $full = $dir . DIRECTORY_SEPARATOR . $item;
            $rel  = $rel_base . '/' . $item;
            if (is_dir($full)) {
                $this->_collect_dir_files($full, $rel, $files_to_pack);
            } else {
                $files_to_pack[$rel] = $full;
            }
        }
    }

    private function _restore_files_recursive($src_dir, $dest_dir, $id_map, $mode) {
        $count = 0;
        if (!is_dir($src_dir)) return 0;
        if (!file_exists($dest_dir)) @mkdir($dest_dir, 0755, TRUE);

        $blocked_exts = array('php', 'phtml', 'phar', 'php5', 'php7', 'php8', 'htaccess', 'sh', 'bat', 'exe', 'cmd', 'svg', 'html', 'htm');
        $items = array_diff(scandir($src_dir), array('.', '..'));
        foreach ($items as $item) {
            $src_item = $src_dir . DIRECTORY_SEPARATOR . $item;

            // If item is institution_{id} folder and mode is new, remap folder name
            $dest_item_name = $item;
            if ($mode === 'new' && preg_match('/^institution_(\d+)$/', $item, $matches)) {
                $old_tid = intval($matches[1]);
                if (isset($id_map[$old_tid])) {
                    $dest_item_name = 'institution_' . $id_map[$old_tid];
                }
            }

            $dest_item = $dest_dir . DIRECTORY_SEPARATOR . $dest_item_name;

            if (is_dir($src_item)) {
                $count += $this->_restore_files_recursive($src_item, $dest_item, $id_map, $mode);
            } else {
                $ext = strtolower(pathinfo($item, PATHINFO_EXTENSION));
                if (in_array($ext, $blocked_exts, TRUE) || $item === '.htaccess') {
                    continue;
                }
                if (@copy($src_item, $dest_item)) {
                    $count++;
                }
            }
        }
        return $count;
    }

    private function _generate_sql_dump($db_data, $inst) {
        $sql = "-- ==========================================================\n";
        $sql .= "-- Institute Data Backup\n";
        $sql .= "-- School: " . ($inst->school_name ?? 'Unknown') . "\n";
        $sql .= "-- Exported on: " . date('Y-m-d H:i:s') . "\n";
        $sql .= "-- ==========================================================\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";

        foreach ($db_data as $table => $rows) {
            if (empty($rows)) continue;
            $sql .= "-- Table: {$table}\n";
            foreach ($rows as $row) {
                $keys = array_keys($row);
                $escaped_keys = array_map(function($k) { return "`" . str_replace('`', '', (string)$k) . "`"; }, $keys);
                $escaped_vals = array_map(function($v) {
                    if (is_null($v)) return "NULL";
                    return $this->db->escape($v);
                }, array_values($row));

                $sql .= "INSERT INTO `{$table}` (" . implode(', ', $escaped_keys) . ") VALUES (" . implode(', ', $escaped_vals) . ");\n";
            }
            $sql .= "\n";
        }

        $sql .= "SET FOREIGN_KEY_CHECKS = 1;\n";
        return $sql;
    }

    private function _generate_unique_slug($base_slug) {
        $slug = preg_replace('/[^a-zA-Z0-9\-]/', '', strtolower((string)$base_slug));
        if ($slug === '') {
            $slug = 'institution-' . mt_rand(1000, 9999);
        }
        $unique_slug = $slug;
        $counter = 1;
        while ($this->db->where('alias_url', $unique_slug)->count_all_results('institutions') > 0) {
            $unique_slug = $slug . '-' . $counter;
            $counter++;
        }
        return $unique_slug;
    }

    private function _rrmdir($dir) {
        if (!is_dir($dir)) return;
        $files = array_diff(scandir($dir), array('.', '..'));
        foreach ($files as $file) {
            $path = $dir . DIRECTORY_SEPARATOR . $file;
            (is_dir($path)) ? $this->_rrmdir($path) : @unlink($path);
        }
        @rmdir($dir);
    }
}


