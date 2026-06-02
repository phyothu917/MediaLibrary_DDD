<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle ?? 'Media Library') ?></title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/login.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/register.css">
    

</head>
<body>

<div class="page-container">
<div class="content">

<header class="header">
    <div class="wrapper">

        <!-- LOGO -->
        <h1 class="logo">
            <a href="<?= BASE_URL ?>/Public/index.php">
                <img src="<?= BASE_URL ?>/img/Brand-title.png" alt="Media Library">
            </a>
        </h1>

        <?php
        $currentPage = $_GET['page'] ?? 'home';
        $currentCat = $_GET['cat'] ?? null;
        ?>
        <!-- NAVIGATION -->
        <ul class="nav">
<li class="<?= $currentPage === 'catalog' && $currentCat === 'books'
    ? 'on'
    : '' ?>">
    <a href="<?= BASE_URL ?>/Public/index.php?page=catalog&cat=books">Books</a>
</li>

<li class="<?= $currentPage === 'catalog' && $currentCat === 'movies'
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

    <?php if (!empty($_SESSION['user']['username'])): ?>

    <li>
        👤 <?= htmlspecialchars($_SESSION['user']['username']) ?>
    </li>

    <li>
        <a href="<?= BASE_URL ?>/Public/index.php?page=logout">Logout</a>
    </li>

<?php else: ?>

    <li class="<?= $currentPage === 'login' ? 'on' : '' ?>">
    <a href="<?= BASE_URL ?>/Public/index.php?page=login' ? 'on' : '' ?>">
    <a href="<?= BASE_URL ?>/Public/index.php?page=login">Login</a>
</li>

<li class="<?= $currentPage === 'register' ? 'on' : '' ?>">
    <a href="<?= BASE_URL ?>/Public/index.php?page=register">Register</a>
</li>

<?php endif; ?>

        </ul>

    </div>
</header>

<!-- SEARCH BAR -->
 <?php if (empty($hideSearch)): ?>
<div class="search">
    <div class="wrapper">
        <form method="get" action="<?= BASE_URL ?>/Public/index.php">
            <input type="hidden" name="page" value="catalog">

            <?php if (!empty($section)): ?>
                <input type="hidden" name="cat" value="<?= htmlspecialchars(
                    $section,
                ) ?>">
            <?php endif; ?>

            <label for="s">Search:</label>
            <input type="text" name="s" id="s">
            <input type="submit" value="Go">
        </form>
    </div>
</div>
<?php endif; ?>

<main id="content">