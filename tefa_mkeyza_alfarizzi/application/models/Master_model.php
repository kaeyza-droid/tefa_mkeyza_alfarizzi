<?php 
class Master_model extends CI_Model
{
    public function getAllMaster()
    {
        return $this->db->get('tbl_master_produk')->result_array();
    }

    public function addMaster()
    {
        $data = [
            'kode_produk' => $this->input->post('kode_produk', true),
            'nama_produk' => $this->input->post('nama_produk', true),
        ];
        $this->db->insert('tbl_master_produk', $data);
    }

    public function getMasterByKode($kode)
    {
        return $this->db->get_where('tbl_master_produk', ['kode_produk' => $kode])->row_array();
    }

    public function UpdateMaster($kode)
    {
        $data = [
            'kode_produk' => $this->input->post('kode_produk', true),
            'nama_produk' => $this->input->post('nama_produk', true),
        ]; 
        $this->db->where('kode_produk', $kode);
        $this->db->update('tbl_master_produk', $data);
    }

    public function DeleteMaster($kode)
    {
        $this->db->where('kode_produk', $kode);
        $this->db->delete('tbl_master_produk');
    }
}
?>