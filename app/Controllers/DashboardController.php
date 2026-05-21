<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\DashboardService;
use CodeIgniter\HTTP\ResponseInterface;

class DashboardController extends BaseController
{
    protected $dashboardService;
    protected $parser;

    public function __construct()
    {
        $this->dashboardService = new DashboardService();
        $this->parser = \Config\Services::parser();
    }

    public function index()
    {
        $stats = $this->dashboardService->getSummaryData();

        $data = [
            'title' => 'Dashboard',
            'base_url' => base_url(),
            'user_name' => session()->get('name') ?? 'Admin',
            'total_users' => $stats['total_users'],
            'total_employees' => $stats['total_employees'],
            'active_tasks' => $stats['active_tasks'],
            'success_msg' => session()->getFlashdata('success') ?? '',
            'error_msg' => session()->getFlashdata('error') ?? '',
        ];

        $data['content'] = $this->parser->setData($data)->render('dashboard/index');
        return $this->parser->setData($data)->render('layouts/admin_layout');
    }
}
