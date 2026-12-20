<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Order extends CI_Controller
{

    protected $tenant_id;
    protected $role_id;

    public function __construct()
    {
        parent::__construct();

        if ($this->router->method !== 'orders_store') {
            if (!$this->session->userdata('username')) {
                redirect('auth', 'refresh');
            }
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
        // Paksa CodeIgniter untuk tidak langsung crash saat ada error SQL
        $this->db->db_debug = FALSE;

        try {
            // 1. Ambil raw input dan decode
            $raw_input = file_get_contents('php://input');
            $input = json_decode($raw_input, true);

            if (empty($input) || !is_array($input) || empty($input['items_ordered'])) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'status'  => 'error',
                    'message' => 'Keranjang belanja kosong atau format tidak valid.'
                ]);
                exit;
            }

            // 2. LOGIKA GENERATE NOMOR ANTRIAN HARIAN
            $today = date('Y-m-d');
            $this->db->where('DATE(created_at)', $today);
            $total_today = $this->db->count_all_results('orders_master');

            $next_number = $total_today + 1;
            $queue_num = 'A-' . str_pad($next_number, 3, '0', STR_PAD_LEFT);
            $now_timestamp = date('Y-m-d H:i:s');

            // 3. AKTIFKAN DATABASE TRANSACTION
            $this->db->trans_start();

            // 4. INSERT TABEL 1: orders_master
            $data_master = [
                'queue_num'      => $queue_num,
                'order_name'     => $input['customer_name'] ?? '',
                'order_phone'    => $input['customer_phone'] ?? '',
                'order_type'     => $input['order_type'] ?? '',
                'order_price'    => $input['total_price'] ?? 0,
                'pay_status'     => 'paid',
                'payment_method' => 'QRIS',
                'order_notes'    => $input['order_notes'] ?? '',
                'created_at'     => $now_timestamp
            ];

            if (!$this->db->insert('orders_master', $data_master)) {
                $err = $this->db->error();
                throw new Exception("Gagal di orders_master: " . $err['message']);
            }
            $master_id = $this->db->insert_id();

            // 5. PENGELOMPOKAN ITEM BERDASARKAN TENANT
            $items_by_tenant = [];
            foreach ($input['items_ordered'] as $item) {
                if (isset($item['tenant_id'])) {
                    $items_by_tenant[$item['tenant_id']][] = $item;
                }
            }

            // 6. LOOPING INSERT TABEL 2 & TABEL 3
            foreach ($items_by_tenant as $tenant_id => $items) {

                $sub_total_tenant = 0;
                foreach ($items as $it) {
                    $sub_total_tenant += (($it['price'] ?? 0) * ($it['qty'] ?? 0));
                }

                $data_tenant = [
                    'order_master_id' => $master_id,
                    'tenant_id'       => $tenant_id,
                    'total_price'     => $sub_total_tenant,
                    'order_status'    => 'pending',
                    'created_at'      => $now_timestamp
                ];

                if (!$this->db->insert('orders_tenant', $data_tenant)) {
                    $err = $this->db->error();
                    throw new Exception("Gagal di orders_tenant (Tenant ID " . $tenant_id . "): " . $err['message']);
                }
                $sub_order_id = $this->db->insert_id();

                foreach ($items as $it) {
                    $data_item = [
                        'order_tenant_id' => $sub_order_id,
                        'menu_id'         => $it['menu_id'] ?? null,
                        'item_qty'        => $it['qty'] ?? 0,
                        'item_price'      => $it['price'] ?? 0,
                        'order_remark'    => $it['remark'] ?? ''
                    ];

                    if (!$this->db->insert('order_items', $data_item)) {
                        $err = $this->db->error();
                        throw new Exception("Gagal di order_items (Menu ID " . ($it['menu_id'] ?? 'NULL') . "): " . $err['message']);
                    }

                    // Potong stok menu
                    if (!empty($it['menu_id'])) {
                        $this->db->set('qty', 'qty - ' . (int)($it['qty'] ?? 0), FALSE);
                        $this->db->where('id_menu', $it['menu_id']);
                        if (!$this->db->update('menus')) {
                            $err = $this->db->error();
                            throw new Exception("Gagal update stok tabel 'menus': " . $err['message']);
                        }
                    }
                }
            }

            // Selesaikan transaksi database
            $this->db->trans_complete();

            // KUNCI NGINX: Set header JSON dan kirim output langsung
            header('Content-Type: application/json; charset=utf-8');

            if ($this->db->trans_status() === FALSE) {
                echo json_encode([
                    'status'  => 'error',
                    'message' => 'Gagal memproses transaksi di database.'
                ]);
            } else {
                echo json_encode([
                    'status'    => 'success',
                    'queue_num' => $queue_num
                ]);
            }

            // Paksa Nginx mencurahkan seluruh isi buffer saat ini ke FastCGI stream
            if (ob_get_level() > 0) {
                ob_end_flush();
            }
            flush();
            exit;
        } catch (Exception $e) {
            // Antisipasi jika ada error PHP tak terduga
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'status'  => 'error',
                'message' => 'Sistem Error: ' . $e->getMessage()
            ]);

            if (ob_get_level() > 0) {
                ob_end_flush();
            }
            flush();
            exit;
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

    public function export_excel()
    {
        $start_date = $this->input->get('start_date') ? $this->input->get('start_date') : date('Y-m-d');
        $end_date   = $this->input->get('end_date') ? $this->input->get('end_date') : date('Y-m-d');

        $history_data = $this->order->get_order_history($this->tenant_id, $start_date, $end_date);

        $filename = "Laporan_Pesanan_" . $start_date . "_sd_" . $end_date . ".csv";

        // Set Header HTTP
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Content-Type: application/csv; charset=utf-8");

        $output = fopen('php://output', 'w');

        // Tambahkan UTF-8 BOM agar simbol/karakter dibaca dengan benar oleh Excel
        fputs($output, "\xEF\xBB\xBF");

        // Header Baris Pertama (Nama Kolom)
        fputcsv($output, ['Tanggal', 'Jam', 'No Antrean', 'Pelanggan', 'Tipe Order', 'Detail Belanja', 'Total Harga (Rp)', 'Status']);

        foreach ($history_data as $row) {
            $items = $this->order->get_order_items($row['id_sub_order']);
            $item_list = [];

            foreach ($items as $item) {
                $remark = $item['order_remark'] ? " ({$item['order_remark']})" : '';
                $item_list[] = $item['qty'] . 'x ' . $item['menu_name'] . $remark;
            }

            $status = ($row['order_status'] == 'done' || $row['order_status'] == 'completed') ? 'Sukses' : 'Batal';

            fputcsv($output, [
                date('d-m-Y', strtotime($row['created_at'])),
                date('H:i', strtotime($row['created_at'])),
                $row['queue_num'],
                $row['order_name'],
                strtoupper($row['order_type']),
                implode(' | ', $item_list),
                $row['total_price'],
                $status
            ]);
        }

        fclose($output);
        exit;
    }

    public function export_pdf()
    {
        $start_date = $this->input->get('start_date') ? $this->input->get('start_date') : date('Y-m-d');
        $end_date   = $this->input->get('end_date') ? $this->input->get('end_date') : date('Y-m-d');

        $history_data = $this->order->get_order_history($this->tenant_id, $start_date, $end_date);

        foreach ($history_data as $key => $value) {
            $history_data[$key]['items'] = $this->order->get_order_items($value['id_sub_order']);
        }

        $data = [
            'title'      => 'Laporan Transaksi Pesanan',
            'history'    => $history_data,
            'start_date' => $start_date,
            'end_date'   => $end_date,
        ];

        // Menggunakan view cetak ringkas
        $this->load->view('tenant/history_pdf_view', $data);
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
