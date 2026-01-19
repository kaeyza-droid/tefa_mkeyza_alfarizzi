<?php
class Home_model extends CI_Model
{
    public function jumlahUser()
    {
        $query = $this->db->get('tbl_user');
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }

    public function jumlahMaster()
    {
        $query = $this->db->get('tbl_master_produk');
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }

    public function jumlahTrans()
    {
        $query = $this->db->get('tbl_transaksi');
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }

}
