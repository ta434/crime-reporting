<?php
declare(strict_types=1);

return [
    'name' => 'Crime Reporting & Management System',
    'base_url' => getenv('APP_URL') ?: 'http://localhost/wt php',
    'timezone' => 'Asia/Kolkata',
    'upload_max_bytes' => 10 * 1024 * 1024,
    'allowed_upload_types' => ['image/jpeg','image/png','image/webp','video/mp4','application/pdf','application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
];
