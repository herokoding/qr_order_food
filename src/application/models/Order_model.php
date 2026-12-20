<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Order_model extends CI_Model
{

    // Ambil pesanan aktif (Pending & On Process) milik tenant tertentu
    public function get_active_orders($tenant_id)
    {
        $this->db->select('ot.*, om.queue_num, om.order_name, om.order_phone, om.order_type, om.order_notes');
        $this->db->from('orders_tenant ot');
        $this->db->join('orders_master om', 'ot.order_master_id = om.id_order_master');
        $this->db->where('ot.tenant_id', $tenant_id);
        $this->db->where_in('ot.order_status', ['pending', 'on process', 'done']);
        $this->db->where('om.pay_status', 'paid'); // Hanya pesanan yang sudah lunas/paid
        $this->db->order_by('ot.created_at', 'ASC'); // FIFO (First In First Out)
        return $this->db->get()->result_array();
    }

    // Ambil item makanan di dalam satu sub order pesanan
    public function get_order_items($id_sub_order)
    {
        $this->db->select('
            oi.id_item, 
            oi.order_tenant_id, 
            oi.menu_id, 
            oi.item_qty AS qty, 
            oi.item_price AS price, 
            oi.order_remark, 
            m.menu_name
        ');
        $this->db->from('order_items oi'); // Sesuaikan nama tabel item pesanan Anda
        $this->db->join('menus m', 'oi.menu_id = m.id_menu');

        $this->db->where('oi.order_tenant_id', $id_sub_order); // FK ke orders_tenant
        return $this->db->get()->result_array();
    }

    // Update status pesanan tenant (pending -> on process -> done)
    public function update_status($id_sub_order, $tenant_id, $status)
    {
        $this->db->where('id_sub_order', $id_sub_order);
        $this->db->where('tenant_id', $tenant_id);
        return $this->db->update('orders_tenant', ['order_status' => $status]);
    }

    public function get_order_history($tenant_id, $start_date = null, $end_date = null)
    {
        $this->db->select('ot.*, om.queue_num, om.order_name, om.order_phone, om.order_type, om.order_notes');
        $this->db->from('orders_tenant ot');
        $this->db->join('orders_master om', 'ot.order_master_id = om.id_order_master');
        $this->db->where('ot.tenant_id', $tenant_id);

        // Hanya menarik data transaksi yang sudah Done (Selesai) atau Canceled (Batal/Diarsipkan)
        $this->db->where_in('ot.order_status', ['done', 'completed', 'canceled']);

        // Filter rentang tanggal pencarian (jika admin memilih tanggal)
        if (!empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(ot.created_at) >=', $start_date);
            $this->db->where('DATE(ot.created_at) <=', $end_date);
        }

        $this->db->order_by('ot.created_at', 'DESC'); // Riwayat terbaru muncul paling atas
        return $this->db->get()->result_array();
    }
}

/* End of file Order_model.php */
