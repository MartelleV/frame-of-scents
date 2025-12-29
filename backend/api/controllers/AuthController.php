<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class AuthController {
    public function login(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['username']) || !isset($data['password'])) {
            http_response_code(400);
            echo json_encode(['message' => 'Missing credentials']);
            return;
        }

        $user = User::findByUsername($data['username']);
        if ($user && password_verify($data['password'], $user->password)) {
            session_regenerate_id(true); // Prevent session fixation
            $_SESSION['user_id'] = $user->id;
            $_SESSION['created_at'] = time();
            
            // Remove sensitive data
            unset($user->password);
            
            echo json_encode(['message' => 'Login successful', 'user' => $user]);
        } else {
            http_response_code(401);
            echo json_encode(['message' => 'Invalid credentials']);
        }
    }

    public function logout(): void
    {
        session_regenerate_id(true);
        session_destroy();
        echo json_encode(['message' => 'Logged out']);
    }

    public function check(): void
    {
        $user = AuthMiddleware::validateSession();
        if ($user) {
            unset($user->password);
            echo json_encode(['authenticated' => true, 'user' => $user]);
        } else {
            http_response_code(401);
            echo json_encode(['authenticated' => false]);
        }
    }
}