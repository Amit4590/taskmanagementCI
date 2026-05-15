<?php

class Task_model extends CI_Model
{
    private $table = 'tasks';

    public function getTasks($userId) {
        return $this->db->where('user_id', $userId)->order_by('id', 'DESC')->get($this->table)->result();
    }

    public function insertTask($data) {
        return $this->db->insert($this->table, $data);
    }

    public function getTask($id, $userId) {
        return $this->db->where(['id' => $id, 'user_id' => $userId])->get($this->table)->row();
    }

    public function updateTask($id, $userId, $data) {
        return $this->db->where(['id' => $id, 'user_id' => $userId])->update($this->table, $data);
    }

    public function deleteTask($id, $userId) {
        return $this->db->where(['id' => $id, 'user_id' => $userId])->delete($this->table);
    }
}