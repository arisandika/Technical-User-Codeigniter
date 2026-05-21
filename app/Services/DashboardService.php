<?php
namespace App\Services;

use App\Models\EmployeeModel;
use App\Models\UserModel;

class DashboardService
{
    protected $userModel;
    protected $employeeModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->employeeModel = new EmployeeModel();
    }

    public function getSummaryData(): array
    {
        return [
            'total_users' => $this->userModel->countAllResults(),
            'total_employees' => $this->employeeModel->countAllResults(),
            'active_tasks' => 0 // Silakan ganti jika sudah ada tabel task
        ];
    }
}