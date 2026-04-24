<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Core\Router;
use App\Repositories\UserRepository;
use App\Repositories\PollRepository;
use App\Services\AuthService;
use App\Services\PollService;
use App\Controllers\AuthController;
use App\Controllers\PollController;

$dbPath = __DIR__ . '/../db/database.sqlite';
$db = new Database($dbPath);
$pdo = $db->getConnection();

$userRepository = new UserRepository($pdo);
$pollRepository = new PollRepository($pdo);

$authService = new AuthService($userRepository);
$pollService = new PollService($pollRepository);

$authController = new AuthController($authService);
$pollController = new PollController($pollService, $authService);

$router = new Router();

// --- Маршрути авторизації ---
$router->get('/register', [$authController, 'showRegister']);
$router->post('/register', [$authController, 'register']);
$router->get('/login', [$authController, 'showLogin']);
$router->post('/login', [$authController, 'login']);
$router->get('/logout', [$authController, 'logout']);

// --- Маршрути опитувань ---
$router->get('/', [$pollController, 'index']);

$router->get('/create', [$pollController, 'showCreate']);
$router->post('/create', [$pollController, 'create']);

$router->get('/poll', [$pollController, 'showPoll']);
$router->post('/vote', [$pollController, 'vote']);

$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($uri, $method);