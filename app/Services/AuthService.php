<?php

namespace App\Services;

use App\Models\UserModel;

class AuthService
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function attemptLogin(string $username, string $password): array
    {
        $user = $this->userModel->where('username', $username)->first();

        // Cek apakah user ada dan password hash cocok
        if ($user && password_verify($password, $user->password)) {
            // Set session data
            $sessionData = [
                'user_id' => $user->id,
                'username' => $user->username,
                'name' => $user->name,
                'is_logged_in' => true
            ];
            session()->set($sessionData);

            return ['success' => true, 'message' => 'Login berhasil.'];
        }

        return ['success' => false, 'message' => 'Username atau Password salah.'];
    }

    public function logout()
    {
        session()->destroy();
    }
}