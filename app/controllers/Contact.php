<?php

class Contact extends Controller
{
    public function index()
    {
        $data = [
            'name' => '',
            'email' => '',
            'subject' => '',
            'message' => '',
            'name_err' => '',
            'email_err' => '',
            'subject_err' => '',
            'message_err' => ''
        ];

        $this->view('contact/index', $data);
    }

    public function send()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/contact');
            exit;
        }

        $this->requirePostWithCsrf();

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'subject' => trim($_POST['subject'] ?? ''),
            'message' => trim($_POST['message'] ?? ''),
            'name_err' => '',
            'email_err' => '',
            'subject_err' => '',
            'message_err' => ''
        ];

        if ($data['name'] === '') {
            $data['name_err'] = 'Please enter your name';
        }
        if ($data['email'] === '') {
            $data['email_err'] = 'Please enter your email';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $data['email_err'] = 'Please enter a valid email address';
        }
        if ($data['subject'] === '') {
            $data['subject_err'] = 'Please enter a subject';
        }
        if ($data['message'] === '') {
            $data['message_err'] = 'Please enter your message';
        }

        if (
            $data['name_err'] !== '' ||
            $data['email_err'] !== '' ||
            $data['subject_err'] !== '' ||
            $data['message_err'] !== ''
        ) {
            $this->view('contact/index', $data);
            return;
        }

        $contactModel = $this->model('Contact');
        if ($contactModel->addMessage($data['name'], $data['email'], $data['subject'], $data['message'])) {
            header('Location: ' . URLROOT . '/contact/success');
            exit;
        }

        http_response_code(500);
        exit('Failed to send message');
    }

    public function success()
    {
        $this->view('contact/success');
    }
}
