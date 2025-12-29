<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Credentials: true");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

session_start();
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/middleware/AuthMiddleware.php');

$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Define protected routes that require authentication
$protectedRoutes = [
    '/api/cart' => true,
    '/api/orders' => true,
    '/api/profile' => true
];

// Check if the current route needs authentication
if (isset($protectedRoutes[$request]) && $protectedRoutes[$request]) {
    AuthMiddleware::authenticate();
}

switch ($request) {
    case '/api/profile':
        require_once 'controllers/UserController.php';
        $controller = new UserController();
        if ($method == 'GET') $controller->getProfile();
        elseif ($method == 'PUT') $controller->updateProfile();
        break;
    case '/api/users':
        require_once 'controllers/UserController.php';
        $controller = new UserController();
        if ($method == 'POST') $controller->store();
        break;
    case '/api/login':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        if ($method == 'POST') $controller->login();
        break;
    case '/api/logout':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        if ($method == 'POST') $controller->logout();
        break;
    case '/api/check-auth':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        if ($method == 'GET') $controller->check();
        break;
    case '/api/products':
        require_once 'controllers/ProductController.php';
        $controller = new ProductController();
        if ($method == 'GET') $controller->index();
        break;
    case preg_match('/\/api\/products\/(\d+)/', $request, $matches) ? true : false:
        require_once 'controllers/ProductController.php';
        $controller = new ProductController();
        $id = $matches[1];
        if ($method == 'GET') $controller->show($id);
        break;
    case '/api/cart':
        require_once 'controllers/CartController.php';
        $controller = new CartController();
        if ($method == 'GET') $controller->index();
        elseif ($method == 'POST') $controller->add();
        elseif ($method == 'PUT') $controller->update();
        elseif ($method == 'DELETE') $controller->remove();
        break;
    case preg_match('/\/api\/orders\/(\d+)$/', $request, $matches) ? true : false:
        require_once 'controllers/OrderController.php';
        $controller = new OrderController();
        $id = $matches[1];
        if ($method == 'GET') $controller->show($id);
        elseif ($method == 'POST') $controller->updateStatus($id); // optional
        break;
    case preg_match('/\/api\/orders\/(\d+)\/status$/', $request, $matches) ? true : false:
        require_once 'controllers/OrderController.php';
        $controller = new OrderController();
        $id = $matches[1];
        if ($method == 'POST') $controller->updateStatus($id);
        break;
    case preg_match('/\/api\/orders\/(\d+)\/cancel$/', $request, $matches) ? true : false:
        require_once 'controllers/OrderController.php';
        $controller = new OrderController();
        $id = $matches[1];
        if ($method == 'POST') $controller->cancel($id);
        break;
    case '/api/orders':
        require_once 'controllers/OrderController.php';
        $controller = new OrderController();
        if ($method == 'GET') $controller->index();
        elseif ($method == 'POST') $controller->store();
        break;
    case '/api/ratings':
        require_once 'controllers/RatingController.php';
        $controller = new RatingController();
        if ($method == 'POST') {
            $controller->store();
        } elseif ($method == 'GET') {
            $controller->index();
        }
        break;
    default:
        http_response_code(404);
        echo json_encode(['message' => 'Not Found']);
        break;
}