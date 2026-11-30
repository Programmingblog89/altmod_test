<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\ContactMessage;

class AdminContactController extends Controller {

    private $contactMessageModel;

    public function __construct() {
        $this->contactMessageModel = new ContactMessage();
    }

    /**
     * Inbox view — tabs for New / In Progress / Resolved
     */
    public function index() {
        $status = $_GET['status'] ?? 'new';

        if (!in_array($status, ['new', 'in_progress', 'resolved'])) {
            $status = 'new';
        }

        $messages = $this->contactMessageModel->getByStatus($status);
        $counts   = $this->contactMessageModel->getCounts();

        $this->view('admin.contact.index', [
            'messages'     => $messages,
            'counts'       => $counts,
            'activeStatus' => $status,
        ]);
    }

    /**
     * Move a message to "In Progress"
     */
    public function markInProgress($id) {
        $this->contactMessageModel->markInProgress($id);
        $_SESSION['success'] = 'Message moved to In Progress.';
        $this->redirect('/admin/contact?status=in_progress');
    }

    /**
     * Resolve a message — choose method (call/whatsapp/email) + notes
     */
    public function resolve($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/contact');
            return;
        }

        $resolvedVia = $_POST['resolved_via'] ?? 'none';
        $adminNotes  = trim($_POST['admin_notes'] ?? '');
        $resolvedBy  = $_SESSION['user_id'] ?? null;

        if (!in_array($resolvedVia, ['call', 'whatsapp', 'email'])) {
            $_SESSION['error'] = 'Please select a valid resolution method.';
            $this->redirect('/admin/contact?status=' . ($_POST['current_status'] ?? 'new'));
            return;
        }

        $message = $this->contactMessageModel->find($id);

        if (!$message) {
            $_SESSION['error'] = 'Message not found.';
            $this->redirect('/admin/contact');
            return;
        }

        $this->contactMessageModel->markResolved($id, $resolvedVia, $adminNotes, $resolvedBy);

        // If resolved via email, send the customer an email notification
        if ($resolvedVia === 'email') {
            $html = renderEmailTemplate('components/emails/contact-resolved', [
                'fullName'     => $message['full_name'],
                'subject'      => $message['subject'],
                'adminNotes'   => $adminNotes,
                'siteName'     => 'ALTmod',
                'supportEmail' => defined('SMTP_FROM') ? SMTP_FROM : 'support@altmod.in',
                'settings'     => (new \Models\Setting())->getAllAsArray(),
            ]);

            sendEmail(
                $message['email'],
                $message['full_name'],
                'Your Query Has Been Resolved — ALTmod',
                $html
            );
        }

        $_SESSION['success'] = 'Message marked as resolved.';
        $this->redirect('/admin/contact?status=resolved');
    }

    /**
     * Reopen a resolved/in-progress message
     */
    public function reopen($id) {
        $this->contactMessageModel->reopen($id);
        $_SESSION['success'] = 'Message reopened.';
        $this->redirect('/admin/contact?status=new');
    }

    /**
     * Delete a message
     */
    public function delete($id) {
        $this->contactMessageModel->deleteMessage($id);
        $_SESSION['success'] = 'Message deleted.';
        $this->redirect('/admin/contact');
    }
}