<?php
require BASE_PATH . '/view/Layout/admin_header.php';

// Get the current page from the URL to handle active states dynamically
$currentPage = $_GET['page'] ?? '';
?>

<style>
    :root {
        --brand-color: #54A498;
        --text-light: #ffffff;
        /* White with 15% opacity for subtle contrast on hover/active */
        --state-overlay: rgba(255, 255, 255, 0.15); 
        --bg-content: #fefdfb;
    }

    .admin-wrapper {
        display: flex; 
        min-height: 100vh;
        font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    /* Sidebar Styling */
    .admin-sidebar {
        width: 260px;
        background-color: var(--brand-color);
        padding: 2rem 1.2rem;
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
    }

    .admin-sidebar a {
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--text-light);
        text-decoration: none;
        padding: 0.8rem 1rem;
        border-radius: 6px;
        font-weight: 500;
        opacity: 0.85;
        transition: all 0.2s ease;
    }

    /* Hover and Active States */
    .admin-sidebar a:hover,
    .admin-sidebar a.active {
        background-color: var(--state-overlay);
        opacity: 1;
    }

    .admin-sidebar hr {
        border: 0;
        border-top: 1px solid rgba(255, 255, 255, 0.25);
        margin: 1rem 0;
    }

    /* Content Area */
    .admin-content {
        flex: 1; 
        padding: 2.5rem; 
        background-color: var(--bg-content);
    }
</style>

<div class="admin-wrapper">

    <div class="admin-sidebar">

        <a href="index.php?page=admin-reservations" class="<?= $currentPage ===
        'admin-reservations'
            ? 'active'
            : '' ?>">
            <span>⏳</span> Pending
        </a>
        
        <a href="index.php?page=admin-reservation-history" class="<?= $currentPage ===
        'admin-reservation-history'
            ? 'active'
            : '' ?>">
            <span>📜</span> History
        </a>

        <hr>

        <a href="index.php?page=logout" class="<?= $currentPage === 'logout'
            ? 'active'
            : '' ?>">
            <span>🚪</span> Logout
        </a>
    </div>

    <div class="admin-content">