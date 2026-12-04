<?php
/**
 * Controller: AuthController
 * Menangani login dan logout pengguna.
 */
require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/User.php';

class AuthController extends Controller
{
    private User $modelUser;

    public function __construct()
    {
        $this->modelUser = new User();
    }

    public function index(): void
    {
        $this->login();
    }

    public function login(): void
    {
        // Jika sudah login, langsung ke dashboard
        if (!empty($_SESSION['user'])) {
            $this->redirect('');
        }

        $this->viewRaw('auth.login', [
            'title' => 'Masuk ke Sistem Persuratan',
        ]);
    }

    public function authenticate(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('auth/login');
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $this->flash('danger', 'Harap isi username dan password.');
            $this->redirect('auth/login');
        }

        $user = $this->modelUser->getByUsername($username);

        if ($user && $this->modelUser->verifyPassword($password, $user['password'])) {
            // Perlindungan Session Fixation (OWASP)
            session_regenerate_id(true);

            // Berhasil login
            $_SESSION['user'] = [
                'id'           => $user['id'],
                'username'     => $user['username'],
                'nama_lengkap' => $user['nama_lengkap'],
                'role'         => $user['role'],
            ];

            $this->flash('success', "Selamat datang kembali, <strong>{$user['nama_lengkap']}</strong>!");
            $this->redirect('');
        } else {
            $this->flash('danger', 'Username atau password yang Anda masukkan salah.');
            $this->redirect('auth/login');
        }
    }

    public function logout(): void
    {
        $nama = $_SESSION['user']['nama_lengkap'] ?? 'Pengguna';
        unset($_SESSION['user']);
        $this->flash('info', "Anda telah berhasil keluar dari akun <strong>{$nama}</strong>.");
        $this->redirect('auth/login');
    }
}
