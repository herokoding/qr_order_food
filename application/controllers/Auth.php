<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Load any required models, libraries, or helpers here


    }

    public function index()
    {
        $this->login();
    }

    public function login()
    {
        $this->form_validation->set_rules('username', 'Username', 'trim|required' , [
            'required' => 'Username is required.',
        ]);
        $this->form_validation->set_rules('password', 'Password', 'trim|required', [
            'required' => 'Password is required.',
        ]);

        if ($this->form_validation->run() == FALSE) {
            $data = array(
                'title' => "Login Page"
            );

            $this->load->view('templates/header', $data);
            $this->load->view('auth/login');
            $this->load->view('templates/footer');
        } else {
            // Process the login logic here
            $this->_authenticate_user();
        }
    }

    private function _authenticate_user()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->db->get_where('users', array('username' => $username))->row();

        if ($user && $user->is_active == 1) {
            $storedHash = $user->password;
            $isValid = false;

            if (password_verify($password, $storedHash)) {
                $isValid = true;
            } elseif (md5($password) === $storedHash) {
                $isValid = true;

                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $this->db->where('id_user', $user->id_user)
                         ->update('users', array('password' => $newHash));
            }

            if ($isValid) {
                $this->session->set_userdata([
                    'email' => $user->email,
                    'username' => $user->username,
                    'role_id' => $user->role_id,
                    'tenant_id' => $user->tenant_id
                ]);

                if ($this->session->userdata('role_id') == 1) {
                    redirect('admin/dashboard', 'refresh');
                } else {
                    redirect('tenant/dashboard', 'refresh');
                }
            } else {
                $this->session->set_flashdata('error', 'Invalid username or password.');
                redirect('auth', 'refresh');
            }
        } else {
            $this->session->set_flashdata('error', 'Username and Password not Found');
            redirect('auth', 'refresh');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth', 'refresh');
    }

    public function blocked()
    {
        echo "<h1>Access Denied</h1>";
        echo "<p>You do not have permission to access this page.</p>";
    }

    public function auth_signup()
    {
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('username', 'Username', 'trim|required|is_unique[users.username]');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[8]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'trim|required|matches[password]');

        if ($this->form_validation->run() == FALSE) {
            $data = [
                'title' => 'Sign Up Page'
            ];

            $this->load->view('templates/header', $data);
            $this->load->view('auth/signup', $data);
            $this->load->view('templates/footer');
        } else {
            // Process the signup logic here
            $this->_create_user();
        }
    }

    private function _create_user()
    {
        $email = $this->input->post('email');
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $userData = [
            'email' => $email,
            'username' => $username,
            'password' => $hashedPassword,
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'role_id' => NULL, // Set the default role_id or adjust as needed
            'tenant_id' => NULL, // Set the default tenant_id or adjust as needed
        ];

        $this->db->insert('users', $userData);
        $this->session->set_flashdata('success', 'Account created successfully.');
        redirect('auth', 'refresh');
    }
}