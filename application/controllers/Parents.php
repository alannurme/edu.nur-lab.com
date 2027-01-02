<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Parents extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Institution_model');
        $this->load->model('Payment_model');
    }

    private function _check_auth() {
        if (!$this->session->userdata('parent_logged_in') || !$this->session->userdata('parent_id')) {
            return null;
        }

        $parent_id = intval($this->session->userdata('parent_id'));
        $parent = $this->db->get_where('parents', array('id' => $parent_id))->row();
        if (!$parent || $parent->login_status === 'deactivated') {
            $this->session->unset_userdata('parent_logged_in');
            return null;
        }
        $inst = $this->Institution_model->get_by_id($parent->institution_id);
        if (!$inst || ($inst->status ?? '') !== 'active') {
            $this->session->unset_userdata('parent_logged_in');
            return null;
        }

        return $parent;
    }

    private function _get_linked_children($parent) {
        $children = array();
        $f_phone = trim((string)($parent->father_phone ?? ''));
        $g_phone = trim((string)($parent->guardian_phone ?? ''));
        $f_valid = (strlen(preg_replace('/\D+/', '', $f_phone)) >= 6);
        $g_valid = (strlen(preg_replace('/\D+/', '', $g_phone)) >= 6);

        $this->db->group_start()
                 ->where('parent_id', $parent->id);

        if ($f_valid) {
            $this->db->or_where('father_phone', $f_phone);
            $this->db->or_where('guardian_phone', $f_phone);
        }
        if ($g_valid && $g_phone !== $f_phone) {
            $this->db->or_where('guardian_phone', $g_phone);
            $this->db->or_where('father_phone', $g_phone);
        }
        $this->db->group_end();

        $this->db->where('institution_id', $parent->institution_id);
        $children = $this->db->get('admissions')->result();
        return $children;
    }

    private function _get_selected_child($children) {
        $active_child_id = $this->session->userdata('parent_active_child_id');
        $selected_child = null;
        if ($active_child_id) {
            foreach ($children as $c) {
                if ($c->id == $active_child_id) {
                    $selected_child = $c;
                    break;
                }
            }
        }
        if (!$selected_child && !empty($children)) {
            $selected_child = $children[0];
            $this->session->set_userdata('parent_active_child_id', $selected_child->id);
        }
        return $selected_child;
    }

    public function index() {
        redirect('parents/dashboard');
    }

    public function dashboard() {
        $parent = $this->_check_auth();
        if (!$parent) {
            redirect('institution/login');
            return;
        }

        $institution = $this->Institution_model->get_by_id($parent->institution_id);
        $children = $this->_get_linked_children($parent);

        // Active child selection
        $active_child_id = $this->session->userdata('parent_active_child_id');
        $selected_child = null;

        if ($active_child_id) {
            foreach ($children as $c) {
                if ($c->id == $active_child_id) {
                    $selected_child = $c;
                    break;
                }
            }
        }

        if (!$selected_child && !empty($children)) {
            $selected_child = $children[0];
            $this->session->set_userdata('parent_active_child_id', $selected_child->id);
        }

        // Child stats
        $child_attendance_rate = 100;
        $child_homeworks = array();
        $child_invoices = array();
        $child_class = null;

        if ($selected_child) {
            $total_att = $this->db->where('student_id', $selected_child->id)->where('institution_id', $parent->institution_id)->count_all_results('attendance_students');
            $pres_att  = $this->db->where('student_id', $selected_child->id)->where('institution_id', $parent->institution_id)->where('status', 'present')->count_all_results('attendance_students');
            $child_attendance_rate = ($total_att > 0) ? round(($pres_att / $total_att) * 100) : 100;

            if (!empty($selected_child->class_id)) {
                $child_class = $this->db->get_where('academic_classes', array('id' => $selected_child->class_id))->row();
                $child_homeworks = $this->db->where('institution_id', $parent->institution_id)
                                            ->where('class_id', $selected_child->class_id)
                                            ->order_by('id', 'DESC')->limit(5)->get('homeworks')->result();
            }

            $child_invoices = $this->db->where('institution_id', $parent->institution_id)
                                       ->where('student_id', $selected_child->id)
                                       ->order_by('id', 'DESC')->limit(5)->get('fees_invoices')->result();
        }

        $data = array(
            'parent'                => $parent,
            'institution'           => $institution,
            'children'              => $children,
            'selected_child'        => $selected_child,
            'child_class'           => $child_class,
            'child_attendance_rate' => $child_attendance_rate,
            'child_homeworks'       => $child_homeworks,
            'child_invoices'        => $child_invoices,
            'title'                 => 'Parents Dashboard'
        );

        $this->load->view('parents/dashboard', $data);
    }

    public function select_child($child_id) {
        $parent = $this->_check_auth();
        if (!$parent) { redirect('institution/login'); return; }

        $child_id = intval($child_id);
        $children = $this->_get_linked_children($parent);
        foreach ($children as $c) {
            if ($c->id == $child_id) {
                $this->session->set_userdata('parent_active_child_id', $child_id);
                break;
            }
        }
        redirect('parents/dashboard');
    }

    public function children() {
        $parent = $this->_check_auth();
        if (!$parent) { redirect('institution/login'); return; }

        $institution = $this->Institution_model->get_by_id($parent->institution_id);
        $children = $this->_get_linked_children($parent);

        $data = array(
            'parent'      => $parent,
            'institution' => $institution,
            'children'    => $children,
            'title'       => 'My Children'
        );

        $this->load->view('parents/children', $data);
    }

    public function attendance() {
        $parent = $this->_check_auth();
        if (!$parent) { redirect('institution/login'); return; }

        $institution = $this->Institution_model->get_by_id($parent->institution_id);
        $children = $this->_get_linked_children($parent);
        $active_child_id = $this->session->userdata('parent_active_child_id');
        $selected_child = null;

        if ($active_child_id) {
            foreach ($children as $c) {
                if ($c->id == $active_child_id) {
                    $selected_child = $c;
                    break;
                }
            }
        }
        if (!$selected_child && !empty($children)) {
            $selected_child = $children[0];
        }

        $attendance_list = array();
        if ($selected_child) {
            $attendance_list = $this->db->where('student_id', $selected_child->id)->where('institution_id', $parent->institution_id)->order_by('attendance_date', 'DESC')->limit(60)->get('attendance_students')->result();
        }

        $data = array(
            'parent'          => $parent,
            'institution'     => $institution,
            'children'        => $children,
            'selected_child'  => $selected_child,
            'attendance_list' => $attendance_list,
            'title'           => 'Child Attendance Records'
        );

        $this->load->view('parents/attendance', $data);
    }

    public function schedule() {
        $parent = $this->_check_auth();
        if (!$parent) { redirect('institution/login'); return; }

        $institution = $this->Institution_model->get_by_id($parent->institution_id);
        $children = $this->_get_linked_children($parent);
        $selected_child = $this->_get_selected_child($children);

        $schedules = array();
        $child_class = null;
        if ($selected_child && !empty($selected_child->class_id)) {
            $child_class = $this->db->get_where('academic_classes', array('id' => $selected_child->class_id))->row();

            $this->db->select('cs.*, sub.name as subject_name, sub.code as subject_code');
            $this->db->from('academic_class_schedules cs');
            $this->db->join('academic_subjects sub', 'sub.id = cs.subject_id', 'left');
            $this->db->where('cs.institution_id', $parent->institution_id);
            $this->db->where('cs.class_id', $selected_child->class_id);
            if (!empty($selected_child->section_id)) {
                $this->db->group_start()
                         ->where('cs.section_id', $selected_child->section_id)
                         ->or_where('cs.section_id', 0)
                         ->or_where('cs.section_id IS NULL', null, false)
                         ->group_end();
            }
            $this->db->order_by('FIELD(LOWER(cs.day), "saturday", "sunday", "monday", "tuesday", "wednesday", "thursday", "friday")', '', false);
            $this->db->order_by('cs.start_time', 'ASC');
            $schedules = $this->db->get()->result();
        }

        $data = array(
            'parent'         => $parent,
            'institution'    => $institution,
            'children'       => $children,
            'selected_child' => $selected_child,
            'child_class'    => $child_class,
            'schedules'      => $schedules,
            'title'          => 'Child Class Routine'
        );

        $this->load->view('parents/schedule', $data);
    }

    public function homework() {
        $parent = $this->_check_auth();
        if (!$parent) { redirect('institution/login'); return; }

        $institution = $this->Institution_model->get_by_id($parent->institution_id);
        $children = $this->_get_linked_children($parent);
        $selected_child = $this->_get_selected_child($children);

        $homeworks = array();
        $child_class = null;
        if ($selected_child && !empty($selected_child->class_id)) {
            $child_class = $this->db->get_where('academic_classes', array('id' => $selected_child->class_id))->row();

            $this->db->select('hw.*, sub.name as subject_name, sub.code as subject_code');
            $this->db->from('homeworks hw');
            $this->db->join('academic_subjects sub', 'sub.id = hw.subject_id', 'left');
            $this->db->where('hw.institution_id', $parent->institution_id);
            $this->db->where('hw.class_id', $selected_child->class_id);
            if (!empty($selected_child->section_id)) {
                $this->db->group_start()
                         ->where('hw.section_id', $selected_child->section_id)
                         ->or_where('hw.section_id', 0)
                         ->or_where('hw.section_id IS NULL', null, false)
                         ->group_end();
            }
            $this->db->order_by('hw.id', 'DESC');
            $homeworks = $this->db->get()->result();
        }

        $data = array(
            'parent'         => $parent,
            'institution'    => $institution,
            'children'       => $children,
            'selected_child' => $selected_child,
            'child_class'    => $child_class,
            'homeworks'      => $homeworks,
            'title'          => 'Child Homework & Assignments'
        );

        $this->load->view('parents/homework', $data);
    }

    public function exams() {
        $parent = $this->_check_auth();
        if (!$parent) { redirect('institution/login'); return; }

        $institution = $this->Institution_model->get_by_id($parent->institution_id);
        $children = $this->_get_linked_children($parent);
        $selected_child = $this->_get_selected_child($children);
        $selected_exam_id = intval($this->input->get('exam_id'));

        $exams = $this->db->where('institution_id', $parent->institution_id)
                          ->order_by('id', 'DESC')
                          ->get('exam_masters')->result();

        if (empty($selected_exam_id) && !empty($exams)) {
            $selected_exam_id = $exams[0]->id;
        }

        $marks = array();
        $schedules = array();
        $child_class = null;

        if ($selected_child) {
            if (!empty($selected_child->class_id)) {
                $child_class = $this->db->get_where('academic_classes', array('id' => $selected_child->class_id))->row();

                $this->db->select('es.*, ex.name as exam_name, sub.name as subject_name, sub.code as subject_code');
                $this->db->from('exam_schedules es');
                $this->db->join('exam_masters ex', 'ex.id = es.exam_id', 'left');
                $this->db->join('academic_subjects sub', 'sub.id = es.subject_id', 'left');
                $this->db->where('es.institution_id', $parent->institution_id);
                $this->db->where('es.class_id', $selected_child->class_id);
                if ($selected_exam_id) {
                    $this->db->where('es.exam_id', $selected_exam_id);
                }
                $this->db->order_by('es.exam_date', 'ASC');
                $this->db->order_by('es.start_time', 'ASC');
                $schedules = $this->db->get()->result();
            }

            $this->db->select('em.*, ex.name as exam_name, sub.name as subject_name, sub.code as subject_code, es.full_marks, es.pass_marks, es.room_no');
            $this->db->from('exam_marks em');
            $this->db->join('exam_masters ex', 'ex.id = em.exam_id', 'left');
            $this->db->join('academic_subjects sub', 'sub.id = em.subject_id', 'left');
            $this->db->join('exam_schedules es', 'es.id = em.schedule_id', 'left');
            $this->db->where('em.institution_id', $parent->institution_id);
            $this->db->where('em.student_id', $selected_child->id);
            if ($selected_exam_id) {
                $this->db->where('em.exam_id', $selected_exam_id);
            }
            $this->db->order_by('em.id', 'ASC');
            $marks = $this->db->get()->result();
        }

        $data = array(
            'parent'           => $parent,
            'institution'      => $institution,
            'children'         => $children,
            'selected_child'   => $selected_child,
            'child_class'      => $child_class,
            'exams'            => $exams,
            'selected_exam_id' => $selected_exam_id,
            'marks'            => $marks,
            'schedules'        => $schedules,
            'title'            => 'Child Exam Results & Routine'
        );

        $this->load->view('parents/exams', $data);
    }

    public function subjects() {
        $parent = $this->_check_auth();
        if (!$parent) { redirect('institution/login'); return; }

        $institution = $this->Institution_model->get_by_id($parent->institution_id);
        $children = $this->_get_linked_children($parent);
        $selected_child = $this->_get_selected_child($children);

        $subjects = array();
        $child_class = null;
        if ($selected_child && !empty($selected_child->class_id)) {
            $child_class = $this->db->get_where('academic_classes', array('id' => $selected_child->class_id))->row();
            $this->db->where('institution_id', $parent->institution_id)
                     ->where('class_id', $selected_child->class_id);
            if ($this->db->field_exists('sort_order', 'academic_subjects')) {
                $this->db->order_by('sort_order', 'ASC');
            }
            $subjects = $this->db->order_by('id', 'ASC')
                                 ->get('academic_subjects')->result();
        }

        $data = array(
            'parent'         => $parent,
            'institution'    => $institution,
            'children'       => $children,
            'selected_child' => $selected_child,
            'child_class'    => $child_class,
            'subjects'       => $subjects,
            'title'          => 'Child Subjects & Syllabus'
        );

        $this->load->view('parents/subjects', $data);
    }

    public function notices() {
        $parent = $this->_check_auth();
        if (!$parent) { redirect('institution/login'); return; }

        $institution = $this->Institution_model->get_by_id($parent->institution_id);

        $this->db->where('institution_id', $parent->institution_id);
        $this->db->group_start()
                 ->where('target_audience', 'all')
                 ->or_where('target_audience', 'parents')
                 ->or_where('target_audience', '')
                 ->or_where('target_audience IS NULL', null, false)
                 ->group_end();
        $this->db->order_by('start_date', 'DESC');
        $this->db->limit(40);
        $events = $this->db->get('events')->result();

        $data = array(
            'parent'      => $parent,
            'institution' => $institution,
            'events'      => $events,
            'title'       => 'Notice Board & Events'
        );

        $this->load->view('parents/notices', $data);
    }

    public function fees() {
        $parent = $this->_check_auth();
        if (!$parent) { redirect('institution/login'); return; }

        $institution = $this->Institution_model->get_by_id($parent->institution_id);
        $children = $this->_get_linked_children($parent);
        $active_child_id = $this->session->userdata('parent_active_child_id');
        $selected_child = null;

        if ($active_child_id) {
            foreach ($children as $c) {
                if ($c->id == $active_child_id) {
                    $selected_child = $c;
                    break;
                }
            }
        }
        if (!$selected_child && !empty($children)) {
            $selected_child = $children[0];
        }

        $invoices = array();
        if ($selected_child) {
            $invoices = $this->db->where('institution_id', $parent->institution_id)
                                 ->where('student_id', $selected_child->id)
                                 ->order_by('id', 'DESC')->get('fees_invoices')->result();
        }

        $data = array(
            'parent'         => $parent,
            'institution'    => $institution,
            'children'       => $children,
            'selected_child' => $selected_child,
            'invoices'       => $invoices,
            'title'          => 'Child Fees & Invoices'
        );

        $this->load->view('parents/fees', $data);
    }

    public function invoice_print($invoice_id = 0) {
        $parent = $this->_check_auth();
        if (!$parent) { redirect('institution/login'); return; }

        $invoice_id = intval($invoice_id);
        if (!$invoice_id) { redirect('parents/fees'); return; }

        $institution = $this->Institution_model->get_by_id($parent->institution_id);
        $children = $this->_get_linked_children($parent);
        $child_ids = array_map(function($c) { return $c->id; }, $children);

        if (empty($child_ids)) { redirect('parents/fees'); return; }

        $this->db->select('i.*, s.first_name, s.last_name, s.roll_no, s.admission_no, s.phone as student_phone, s.guardian_name, s.guardian_phone, c.name as class_name, sec.name as section_name, t.name as fee_type_name');
        $this->db->from('fees_invoices i');
        $this->db->join('admissions s', 's.id = i.student_id', 'left');
        $this->db->join('academic_classes c', 'c.id = s.class_id', 'left');
        $this->db->join('academic_sections sec', 'sec.id = s.section_id', 'left');
        $this->db->join('fees_types t', 't.id = i.fees_type_id', 'left');
        $this->db->where('i.id', $invoice_id);
        $this->db->where_in('i.student_id', $child_ids);
        $this->db->where('i.institution_id', $parent->institution_id);
        $invoice = $this->db->get()->row();

        if (!$invoice) {
            $this->session->set_flashdata('error', 'Invoice not found.');
            redirect('parents/fees');
            return;
        }

        $data = array(
            'institution' => $institution,
            'invoice'     => $invoice
        );
        $this->load->view('institution/accounting_invoice_print', $data);
    }

    public function pay_invoice($invoice_id = 0) {
        $parent = $this->_check_auth();
        if (!$parent) { redirect('institution/login'); return; }

        $invoice_id = intval($invoice_id);
        if (!$invoice_id) { redirect('parents/fees'); return; }

        $institution = $this->Institution_model->get_by_id($parent->institution_id);
        $children = $this->_get_linked_children($parent);
        $child_ids = array_map(function($c) { return $c->id; }, $children);

        if (empty($child_ids)) { redirect('parents/fees'); return; }

        $this->db->select('i.*, s.first_name, s.last_name, s.roll_no, s.admission_no, s.phone as student_phone, s.email as student_email, c.name as class_name, sec.name as section_name, t.name as fee_type_name');
        $this->db->from('fees_invoices i');
        $this->db->join('admissions s', 's.id = i.student_id', 'left');
        $this->db->join('academic_classes c', 'c.id = s.class_id', 'left');
        $this->db->join('academic_sections sec', 'sec.id = s.section_id', 'left');
        $this->db->join('fees_types t', 't.id = i.fees_type_id', 'left');
        $this->db->where('i.id', $invoice_id);
        $this->db->where_in('i.student_id', $child_ids);
        $this->db->where('i.institution_id', $parent->institution_id);
        $invoice = $this->db->get()->row();

        if (!$invoice) {
            $this->session->set_flashdata('error', 'Invoice not found.');
            redirect('parents/fees');
            return;
        }

        if (($invoice->status ?? '') === 'paid' || floatval($invoice->due_amount) <= 0) {
            $this->session->set_flashdata('success', 'This invoice has already been fully paid!');
            redirect('parents/fees');
            return;
        }

        $active_gateways = $this->Payment_model->get_active_institution_gateways($institution->id);

        $data = array(
            'parent'          => $parent,
            'institution'     => $institution,
            'invoice'         => $invoice,
            'active_gateways' => $active_gateways,
            'title'           => 'Pay Fee Invoice #' . $invoice->invoice_no
        );

        $this->load->view('parents/pay_invoice', $data);
    }

    public function process_payment() {
        $parent = $this->_check_auth();
        if (!$parent) { redirect('institution/login'); return; }

        $invoice_id = intval($this->input->post('invoice_id'));
        $gateway_slug = trim((string)$this->input->post('gateway_slug'));

        $children = $this->_get_linked_children($parent);
        $child_ids = array_map(function($c) { return $c->id; }, $children);

        if (empty($child_ids)) {
            $this->session->set_flashdata('error', 'No linked children found for this parent account.');
            redirect('parents/fees');
            return;
        }

        $invoice = $this->db->where('id', $invoice_id)
                            ->where_in('student_id', $child_ids)
                            ->where('institution_id', $parent->institution_id)
                            ->get('fees_invoices')->row();

        if (!$invoice || floatval($invoice->due_amount) <= 0) {
            $this->session->set_flashdata('error', 'Invalid invoice or invoice is already paid.');
            redirect('parents/fees');
            return;
        }

        $institution = $this->Institution_model->get_by_id($parent->institution_id);
        $active_gateways = $this->Payment_model->get_active_institution_gateways($institution->id);

        if (!isset($active_gateways[$gateway_slug])) {
            $this->session->set_flashdata('error', 'The selected payment gateway is not active for this institution.');
            redirect('parents/pay_invoice/' . $invoice->id);
            return;
        }

        $cust_name  = trim((string)($parent->name ?? '')) ?: 'Parent';
        $cust_phone = !empty($parent->father_phone) ? $parent->father_phone : (!empty($parent->guardian_phone) ? $parent->guardian_phone : '01700000000');
        $cust_email = !empty($parent->email) ? $parent->email : 'parent@edu.nur-lab.com';
        $callback_url = site_url('parents/payment_callback/' . $invoice->id . '?gw=' . urlencode($gateway_slug));
        $cancel_url   = site_url('parents/pay_invoice/' . $invoice->id . '?status=cancelled');

        $res = $this->Payment_model->initiate_invoice_payment(
            $gateway_slug,
            $active_gateways,
            $invoice,
            $cust_name,
            $cust_email,
            $cust_phone,
            $callback_url,
            $cancel_url,
            array('parent_id' => $parent->id)
        );

        if (!empty($res['status']) && !empty($res['payment_url'])) {
            redirect($res['payment_url']);
            return;
        }

        $this->session->set_flashdata('error', !empty($res['error']) ? $res['error'] : 'Unsupported payment method.');
        redirect('parents/pay_invoice/' . $invoice->id);
    }

    public function payment_callback($invoice_id = 0) {
        $parent = $this->_check_auth();
        if (!$parent) { redirect('institution/login'); return; }

        $invoice_id = intval($invoice_id);
        $gw = trim((string)($this->input->get('gw') ?: $this->input->post('gw')));

        $children = $this->_get_linked_children($parent);
        $child_ids = array_map(function($c) { return $c->id; }, $children);

        if (empty($child_ids)) {
            $this->session->set_flashdata('error', 'No linked children found.');
            redirect('parents/fees');
            return;
        }

        $invoice = $this->db->where('id', $invoice_id)
                            ->where_in('student_id', $child_ids)
                            ->where('institution_id', $parent->institution_id)
                            ->get('fees_invoices')->row();

        if (!$invoice) {
            $this->session->set_flashdata('error', 'Invoice record not found.');
            redirect('parents/fees');
            return;
        }

        $institution = $this->Institution_model->get_by_id($parent->institution_id);
        $active_gateways = $this->Payment_model->get_active_institution_gateways($institution->id);
        $ver = $this->Payment_model->verify_invoice_callback($gw, $invoice, $active_gateways);

        if (!empty($ver['verified'])) {
            $marked = $this->Payment_model->mark_invoice_as_paid($invoice, $ver['amount'], $ver['method'], $ver['trx_id']);
            if ($marked) {
                $this->session->set_flashdata('success', 'Payment successful via ' . $ver['method'] . '! Fee Invoice #' . $invoice->invoice_no . ' has been marked as PAID.');
            } else {
                $this->session->set_flashdata('success', 'This payment has already been recorded.');
            }
            redirect('parents/fees');
            return;
        }

        $this->session->set_flashdata('error', !empty($ver['error']) ? $ver['error'] : 'Payment could not be completed or was cancelled.');
        redirect('parents/pay_invoice/' . $invoice->id);
    }

    public function logout() {
        $this->session->unset_userdata(array(
            'parent_id',
            'parent_code',
            'parent_name',
            'parent_username',
            'parent_active_child_id',
            'parent_logged_in',
            'user_portal_type',
            'institution_id',
            'active_institution_id',
            'institution_name',
            'active_institution_name'
        ));
        $this->session->set_flashdata('success', 'Logged out successfully from Parents Portal.');
        redirect('institution/login');
    }
}
