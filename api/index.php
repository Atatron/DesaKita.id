<?php
/**
 * Pintu masuk serverless untuk Vercel (runtime vercel-php).
 * Disk Vercel hanya bisa ditulis di /tmp, jadi folder yang dibutuhkan Laravel
 * (view terkompilasi, cache) dibuat dulu di sini sebelum Laravel dijalankan.
 */
foreach (['/tmp/views', '/tmp/storage/framework/cache', '/tmp/storage/framework/sessions', '/tmp/storage/logs'] as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

require __DIR__.'/../public/index.php';
