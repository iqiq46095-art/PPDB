<?php
// File untuk clear cache dan session Laravel

// Clear Laravel cache
echo "Clearing Laravel cache...\n";
exec('cd /d c:\xampp\htdocs\spmb && php artisan cache:clear');
exec('cd /d c:\xampp\htdocs\spmb && php artisan config:clear');
exec('cd /d c:\xampp\htdocs\spmb && php artisan route:clear');
exec('cd /d c:\xampp\htdocs\spmb && php artisan view:clear');

// Clear session files
echo "Clearing session files...\n";
$sessionPath = 'c:\xampp\htdocs\spmb\storage\framework\sessions';
if (is_dir($sessionPath)) {
    $files = glob($sessionPath . '/*');
    foreach($files as $file) {
        if(is_file($file)) {
            unlink($file);
        }
    }
}

echo "Cache and sessions cleared successfully!\n";
echo "Please try accessing the dashboard again.\n";
?>