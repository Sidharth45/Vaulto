<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$item_id = $_GET['id'];

// Fetch text item
$stmt = $pdo->prepare('SELECT * FROM storage WHERE id = ? AND user_id = ? AND content_type = "text"');
$stmt->execute([$item_id, $_SESSION['user_id']]);
$item = $stmt->fetch();

if (!$item) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($item['title']); ?></title>
    <link rel="stylesheet" href="css/dashboard.css">
    <style>
        body {
            padding: 40px;
            background: #f8f9fa;
        }
        .text-viewer {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .text-viewer h1 {
            color: #1e293b;
            margin-bottom: 24px;
            font-size: 32px;
        }
        .text-content {
            color: #475569;
            line-height: 1.8;
            font-size: 16px;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="text-viewer">
        <a href="index.php?page=storage" class="back-btn">← Back to Storage</a>
        <h1><?php echo htmlspecialchars($item['title']); ?></h1>
        <div class="text-content"><?php echo htmlspecialchars($item['text_content']); ?></div>
    </div>
</body>
</html>
