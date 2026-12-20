<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Tenant_model extends CI_Model {

    public function getMenuByTenant($tenant_id) {
        $this->db->where('tenant_id', $tenant_id);
        return $this->db->get('menus');
        
    }

    public function getMenuByTenantName($tenant_id) {
        $this->db->select('menus.*, tenants.name_tenant');
        $this->db->from('menus');
        $this->db->join('tenants', 'menus.tenant_id = tenants.id_tenant', 'left');
        $this->db->where('menus.tenant_id', $tenant_id);
        return $this->db->get();
    }

    public function getMenuById($id_menu, $tenant_id) {
        $this->db->where('id_menu', $id_menu);
        $this->db->where('tenant_id', $tenant_id);
        return $this->db->get('menus');
    }

    public function insertMenu($data) {
        $this->db->insert('menus', $data);
    }

    public function updateMenu($id_menu, $tenant_id, $data) {
        $this->db->where('id_menu', $id_menu);
        $this->db->where('tenant_id', $tenant_id);
        $this->db->update('menus', $data);
    }

    public function deleteMenu($id_menu, $tenant_id) {
        $this->db->where('id_menu', $id_menu);
        $this->db->where('tenant_id', $tenant_id);
        $this->db->delete('menus');
    }

    public function getTenantById($tenant_id) {
        $this->db->where('id_tenant', $tenant_id);
        return $this->db->get('tenants');
    }
}

/* End of file Tenant_model.php */
