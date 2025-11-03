<?php
// File: src/Views/template.php

// Extract variables passed to the template
extract($data ?? []);

// Default page content if not provided
$content = $content ?? 'pages/home';


include __DIR__ . '/../partials/head.php';
include __DIR__ . '/../partials/header.php'; ?>
    <section class="myp-main"> 
    <?php include __DIR__ . '/../partials/aside.php';  ?>
        <div class="myp-content">
            <div class="myp-content-scroller">
                <?php include __DIR__ . "/../$content.php"; ?>
            </div>
        </div>
    </section>
    <?php include __DIR__ . '/../partials/modals.php';  ?>
    <?php include __DIR__ . '/../partials/footer.php';  ?>
