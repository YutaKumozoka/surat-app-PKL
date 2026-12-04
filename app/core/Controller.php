<?php
/**
 * Core/Controller.php – Base controller
 */
class Controller
{
    protected function model(string $model): object
    {
        require_once APP_PATH . '/models/' . $model . '.php';
        return new $model();
    }

    protected function view(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = APP_PATH . '/views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewFile)) {
            throw new RuntimeException("View not found: {$viewFile}");
        }
        require_once APP_PATH . '/views/layouts/header.php';
        require_once $viewFile;
        require_once APP_PATH . '/views/layouts/footer.php';
    }

    protected function viewRaw(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = APP_PATH . '/views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewFile)) {
            throw new RuntimeException("View not found: {$viewFile}");
        }
        require_once $viewFile;
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . BASE_URL . '/' . ltrim($url, '/'));
        exit;
    }

    protected function flash(string $type, string $msg): void
    {
        $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
    }

    /**
     * Cek apakah user yang login memiliki wewenang Administrator
     */
    protected function isAdmin(): bool
    {
        $role = strtolower($_SESSION['user']['role'] ?? '');
        $username = strtolower($_SESSION['user']['username'] ?? '');
        return ($username === 'usera' || str_contains($role, 'admin'));
    }

    /**
     * Batasi aksi hanya untuk Administrator.
     * Jika bukan admin, beri peringatan flash dan redirect.
     */
    protected function requireAdmin(string $redirectUrl = ''): void
    {
        if (!$this->isAdmin()) {
            $this->flash('danger', 'Akses ditolak: Hanya akun Administrator yang memiliki wewenang untuk menghapus data.');
            $this->redirect($redirectUrl);
        }
    }
}
