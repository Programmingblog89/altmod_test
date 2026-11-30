<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - Altmod</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cabin:ital,wght@0,400..700;1,400..700&family=Sarala:wght@400;700&display=swap">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/404.css?v=1.1">
</head>
<body>

    <div class="nf-wrap">

        <div class="nf-illustration">
            <div class="nf-404-text">
                4<span class="zero-icon">
                    <svg viewBox="0 0 125 125" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="62.5" cy="62.5" r="58" fill="none" stroke="#2c2c2c" stroke-width="7"/>
                        <path d="M40 45 Q62.5 20 85 45 Q62.5 65 40 85 Q62.5 105 85 85"
                              fill="none" stroke="#eb2627" stroke-width="5" stroke-linecap="round" opacity="0.85"/>
                        <circle cx="62.5" cy="62.5" r="5" fill="#eb2627"/>
                    </svg>
                </span>4
            </div>
        </div>

        <div class="nf-badge">
            <i class="bi bi-scissors"></i> Lost in the Seams
        </div>

        <h2 class="nf-title">This page seems to have gone out of stock</h2>
        <p class="nf-text">
            The page you're looking for may have been moved, renamed, or doesn't exist.
            Let's get you back to browsing our latest designer collections.
        </p>

        <div class="nf-actions">
            <button onclick="history.length > 1 ? history.back() : window.location.href='/'" class="nf-btn nf-btn-outline">
                <i class="bi bi-arrow-left"></i> Go Back
            </button>
            <a href="/" class="nf-btn nf-btn-primary">
                <i class="bi bi-house-door"></i> Back to Home
            </a>
        </div>

        <div class="nf-divider"><span>Or explore</span></div>

        <div class="nf-links">
            <a href="/product"><i class="bi bi-bag"></i> Shop Collection</a>
            <a href="/label"><i class="bi bi-award"></i> Designer Labels</a>
            <a href="/contact-us"><i class="bi bi-headset"></i> Contact Support</a>
        </div>

    </div>

</body>
</html>