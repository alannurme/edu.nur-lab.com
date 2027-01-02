<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Student extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Institution_model');
        $this->load->model('Payment_model');
    }

    private function _check_auth() {
        if (!$this->session->userdata('student_logged_in') || !$this->session->userdata('student_id')) {
            return null;
        }

        $student_id = intval($this->session->userdata('student_id'));
        $student = $this->db->get_where('admissions', array('id' => $student_id))->row();
        if (!$student || $student->login_status === 'deactivated') {
            $this->session->unset_userdata('student_logged_in');
            return null;
        }
        $inst = $this->Institution_model->get_by_id($student->institution_id);
        if (!$inst || ($inst->status ?? '') !== 'active') {
            $this->session->unset_userdata('student_logged_in');
            return null;
        }

        return $student;
    }

    public function index() {
        redirect('student/dashboard');
    }

    public function dashboard() {
        $student = $this->_check_auth();
        if (!$student) {
            redirect('institution/login');
            return;
        }

        $inst_id = $student->institution_id;
        $institution = $this->Institution_model->get_by_id($inst_id);

        // Fetch class info
        $class = !empty($student->class_id) ? $this->db->get_where('academic_classes', array('id' => $student->class_id))->row() : null;

        // Fetch attendance stats for this student
        $total_attend = $this->db->where('institution_id', $inst_id)->where('student_id', $student->id)->count_all_results('attendance_students');
        $present_attend = $this->db->where('institution_id', $inst_id)->where('student_id', $student->id)->where('status', 'present')->count_all_results('attendance_students');
        $attendance_rate = ($total_attend > 0) ? round(($present_attend / $total_attend) * 100) : 100;

        // Fetch homeworks for student's class
        $homeworks = array();
        if (!empty($student->class_id)) {
            $this->db->where('institution_id', $inst_id)->where('class_id', $student->class_id);
            $this->db->order_by('id', 'DESC')->limit(5);
            $homeworks = $this->db->get('homeworks')->result();
        }

        // Fetch Class Schedule for today
        $schedules = array();
        if (!empty($student->class_id)) {
            $day_today = strtolower(date('l'));
            $this->db->where('institution_id', $inst_id)->where('class_id', $student->class_id);
            $this->db->where('day', $day_today);
            $schedules = $this->db->get('academic_class_schedules')->result();
        }

        // Fetch pending fees / invoices
        $invoices = $this->db->where('institution_id', $inst_id)->where('student_id', $student->id)->order_by('id', 'DESC')->limit(5)->get('fees_invoices')->result();

        // Recent Exam Marks
        $exam_marks = $this->db->where('institution_id', $inst_id)->where('student_id', $student->id)->order_by('id', 'DESC')->limit(5)->get('exam_marks')->result();

        $data = array(
            'student'         => $student,
            'institution'     => $institution,
            'class'           => $class,
            'total_attend'    => $total_attend,
            'present_attend'  => $present_attend,
            'attendance_rate' => $attendance_rate,
            'homeworks'       => $homeworks,
            'schedules'       => $schedules,
            'invoices'        => $invoices,
            'exam_marks'      => $exam_marks,
            'title'           => 'Student Dashboard'
        );

        $this->load->view('student/dashboard', $data);
    }

    public function profile() {
        $student = $this->_check_auth();
        if (!$student) { redirect('institution/login'); return; }

        $institution = $this->Institution_model->get_by_id($student->institution_id);
        $class = !empty($student->class_id) ? $this->db->get_where('academic_classes', array('id' => $student->class_id))->row() : null;

        $data = array(
            'student'     => $student,
            'institution' => $institution,
            'class'       => $class,
            'title'       => 'My Profile'
        );

        $this->load->view('student/profile', $data);
    }

    public function attendance() {
        $student = $this->_check_auth();
        if (!$student) { redirect('institution/login'); return; }

        $institution = $this->Institution_model->get_by_id($student->institution_id);
        $attendance_list = $this->db->where('student_id', $student->id)->order_by('attendance_date', 'DESC')->limit(60)->get('attendance_students')->result();

        $data = array(
            'student'         => $student,
            'institution'     => $institution,
            'attendance_list' => $attendance_list,
            'title'           => 'Attendance Records'
        );

        $this->load->view('student/attendance', $data);
    }

    public function schedule() {
        $student = $this->_check_auth();
        if (!$student) { redirect('institution/login'); return; }

        $institution = $this->Institution_model->get_by_id($student->institution_id);
        $schedules = array();
        if (!empty($student->class_id)) {
            $this->db->select('cs.*, sub.name as subject_name, sub.code as subject_code');
            $this->db->from('academic_class_schedules cs');
            $this->db->join('academic_subjects sub', 'sub.id = cs.subject_id', 'left');
            $this->db->where('cs.institution_id', $student->institution_id);
            $this->db->where('cs.class_id', $student->class_id);
            if (!empty($student->section_id)) {
                $this->db->group_start()
                         ->where('cs.section_id', $student->section_id)
                         ->or_where('cs.section_id', 0)
                         ->or_where('cs.section_id IS NULL', null, false)
                         ->group_end();
            }
            $this->db->order_by('FIELD(LOWER(cs.day), "saturday", "sunday", "monday", "tuesday", "wednesday", "thursday", "friday")', '', false);
            $this->db->order_by('cs.start_time', 'ASC');
            $schedules = $this->db->get()->result();
        }

        $class = !empty($student->class_id) ? $this->db->get_where('academic_classes', array('id' => $student->class_id))->row() : null;

        $data = array(
            'student'     => $student,
            'institution' => $institution,
            'class'       => $class,
            'schedules'   => $schedules,
            'title'       => 'Class Routine & Schedule'
        );

        $this->load->view('student/schedule', $data);
    }

    public function homework() {
        $student = $this->_check_auth();
        if (!$student) { redirect('institution/login'); return; }

        $institution = $this->Institution_model->get_by_id($student->institution_id);
        $homeworks = array();
        if (!empty($student->class_id)) {
            $this->db->select('hw.*, sub.name as subject_name, sub.code as subject_code');
            $this->db->from('homeworks hw');
            $this->db->join('academic_subjects sub', 'sub.id = hw.subject_id', 'left');
            $this->db->where('hw.institution_id', $student->institution_id);
            $this->db->where('hw.class_id', $student->class_id);
            if (!empty($student->section_id)) {
                $this->db->group_start()
                         ->where('hw.section_id', $student->section_id)
                         ->or_where('hw.section_id', 0)
                         ->or_where('hw.section_id IS NULL', null, false)
                         ->group_end();
            }
            $this->db->order_by('hw.id', 'DESC');
            $homeworks = $this->db->get()->result();
        }

        $class = !empty($student->class_id) ? $this->db->get_where('academic_classes', array('id' => $student->class_id))->row() : null;

        $data = array(
            'student'     => $student,
            'institution' => $institution,
            'class'       => $class,
            'homeworks'   => $homeworks,
            'title'       => 'Homework & Assignments'
        );

        $this->load->view('student/homework', $data);
    }

    public function exams() {
        $student = $this->_check_auth();
        if (!$student) { redirect('institution/login'); return; }

        $institution = $this->Institution_model->get_by_id($student->institution_id);
        $selected_exam_id = intval($this->input->get('exam_id'));

        // Available exams for the institution
        $exams = $this->db->where('institution_id', $student->institution_id)
                          ->order_by('id', 'DESC')
                          ->get('exam_masters')->result();

        if (empty($selected_exam_id) && !empty($exams)) {
            $selected_exam_id = $exams[0]->id;
        }

        // Fetch exam marks / report card
        $this->db->select('em.*, ex.name as exam_name, sub.name as subject_name, sub.code as subject_code, es.full_marks, es.pass_marks, es.room_no');
        $this->db->from('exam_marks em');
        $this->db->join('exam_masters ex', 'ex.id = em.exam_id', 'left');
        $this->db->join('academic_subjects sub', 'sub.id = em.subject_id', 'left');
        $this->db->join('exam_schedules es', 'es.id = em.schedule_id', 'left');
        $this->db->where('em.institution_id', $student->institution_id);
        $this->db->where('em.student_id', $student->id);
        if ($selected_exam_id) {
            $this->db->where('em.exam_id', $selected_exam_id);
        }
        $this->db->order_by('em.id', 'ASC');
        $marks = $this->db->get()->result();

        // Upcoming / Class Exam Schedules
        $schedules = array();
        if (!empty($student->class_id)) {
            $this->db->select('es.*, ex.name as exam_name, sub.name as subject_name, sub.code as subject_code');
            $this->db->from('exam_schedules es');
            $this->db->join('exam_masters ex', 'ex.id = es.exam_id', 'left');
            $this->db->join('academic_subjects sub', 'sub.id = es.subject_id', 'left');
            $this->db->where('es.institution_id', $student->institution_id);
            $this->db->where('es.class_id', $student->class_id);
            if ($selected_exam_id) {
                $this->db->where('es.exam_id', $selected_exam_id);
            }
            $this->db->order_by('es.exam_date', 'ASC');
            $this->db->order_by('es.start_time', 'ASC');
            $schedules = $this->db->get()->result();
        }

        $class = !empty($student->class_id) ? $this->db->get_where('academic_classes', array('id' => $student->class_id))->row() : null;

        $data = array(
            'student'          => $student,
            'institution'      => $institution,
            'class'            => $class,
            'exams'            => $exams,
            'selected_exam_id' => $selected_exam_id,
            'marks'            => $marks,
            'schedules'        => $schedules,
            'title'            => 'Exams & Results'
        );

        $this->load->view('student/exams', $data);
    }

    public function subjects() {
        $student = $this->_check_auth();
        if (!$student) { redirect('institution/login'); return; }

        $institution = $this->Institution_model->get_by_id($student->institution_id);
        $subjects = array();
        if (!empty($student->class_id)) {
            $this->db->where('institution_id', $student->institution_id)
                     ->where('class_id', $student->class_id);
            if ($this->db->field_exists('sort_order', 'academic_subjects')) {
                $this->db->order_by('sort_order', 'ASC');
            }
            $subjects = $this->db->order_by('id', 'ASC')
                                 ->get('academic_subjects')->result();
        }

        $class = !empty($student->class_id) ? $this->db->get_where('academic_classes', array('id' => $student->class_id))->row() : null;

        $data = array(
            'student'     => $student,
            'institution' => $institution,
            'class'       => $class,
            'subjects'    => $subjects,
            'title'       => 'My Subjects & Syllabus'
        );

        $this->load->view('student/subjects', $data);
    }

    public function notices() {
        $student = $this->_check_auth();
        if (!$student) { redirect('institution/login'); return; }

        $institution = $this->Institution_model->get_by_id($student->institution_id);

        $this->db->where('institution_id', $student->institution_id);
        $this->db->group_start()
                 ->where('target_audience', 'all')
                 ->or_where('target_audience', 'students')
                 ->or_where('target_audience', '')
                 ->or_where('target_audience IS NULL', null, false)
                 ->group_end();
        $this->db->order_by('start_date', 'DESC');
        $this->db->limit(40);
        $events = $this->db->get('events')->result();

        $data = array(
            'student'     => $student,
            'institution' => $institution,
            'events'      => $events,
            'title'       => 'Notice Board & Events'
        );

        $this->load->view('student/notices', $data);
    }

    public function library() {
        $student = $this->_check_auth();
        if (!$student) { redirect('institution/login'); return; }

        $institution = $this->Institution_model->get_by_id($student->institution_id);

        $this->db->select('bi.*, b.book_title, b.book_number, b.author_name, b.publisher_name, b.rack_number');
        $this->db->from('library_book_issues bi');
        $this->db->join('library_books b', 'b.id = bi.book_id', 'left');
        $this->db->where('bi.institution_id', $student->institution_id);
        $this->db->where('bi.student_id', $student->id);
        $this->db->order_by('bi.id', 'DESC');
        $issued_books = $this->db->get()->result();

        $data = array(
            'student'      => $student,
            'institution'  => $institution,
            'issued_books' => $issued_books,
            'title'        => 'Library & Borrowed Books'
        );

        $this->load->view('student/library', $data);
    }

    public function fees() {
        $student = $this->_check_auth();
        if (!$student) { redirect('institution/login'); return; }

        $institution = $this->Institution_model->get_by_id($student->institution_id);
        $invoices = $this->db->where('institution_id', $student->institution_id)
                             ->where('student_id', $student->id)
                             ->order_by('id', 'DESC')
                             ->get('fees_invoices')->result();

        $data = array(
            'student'     => $student,
            'institution' => $institution,
            'invoices'    => $invoices,
            'title'       => 'Fees & Invoices'
        );

        $this->load->view('student/fees', $data);
    }

    public function invoice_print($invoice_id = 0) {
        $student = $this->_check_auth();
        if (!$student) { redirect('institution/login'); return; }

        $invoice_id = intval($invoice_id);
        if (!$invoice_id) { redirect('student/fees'); return; }

        $institution = $this->Institution_model->get_by_id($student->institution_id);

        $this->db->select('i.*, s.first_name, s.last_name, s.roll_no, s.admission_no, s.phone as student_phone, s.guardian_name, s.guardian_phone, c.name as class_name, sec.name as section_name, t.name as fee_type_name');
        $this->db->from('fees_invoices i');
        $this->db->join('admissions s', 's.id = i.student_id', 'left');
        $this->db->join('academic_classes c', 'c.id = s.class_id', 'left');
        $this->db->join('academic_sections sec', 'sec.id = s.section_id', 'left');
        $this->db->join('fees_types t', 't.id = i.fees_type_id', 'left');
        $this->db->where('i.id', $invoice_id);
        $this->db->where('i.student_id', $student->id);
        $this->db->where('i.institution_id', $student->institution_id);
        $invoice = $this->db->get()->row();

        if (!$invoice) {
            $this->session->set_flashdata('error', 'Invoice not found.');
            redirect('student/fees');
            return;
        }

        $data = array(
            'institution' => $institution,
            'invoice'     => $invoice
        );
        $this->load->view('institution/accounting_invoice_print', $data);
    }

    public function pay_invoice($invoice_id = 0) {
        $student = $this->_check_auth();
        if (!$student) { redirect('institution/login'); return; }

        $invoice_id = intval($invoice_id);
        if (!$invoice_id) { redirect('student/fees'); return; }

        $institution = $this->Institution_model->get_by_id($student->institution_id);

        $this->db->select('i.*, s.first_name, s.last_name, s.roll_no, s.admission_no, s.phone as student_phone, s.email as student_email, c.name as class_name, sec.name as section_name, t.name as fee_type_name');
        $this->db->from('fees_invoices i');
        $this->db->join('admissions s', 's.id = i.student_id', 'left');
        $this->db->join('academic_classes c', 'c.id = s.class_id', 'left');
        $this->db->join('academic_sections sec', 'sec.id = s.section_id', 'left');
        $this->db->join('fees_types t', 't.id = i.fees_type_id', 'left');
        $this->db->where('i.id', $invoice_id);
        $this->db->where('i.student_id', $student->id);
        $this->db->where('i.institution_id', $student->institution_id);
        $invoice = $this->db->get()->row();

        if (!$invoice) {
            $this->session->set_flashdata('error', 'Invoice not found.');
            redirect('student/fees');
            return;
        }

        if (($invoice->status ?? '') === 'paid' || floatval($invoice->due_amount) <= 0) {
            $this->session->set_flashdata('success', 'This invoice has already been fully paid!');
            redirect('student/fees');
            return;
        }

        $active_gateways = $this->Payment_model->get_active_institution_gateways($institution->id);

        $data = array(
            'student'         => $student,
            'institution'     => $institution,
            'invoice'         => $invoice,
            'active_gateways' => $active_gateways,
            'title'           => 'Pay Fee Invoice #' . $invoice->invoice_no
        );

        $this->load->view('student/pay_invoice', $data);
    }

    public function process_payment() {
        $student = $this->_check_auth();
        if (!$student) { redirect('institution/login'); return; }

        $invoice_id = intval($this->input->post('invoice_id'));
        $gateway_slug = trim((string)$this->input->post('gateway_slug'));

        $invoice = $this->db->where('id', $invoice_id)
                            ->where('student_id', $student->id)
                            ->where('institution_id', $student->institution_id)
                            ->get('fees_invoices')->row();

        if (!$invoice || floatval($invoice->due_amount) <= 0) {
            $this->session->set_flashdata('error', 'Invalid invoice or invoice is already paid.');
            redirect('student/fees');
            return;
        }

        $institution = $this->Institution_model->get_by_id($student->institution_id);
        $active_gateways = $this->Payment_model->get_active_institution_gateways($institution->id);

        if (!isset($active_gateways[$gateway_slug])) {
            $this->session->set_flashdata('error', 'The selected payment gateway is not active for this institution.');
            redirect('student/pay_invoice/' . $invoice->id);
            return;
        }

        $cust_name  = trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? '')) ?: 'Student';
        $cust_phone = !empty($student->phone) ? $student->phone : '01700000000';
        $cust_email = !empty($student->email) ? $student->email : 'student@edu.nur-lab.com';
        $callback_url = site_url('student/payment_callback/' . $invoice->id . '?gw=' . urlencode($gateway_slug));
        $cancel_url   = site_url('student/pay_invoice/' . $invoice->id . '?status=cancelled');

        $res = $this->Payment_model->initiate_invoice_payment(
            $gateway_slug,
            $active_gateways,
            $invoice,
            $cust_name,
            $cust_email,
            $cust_phone,
            $callback_url,
            $cancel_url,
            array('student_id' => $student->id)
        );

        if (!empty($res['status']) && !empty($res['payment_url'])) {
            redirect($res['payment_url']);
            return;
        }

        $this->session->set_flashdata('error', !empty($res['error']) ? $res['error'] : 'Unsupported payment method.');
        redirect('student/pay_invoice/' . $invoice->id);
    }

    public function payment_callback($invoice_id = 0) {
        $student = $this->_check_auth();
        if (!$student) { redirect('institution/login'); return; }

        $invoice_id = intval($invoice_id);
        $gw = trim((string)($this->input->get('gw') ?: $this->input->post('gw')));

        $invoice = $this->db->where('id', $invoice_id)
                            ->where('student_id', $student->id)
                            ->where('institution_id', $student->institution_id)
                            ->get('fees_invoices')->row();

        if (!$invoice) {
            $this->session->set_flashdata('error', 'Invoice record not found.');
            redirect('student/fees');
            return;
        }

        $institution = $this->Institution_model->get_by_id($student->institution_id);
        $active_gateways = $this->Payment_model->get_active_institution_gateways($institution->id);
        $ver = $this->Payment_model->verify_invoice_callback($gw, $invoice, $active_gateways);

        if (!empty($ver['verified'])) {
            $marked = $this->Payment_model->mark_invoice_as_paid($invoice, $ver['amount'], $ver['method'], $ver['trx_id']);
            if ($marked) {
                $this->session->set_flashdata('success', 'Payment successful via ' . $ver['method'] . '! Fee Invoice #' . $invoice->invoice_no . ' has been marked as PAID.');
            } else {
                $this->session->set_flashdata('success', 'This payment has already been recorded.');
            }
            redirect('student/fees');
            return;
        }

        $this->session->set_flashdata('error', !empty($ver['error']) ? $ver['error'] : 'Payment could not be completed or was cancelled.');
        redirect('student/pay_invoice/' . $invoice->id);
    }

    public function logout() {
        $this->session->unset_userdata(array(
            'student_id',
            'student_admission_no',
            'student_name',
            'student_username',
            'student_photo',
            'student_logged_in',
            'user_portal_type',
            'institution_id',
            'active_institution_id',
            'institution_name',
            'active_institution_name',
            'class_id',
            'section_id',
            'session_id'
        ));
        $this->session->set_flashdata('success', 'Logged out successfully from Student Portal.');
        redirect('institution/login');
    }
}
