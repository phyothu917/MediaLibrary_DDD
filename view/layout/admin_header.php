<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION['user'] ?? null;
?>

<style>
    .admin-topbar {
        position: sticky;
        top: 0;
        z-index: 100;
        height: 70px;
        background: rgba(255, 255, 255, 0.85); /* Gorgeous glassmorphism blur effect */
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 2.5rem; /* Matches your layout padding */
        border-bottom: 1px solid rgba(84, 164, 152, 0.12);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02); /* Ultra soft drop shadow */
    }

    /* LEFT TITLE */
    .admin-title {
        font-weight: 700;
        color: #2c3e50;
        font-size: 2rem;
        letter-spacing: -0.3px;
    }

    /* RIGHT USER AREA */
    .admin-user {
        display: flex;
        align-items: center;
        gap: 1.2rem;
    }

    /* USER INFO PILL */
    .admin-user-box {
        font-weight: 600;
        font-size: 1.2rem;
        color: #4a5568;
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        background: #ffffff;
        border: 1px solid rgba(0, 0, 0, 0.05);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
    }

    .admin-user-box .avatar-icon {
        color: var(--brand-color);
    }

    /* LOGOUT BUTTON */
    .logout-btn {
        background: #fff5f5;
        color: #e53e3e;
        text-decoration: none;
        padding: 0.5rem 1.1rem;
        border: 1px solid #fed7d7;
        border-radius: 6px;
        font-weight: 600;
        font-size: 1.2rem;
        transition: all 0.2s ease;
    }

    .logout-btn:hover {
        background: #e53e3e;
        color: #ffffff;
        border-color: #e53e3e;
        box-shadow: 0 4px 12px rgba(229, 62, 62, 0.15);
    }
</style>

<div class="admin-topbar">
    <div class="admin-title">
       Admin Panel
    </div>

    <div class="admin-user">
        <div class="admin-user-box">
            <span class="avatar-icon">👤</span> 
            <?= htmlspecialchars($user['username'] ?? 'Admin') ?>
        </div>
        <a href="index.php?page=logout" class="logout-btn">Logout</a>
    </div>
</div>