<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\AuthService;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
    protected $authService;
    protected $parser;

    public function __construct()
    {
        $this->authService = new AuthService();
        $this->parser = \Config\Services::parser();
    }

    public function index()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/dashboard');
        }

        $data = [
            'title' => 'Login',
            'base_url' => base_url(),
            'csrf_field' => csrf_field(), // Generate hidden CSRF
            'success_msg' => session()->getFlashdata('success') ?? '',
            'error_msg' => session()->getFlashdata('error') ?? ''
        ];

        $data['content'] = $this->parser->setData($data)->render('auth/login');
        return $this->parser->setData($data)->render('layouts/auth_layout');
    }

    public function loginProcess()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $result = $this->authService->attemptLogin($username, $password);

        if ($result['success']) {
            return redirect()->to('/dashboard')->with('success', $result['message']);
        } else {
            return redirect()->back()->with('error', $result['message']);
        }
    }

    public function logout()
    {
        $this->authService->logout();
        return redirect()->to('/login');
    }
}
