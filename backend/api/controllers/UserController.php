<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
    public function store(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        $user = new User();
        $user->id = $data['id'];
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->address = $data['address'];
        $user->username = $data['username'];
        $user->password = password_hash($data['password'], PASSWORD_DEFAULT);
        $user->avatar = '/default-avatar.png';
        $user->save();

        echo json_encode(['message' => 'User created', 'user' => $user]);
    }

    public function getProfile(): void
    {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['message' => 'Unauthorized']);
            return;
        }

        $user = User::findWithUser($_SESSION['user_id']);
        if (!$user) {
            http_response_code(404);
            echo json_encode(['message' => 'User not found']);
            return;
        }

        echo json_encode($user);
    }

    public function updateProfile(): void
    {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['message' => 'Unauthorized']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $user = User::find($_SESSION['user_id']);
        
        if (!$user) {
            http_response_code(404);
            echo json_encode(['message' => 'User not found']);
            return;
        }

        // Verify password
        if (!isset($data['current_password']) || !password_verify($data['current_password'], $user->password)) {
            http_response_code(401);
            echo json_encode(['message' => 'Current password is incorrect']);
            return;
        }

        // Update only provided fields
        if (!empty($data['username'])) {
            $user->username = $data['username'];
        }
        $user->save();

        $user = user::find($_SESSION['user_id']);
        if (!empty($data['name'])) {
            $user->name = $data['name'];
        }
        if (!empty($data['email'])) {
            $user->email = $data['email'];
        }
        if (isset($data['address'])) {  // Allow empty address
            $user->address = $data['address'];
        }
        $user->save();

        $updatedUser = User::findWithUser($_SESSION['user_id']);
        echo json_encode($updatedUser);
    }
}