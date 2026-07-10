<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tenant extends CI_Controller
{

    protected $tenant_id, $role_id;
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('username')) {
            redirect('auth', 'refresh');
        }

        $this->tenant_id = $this->session->userdata('tenant_id');
        $this->role_id = $this->session->userdata('role_id');

        $this->load->model('Tenant_model', 'tenant');
        $this->load->model('Admin_model', 'admin');
    }

    public function index()
    {
        $data = array(
            'title' => 'Tenant Dashboard',
            'sidebar_menus' => $this->admin->getSidebarMenu($this->role_id),
        );

        $this->load->view('templates/header-admin', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('tenant/dashboard', $data);
        $this->load->view('templates/footer');
    }

    public function listMenus()
    {
        $data = array(
            'title' => 'Menu List',
            'sidebar_menus' => $this->admin->getSidebarMenu($this->role_id),
            'menus' => $this->tenant->getMenuByTenant($this->tenant_id)->result_array(),
        );

        $this->load->view('templates/header-admin', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('tenant/menu_list', $data);
        $this->load->view('templates/footer');
    }

    public function getMenus()
    {
        $menus = $this->tenant->getMenuByTenantName($this->tenant_id)->result_array();
        echo json_encode([
            'status' => true,
            'data' => $menus
        ]);
    }

    public function getMenusById()
    {
        $id_menu = $this->input->post('id_menu');
        $menu = $this->tenant->getMenuById($id_menu, $this->tenant_id)->row_array();
        echo json_encode([
            'status' => true,
            'data' => $menu
        ]);
    }

    public function insertMenus()
    {
        // 1. Tambahkan form validation untuk Qty (wajib diisi, angka, dan minimal 0)
        $this->form_validation->set_rules('menu_name', 'Menu Name', 'required|trim');
        $this->form_validation->set_rules('menu_price', 'Menu Price', 'required|numeric');
        $this->form_validation->set_rules('qty', 'Quantity', 'required|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            // Jika gagal validasi, kembalikan ke view
            $tenant_id = $this->session->userdata('tenant_id');
            $data = array(
                'title' => 'Menu List',
                'sidebar_menus' => $this->admin->getSidebarMenu($this->role_id),
                'menus' => $this->tenant->getMenuByTenant($this->tenant_id)->result_array(),
                'tenant' => $this->db->get_where('tenants', ['id_tenant' => $tenant_id])->row_array(),
            );

            $this->load->view('templates/header-admin', $data);
            $this->load->view('templates/navbar', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('tenant/insert_menu', $data);
            $this->load->view('templates/footer');
        } else {
            $tenant_id = $this->session->userdata('tenant_id');
            $image_name = NULL;

            // Proses Upload Gambar (Sama seperti sebelumnya)
            if (!empty($_FILES['menu_image']['name'])) {
                $config['upload_path']   = './assets/uploads/menus/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size']      = 2048;
                $config['file_name']     = 'menu_' . time();

                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, TRUE);
                }

                $this->load->library('upload', $config);
                if ($this->upload->do_upload('menu_image')) {
                    $upload_data = $this->upload->data();
                    $image_name = $upload_data['file_name'];
                }
            }

            // 2. Tangkap input qty dari form
            $qty = $this->input->post('qty');

            // 3. LOGIKA OTOMATIS: Jika qty lebih dari 0 maka Ready, jika tidak maka Out of Stock
            $menu_status = ($qty > 0) ? 'Ready' : 'Out of Stock';

            // Siapkan data array untuk disimpan ke tabel 'menus'
            $insert_data = [
                'tenant_id'        => $tenant_id,
                'menu_name'        => $this->input->post('menu_name'),
                'menu_description' => $this->input->post('menu_description'),
                'price'            => $this->input->post('menu_price'),
                'menu_options'     => $this->input->post('menu_options'),
                'menu_pict'        => $image_name,
                'qty'              => $qty,           // Menyimpan jumlah stok dari input user
                'menu_status'      => $menu_status    // Menyimpan status otomatis hasil pengecekan logic di atas
            ];

            $this->db->insert('menus', $insert_data);
            $this->session->set_flashdata('success', 'Menu baru berhasil ditambahkan dengan status: ' . $menu_status);
            redirect('tenant/menus');
        }
    }

    public function editMenus($id_menu)
    {
        $tenant_id = $this->session->userdata('tenant_id');

        // Ambil data menu lama sebagai array
        $data['menus'] = $this->tenant->getMenuById($id_menu, $tenant_id)->row_array();

        if (!$data['menus']) {
            $this->session->set_flashdata('error', 'Data tidak ditemukan atau akses ditolak.');
            redirect('tenant/menus');
        }

        // PENYESUAIAN: Aturan Validasi disamakan dengan name attribute di modal HTML Anda
        $this->form_validation->set_rules('menu_name', 'Nama Menu', 'required|trim');
        $this->form_validation->set_rules('menu_price', 'Harga', 'required|numeric'); // Menggunakan menu_price
        $this->form_validation->set_rules('qty', 'Stok/Qty', 'required|numeric|greater_than_equal_to[0]');
        // Note: menu_status tidak perlu divalidasi karena nilainya otomatis dari qty

        if ($this->form_validation->run() == FALSE) {
            // PENYESUAIAN: Karena menggunakan MODAL di menu list, jika gagal tampilkan alert error dan redirect balik
            $this->session->set_flashdata('error', validation_errors());
            redirect('tenant/menus');
        } else {
            // Ambil nama foto lama dari array data menus
            $image_name = $data['menus']['menu_pict'];

            // PENYESUAIAN: Menggunakan 'menu_image' sesuai name attribute di file modal HTML
            if (!empty($_FILES['menu_image']['name'])) {
                $config['upload_path']   = './assets/uploads/menus/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size']      = 2048; // 2MB
                $config['file_name']     = 'menu_' . time();

                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, TRUE);
                }

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('menu_image')) {
                    // PERBAIKAN BUG: Mengubah format objek ($data['menu']->...) menjadi format array ($data['menus']['...'])
                    if ($data['menus']['menu_pict'] && file_exists($config['upload_path'] . $data['menus']['menu_pict'])) {
                        unlink($config['upload_path'] . $data['menus']['menu_pict']);
                    }
                    $upload_data = $this->upload->data();
                    $image_name = $upload_data['file_name'];
                }
            }

            // LOGIKA OTOMATIS: Ambil nilai Qty dan tentukan status menu secara otomatis
            $qty = $this->input->post('qty');
            $menu_status = ($qty > 0) ? 'Ready' : 'Out of Stock';

            // Susun data untuk diupdate ke database
            $update_data = [
                'menu_name'        => $this->input->post('menu_name'),
                'menu_description' => $this->input->post('menu_description'), // Tambahan Deskripsi Menu
                'price'            => $this->input->post('menu_price'),        // Menggunakan input menu_price
                'menu_options'     => $this->input->post('menu_options'),     // Tambahan Tags Input Varian
                'qty'              => $qty,
                'menu_status'      => $menu_status,                            // Otomatis terisi
                'menu_pict'        => $image_name
            ];

            // Eksekusi update data ke model
            $this->tenant->updateMenu($id_menu, $tenant_id, $update_data);
            $this->session->set_flashdata('success', 'Menu makanan berhasil diperbarui dengan status: ' . $menu_status);
            redirect('tenant/menus');
        }
    }

    public function deleteMenus()
    {
        // 1. Get the ID from the AJAX POST data (Fixes ArgumentCountError)
        $id_menu = $this->input->post('id_menu');
        $tenant_id = $this->session->userdata('tenant_id');

        // 2. Changed row_array() to row() so you can use object syntax ($menu->menu_pict)
        $menu = $this->tenant->getMenuById($id_menu, $tenant_id)->row();

        if ($menu) {
            // Delete image file from server
            if ($menu->menu_pict && file_exists('./assets/uploads/menus/' . $menu->menu_pict)) {
                unlink('./assets/uploads/menus/' . $menu->menu_pict);
            }

            $this->tenant->deleteMenu($id_menu, $tenant_id);

            // 3. Return JSON response for AJAX (Fixes the Redirect issue)
            echo json_encode(['status' => true]);
        } else {
            echo json_encode(['status' => false]);
        }
    }
}

/* End of file Tenant.php */
