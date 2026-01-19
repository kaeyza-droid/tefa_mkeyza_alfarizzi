<?php
class User_model extends CI_Model
{
    public function getAllUser()
    {
        return $this->db->get('tbl_user')->result_array();
    }

    public function addUser()
    {
        $data = [
            'nama_user' => $this->input->post('nama_user', true),
            'username' => $this->input->post('username', true),
            'password' => md5($this->input->post('password', true)),
            'level' => $this->input->post('level', true),
        ];
        $this->db->insert('tbl_User', $data);
    }

    public function getUserById($id)
    {
        return $this->db->get_where('tbl_user', ['id_user' => $id])->row_array();
    }

    public function UpdateUser($id)
    {
        $data = [
            'nama_user' => $this->input->post('nama_user', true),
            'username' => $this->input->post('username', true),
            'password' => md5($this->input->post('password', true)),
            'level' => $this->input->post('level', true),
        ];
        $this->db->where('id_user', $id);
        $this->db->update('tbl_user', $data);
    }

    public function DeleteUser($id)
    {
        $this->db->where('id_user', $id);
        $this->db->delete('tbl_user');
    }
}
