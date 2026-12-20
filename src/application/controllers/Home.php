<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Load any required models, libraries, or helpers here


    }

    public function index()
    {
        // Ambit semua tenant aktif
        $tenants = $this->db->get_where('tenants', ['status' => 'active'])->result_array();

        $buyer_data = array();
        foreach ($tenants as $tenant) {
            $this->db->where('tenant_id', $tenant['id_tenant']);
            $this->db->where('menu_status', 'Ready');
            $menus = $this->db->get('menus')->result_array();

            $menu_list = array();
            foreach ($menus as $menu) {
                $menu_list[] = array(
                    'id_menu' => $menu['id_menu'],
                    'menu_name' => $menu['menu_name'],
                    'menu_description' => $menu['menu_description'],
                    'menu_options' => $menu['menu_options'],
                    'menu_pict' => $menu['menu_pict'],
                    'price' => (int)$menu['price'],
                    'qty' => $menu['qty'],
                    'menu_status' => $menu['menu_status']
                );
            }

            $buyer_data[] = array(
                'id' => $tenant['id_tenant'],
                'name' => $tenant['name_tenant'],
                'slug' => $tenant['slug_tenant'],
                'menus' => $menu_list
            );
            
        }

        $data['tenants_json'] = json_encode($buyer_data);
        $this->load->view('home_view', $data);
        
    }
}