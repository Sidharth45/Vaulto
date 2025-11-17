<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $storage_title = trim($_POST['storage_title'] ?? '');
    $content_type = $_POST['content_type'] ?? 'link';
    
    if (empty($storage_title)) {
        echo json_encode(['success' => false, 'message' => 'Title is required']);
        exit();
    }
    
    $file_name = null;
    $file_path = null;
    $file_size = null;
    $file_type = null;
    $link_url = null;
    $text_content = null;
    
    // Handle based on content type
    if ($content_type === 'link') {
        $link_url = trim($_POST['link_url'] ?? '');
        if (empty($link_url)) {
            echo json_encode(['success' => false, 'message' => 'URL is required']);
            exit();
        }
        
    } elseif ($content_type === 'attachment') {
        // Check if files were uploaded
        if (!isset($_FILES['storage_files']) || empty($_FILES['storage_files']['name'][0])) {
            echo json_encode(['success' => false, 'message' => 'At least one file is required']);
            exit();
        }
        
        // Create uploads directory if it doesn't exist
        $upload_dir = '../uploads/' . $_SESSION['user_id'] . '/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $uploaded_files = [];
        $total_size = 0;
        
        // Process multiple files
        $file_count = count($_FILES['storage_files']['name']);
        for ($i = 0; $i < $file_count; $i++) {
            if ($_FILES['storage_files']['error'][$i] === UPLOAD_ERR_OK) {
                $original_name = $_FILES['storage_files']['name'][$i];
                $tmp_name = $_FILES['storage_files']['tmp_name'][$i];
                $size = $_FILES['storage_files']['size'][$i];
                $type = $_FILES['storage_files']['type'][$i];
                
                // Generate unique filename
                $file_extension = pathinfo($original_name, PATHINFO_EXTENSION);
                $unique_filename = uniqid() . '_' . time() . '_' . $i . '.' . $file_extension;
                $destination = $upload_dir . $unique_filename;
                
                // Move uploaded file
                if (move_uploaded_file($tmp_name, $destination)) {
                    $uploaded_files[] = [
                        'original_name' => $original_name,
                        'path' => $destination,
                        'size' => $size,
                        'type' => $type
                    ];
                    $total_size += $size;
                }
            }
        }
        
        if (empty($uploaded_files)) {
            echo json_encode(['success' => false, 'message' => 'Failed to upload files']);
            exit();
        }
        
        // Store file info as JSON for multiple files
        $file_name = json_encode(array_column($uploaded_files, 'original_name'));
        $file_path = json_encode(array_column($uploaded_files, 'path'));
        $file_size = $total_size;
        $file_type = json_encode(array_column($uploaded_files, 'type'));
        
    } elseif ($content_type === 'text') {
        $text_content = trim($_POST['text_content'] ?? '');
        if (empty($text_content)) {
            echo json_encode(['success' => false, 'message' => 'Text content is required']);
            exit();
        }
    }
    
    // Get category ID from form
    $category_id = $_POST['category_id'] ?? null;
    
    if (empty($category_id)) {
        echo json_encode(['success' => false, 'message' => 'Category is required']);
        exit();
    }
    
    try {
        
        // Insert storage item with category
        $stmt = $pdo->prepare('INSERT INTO storage (user_id, category_id, title, content_type, file_name, file_path, file_size, file_type, link_url, text_content) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $_SESSION['user_id'],
            $category_id,
            $storage_title,
            $content_type,
            $file_name, 
            $file_path,
            $file_size,
            $file_type,
            $link_url,
            $text_content
        ]);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Item added successfully',
            'item' => [
                'id' => $pdo->lastInsertId(),
                'title' => $storage_title,
                'type' => $content_type
            ]
        ]);
    } catch (PDOException $e) {
        // Delete uploaded file if database insert fails
        if ($file_path && file_exists($file_path)) {
            unlink($file_path);
        }
        echo json_encode(['success' => false, 'message' => 'Failed to save item: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
