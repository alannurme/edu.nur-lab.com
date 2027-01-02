<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Institution_model');
        $this->_enforce_seo_redirects();
        $this->load->library('visitor_tracker');
        $this->visitor_tracker->handle_request();
    }

    private function _enforce_seo_redirects() {
        try {
            if (!$this->db->table_exists('url_redirects')) {
                return;
            }
            $uri = isset($_SERVER['REQUEST_URI']) ? (string)$_SERVER['REQUEST_URI'] : '/';
            $path = '/' . ltrim((string)(parse_url($uri, PHP_URL_PATH) ?: '/'), '/');
            $trimmed = rtrim($path, '/');
            if ($trimmed === '') {
                return;
            }
            $rule = $this->db->where('is_active', 1)
                ->group_start()
                    ->where('source_url', $path)
                    ->or_where('source_url', $trimmed)
                    ->or_where('source_url', ltrim($trimmed, '/'))
                ->group_end()
                ->order_by('id', 'DESC')
                ->limit(1)
                ->get('url_redirects')
                ->row();
            if ($rule && !empty($rule->target_url)) {
                $target = trim((string)$rule->target_url);
                if (!preg_match('#^https?://#i', $target)) {
                    $target = site_url(ltrim($target, '/'));
                }
                $code = intval($rule->redirect_type) === 302 ? 302 : 301;
                redirect($target, 'location', $code);
                exit;
            }
        } catch (Throwable $e) {
            // Never interrupt normal page rendering
        }
    }

    private function _log_404_hit($path) {
        try {
            if (!$this->db->table_exists('seo_404_logs')) {
                $this->db->query("CREATE TABLE IF NOT EXISTS seo_404_logs (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    path VARCHAR(500) NOT NULL,
                    referrer VARCHAR(500) NULL,
                    ip_address VARCHAR(45) NULL,
                    hits INT UNSIGNED NOT NULL DEFAULT 1,
                    last_seen DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    UNIQUE KEY uniq_404_path (path(191))
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            }
            $clean_path = substr('/' . ltrim((string)$path, '/'), 0, 500);
            $ref = isset($_SERVER['HTTP_REFERER']) ? substr((string)$_SERVER['HTTP_REFERER'], 0, 500) : null;
            $ip = isset($_SERVER['REMOTE_ADDR']) ? (string)$_SERVER['REMOTE_ADDR'] : null;
            $existing = $this->db->get_where('seo_404_logs', array('path' => $clean_path))->row();
            if ($existing) {
                $this->db->set('hits', 'hits + 1', false)
                    ->set('last_seen', date('Y-m-d H:i:s'))
                    ->set('referrer', $ref)
                    ->set('ip_address', $ip)
                    ->where('id', $existing->id)
                    ->update('seo_404_logs');
            } else {
                $this->db->insert('seo_404_logs', array(
                    'path'       => $clean_path,
                    'referrer'   => $ref,
                    'ip_address' => $ip,
                    'hits'       => 1,
                    'last_seen'  => date('Y-m-d H:i:s')
                ));
            }
        } catch (Throwable $e) {}
    }

    private function _is_institution_accessible($inst) {
        if (!$inst || ($inst->status ?? '') !== 'active') {
            return false;
        }
        if (!empty($inst->end_date) && strtotime($inst->end_date) !== false) {
            if (strtotime($inst->end_date) < strtotime(date('Y-m-d'))) {
                return false;
            }
        }
        return true;
    }

    public function index() {
        $http_host = $_SERVER['HTTP_HOST'] ?? '';
        if (!empty($http_host)) {
            $inst = $this->Institution_model->get_by_custom_domain($http_host);
            if ($this->_is_institution_accessible($inst)) {
                return $this->_render_institution_home($inst);
            }
        }

        $data['title'] = "Edu Nur-Lab - Advanced Education Management Platform";
        $data['hero'] = $this->db->table_exists('cms_hero')
            ? $this->db->get_where('cms_hero', array('id' => 1))->row()
            : null;
        $data['features'] = $this->db->table_exists('cms_features')
            ? $this->db->where('status', 'active')->order_by('id', 'ASC')->get('cms_features')->result()
            : array();
        $data['testimonials'] = $this->db->table_exists('cms_testimonials')
            ? $this->db->where('status', 'active')->order_by('id', 'DESC')->get('cms_testimonials')->result()
            : array();
        $data['faqs'] = $this->db->table_exists('cms_faqs')
            ? $this->db->where('status', 'active')->order_by('id', 'ASC')->get('cms_faqs')->result()
            : array();
        $data['plans'] = $this->db->table_exists('plans')
            ? $this->db->where('status', 'active')->order_by('price', 'ASC')->get('plans')->result()
            : array();

        $data['stats'] = array(
            'institutions' => $this->db->table_exists('institutions') ? $this->db->where('status', 'active')->count_all_results('institutions') : 0,
            'students'     => $this->db->table_exists('admissions') ? $this->db->count_all_results('admissions') : 0,
            'employees'    => $this->db->table_exists('employees') ? $this->db->count_all_results('employees') : 0,
        );

        $data['active_institutions'] = $this->db->table_exists('institutions')
            ? $this->db->select('school_name, branch_name, alias_url, custom_domain, logo, address')
                ->where('status', 'active')
                ->order_by('id', 'DESC')
                ->limit(6)
                ->get('institutions')
                ->result()
            : array();

        $data['site_settings'] = $this->db->table_exists('site_settings')
            ? $this->db->get_where('site_settings', array('id' => 1))->row()
            : null;
        $data['seo'] = $this->db->table_exists('seo_configs')
            ? $this->db->where('is_active', 1)->order_by('id', 'DESC')->limit(1)->get('seo_configs')->row()
            : null;
        $integrations = array();
        if ($this->db->table_exists('site_integrations')) {
            foreach ($this->db->get('site_integrations')->result() as $row) {
                $integrations[$row->setting_key] = $row->setting_value;
            }
        }
        $data['integrations'] = $integrations;

        $this->load->view('frontend/home', $data);
    }

    public function resolve_slug($slug = '') {
        if (empty($slug)) {
            $slug = $this->uri->segment(1);
        }

        $http_host = $_SERVER['HTTP_HOST'] ?? '';

        // 1. Check custom domain match first
        if (!empty($http_host)) {
            $inst_domain = $this->Institution_model->get_by_custom_domain($http_host);
            if ($this->_is_institution_accessible($inst_domain)) {
                if ($slug === 'login' || $slug === 'portal') {
                    redirect('institution/login');
                    return;
                }
                return $this->_render_institution_home($inst_domain);
            }
        }

        // 2. Check alias URL slug
        if (!empty($slug)) {
            $inst_alias = $this->Institution_model->get_by_alias($slug);
            if ($this->_is_institution_accessible($inst_alias)) {
                return $this->_render_institution_home($inst_alias);
            }
        }

        // 3. Log 404 for SEO Broken Link Monitor, then fallback to 404
        $req_path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        if (!preg_match('#\.(css|js|png|jpe?g|gif|webp|svg|ico|woff2?|ttf|map)$#i', $req_path)) {
            $this->_log_404_hit($req_path);
        }
        show_404();
    }

    private function _render_institution_home($institution) {
        $inst_id = $institution->id;
        $data['institution'] = $institution;
        $data['title'] = $institution->school_name . ($institution->branch_name ? " - " . $institution->branch_name : "");

        $menus = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('sort_order', 'ASC')->get('inst_frontend_menus')->result();
        if (empty($menus) && $this->db->where('institution_id', $inst_id)->count_all_results('inst_frontend_menus') === 0) {
            $menus = array(
                (object)array('institution_id' => $inst_id, 'title' => 'Home', 'link' => '#', 'sort_order' => 1, 'status' => 'active'),
                (object)array('institution_id' => $inst_id, 'title' => 'About Us', 'link' => '#about-section', 'sort_order' => 2, 'status' => 'active'),
                (object)array('institution_id' => $inst_id, 'title' => 'Facilities', 'link' => '#features-section', 'sort_order' => 3, 'status' => 'active'),
                (object)array('institution_id' => $inst_id, 'title' => 'Digital Services', 'link' => '#services-section', 'sort_order' => 4, 'status' => 'active'),
                (object)array('institution_id' => $inst_id, 'title' => 'Notice Board', 'link' => '#notice-section', 'sort_order' => 5, 'status' => 'active'),
                (object)array('institution_id' => $inst_id, 'title' => 'Photo Gallery', 'link' => '#gallery-section', 'sort_order' => 6, 'status' => 'active'),
                (object)array('institution_id' => $inst_id, 'title' => 'News & Events', 'link' => '#news-section', 'sort_order' => 7, 'status' => 'active'),
                (object)array('institution_id' => $inst_id, 'title' => 'FAQ', 'link' => '#faq-section', 'sort_order' => 8, 'status' => 'active')
            );
        }
        $data['menus']             = $menus;
        $data['sections']          = $this->db->where('institution_id', $inst_id)->where('is_visible', 1)->order_by('sort_order', 'ASC')->get('inst_frontend_sections')->result();
        $data['sliders']           = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('id', 'DESC')->get('inst_frontend_sliders')->result();
        $data['features']          = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('id', 'DESC')->get('inst_frontend_features')->result();
        $data['services']          = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('id', 'DESC')->get('inst_frontend_services')->result();
        $data['testimonials']      = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('id', 'DESC')->get('inst_frontend_testimonials')->result();
        $data['faqs']              = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('id', 'ASC')->get('inst_frontend_faqs')->result();
        $data['galleries']         = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('id', 'DESC')->get('inst_frontend_galleries')->result();
        $data['news_list']         = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('id', 'DESC')->get('inst_frontend_news')->result();
        $data['classes']           = $this->db->where('institution_id', $inst_id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        $data['exams']             = $this->db->table_exists('exam_masters') ? $this->db->where('institution_id', $inst_id)->order_by('id', 'DESC')->get('exam_masters')->result() : array();
        $data['frontend_settings'] = $this->db->get_where('inst_frontend_settings', array('institution_id' => $inst_id))->row();
        $integrations = array();
        if ($this->db->table_exists('site_integrations')) {
            foreach ($this->db->get('site_integrations')->result() as $row) {
                $integrations[$row->setting_key] = $row->setting_value;
            }
        }
        $data['integrations'] = $integrations;

        $this->load->view('frontend/institution_home', $data);
    }

    public function lookup_result() {
        header('Content-Type: application/json; charset=utf-8');
        // Rate limit per IP (max 20 lookups per minute) to prevent automated scraping
        $rl_key = 'lookup_rl_' . md5((string)$this->input->ip_address());
        $rl_file = APPPATH . 'cache/' . $rl_key . '.json';
        $now_ts = time();
        $rl = array('window' => $now_ts, 'count' => 0);
        if (is_file($rl_file)) {
            $dec = json_decode((string)@file_get_contents($rl_file), true);
            if (is_array($dec) && isset($dec['window'], $dec['count']) && ($now_ts - intval($dec['window'])) < 60) {
                $rl = array('window' => intval($dec['window']), 'count' => intval($dec['count']));
            }
        }
        $rl['count']++;
        @file_put_contents($rl_file, json_encode($rl));
        if ($rl['count'] > 20) {
            echo json_encode(array('status' => 'error', 'message' => 'Too many result lookups. Please wait a minute and try again.'));
            return;
        }

        $inst_id  = intval($this->input->post('institution_id'));
        $class_id = intval($this->input->post('class_id'));
        $exam_id  = intval($this->input->post('exam_id'));
        $roll_no  = trim((string)$this->input->post('roll_no'));

        if ($inst_id <= 0 || $roll_no === '') {
            echo json_encode(array('status' => 'error', 'message' => 'Please enter a roll number.'));
            return;
        }

        $this->db->where('institution_id', $inst_id);
        $this->db->where('roll_no', $roll_no);
        if ($class_id > 0) {
            $this->db->where('class_id', $class_id);
        }
        $student = $this->db->get('admissions')->row();

        if (!$student) {
            echo json_encode(array('status' => 'error', 'message' => 'No student found with this roll number.'));
            return;
        }

        $target_exam_id = $exam_id;
        if ($target_exam_id <= 0) {
            $latest_exam = $this->db->select('exam_id')
                ->where('institution_id', $inst_id)
                ->where('student_id', $student->id)
                ->order_by('exam_id', 'DESC')
                ->limit(1)
                ->get('exam_marks')
                ->row();
            if ($latest_exam && intval($latest_exam->exam_id) > 0) {
                $target_exam_id = intval($latest_exam->exam_id);
            }
        }

        $this->db->select('em.obtained_marks, em.grade, em.gpa, em.remarks, sub.name as subject_name, ex.name as exam_name');
        $this->db->from('exam_marks em');
        $this->db->join('academic_subjects sub', 'sub.id = em.subject_id', 'left');
        $this->db->join('exam_masters ex', 'ex.id = em.exam_id', 'left');
        $this->db->where('em.institution_id', $inst_id);
        $this->db->where('em.student_id', $student->id);
        if ($target_exam_id > 0) {
            $this->db->where('em.exam_id', $target_exam_id);
        }
        $this->db->order_by('em.exam_id', 'DESC');
        if ($this->db->table_exists('academic_subjects') && $this->db->field_exists('sort_order', 'academic_subjects')) {
            $this->db->order_by('sub.sort_order', 'ASC');
        }
        $this->db->order_by('sub.id', 'ASC');
        $rows = $this->db->get()->result();

        if (empty($rows)) {
            echo json_encode(array('status' => 'error', 'message' => 'No published results found for this student yet.'));
            return;
        }

        $class_row = !empty($student->class_id) ? $this->db->get_where('academic_classes', array('id' => $student->class_id))->row() : null;
        $total_marks = 0;
        $total_gpa   = 0;
        $marks = array();
        foreach ($rows as $r) {
            $total_marks += floatval($r->obtained_marks);
            $total_gpa   += floatval($r->gpa);
            $marks[] = array(
                'subject' => (string)($r->subject_name ?: 'Subject'),
                'exam'    => (string)($r->exam_name ?: ''),
                'marks'   => $r->obtained_marks,
                'grade'   => (string)($r->grade ?: '-'),
                'gpa'     => number_format(floatval($r->gpa), 2)
            );
        }
        $avg_gpa = count($marks) > 0 ? number_format($total_gpa / count($marks), 2) : '0.00';

        echo json_encode(array(
            'status' => 'success',
            'student' => array(
                'name'    => trim((string)$student->first_name . ' ' . (string)$student->last_name),
                'roll_no' => (string)$student->roll_no,
                'class'   => $class_row ? (string)$class_row->name : ''
            ),
            'exam_name'   => (string)($rows[0]->exam_name ?: 'Exam Result'),
            'total_marks' => $total_marks,
            'avg_gpa'     => $avg_gpa,
            'marks'       => $marks
        ));
    }

    public function sitemap() {
        $base = rtrim(base_url(), '/');
        $today = date('Y-m-d');
        $urls = array(
            array('loc' => $base . '/',        'priority' => '1.0', 'changefreq' => 'daily'),
            array('loc' => $base . '/login',   'priority' => '0.7', 'changefreq' => 'weekly'),
            array('loc' => $base . '/student', 'priority' => '0.7', 'changefreq' => 'weekly'),
            array('loc' => $base . '/parent',  'priority' => '0.7', 'changefreq' => 'weekly'),
        );

        if ($this->db->table_exists('institutions')) {
            $insts = $this->db->select('alias_url, custom_domain, status, end_date')
                ->where('status', 'active')
                ->get('institutions')
                ->result();
            foreach ($insts as $ins) {
                if (!$this->_is_institution_accessible($ins)) {
                    continue;
                }
                if (!empty($ins->alias_url)) {
                    $urls[] = array(
                        'loc'        => $base . '/' . ltrim($ins->alias_url, '/'),
                        'priority'   => '0.9',
                        'changefreq' => 'daily'
                    );
                }
                if (!empty($ins->custom_domain)) {
                    $domain = preg_replace('#^https?://#i', '', trim((string)$ins->custom_domain));
                    $domain = rtrim($domain, '/');
                    if ($domain !== '') {
                        $urls[] = array(
                            'loc'        => 'https://' . $domain . '/',
                            'priority'   => '0.9',
                            'changefreq' => 'daily'
                        );
                    }
                }
            }
        }

        $seen = array();
        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach ($urls as $u) {
            if (isset($seen[$u['loc']])) continue;
            $seen[$u['loc']] = true;
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
            $xml .= "    <lastmod>{$today}</lastmod>\n";
            $xml .= "    <changefreq>{$u['changefreq']}</changefreq>\n";
            $xml .= "    <priority>{$u['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= "</urlset>\n";

        $this->output
            ->set_content_type('application/xml', 'utf-8')
            ->set_output($xml);
    }
}

