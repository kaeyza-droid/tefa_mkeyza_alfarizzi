<?php
class Transaksi_model extends CI_Model
{
    public function getAllTransaksi() //transaksi jadi transaki
    {
        return $this->db
            ->join('tbl_user', 'tbl_user.id_user    =tbl_transaksi.id_user   ')
            ->join('tbl_master_produk', 'tbl_master_produk.kode_produk=tbl_transaksi.kode_produk')
            ->get('tbl_transaksi')->result_array();
    }

    public function getAllMaster()
    {
        return $this->db->get('tbl_master_produk')->result_array();
    }
    public function getAllUser()
    {
        return $this->db->get('tbl_user')->result_array();
    }

    public function addTransaksi()
    {
        $data = [
            'kode_transaksi' => $this->input->post('kode_transaksi', true),
            'id_user' => $this->input->post('id_user', true),
            'kode_produk' => $this->input->post('kode_produk', true),
            'nama_konsumen' => $this->input->post('nama_konsumen', true),
            'tgl_transaksi' => $this->input->post('tgl_transaksi', true),
            'jumlah_pesan' => $this->input->post('jumlah_pesan', true),
            'harga' => $this->input->post('harga', true),
            'total' => $this->input->post('total', true),
        ];
        $this->db->insert('tbl_transaksi', $data);
    }

    public function getTransaksiByKode($kode)
    {
        return $this->db->get_where('tbl_transaksi', ['kode_transaksi' => $kode])->row_array();
    }

    public function UpdateTransaksi($kode)  
    {
        $data = [
            'kode_transaksi' => $this->input->post('kode_transaksi', true),
            'id_user' => $this->input->post('id_user', true),
            'kode_produk' => $this->input->post('kode_produk', true),
            'nama_konsumen' => $this->input->post('nama_konsumen', true),
            'tgl_transaksi' => $this->input->post('tgl_transaksi', true),
            'jumlah_pesan' => $this->input->post('jumlah_pesan', true),
            'harga' => $this->input->post('harga', true),
            'total' => $this->input->post('total', true),
        ];
        $this->db->where('kode_transaksi', $kode);
        $this->db->update('tbl_transaksi', $data);
    }

    public function DeleteTransaksi($kode)
    {
        $this->db->where('kode_transaksi', $kode);
        $this->db->delete('tbl_transaksi');
    }
}