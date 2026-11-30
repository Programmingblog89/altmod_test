<?php

namespace Controllers\Admin;

use Controllers\Controller;
use Models\OurStory;

class OurStoryController extends Controller {
    private $ourStoryModel;

    // Allowed MIME types and max size shared across all image uploads
    private const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    private const MAX_BYTES      = 3 * 1024 * 1024; // 3 MB

    public function __construct() {
        $this->ourStoryModel = new OurStory();
    }

    // ─────────────────────────────────────────────────────────────────
    // Show edit form
    // ─────────────────────────────────────────────────────────────────
    public function edit() {
        $this->checkRole('admin');

        $story = $this->ourStoryModel->getPageData();

        $this->view('admin.our_story.edit', [
            'story'      => $story,
            'csrf_token' => $this->generateCsrf(),
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // Handle form submission
    // ─────────────────────────────────────────────────────────────────
    public function update() {
        $this->checkRole('admin');
        $this->validateCsrf();

        $uploadDir = BASE_PATH . '/public/images/our-story/';

        // ── Process each of the 4 image inputs ────────────────────────
        // Map: $_FILES key  =>  filename prefix
        $imageInputs = [
            'img_hero'      => 'hero',        // 1. Top banner (full-width)
            'img_mv_center' => 'mv_center',   // 2. Square — Mission/Vision section
            'img_inspires'  => 'inspires',    // 3. Rectangle — What Inspires Us
            'img_cta_side'  => 'cta_side',    // 4. Portrait — CTA banner right side
        ];

        $uploaded = []; // will hold only successfully uploaded filenames

        foreach ($imageInputs as $inputName => $prefix) {
            if (isset($_FILES[$inputName]) && $_FILES[$inputName]['error'] === 0) {
                $result = $this->uploadImage($_FILES[$inputName], $uploadDir, $prefix);
                if ($result === null) {
                    $_SESSION['error'] = "Failed to upload image for \"{$inputName}\". Allowed: JPG, PNG, WebP, GIF (max 3MB).";
                    $this->redirect('/admin/our-story/edit');
                }
                $uploaded[$inputName] = $result;
            }
            // If no file chosen for this slot, we simply don't include it —
            // saveAll() will skip it and keep the existing DB value.
        }

        $result = $this->ourStoryModel->saveAll($_POST, $uploaded);

        if ($result) {
            $_SESSION['success'] = 'Our Story page updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update Our Story page';
        }

        $this->redirect('/admin/our-story/edit');
    }

    // ─────────────────────────────────────────────────────────────────
    // Generic image upload helper
    // Returns filename on success, null on failure
    // ─────────────────────────────────────────────────────────────────
    private function uploadImage(array $file, string $uploadDir, string $prefix): ?string {
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (!in_array($file['type'], self::ALLOWED_TYPES)) {
            return null;
        }

        if ($file['size'] > self::MAX_BYTES) {
            return null;
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename  = $prefix . '_' . time() . '_' . uniqid() . '.' . $extension;

        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return $filename;
        }

        return null;
    }
}