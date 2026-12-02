<?php
$pageTitle = $pageTitle ?? 'Delta Election Results';
$currentPage = $_GET['page'] ?? 'home';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · Delta Results</title>
    <link rel="stylesheet" href="assets/app.css">
</head>
<body>
<header class="topbar">
    <div class="container nav-wrap">
        <a class="brand" href="?"><span class="brand-mark">DR</span><span>Delta<span class="brand-light">Results</span></span></a>
        <nav>
            <a class="<?= $currentPage === 'home' ? 'active' : '' ?>" href="?">Polling unit</a>
            <a class="<?= $currentPage === 'lga' ? 'active' : '' ?>" href="?page=lga">LGA totals</a>
            <a class="<?= $currentPage === 'create' ? 'active' : '' ?>" href="?page=create">Add results</a>
        </nav>
    </div>
</header>
<main class="container main">
