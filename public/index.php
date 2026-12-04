<?php
/**
 * public/index.php – Front Controller (Entry Point)
 */

date_default_timezone_set('Asia/Jakarta');
session_start();

// ----- Paths & Config -----
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH',  ROOT_PATH . '/app');

require_once ROOT_PATH . '/config/database.php';

// BASE_URL: Otomatis mendeteksi host, pretty URL (surat-app.test), maupun subfolder localhost
$protocol  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host      = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$basePath  = ($scriptDir === '/' || $scriptDir === '.') ? '' : $scriptDir;
define('BASE_URL', $protocol . $host . $basePath);

// ----- Autoload core -----
require_once APP_PATH . '/core/Icon.php';
require_once APP_PATH . '/core/Database.php';
require_once APP_PATH . '/core/Model.php';
require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/core/Router.php';

// ----- Dispatch -----
$router = new Router();
$router->dispatch();
