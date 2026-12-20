<?php
defined('BASEPATH') or exit('No direct script access allowed!');

class Admin_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getSidebarMenu($role_id)
    {
        $this->db->select('sm.*');
        $this->db->from('sidebar_menus sm');
        $this->db->join('role_sidebar_access rsa', 'sm.id_sidebar = rsa.sidebar_id', 'left');
        $this->db->where('rsa.role_id', $role_id);
        $this->db->order_by('sm.order_no', 'ASC');

        $query = $this->db->get();

        $all_menus = $query->result_array();

        return $this->_menu_trees($all_menus);
    }

    private function _menu_trees($menus)
    {
        $menu_tree = array();
        $indexed_menus = array();

        foreach ($menus as $menu) {
            $menu['submenu'] = array();
            $indexed_menus[$menu['id_sidebar']] = $menu;
        }

        foreach ($indexed_menus as $id => &$menu) {
            if ($menu['parent_id'] === NULL) {
                $menu_tree[$id] = &$menu;
            } else {
                if (isset($indexed_menus[$menu['parent_id']])) {
                    $indexed_menus[$menu['parent_id']]['submenu'][] = &$menu;
                }
            }
        }

        return $menu_tree;
    }

    public function get_data_tenants()
    {
        return $this->db->get('tenants');
        
    }

    public function get_data_users()
    {
        $this->db->select('users.*, tenants.name_tenant, roles.role_name');
        $this->db->from('users');
        $this->db->join('tenants', 'users.tenant_id = tenants.id_tenant', 'left');
        $this->db->join('roles', 'users.role_id = roles.id_role', 'left');
        return $this->db->get();
    }

    public function insert_data_tenants($data)
    {
        return $this->db->insert('tenants', $data);
    }

    public function get_data_menus()
    {
        return $this->db->get('sidebar_menus');
    }

    public function get_data_roles()
    {
        return $this->db->get('roles');
    }

    public function get_active_role_by_sidebar($id_sidebar)
    {
        $this->db->select('role_id');
        $this->db->from('role_sidebar_access');
        $this->db->where('sidebar_id', $id_sidebar);
        return $this->db->get();
    }
}
