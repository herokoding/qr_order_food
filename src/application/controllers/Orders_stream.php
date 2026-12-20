<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Orders_stream extends CI_Controller
{

    public function index()
    {
        // 1. Ambil data yang dibutuhkan dari session di AWAL SEBELUM LOCK DIRILIS
        $tenant_id = $this->session->userdata('tenant_id');

        // Proteksi: Jika session kosong (tidak login), langsung hentikan script
        if (!$tenant_id) {
            header('Content-Type: text/event-stream');
            echo "data: " . json_encode(['error' => 'Unauthorized']) . "\n\n";
            exit();
        }

        // 2. RILIS LOCK SESSION SECEPAT MUNGKIN (Kunci utama mengatasi loading lama)
        // Ini akan membuka gembok session sehingga menu lain & tombol logout bisa diakses secara instant
        if (session_id()) {
            session_write_close();
        }

        // 3. Konfigurasi Header Wajib SSE
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');
        header('X-Accel-Buffering: no'); // Mencegah buffering jika Anda menggunakan Nginx nantinya

        // Matikan batas waktu eksekusi PHP agar script tidak mati otomatis setelah 30 detik
        set_time_limit(0);

        $last_id = $this->input->get('last_id') ? (int)$this->input->get('last_id') : 0;

        // 4. Jalankan Loop Pemantauan Database
        while (true) {
            // Cek apakah browser client/user masih terhubung. 
            // Jika user klik menu lain atau logout, loop ini akan langsung berhenti untuk menghemat RAM server
            if (connection_aborted()) {
                break;
            }

            $this->db->select('ot.id_sub_order, om.queue_num');
            $this->db->from('orders_tenant ot');
            $this->db->join('orders_master om', 'ot.order_master_id = om.id_order_master');
            $this->db->where('ot.tenant_id', $tenant_id);
            $this->db->where('ot.id_sub_order >', $last_id);
            $this->db->where('om.pay_status', 'paid');
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                $new_orders = $query->result_array();
                foreach ($new_orders as $order) {
                    echo "data: " . json_encode($order) . "\n\n";
                    $last_id = (int)$order['id_sub_order'];
                }

                // Paksa server PHP mengirimkan data detik ini juga ke browser
                ob_flush();
                flush();
            }

            // Istirahatkan server selama 3 detik sebelum cek database lagi
            sleep(3);
        }
    }
}

/* End of file Orders_stream.php */
