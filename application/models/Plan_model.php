<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Plan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get all plans ordered by price
     */
    public function get_all_plans() {
        return $this->db->order_by('price', 'ASC')->get('plans')->result();
    }

    /**
     * Get single plan by ID
     */
    public function get_by_id($id) {
        return $this->db->get_where('plans', array('id' => intval($id)))->row();
    }

    /**
     * Insert plan
     */
    public function insert_plan($data) {
        $this->db->insert('plans', $data);
        return $this->db->insert_id();
    }

    /**
     * Update plan
     */
    public function update_plan($id, $data) {
        $this->db->where('id', intval($id));
        return $this->db->update('plans', $data);
    }

    /**
     * Delete plan
     */
    public function delete_plan($id) {
        $this->db->where('id', intval($id));
        return $this->db->delete('plans');
    }
}
