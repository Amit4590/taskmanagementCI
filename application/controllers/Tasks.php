<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Tasks extends MY_Controller
{
    public function __construct() {
        parent::__construct();
        $this->checkAuth();
        $this->load->model('Task_model');
    }

    public function index() {
        $data['tasks'] = $this->Task_model->getTasks($this->userId);
        $this->load->view('tasks/index', $data);
    }

    public function store() {
        $this->form_validation->set_rules('title', 'Title', 'required|max_length[255]');
        if ($this->form_validation->run() == FALSE) {
            return $this->jsonResponse(false, validation_errors());
        }

        $payload = [
            'user_id'       => $this->userId,
            'title'         => trim($this->input->post('title')),
            'description'   => trim($this->input->post('description')),
            'status'        => trim($this->input->post('status')),
            'due_date'      => trim($this->input->post('due_date'))
        ];

        $this->Task_model->insertTask($payload);

        return $this->jsonResponse(true, 'Task added successfully');
    }

    public function update($id) {
        $task = $this->Task_model->getTask($id, $this->userId);
        if (!$task) {
            return $this->jsonResponse(false, 'Task not found');
        }

        $payload = [
            'title'         => trim($this->input->post('title')),
            'description'   => trim($this->input->post('description')),
            'status'        => trim($this->input->post('status')),
            'due_date'      => trim($this->input->post('due_date'))
        ];

        $this->Task_model->updateTask($id, $this->userId, $payload);
        return $this->jsonResponse(true, 'Task updated successfully');
    }

    public function delete($id) {
        $task = $this->Task_model->getTask($id, $this->userId);
        if (!$task) {
            return $this->jsonResponse(false, 'Task not found');
        }

        $this->Task_model->deleteTask($id, $this->userId);
        return $this->jsonResponse(true, 'Task deleted successfully');
    }
}