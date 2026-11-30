<?php
namespace Controllers;

use Models\ContactMessage;
use Models\Setting;

class ContactController extends Controller {

    private $contactMessageModel;
    private $settingModel;

    public function __construct() {
        $this->contactMessageModel = new ContactMessage();
        $this->settingModel        = new Setting();
    }

    public function index() {
        $settings = $this->settingModel->getAllAsArray();
        $this->view('contact', ['settings' => $settings]);
    }

    public function submit() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/contact-us');
        }

        $fullName = trim($_POST['full_name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $phone    = trim($_POST['phone'] ?? '');
        $city     = trim($_POST['city'] ?? '');
        $subject  = trim($_POST['subject'] ?? '');
        $message  = trim($_POST['message'] ?? '');

        // Basic validation
        if (empty($fullName) || empty($email) || empty($phone) || empty($city) || empty($subject) || empty($message)) {
            $_SESSION['error'] = 'Please fill in all fields.';
            $this->redirect('/contact-us');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Please enter a valid email address.';
            $this->redirect('/contact-us');
            return;
        }

        $saved = $this->contactMessageModel->create([
            'full_name' => $fullName,
            'email'     => $email,
            'phone'     => $phone,
            'city'      => $city,
            'subject'   => $subject,
            'message'   => $message,
        ]);

        if ($saved) {
            $_SESSION['success'] = 'Thank you for contacting us. We have received your message and appreciate your interest. Our team will review your inquiry and respond within 24 to 48 hours.';
        } else {
            $_SESSION['error'] = 'Something went wrong. Please try again.';
        }

        $this->redirect('/contact-us');
    }
}