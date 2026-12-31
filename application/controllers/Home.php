<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Institution_model');
        $this->load->library('visitor_tracker');
        $this->visitor_tracker->handle_request();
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

        // 3. Fallback to 404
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
        $data['frontend_settings'] = $this->db->get_where('inst_frontend_settings', array('institution_id' => $inst_id))->row();

        $this->load->view('frontend/institution_home', $data);
    }
}

