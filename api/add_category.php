<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = trim($_POST['category_name'] ?? '');
    
    if (empty($category_name)) {
        echo json_encode(['success' => false, 'message' => 'Category name is required']);
        exit();
    }
    
    try {
        // Check if category already exists
        $stmt = $pdo->prepare('SELECT id FROM categories WHERE name = ?');
        $stmt->execute([$category_name]);
        
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Category already exists']);
            exit();
        }
        
        // Insert new category
        $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (?)');
        $stmt->execute([$category_name]);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Category added successfully',
            'category' => [
                'id' => $pdo->lastInsertId(),
                'name' => $category_name
            ]
        ]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Failed to add category']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
