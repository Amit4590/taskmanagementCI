<?php

class User_model extends CI_Model
{
    private $table = 'users';

    public function register($data) {
        return $this->db->insert($this->table, $data);
    }

    public function getUserByEmail($email) {
        return $this->db->where('email', $email)->get($this->table)->row();
    }
}