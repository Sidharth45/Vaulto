<?php
session_start();
require_once 'config/database.php';

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$current_page = $_GET['page'] ?? 'storage';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <button class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()">
                <span class="toggle-icon">◀</span>
            </button>
            <div class="sidebar-header">
                <h2>Vaulto</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="?page=storage" class="nav-item <?php echo $current_page === 'storage' ? 'active' : ''; ?>">
                    <span class="icon">💾</span>
                    <span>Storage</span>
                </a>
                <a href="?page=categories" class="nav-item <?php echo $current_page === 'categories' ? 'active' : ''; ?>">
                    <span class="icon">📁</span>
                    <span>Categories</span>
                </a>
            </nav>
            <div class="sidebar-footer">
                <a href="logout.php" class="nav-item logout">
                    <span class="icon">🚪</span>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="top-bar">
                <h1><?php 
                    echo match($current_page) {
                        'categories' => 'Categories',
                        default => 'Storage'
                    };
                ?></h1>
                <div class="top-bar-actions">
                    <?php if ($current_page === 'storage'): ?>
                        <button class="btn-primary" onclick="openAddStorageModal()">
                            <span class="btn-icon">➕</span>
                            Add
                        </button>
                    <?php endif; ?>
                    <div class="user-info">
                        <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                    </div>
                </div>
            </header>

            <div class="content">
                <?php
                switch($current_page) {
                    case 'categories':
                        include 'pages/categories.php';
                        break;
                    default:
                        include 'pages/storage.php';
                }
                ?>
            </div>
        </main>
    </div>
    
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.querySelector('.main-content');
            const toggleIcon = document.querySelector('.toggle-icon');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
            
            // Change arrow direction
            if (sidebar.classList.contains('collapsed')) {
                toggleIcon.textContent = '▶';
            } else {
                toggleIcon.textContent = '◀';
            }
            
            // Save state to localStorage
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        }
        
        // Restore sidebar state on page load
        document.addEventListener('DOMContentLoaded', function() {
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (isCollapsed) {
                document.getElementById('sidebar').classList.add('collapsed');
                document.querySelector('.main-content').classList.add('expanded');
                document.querySelector('.toggle-icon').textContent = '▶';
            }
        });
    </script>
</body>
</html>
