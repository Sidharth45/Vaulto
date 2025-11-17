<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    die('Access denied');
}

$file_id = $_GET['id'];

// Fetch file info
$stmt = $pdo->prepare('SELECT * FROM storage WHERE id = ? AND user_id = ?');
$stmt->execute([$file_id, $_SESSION['user_id']]);
$file = $stmt->fetch();

if (!$file) {
    die('File not found');
}

// Handle based on content type
if ($file['content_type'] === 'attachment') {
    $file_paths = json_decode($file['file_path'], true);
    
    if (is_array($file_paths) && !empty($file_paths)) {
        $first_file = $file_paths[0];
        
        if (file_exists($first_file)) {
            $file_names = json_decode($file['file_name'], true);
            $original_name = is_array($file_names) ? $file_names[0] : 'download';
            
            // Get file extension and set appropriate content type
            $extension = strtolower(pathinfo($first_file, PATHINFO_EXTENSION));
            
            $content_types = [
                'pdf' => 'application/pdf',
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'gif' => 'image/gif',
                'webp' => 'image/webp',
                'txt' => 'text/plain',
                'doc' => 'application/msword',
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'xls' => 'application/vnd.ms-excel',
                'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'ppt' => 'application/vnd.ms-powerpoint',
                'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            ];
            
            $content_type = $content_types[$extension] ?? 'application/octet-stream';
            
            // Set headers to display in browser
            header('Content-Type: ' . $content_type);
            header('Content-Disposition: inline; filename="' . basename($original_name) . '"');
            header('Content-Length: ' . filesize($first_file));
            
            // Prevent caching issues
            header('Cache-Control: public, max-age=0');
            header('Pragma: public');
            
            readfile($first_file);
            exit();
        }
    }
    die('File not found');
}

die('Invalid file type');
