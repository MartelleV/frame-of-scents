<?php
class AuthMiddleware {
    public static function authenticate(): void
    {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['message' => 'Unauthorized']);
            exit();
        }
    }

    public static function validateSession() {
        if (isset($_SESSION['user_id'])) {
            require_once __DIR__ . '/../models/User.php';
            $user = User::find($_SESSION['user_id']);
            if (!$user) {
                session_destroy();
                http_response_code(401);
                echo json_encode(['message' => 'Invalid session']);
                exit();
            }
            return $user;
        }
        return null;
    }
}
