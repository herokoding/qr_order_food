<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{

    protected $role_id;

    public function __construct()
    {

        parent::__construct();
        // Load any required models, libraries, or helpers here
        if (!$this->session->userdata('username')) {
            redirect('auth', 'refresh');
        }

        $this->role_id = $this->session->userdata('role_id');

        $this->load->model('Admin_model', 'admin');
    }

    public function dashboard()
    {
        $data = array(
            'title' => 'Admin Dashboard',
            'sidebar_menus' => $this->admin->getSidebarMenu($this->role_id),
        );

        $this->load->view('templates/header-admin', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates/footer');
    }

    public function tenants()
    {
        $data = array(
            'title' => 'Tenant List',
            'sidebar_menus' => $this->admin->getSidebarMenu($this->role_id),
        );

        $this->load->view('templates/header-admin', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/tenant_list', $data);
        $this->load->view('templates/footer');
    }

    public function getTenants()
    {
        $tenants = $this->admin->get_data_tenants()->result_array();

        echo json_encode([
            'status' => true,
            'data' => $tenants
        ]);
    }

    public function getTenantsById()
    {
        $id_tenant = $this->input->post('id_tenant');
        $tenant = $this->db->get_where('tenants', array('id_tenant' => $id_tenant))->row_array();

        if ($tenant) {
            echo json_encode([
                'status' => true,
                'data' => $tenant
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Tenant not found.'
            ]);
        }
    }

    public function storeTenants()
    {
        $name_tenant = $this->input->post('name_tenant');
        $status = $this->input->post('status');
        $slug_tenant = url_title($name_tenant, 'dash', true); // Generate slug from name_tenant

        $data = array(
            'name_tenant' => $name_tenant,
            'status' => $status,
            'slug_tenant' => $slug_tenant,
            'created_at' => date('Y-m-d H:i:s'),
        );

        $inserted = $this->admin->insert_data_tenants($data);

        if ($inserted) {
            echo json_encode([
                'status' => true,
                'message' => 'Tenant data has been saved successfully.'
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Failed to save tenant data.'
            ]);
        }

        redirect('admin/tenant', 'refresh');
    }

    public function updateTenants()
    {
        $id_tenant = $this->input->post('id_tenant');
        $name_tenant = $this->input->post('name_tenant');
        $status = $this->input->post('status');
        $slug_tenant = url_title($name_tenant, 'dash', true); // Generate slug from name_tenant

        $data = array(
            'name_tenant' => $name_tenant,
            'status' => $status,
            'slug_tenant' => $slug_tenant,
        );

        $this->db->where('id_tenant', $id_tenant);
        $updated = $this->db->update('tenants', $data);

        if ($updated) {
            echo json_encode([
                'status' => true,
                'message' => 'Tenant data has been updated successfully.'
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Failed to update tenant data.'
            ]);
        }

        redirect('admin/tenant', 'refresh');
    }

    public function deleteTenants()
    {
        $id_tenant = $this->input->post('id_tenant');

        $this->db->where('id_tenant', $id_tenant);
        $deleted = $this->db->delete('tenants');

        if ($deleted) {
            echo json_encode([
                'status' => true,
                'message' => 'Tenant data has been deleted successfully.'
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Failed to delete tenant data.'
            ]);
        }

        redirect('admin/tenant', 'refresh');
    }

    public function users()
    {
        $data = array(
            'title' => 'User List',
            'sidebar_menus' => $this->admin->getSidebarMenu($this->role_id),
            'tenants' => $this->db->get('tenants')->result_array(),
            'roles' => $this->db->get('roles')->result_array(),
        );

        $this->load->view('templates/header-admin', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/user_list', $data);
        $this->load->view('templates/footer');
    }

    public function getUsers()
    {
        $users = $this->admin->get_data_users()->result_array();

        echo json_encode([
            'status' => true,
            'data' => $users
        ]);
    }

    public function getUsersById()
    {
        $id_user = $this->input->post('id_user');
        $this->db->select('users.*, tenants.name_tenant, roles.role_name');
        $this->db->from('users');
        $this->db->join('tenants', 'tenants.id_tenant = users.tenant_id');
        $this->db->join('roles', 'roles.id_role = users.role_id');
        $this->db->where('users.id_user', $id_user);

        $user = $this->db->get()->row_array();

        if ($user) {
            echo json_encode([
                'status' => true,
                'data' => $user
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'User not found.'
            ]);
        }
    }

    public function storeUsers()
    {
        $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[5]', [
            'min_length' => 'Password must be at least 8 characters long.',
            'required' => 'Password is required.'
        ]);
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'trim|required|matches[password]', [
            'matches' => 'Password and Confirm Password do not match.',
            'required' => 'Confirm Password is required.'
        ]);

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => false,
                'message' => validation_errors()
            ]);
        } else {
            $data = array(
                'tenant_id' => $this->input->post('tenant_id'),
                'email' => $this->input->post('email'),
                'username' => $this->input->post('username'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role_id' => $this->input->post('role_id'),
                'created_at' => date('Y-m-d H:i:s'),
            );

            $inserted = $this->db->insert('users', $data);

            if ($inserted) {
                echo json_encode([
                    'status' => true,
                    'message' => 'User data has been inserted successfully.'
                ]);
            } else {
                echo json_encode([
                    'status' => false,
                    'message' => 'Failed to insert user data.'
                ]);
            }

            redirect('admin/users', 'refresh');
        }
    }

    public function updateUsers()
    {
        $id_user = $this->input->post('id_user');
        $data = array(
            'tenant_id' => $this->input->post('tenant_id'),
            'email' => $this->input->post('email'),
            'username' => $this->input->post('username'),
            'role_id' => $this->input->post('role_id'),
            'updated_at' => date('Y-m-d H:i:s'),
        );

        $this->db->where('id_user', $id_user);
        $updated = $this->db->update('users', $data);

        if ($updated) {
            echo json_encode([
                'status' => true,
                'message' => 'User data has been updated successfully.'
            ]);
            $this->session->set_flashdata('success', 'User data has been updated successfully.');
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Failed to update user data.'
            ]);
        }

        redirect('admin/users', 'refresh');
    }

    public function deleteUsers()
    {
        $id_user = $this->input->post('id_user');
        $this->db->where('id_user', $id_user);
        $deleted = $this->db->delete('users');

        if ($deleted) {
            echo json_encode([
                'status' => true,
                'message' => 'User data has been deleted successfully.'
            ]);
            $this->session->set_flashdata('success', 'User data has been deleted successfully.');
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Failed to delete user data.'
            ]);
        }

        redirect('admin/users', 'refresh');
    }

    public function menus()
    {
        $data = array(
            'title' => 'Menu List',
            'sidebar_menus' => $this->admin->getSidebarMenu($this->role_id),
            'menus' => $this->db->get('sidebar_menus')->result_array(),
        );

        $this->load->view('templates/header-admin', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/menu_list', $data);
        $this->load->view('templates/footer');
    }

    public function getMenus()
    {
        $menus = $this->admin->get_data_menus()->result_array();

        echo json_encode([
            'status' => true,
            'data' => $menus
        ]);
    }

    public function storeMenus()
    {
        $data = array(
            'title' => $this->input->post('title'),
            'icon' => $this->input->post('icon'),
            'url' => $this->input->post('url'),
            'parent_id' => $this->input->post('parent_id'),
            'order_no' => $this->input->post('order_no'),
            'is_heading' => $this->input->post('is_heading'),
        );

        $inserted = $this->db->insert('sidebar_menus', $data);

        if ($inserted) {
            echo json_encode([
                'status' => true,
                'message' => 'Menu data has been inserted successfully.'
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Failed to insert menu data.'
            ]);
        }

        redirect('admin/menus', 'refresh');
    }
}
