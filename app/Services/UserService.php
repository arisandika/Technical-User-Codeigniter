<?php

namespace App\Services;

use App\Models\UserModel;

class UserService
{
    public function __construct(protected UserModel $userModel = new UserModel())
    {
    }

    public function getAllUsers(): array
    {
        return array_map(
            fn($index, $user) => [...$user, 'no' => $index + 1],
            array_keys($users = $this->userModel->asArray()->findAll()),
            $users
        );
    }

    public function createUser(array $data): bool
    {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->userModel->insert($data) !== false;
    }

    public function updateUser(int $id, array $data): bool
    {
        if (!empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }

        return $this->userModel->update($id, $data);
    }

    public function deleteUser(int $id): bool
    {
        return $this->userModel->delete($id);
    }
}