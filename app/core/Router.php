<?php
/**
 * Core/Router.php – Simple front-controller router
 *
 * URL pattern:  /controller/method/params...
 */
class Router
{
    public function dispatch(): void
    {
        $rawUri  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '';
        $rawBase = parse_url(BASE_URL, PHP_URL_PATH) ?? '';
        $uri     = trim(urldecode($rawUri), '/');
        $base    = trim(urldecode($rawBase), '/');
        $path    = $base !== '' ? preg_replace('#^' . preg_quote($base, '#') . '#', '', $uri) : $uri;
        $parts  = array_filter(explode('/', trim($path, '/')));
        $parts  = array_values($parts);

        // Mapping route eksplisit agar 100% kompatibel di server Linux (case-sensitive file system)
        $controllerMap = [
            'home'         => 'HomeController',
            'auth'         => 'AuthController',
            'suratmasuk'   => 'SuratMasukController',
            'surat-masuk'  => 'SuratMasukController',
            'suratkeluar'  => 'SuratKeluarController',
            'surat-keluar' => 'SuratKeluarController',
            'kategori'     => 'KategoriController',
            'pembukuan'    => 'PembukuanController',
        ];

        $routeKey       = strtolower($parts[0] ?? 'home');
        $controllerName = $controllerMap[$routeKey] ?? (ucfirst($parts[0] ?? 'Home') . 'Controller');
        $method         = $parts[1] ?? 'index';
        $params         = array_slice($parts, 2);

        // Proteksi autentikasi: paksa login jika belum login
        if ($controllerName !== 'AuthController' && empty($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }

        // Default route untuk AuthController
        if ($controllerName === 'AuthController' && ($parts[1] ?? '') === '') {
            $method = 'login';
        }

        $file = APP_PATH . '/controllers/' . $controllerName . '.php';
        if (!file_exists($file)) {
            $this->notFound();
        }
        require_once $file;
        $ctrl = new $controllerName();
        if (!method_exists($ctrl, $method)) {
            $this->notFound();
        }

        try {
            call_user_func_array([$ctrl, $method], $params);
        } catch (ArgumentCountError | TypeError $e) {
            // Mencegah fatal crash jika URL parameter tidak sesuai tipe atau jumlahnya kurang
            $target = !empty($parts[0]) ? strtolower($parts[0]) : '';
            header('Location: ' . BASE_URL . '/' . $target);
            exit;
        }
    }

    private function notFound(): never
    {
        http_response_code(404);
        echo '<h1>404 – Halaman tidak ditemukan</h1>';
        exit;
    }
}
