<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Media Library') ?></title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/login.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/register.css">
    
    <style>
        :root {
            --retro-bg: #fefdfb;
            --header-bg: #54A498;
            --header-text: #ffffff;
            --text-dark: #2a302f;
            --border-soft: #e2ded8;
            --original-orange: #ffa500;
            --original-green: #008000;
            --original-red: #ff0000;
        }

        body {
            margin: 0;
            font-family: system-ui, sans-serif;
            background: var(--retro-bg);
            color: var(--text-dark);
        }

        /* LAYOUT NAVIGATION BAR */
        .header {
            background: var(--header-bg);
            padding: 1rem 0;
            box-shadow: 0 4px 12px rgba(84,164,152,0.15);
        }

        .header .wrapper {
            max-width: 1100px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 1.5rem;
        }

        /* .logo img {
            height: 36px;
            filter: brightness(0) invert(1);
        } */

        /* NAVIGATION MENU LAYOUT */
        /* NAVIGATION MENU LAYOUT */
.nav {
    list-style: none;
    display: flex;
    gap: 2rem; /* Increased from 1.2rem to widen the space */
    margin: 0;
    padding: 0;
    align-items: center;
}

        /* Restored to your original clean, light prose link text sizing */
        /* Restored to your original clean, light prose link text sizing */
/* Restored to your original clean, light prose link text sizing */
.nav > li > a,
.nav > li .user-label {
    color: rgba(255,255,255,0.85);
    text-decoration: none;
    font-weight: 600;
    font-size: 1.05rem; 
    white-space: nowrap; /* 👈 This forces "My Reservations" to stay on one line */
    transition: color 0.2s ease;
}

        .nav > li .user-label {
            color: #ffffff;
            cursor: default;
        }

        .nav > li > a:hover,
        .nav > li.on > a {
            color: #fff;
            text-decoration: underline;
            text-underline-offset: 4px;
            background: none !important;
        }

        /* Accent coloring for visibility on critical account paths */
        .nav > li.logout-item > a {
            color: #ffcccc;
        }
        .nav > li.logout-item > a:hover {
            color: #ffffff;
        }

        /* SEARCH BLOCK */
        .search {
            background: #fff;
            border-bottom: 1px solid var(--border-soft);
            padding: 1rem 0;
        }

        .search .wrapper {
            max-width: 1100px;
            margin: auto;
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .search form {
            display: flex;
            align-items: center;
            width: 100%;
            gap: 1rem;
        }

        .search label {
            font-weight: 700;
            font-size: 0.85rem;
            color: #5d6664;
        }

        .search input[type="text"] {
            flex: 1;
            max-width: 400px;
            padding: 0.5rem;
            border: 1px solid var(--border-soft);
            border-radius: 4px;
            font-size: 0.95rem;
            background: #ffffff;
            color: var(--text-dark);
        }

        .search input[type="text"]:focus {
            outline: none;
            border-color: var(--header-bg);
        }

        .search input[type="submit"] {
            background: var(--header-bg);
            color: white;
            border: none;
            border-radius: 4px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .search input[type="submit"]:hover {
            opacity: 0.92;
        }
    </style>
</head>
<body>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION['user'] ?? null;
$currentPage = $_GET['page'] ?? 'home';
$currentCat = $_GET['cat'] ?? null;
?>

<div class="page-container">
<div class="content">

<header class="header">
    <div class="wrapper">

        <h1 class="logo" style="margin: 0;">
            <a href="<?= BASE_URL ?>/Public/index.php">
                <img src="<?= BASE_URL ?>/img/Brand-title.png" alt="Media Library">
            </a>
        </h1>

        <ul class="nav">
            <li class="<?= $currentPage === 'catalog' && $currentCat === 'books'
                ? 'on'
                : '' ?>">
                <a href="<?= BASE_URL ?>/Public/index.php?page=catalog&cat=books">Books</a>
            </li>
            <li class="<?= $currentPage === 'catalog' &&
            $currentCat === 'movies'
                ? 'on'
                : '' ?>">
                <a href="<?= BASE_URL ?>/Public/index.php?page=catalog&cat=movies">Movies</a>
            </li>
            <li class="<?= $currentPage === 'catalog' && $currentCat === 'music'
                ? 'on'
                : '' ?>">
                <a href="<?= BASE_URL ?>/Public/index.php?page=catalog&cat=music">Music</a>
            </li>
            <li class="<?= $currentPage === 'suggest' ? 'on' : '' ?>">
                <a href="<?= BASE_URL ?>/Public/index.php?page=suggest">Suggest</a>
            </li>

            <?php if ($user): ?>
                <li class="<?= $currentPage === 'reservation-my'
                    ? 'on'
                    : '' ?>">
                    <a href="<?= BASE_URL ?>/Public/index.php?page=reservation-my">My Reservations</a>
                </li>

                <?php if ($user['role'] === 'admin'): ?>
                    <li class="<?= $currentPage === 'admin-reservations'
                        ? 'on'
                        : '' ?>">
                        <a href="<?= BASE_URL ?>/Public/index.php?page=admin-reservations">Admin Desk</a>
                    </li>
                <?php endif; ?>

                <li>
                    <span class="user-label">👤 <?= htmlspecialchars(
                        $user['username'],
                    ) ?></span>
                </li>

                <li class="logout-item">
                    <a href="<?= BASE_URL ?>/Public/index.php?page=logout">Logout</a>
                </li>
            <?php else: ?>
                <li class="<?= $currentPage === 'login' ? 'on' : '' ?>">
                    <a href="<?= BASE_URL ?>/Public/index.php?page=login">Login</a>
                </li>
                <li class="<?= $currentPage === 'register' ? 'on' : '' ?>">
                    <a href="<?= BASE_URL ?>/Public/index.php?page=register">Register</a>
                </li>
            <?php endif; ?>
        </ul>

    </div>
</header>

<?php if (empty($hideSearch)): ?>
<div class="search">
    <div class="wrapper">
        <form method="get" action="<?= BASE_URL ?>/Public/index.php">
            <input type="hidden" name="page" value="catalog">
            <?php if (!empty($currentCat)): ?>
                <input type="hidden" name="cat" value="<?= htmlspecialchars(
                    $currentCat,
                ) ?>">
            <?php endif; ?>

            <label for="s">Search Collection</label>
            <input type="text" name="s" id="s" placeholder="Search by title, creator, index...">
            <input type="submit" value="Go">
        </form>
    </div>
</div>
<?php endif; ?>

<main id="content" style="padding: 3rem 0;">