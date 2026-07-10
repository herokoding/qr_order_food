<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Order extends CI_Controller
{

    protected $tenant_id;
    protected $role_id;

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('username')) {
            redirect('auth', 'refresh');
        }

        $this->tenant_id = $this->session->userdata('tenant_id');
        $this->role_id = $this->session->userdata('role_id');

        $this->load->model('Order_model', 'order');
        $this->load->model('Tenant_model', 'tenant');
        $this->load->model('Admin_model', 'admin');
    }

    public function ordersIn()
    {
        $data = array(
            'title' => 'Pesanan Masuk',
            'sidebar_menus' => $this->admin->getSidebarMenu($this->role_id),
            'orders' => $this->order->get_active_orders($this->tenant_id),
        );

        $this->load->view('templates/header-admin', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('tenant/orders_view', $data);
        $this->load->view('templates/footer');
    }

    public function get_orders_ajax()
    {
        // Set header JSON sejak awal agar browser tahu ini respon data
        $this->output->set_content_type('application/json');

        try {
            $orders_raw = $this->order->get_active_orders($this->tenant_id);

            // Pengaman tipe data array
            $orders = is_array($orders_raw) ? $orders_raw : [];

            // Tarik detail makanan per nota
            foreach ($orders as $key => $ord) {
                $orders[$key]['items'] = $this->order->get_order_items($ord['id_sub_order']);
            }

            echo json_encode([
                'status' => true,
                'data'   => $orders
            ]);
        } catch (Throwable $e) { // KUNCI UTAMA: Menangkap segala jenis tipe error PHP 7/8 & DB
            echo json_encode([
                'status'        => false,
                'error_pesan'   => $e->getMessage(),
                'lokasi_file'   => $e->getFile(),
                'baris_ke'      => $e->getLine()
            ]);
        }
    }

    public function update_status($id_sub_order, $status_uri)
    {
        // 1. Kamus Mapping: Terjemahkan parameter URL (tanpa spasi) ke nilai Database (dengan spasi)
        $status_map = [
            'on_process' => 'on process',
            'done'       => 'done',
            'canceled'   => 'canceled'
        ];

        // 2. Validasi apakah parameter URL valid (ada di dalam kamus mapping)
        if (!array_key_exists($status_uri, $status_map)) {
            $this->session->set_flashdata('error', 'Status pesanan tidak dikenali oleh sistem.');
            redirect('tenant/orders');
            return; // Hentikan eksekusi
        }

        // 3. Ambil nilai status asli yang mengandung spasi
        $real_status = $status_map[$status_uri];

        // 4. Eksekusi ke database
        $update = $this->order->update_status($id_sub_order, $this->tenant_id, $real_status);

        if ($update) {
            $this->session->set_flashdata('success', 'Status pesanan berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui status ke database.');
        }

        // 5. Kembalikan ke halaman monitor dapur
        redirect('tenant/orders');
    }

    public function orders_store()
    {
        // 1. Tangkap data Raw JSON dari Fetch API frontend
        $raw_input = file_get_contents('php://input');
        $input = json_encode($raw_input) ? json_decode($raw_input, true) : [];

        // Validasi dasar jika data kosong
        if (empty($input) || empty($input['items_ordered'])) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'status'  => 'error',
                'message' => 'Keranjang belanja kosong.'
            ]));
            return;
        }

        // 2. LOGIKA GENERATE NOMOR ANTRIAN HARIAN (Mulai dari 001 tiap hari baru)
        $today = date('Y-m-d');
        // Hitung ada berapa transaksi yang masuk pada hari ini di tabel orders_master
        $this->db->where('DATE(created_at)', $today);
        $total_today = $this->db->count_all_results('orders_master');

        $next_number = $total_today + 1;
        // Format nomor antrian menjadi: A-001, A-002, dst (Sangat cocok untuk model KFC/McD)
        $queue_num = 'A-' . str_pad($next_number, 3, '0', STR_PAD_LEFT);

        $now_timestamp = date('Y-m-d H:i:s');

        // 3. AKTIFKAN DATABASE TRANSACTION (Penting!)
        // Jika salah satu tabel gagal insert, seluruh data otomatis dibatalkan (rollback) agar db tidak korup
        $this->db->trans_start();

        // 4. INSERT TABEL 1: orders_master (Data transaksi utama gabungan)
        $data_master = [
            'queue_num'      => $queue_num,
            'order_name'     => $input['customer_name'],
            'order_phone'    => $input['customer_phone'],
            'order_type'     => $input['order_type'],
            'order_price'    => $input['total_price'],
            'pay_status'     => 'paid', // Catatan: Untuk simulasi langsung diset 'paid' agar lari ke dapur tenant, sesuaikan jika ada kasir/QRIS
            'payment_method' => 'QRIS',
            'order_notes'    => $input['order_notes'],
            'created_at'     => $now_timestamp,
            // 'updated_at'     => $now_timestamp
        ];
        $this->db->insert('orders_master', $data_master);
        $master_id = $this->db->insert_id(); // Ambil ID master yang baru saja terbuat

        // 5. PENGELOMPOKAN ITEM BERDASARKAN TENANT
        // Karena pembeli bisa beli dari banyak tenant dalam 1 transaksi, kita kelompokkan dulu itemnya
        $items_by_tenant = [];
        foreach ($input['items_ordered'] as $item) {
            $items_by_tenant[$item['tenant_id']][] = $item;
        }

        // 6. LOOPING INSERT TABEL 2 (orders_tenant) & TABEL 3 (order_items)
        foreach ($items_by_tenant as $tenant_id => $items) {

            $sub_total_tenant = 0;
            foreach ($items as $it) {
                $sub_total_tenant += ($it['price'] * $it['qty']);
            }

            // Insert ke orders_tenant (Memisahkan nota dapur per warung)
            $data_tenant = [
                'order_master_id' => $master_id,
                'tenant_id'       => $tenant_id,
                'total_price'     => $sub_total_tenant,
                'order_status'    => 'pending', // Status awal masuk ke monitor dapur dapur
                'created_at'      => $now_timestamp,
                // 'updated_at'      => $now_timestamp
            ];
            $this->db->insert('orders_tenant', $data_tenant);
            $sub_order_id = $this->db->insert_id(); // Ambil ID sub-order tenant

            // Looping isi makanan milik tenant ini untuk dimasukkan ke detail item
            foreach ($items as $it) {
                $data_item = [
                    'order_tenant_id' => $sub_order_id, // Hubungkan dengan ID orders_tenant di atas
                    'menu_id'         => $it['menu_id'],
                    'item_qty'        => $it['qty'],
                    'item_price'      => $it['price'],
                    'order_remark'    => $it['remark'], // Pilihan varian rasa (misal: Pedas)
                    // 'created_at'      => $now_timestamp,
                    // 'updated_at'      => $now_timestamp
                ];
                $this->db->insert('order_items', $data_item);

                $this->db->set('qty', 'qty - ' . (int)$it['qty'], FALSE);
                $this->db->where('id_menu', $it['menu_id']);
                $this->db->update('menus');
            }
        }

        // Selesaikan transaksi database
        $this->db->trans_complete();

        // 7. CEK HASIL DAN KIRIM RESPON BALIK KE FRONTEND
        if ($this->db->trans_status() === FALSE) {
            // Jika ada query yang gagal
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'status'  => 'error',
                'message' => 'Gagal memproses pesanan di database.'
            ]));
        } else {
            // Jika sukses, kembalikan nomor antrian agar bisa dicetak/ditampilkan di layar pembeli
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'status'    => 'success',
                'queue_num' => $queue_num
            ]));
        }
    }

    public function ordersHistory()
    {
        $start_date = $this->input->get('start_date') ? $this->input->get('start_date') : date('Y-m-d');
        $end_date   = $this->input->get('end_date') ? $this->input->get('end_date') : date('Y-m-d');

        $history_data = $this->order->get_order_history($this->tenant_id, $start_date, $end_date);

        $total_omset = 0;
        $total_sukses = 0;
        $total_cancel = 0;

        foreach ($history_data as $key => $value) {
            $history_data[$key]['items'] = $this->order->get_order_items($value['id_sub_order']);

            // Hitung total ringkasan untuk widget atas
            if ($value['order_status'] == 'done' || $value['order_status'] == 'completed') {
                $total_omset += $value['total_price']; // Menghitung total pendapatan bersih
                $total_sukses++;
            } else {
                $total_cancel++;
            }
        }

        $data = [
            'title'         => 'Riwayat & Laporan Pesanan',
            'history'       => $history_data,
            'total_omset'   => $total_omset,
            'count_sukses'  => $total_sukses,
            'count_cancel'  => $total_cancel,
            'start_date'    => $start_date,
            'end_date'      => $end_date,
            'sidebar_menus' => $this->admin->getSidebarMenu($this->role_id),
        ];

        $this->load->view('templates/header-admin', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('tenant/history_view', $data); // Berkas View baru
        $this->load->view('templates/footer');
    }

    public function print_receipt($id_sub_order)
    {
        if (!$this->tenant_id) {
            die('Akses ditolak.');
        }

        // Ambil data utama nota pesanan berelasi dengan nama warung/tenant
        $this->db->select('ot.*, om.queue_num, om.order_name, om.order_phone, om.order_type, om.order_notes, t.name_tenant AS tenant_name');
        $this->db->from('orders_tenant ot');
        $this->db->join('orders_master om', 'ot.order_master_id = om.id_order_master');
        $this->db->join('tenants t', 'ot.tenant_id = t.id_tenant');
        $this->db->where('ot.id_sub_order', $id_sub_order);
        $this->db->where('ot.tenant_id', $this->tenant_id);
        $order = $this->db->get()->row_array();

        if (!$order) {
            die('Data struk tidak ditemukan.');
        }

        // Ambil detail list makanan belanjaan
        $order['items'] = $this->order->get_order_items($id_sub_order);

        $data['order'] = $order;
        // Render view struk tanpa template navbar/sidebar admin
        $this->load->view('tenant/receipt_print_view', $data);
    }

    public function update_status_ajax($id_sub_order, $status_uri)
    {
        // Kamus Mapping Status (Sekarang sudah mendukung opsi 'completed')
        $status_map = [
            'on_process' => 'on process',
            'done'       => 'done',
            'completed'  => 'completed', // Status Baru: Sukses Diserahkan
            'canceled'   => 'canceled'
        ];

        if (!array_key_exists($status_uri, $status_map)) {
            $this->session->set_flashdata('error', 'Status tidak dikenali.');
            redirect('tenant/orders');
            return;
        }

        $real_status = $status_map[$status_uri];
        $update = $this->order->update_status($id_sub_order, $this->tenant_id, $real_status);

        // KUNCI PENGAMAN: Jika ditembak via AJAX/Fetch, kembalikan JSON bersih (Bukan Redirect HTML!)
        if ($this->input->is_ajax_request() || $this->input->get('ajax') == 1) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'status' => $update ? true : false,
                'message' => $update ? 'Status berhasil diperbarui' : 'Gagal update ke database'
            ]));
            return;
        }

        // Jika diakses lewat link biasa, jalankan redirect standard bawaan lama
        redirect('tenant/orders');
    }
}

/* End of file Order.php */
