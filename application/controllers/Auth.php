<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function register() {
        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('name', 'Name', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            if ($this->form_validation->run() == FALSE) {
                return $this->jsonResponse(false, validation_errors());
            }

            $checkUser = $this->User_model->getUserByEmail($this->input->post('email'));
            if ($checkUser) {
                return $this->jsonResponse(false, 'Email already exists');
            }

            $payload = [
                'name'      => trim($this->input->post('name')),
                'email'     => trim($this->input->post('email')),
                'password'  => password_hash($this->input->post('password'), PASSWORD_BCRYPT)
            ];

            $this->User_model->register($payload);

            return $this->jsonResponse(true, 'Registration successful');
        }
        $this->load->view('auth/register');
    }

    public function login() {
        if ($this->input->method() === 'post') {
            $email      = trim($this->input->post('email'));
            $password   = $this->input->post('password');
            $user       = $this->User_model->getUserByEmail($email);

            if (!$user) {
                return $this->jsonResponse(false, 'User not found');
            }

            if (!password_verify($password, $user->password)) {
                return $this->jsonResponse(false, 'Invalid password');
            }

            $this->session->set_userdata([
                'user_id'   => $user->id,
                'name'      => $user->name,
                'logged_in' => true
            ]);

            return $this->jsonResponse(true, 'Login successful');
        }

        $this->load->view('auth/login');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}