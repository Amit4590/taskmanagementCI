<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class TaskHook
{
    public function createRandomTask() {
        $CI =& get_instance();
        if ($CI->router->fetch_class() == 'auth' && $CI->router->fetch_method() == 'login') {
            if ($CI->session->userdata('logged_in')) {
                $titles = [
                    'Follow Up Client',
                    'Project Documentation',
                    'Fix Pending Bug',
                    'Database Backup',
                    'Team Meeting'
                ];

                $randomTitle = $titles[array_rand($titles)];

                $task = [
                    'user_id'       => $CI->session->userdata('user_id'),
                    'title'         => $randomTitle,
                    'description'   => 'System generated task using hook',
                    'status'        => 'Pending',
                    'due_date'      => date('Y-m-d', strtotime('+3 days'))
                ];

                $CI->db->insert('tasks', $task);
            }
        }
    }
}