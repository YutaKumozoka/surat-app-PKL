<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title ?? 'Masuk') ?> – <?= INSTANSI_NAMA ?></title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css?v=<?= file_exists(ROOT_PATH . '/public/css/style.css') ? filemtime(ROOT_PATH . '/public/css/style.css') : time() ?>">

  <style>
    body.auth-page {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #0b1329 0%, #1e293b 100%);
      padding: 24px;
      margin: 0;
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .auth-card {
      width: 100%;
      max-width: 440px;
      background: #ffffff;
      border-radius: var(--radius-lg);
      box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.4);
      padding: 36px 32px;
      position: relative;
      overflow: hidden;
    }

    .auth-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: linear-gradient(90deg, #2563eb, #38bdf8);
    }

    .auth-header {
      text-align: center;
      margin-bottom: 28px;
    }

    .auth-logo {
      width: 68px;
      height: 68px;
      object-fit: contain;
      margin-bottom: 12px;
    }

    .auth-title {
      font-size: 20px;
      font-weight: 800;
      color: #0f172a;
      margin: 0 0 6px 0;
      letter-spacing: -0.3px;
    }

    .auth-subtitle {
      font-size: 13px;
      color: #64748b;
      margin: 0;
    }

    .auth-form .form-group {
      margin-bottom: 18px;
    }

    .auth-form label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: #334155;
      margin-bottom: 6px;
    }

    .auth-input-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }

    .auth-input-icon {
      position: absolute;
      left: 12px;
      color: #94a3b8;
      pointer-events: none;
      display: flex;
      align-items: center;
    }

    .auth-input {
      width: 100%;
      height: 44px;
      padding: 8px 14px 8px 38px;
      font-size: 14px;
      border: 1px solid #cbd5e1;
      border-radius: var(--radius-md);
      color: #0f172a;
      background: #ffffff;
      transition: all 0.15s ease;
      box-sizing: border-box;
    }

    .auth-input:focus {
      outline: none;
      border-color: #2563eb;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .auth-btn-submit {
      width: 100%;
      height: 44px;
      background: #2563eb;
      color: #ffffff;
      border: none;
      border-radius: var(--radius-md);
      font-size: 14.5px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.15s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      margin-top: 24px;
    }

    .auth-btn-submit:hover {
      background: #1d4ed8;
    }

  </style>
</head>
<body class="auth-page">

  <div class="auth-card">
    
    <div class="auth-header">
      <img src="<?= INSTANSI_LOGO_URL ?>" alt="Logo Bapas Cirebon" class="auth-logo">
      <h1 class="auth-title"><?= INSTANSI_NAMA ?></h1>
      <p class="auth-subtitle">Sistem Penomoran & Registrasi Persuratan</p>
    </div>

    <!-- Flash Alert -->
    <?php if (!empty($_SESSION['flash'])): ?>
      <div class="alert alert-<?= htmlspecialchars($_SESSION['flash']['type']) ?>" style="margin-bottom: 20px;">
        <div style="display:flex; align-items:center; gap:8px;">
          <?= Icon::get($_SESSION['flash']['type'] === 'success' ? 'check-circle' : 'alert-triangle', '', 18) ?>
          <div><?= $_SESSION['flash']['msg'] ?></div>
        </div>
      </div>
      <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <!-- Form Login Utama -->
    <form action="<?= BASE_URL ?>/auth/authenticate" method="POST" class="auth-form">
      <div class="form-group">
        <label for="username">Nama Pengguna (Username)</label>
        <div class="auth-input-wrap">
          <span class="auth-input-icon"><?= Icon::get('user', '', 16) ?></span>
          <input type="text" id="username" name="username" class="auth-input" 
                 placeholder="Contoh: usera" required autofocus autocomplete="username">
        </div>
      </div>

      <div class="form-group">
        <label for="password">Kata Sandi (Password)</label>
        <div class="auth-input-wrap">
          <span class="auth-input-icon"><?= Icon::get('lock', '', 16) ?></span>
          <input type="password" id="password" name="password" class="auth-input" 
                 placeholder="Masukkan kata sandi..." required autocomplete="current-password">
        </div>
      </div>

      <button type="submit" class="auth-btn-submit">
        <span>Masuk ke Sistem</span>
        <?= Icon::get('arrow-right', '', 16) ?>
      </button>
    </form>

  </div>

</body>
</html>
