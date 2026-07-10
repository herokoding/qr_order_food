<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Orders_polling extends CI_Controller
{

    public function index()
    {
        // Ambil tenant_id dari session di awal
        $tenant_id = $this->session->userdata('tenant_id');

        if (!$tenant_id) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => false, 'message' => 'Unauthorized']));
            return;
        }

        // Langsung tutup session lock agar menu lain bisa diakses secara instant
        session_write_close();

        $last_id = $this->input->get('last_id') ? (int)$this->input->get('last_id') : 0;

        $max_seconds = 8; // Batasi durasi loop maksimal 8 detik per request
        $start_time = time();
        $new_order_found = false;
        $response_data = [];

        while ((time() - $start_time) < $max_seconds) {
            // Cek apakah ada pesanan baru di database
            $this->db->select('ot.id_sub_order, om.queue_num');
            $this->db->from('orders_tenant ot');
            $this->db->join('orders_master om', 'ot.order_master_id = om.id_order_master');
            $this->db->where('ot.tenant_id', $tenant_id);
            $this->db->where('ot.id_sub_order >', $last_id);
            $this->db->where('om.pay_status', 'paid');
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                $response_data = $query->result_array();
                $new_order_found = true;
                break; // Keluar dari loop jika pesanan ditemukan
            }

            sleep(2); // Istirahat 2 detik sebelum cek database lagi
        }

        // Kembalikan jawaban dalam bentuk JSON standar (bukan stream lagi)
        $this->output->set_content_type('application/json');
        if ($new_order_found) {
            echo json_encode(['status' => true, 'new_data' => true, 'orders' => $response_data]);
        } else {
            echo json_encode(['status' => true, 'new_data' => false]);
        }
    }
}
