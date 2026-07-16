<?php
/** Shared HTML head + top-nav. Requires $page_title. */
if (!isset($page_title)) $page_title = SITE_NAME;
$role = current_role();
$base = '../';
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?> · <?= e(SITE_NAME) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="layout">
<?php include __DIR__ . '/sidebar.php'; ?>
<div class="content-wrap">
  <nav class="topbar">
    <button class="btn btn-icon d-md-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
    <div class="topbar-title"><?= e($page_title) ?></div>
    <div class="topbar-actions">
      <button class="btn btn-icon" id="themeToggle" title="Toggle theme"><i class="bi bi-moon-stars"></i></button>
      <div class="user-chip">
        <div class="avatar"><?= strtoupper(substr($_SESSION['user']['name'] ?? 'U', 0, 1)) ?></div>
        <div class="d-none d-sm-flex flex-column lh-1">
          <span class="fw-semibold"><?= e($_SESSION['user']['name'] ?? '') ?></span>
          <small class="text-muted text-capitalize"><?= e($role) ?></small>
        </div>
      </div>
      <a class="btn btn-icon text-danger" href="<?= $base ?>logout.php" title="Logout"><i class="bi bi-box-arrow-right"></i></a>
    </div>
  </nav>
  <main class="main">
<?php $flash = get_flash(); if ($flash): ?>
  <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show">
    <?= e($flash['msg']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
