<?php

class Bookings extends Controller
{
    public function index()
    {
        $data = [
            'customer_name' => '',
            'email' => '',
            'phone' => '',
            'device_model' => '',
            'issue_description' => '',
            'service_type' => '',
            'booking_date' => '',
            'customer_name_err' => '',
            'email_err' => '',
            'phone_err' => '',
            'device_model_err' => '',
            'issue_description_err' => '',
            'service_type_err' => '',
            'booking_date_err' => ''
        ];

        $this->view('Booking/form', $data);
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePostWithCsrf();

            $data = [
                'customer_name' => trim($_POST['customer_name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'device_model' => trim($_POST['device_model'] ?? ''),
                'issue_description' => trim($_POST['issue_description'] ?? ''),
                'service_type' => trim($_POST['service_type'] ?? ''),
                'booking_date' => trim($_POST['booking_date'] ?? ''),
                'status' => 'Pending',
                'customer_name_err' => '',
                'email_err' => '',
                'phone_err' => '',
                'device_model_err' => '',
                'issue_description_err' => '',
                'service_type_err' => '',
                'booking_date_err' => ''
            ];

            if (empty($data['customer_name'])) {
                $data['customer_name_err'] = 'Please enter your name';
            }

            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter your email';
            } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $data['email_err'] = 'Please enter a valid email address';
            }

            if (empty($data['phone'])) {
                $data['phone_err'] = 'Please enter your phone number';
            }

            if (empty($data['device_model'])) {
                $data['device_model_err'] = 'Please enter device model';
            }

            if (empty($data['issue_description'])) {
                $data['issue_description_err'] = 'Please describe the issue';
            }

            if (empty($data['service_type'])) {
                $data['service_type_err'] = 'Please select service type';
            }

            if (empty($data['booking_date'])) {
                $data['booking_date_err'] = 'Please select booking date';
            }

            if (
                empty($data['customer_name_err']) &&
                empty($data['email_err']) &&
                empty($data['phone_err']) &&
                empty($data['device_model_err']) &&
                empty($data['issue_description_err']) &&
                empty($data['service_type_err']) &&
                empty($data['booking_date_err'])
            ) {
                $bookingModel = $this->model('Booking');

                if ($bookingModel->createBooking($data)) {
                    header('Location: ' . URLROOT . '/bookings/success');
                    exit;
                } else {
                    http_response_code(500);
                    exit('Something went wrong');
                }
            } else {
                $this->view('Booking/form', $data);
            }
        } else {
            $data = [
                'customer_name' => '',
                'email' => '',
                'phone' => '',
                'device_model' => '',
                'issue_description' => '',
                'service_type' => '',
                'booking_date' => '',
                'customer_name_err' => '',
                'email_err' => '',
                'phone_err' => '',
                'device_model_err' => '',
                'issue_description_err' => '',
                'service_type_err' => '',
                'booking_date_err' => ''
            ];

            $this->view('Booking/form', $data);
        }
    }

    public function success()
    {
        $this->view('Booking/success');
    }

    public function admin()
    {
        $this->requireAdmin();
        header('Location: ' . URLROOT . '/admin/bookings');
        exit;
    }

    public function updateStatus($id)
    {
        $this->requireAdmin();
        $this->requirePostWithCsrf();

        $status = trim($_POST['status'] ?? '');
        $allowedStatuses = ['Pending', 'Confirmed', 'In Progress', 'Completed', 'Cancelled'];
        if (!in_array($status, $allowedStatuses, true)) {
            http_response_code(400);
            exit('Invalid booking status');
        }

        $bookingModel = $this->model('Booking');

        if ($bookingModel->updateStatus($id, $status)) {
            header('Location: ' . URLROOT . '/admin/bookings');
            exit;
        }

        http_response_code(500);
        exit('Failed to update booking status');
    }
}
