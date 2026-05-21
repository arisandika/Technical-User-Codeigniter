<?php

namespace App\Controllers;

use App\Config\Validation\UserValidation;
use App\Libraries\FormDataBuilder;
use App\Services\UserService;

class UserController extends BaseController
{
    private const FIELDS = ['name', 'username', 'password'];

    protected UserService $userService;
    protected UserValidation $userValidation;
    protected \CodeIgniter\View\Parser $parser;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->userValidation = new UserValidation();
        $this->parser = \Config\Services::parser();
    }

    public function index(): string
    {
        $session = session();
        $openModal = $session->getFlashdata('open_modal') ?? '';
        $errors = $session->getFlashdata('validation_errors') ?? [];
        $oldInput = $session->getFlashdata('old_input') ?? [];

        $builder = new FormDataBuilder($openModal, $errors, $oldInput);
        $users = $this->buildUsersData(
            $this->userService->getAllUsers(),
            $builder
        );

        $data = [
            'title' => 'Manajemen User',
            'base_url' => base_url(),
            'user_name' => $session->get('name') ?? 'Admin',
            'users' => $users,
            'csrf_field' => csrf_field(),
            'has_users' => !empty($users) ? '1' : '',
            'empty_users' => empty($users) ? '1' : '',
            'success_msg' => $session->getFlashdata('success') ?? '',
            'error_msg' => $session->getFlashdata('error') ?? '',
            'open_modal' => $openModal,

            ...$builder->forCreate('modalTambahUser', self::FIELDS),
        ];

        $data['content'] = $this->parser->setData($data)->render('dashboard/users/index');

        return $this->parser->setData($data)->render('layouts/admin_layout');
    }

    public function store(): \CodeIgniter\HTTP\RedirectResponse
    {
        if (!$this->validate($this->userValidation->storeRules)) {
            return $this->redirectWithErrors('modalTambahUser');
        }

        $this->userService->createUser(
            $this->request->getPost(self::FIELDS)
        );

        return redirect()->to('users')->with('success', 'User baru berhasil ditambahkan.');
    }

    public function update(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        if (!$this->validate($this->userValidation->getUpdateRules($id))) {
            return $this->redirectWithErrors('modalEditUser' . $id);
        }

        $this->userService->updateUser(
            $id,
            $this->request->getPost(self::FIELDS)
        );

        return redirect()->to('users')->with('success', 'Data user berhasil diperbarui.');
    }

    public function delete(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        if ($id === (int) session()->get('id')) {
            return redirect()->to('users')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $this->userService->deleteUser($id);

        return redirect()->to('users')->with('success', 'User berhasil dihapus.');
    }

    private function redirectWithErrors(string $modal): \CodeIgniter\HTTP\RedirectResponse
    {
        return redirect()->to('users')
            ->with('open_modal', $modal)
            ->with('old_input', $this->request->getPost())
            ->with('validation_errors', $this->validator->getErrors());
    }

    private function buildUsersData(array $users, FormDataBuilder $builder): array
    {
        return array_map(fn(array $user) => [
            ...$user,
            ...$builder->forEdit($user, 'modalEditUser' . $user['id'], self::FIELDS),
        ], $users);
    }
}