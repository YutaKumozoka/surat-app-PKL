<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title ?? 'Sistem Surat') ?> – <?= INSTANSI_NAMA ?></title>
  
  <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css?v=<?= file_exists(ROOT_PATH . '/public/css/style.css') ? filemtime(ROOT_PATH . '/public/css/style.css') : time() ?>">
  <script>
    // Pulihkan status sidebar segera agar tidak berkedip (flicker)
    if (localStorage.getItem('sidebarCollapsed') === 'true' && window.innerWidth > 768) {
      document.documentElement.classList.add('sidebar-collapsed');
    }
  </script>
</head>
<body>

<!-- Backdrop untuk Mobile Drawer -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ===================================================
     SIDEBAR
     =================================================== -->
<aside class="sidebar" id="sidebar">

  <!-- Brand / Header Sidebar -->
  <div class="sidebar-brand">
    <div class="brand-icon-box" title="Balai Pemasyarakatan Cirebon">
      <?= Icon::get('building', '', 22) ?>
    </div>
    <div class="brand-info">
      <span class="brand-title">BAPAS CIREBON</span>
      <span class="brand-sub">Sistem Persuratan</span>
    </div>
  </div>

  <!-- Navigation Menu -->
  <nav class="sidebar-nav">
    <p class="nav-section-label">Navigasi Utama</p>
    <ul>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>/" class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/suratmasuk') === false && strpos($_SERVER['REQUEST_URI'], '/suratkeluar') === false && strpos($_SERVER['REQUEST_URI'], '/pembukuan') === false && strpos($_SERVER['REQUEST_URI'], '/kategori') === false) ? 'active' : '' ?>" title="Dashboard Utama">
          <span class="nav-icon"><?= Icon::get('home') ?></span>
          <span class="nav-text">Dashboard</span>
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>/suratmasuk" class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/suratmasuk') !== false) ? 'active' : '' ?>" title="Buku Surat Masuk">
          <span class="nav-icon"><?= Icon::get('inbox') ?></span>
          <span class="nav-text">Surat Masuk</span>
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>/suratkeluar" class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/suratkeluar') !== false) ? 'active' : '' ?>" title="Buku Surat Keluar">
          <span class="nav-icon"><?= Icon::get('send') ?></span>
          <span class="nav-text">Surat Keluar</span>
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>/pembukuan" class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/pembukuan') !== false) ? 'active' : '' ?>" title="Buku Agenda & Pembukuan Terpadu">
          <span class="nav-icon"><?= Icon::get('book') ?></span>
          <span class="nav-text">Pembukuan</span>
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>/kategori" class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/kategori') !== false) ? 'active' : '' ?>" title="Kelola Kategori Surat">
          <span class="nav-icon"><?= Icon::get('tag') ?></span>
          <span class="nav-text">Kategori Surat</span>
        </a>
      </li>
    </ul>
  </nav>

  <!-- Sidebar Footer Status -->
  <div class="sidebar-footer">
    <div class="system-status">
      <span class="status-dot"></span>
      <span class="status-text">Sistem Online</span>
    </div>
    <span class="status-text font-mono" style="opacity: 0.6; font-size: 11px;">v1.2</span>
  </div>
</aside>

<!-- ===================================================
     MAIN WRAPPER
     =================================================== -->
<div class="main-wrapper">

  <!-- TOP BAR -->
  <header class="topbar">
    <div class="topbar-left">
      <button class="sidebar-toggle-btn" id="btnSidebarToggle" type="button" title="Buka / Tutup Sidebar" aria-label="Toggle Sidebar">
        <?= Icon::get('menu', '', 18) ?>
      </button>

      <!-- Breadcrumbs -->
      <nav class="topbar-breadcrumbs" aria-label="Breadcrumb">
        <a href="<?= BASE_URL ?>/" class="crumb-home" title="Beranda">
          <?= Icon::get('home', '', 15) ?>
        </a>
        <span class="crumb-sep">/</span>
        <?php if (strpos($_SERVER['REQUEST_URI'], '/suratmasuk') !== false): ?>
          <a href="<?= BASE_URL ?>/suratmasuk" class="crumb-home">Surat Masuk</a>
          <?php if (strpos($_SERVER['REQUEST_URI'], '/create') !== false): ?>
            <span class="crumb-sep">/</span>
            <span class="crumb-current">Catat Baru</span>
          <?php elseif (strpos($_SERVER['REQUEST_URI'], '/detail') !== false): ?>
            <span class="crumb-sep">/</span>
            <span class="crumb-current">Detail</span>
          <?php endif; ?>
        <?php elseif (strpos($_SERVER['REQUEST_URI'], '/suratkeluar') !== false): ?>
          <a href="<?= BASE_URL ?>/suratkeluar" class="crumb-home">Surat Keluar</a>
          <?php if (strpos($_SERVER['REQUEST_URI'], '/create') !== false): ?>
            <span class="crumb-sep">/</span>
            <span class="crumb-current">Ambil Nomor</span>
          <?php elseif (strpos($_SERVER['REQUEST_URI'], '/detail') !== false): ?>
            <span class="crumb-sep">/</span>
            <span class="crumb-current">Detail Nomor</span>
          <?php endif; ?>
        <?php elseif (strpos($_SERVER['REQUEST_URI'], '/pembukuan') !== false): ?>
          <a href="<?= BASE_URL ?>/pembukuan" class="crumb-home">Pembukuan</a>
          <span class="crumb-sep">/</span>
          <span class="crumb-current">Buku Agenda Terpadu</span>
        <?php elseif (strpos($_SERVER['REQUEST_URI'], '/kategori') !== false): ?>
          <a href="<?= BASE_URL ?>/kategori" class="crumb-home">Kategori</a>
          <?php if (strpos($_SERVER['REQUEST_URI'], '/create') !== false): ?>
            <span class="crumb-sep">/</span>
            <span class="crumb-current">Tambah</span>
          <?php elseif (strpos($_SERVER['REQUEST_URI'], '/import') !== false): ?>
            <span class="crumb-sep">/</span>
            <span class="crumb-current">Import Massal</span>
          <?php elseif (strpos($_SERVER['REQUEST_URI'], '/edit') !== false): ?>
            <span class="crumb-sep">/</span>
            <span class="crumb-current">Edit</span>
          <?php endif; ?>
        <?php else: ?>
          <span class="crumb-current"><?= htmlspecialchars($title ?? 'Dashboard') ?></span>
        <?php endif; ?>
      </nav>
    </div>

    <!-- Topbar Right -->
    <div class="topbar-right">
      <!-- Live Clock -->
      <div class="topbar-clock" id="topbarClock">
        <?= Icon::get('clock', '', 14) ?>
        <span id="topbarClockTime"><?= date('D, d M H:i') ?> WIB</span>
      </div>

      <!-- User Profile Dropdown -->
      <?php 
        $currentUser = $_SESSION['user'] ?? [
            'username'     => 'usera',
            'nama_lengkap' => 'User A',
            'role'         => 'Operator Bapas'
        ];
        $currentUname = $currentUser['username'] ?? 'usera';
      ?>
      <div class="topbar-user-wrap" id="topbarUserWrap">
        <button type="button" class="topbar-user-btn" id="btnUserMenu" title="Menu Akun & Profil">
          <div class="user-info">
            <span class="user-name"><?= htmlspecialchars($currentUser['nama_lengkap']) ?></span>
            <span class="user-role"><?= htmlspecialchars($currentUser['role']) ?></span>
          </div>
          <div class="user-avatar" title="<?= htmlspecialchars($currentUser['nama_lengkap']) ?>">
            <?= strtoupper(mb_substr(trim($currentUser['nama_lengkap']), 0, 1, 'UTF-8')) ?>
          </div>
          <?= Icon::get('chevron-down', 'text-muted', 14) ?>
        </button>

        <div class="user-dropdown-menu">
          <div class="user-dropdown-header">
            <div class="name"><?= htmlspecialchars($currentUser['nama_lengkap']) ?></div>
            <div class="role"><?= htmlspecialchars($currentUser['role']) ?> (<?= htmlspecialchars($currentUname) ?>)</div>
          </div>

          <div class="user-dropdown-divider"></div>
          <a href="<?= BASE_URL ?>/auth/logout" class="user-dropdown-item text-danger">
            <?= Icon::get('log-out', '', 14) ?>
            <span>Keluar (Logout)</span>
          </a>
        </div>
      </div>
    </div>
  </header>

  <!-- PAGE CONTENT -->
  <main class="page-content">

    <!-- Flash message alert -->
    <?php if (!empty($_SESSION['flash'])): ?>
      <div class="alert alert-<?= htmlspecialchars($_SESSION['flash']['type']) ?>">
        <div style="display:flex; align-items:center; gap:10px;">
          <?= Icon::get($_SESSION['flash']['type'] === 'success' ? 'check-circle' : 'alert-triangle', '', 18) ?>
          <div><?= $_SESSION['flash']['msg'] ?></div>
        </div>
        <button class="alert-close" onclick="this.closest('.alert').remove()" aria-label="Tutup">×</button>
      </div>
      <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
