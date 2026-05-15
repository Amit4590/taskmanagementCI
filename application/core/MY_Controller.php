<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    protected $userId;

    public function __construct() {
        parent::__construct();
        $this->userId = $this->session->userdata('user_id');
    }

    protected function checkAuth() {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    protected function jsonResponse($status, $message, $data = []) {
        return $this->output->set_content_type('application/json')->set_output(json_encode([
            'status'    => $status,
            'message'   => $message,
            'data'      => $data
        ]));
    }
}