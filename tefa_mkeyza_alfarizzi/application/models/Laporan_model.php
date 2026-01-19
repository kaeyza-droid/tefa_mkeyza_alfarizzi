<?php
class Laporan_model extends CI_Model
{
    public function getAllLaporan()
    {
        return $this->db
            ->join('tbl_user', 'tbl_user.id_user=tbl_transaksi.id_user')
            ->join('tbl_master_produk', 'tbl_master_produk.kode_produk=tbl_transaksi.kode_produk')
            ->get('tbl_transaksi')->result_array();
    }

    public function getAllTransaksi()
    {
        return $this->db->get('tbl_transaksi')->result_array();
    }
}
