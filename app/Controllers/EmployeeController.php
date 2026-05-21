<?php

namespace App\Controllers;

use App\Config\Validation\EmployeeValidation;
use App\Controllers\BaseController;
use App\Libraries\FormDataBuilder;
use App\Services\EmployeeService;
use CodeIgniter\HTTP\ResponseInterface;

class EmployeeController extends BaseController
{
    private const FIELDS = [
        'identity_number',
        'full_name',
        'email',
        'phone_number',
        'birth_place',
        'birth_date',
        'gender',
        'marital_status',
        'address',
        'education_level',
        'department',
        'position',
        'join_date',
        'contract_type',
        'status',
        'photo',
    ];

    private const FIELD_DEFAULTS = ['status' => 'Active'];

    protected EmployeeService $employeeService;
    protected EmployeeValidation $employeeValidation;
    protected \CodeIgniter\View\Parser $parser;

    public function __construct()
    {
        $this->employeeService = new EmployeeService();
        $this->employeeValidation = new EmployeeValidation();
        $this->parser = \Config\Services::parser();
    }


    public function index(): string
    {
        $session = session();
        $openModal = $session->getFlashdata('open_modal') ?? '';
        $errors = $session->getFlashdata('validation_errors') ?? [];
        $oldInput = $session->getFlashdata('old_input') ?? [];

        $builder = new FormDataBuilder($openModal, $errors, $oldInput);
        $employees = $this->buildEmployeesData(
            $this->employeeService->getAllEmployees(),
            $builder
        );

        $data = [
            'title' => 'Manajemen Pegawai',
            'base_url' => base_url(),
            'user_name' => $session->get('name') ?? 'Admin',
            'employees' => $employees,
            'csrf_field' => csrf_field(),
            'has_employees' => !empty($employees) ? '1' : '',
            'empty_employees' => empty($employees) ? '1' : '',
            'success_msg' => $session->getFlashdata('success') ?? '',
            'error_msg' => $session->getFlashdata('error') ?? '',
            'open_modal' => $openModal,

            // Satu baris — semua old input + error create dari builder
            ...$builder->forCreate('modalTambahEmployee', self::FIELDS, self::FIELD_DEFAULTS),
        ];

        $data['content'] = $this->parser->setData($data)->render('dashboard/employees/index');

        return $this->parser->setData($data)->render('layouts/admin_layout');
    }

    public function store(): \CodeIgniter\HTTP\RedirectResponse
    {
        if (!$this->validate($this->employeeValidation->storeRules)) {
            return $this->redirectWithErrors('modalTambahEmployee');
        }

        $this->employeeService->createEmployee(
            $this->request->getPost(self::FIELDS),
            $_FILES['photo'] ?? null
        );

        return redirect()->to('employees')->with('success', 'Pegawai baru berhasil ditambahkan.');
    }

    public function update(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        if (!$this->validate($this->employeeValidation->getUpdateRules($id))) {
            return $this->redirectWithErrors('modalEditEmployee' . $id);
        }

        $this->employeeService->updateEmployee(
            $id,
            $this->request->getPost(self::FIELDS),
            $_FILES['photo'] ?? null
        );

        return redirect()->to('employees')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function delete(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $this->employeeService->deleteEmployee($id);

        return redirect()->to('employees')->with('success', 'Pegawai berhasil dihapus.');
    }

    private function redirectWithErrors(string $modal): \CodeIgniter\HTTP\RedirectResponse
    {
        return redirect()->to('employees')
            ->with('open_modal', $modal)
            ->with('old_input', $this->request->getPost())
            ->with('validation_errors', $this->validator->getErrors());
    }

    private function buildEmployeesData(array $employees, FormDataBuilder $builder): array
    {
        return array_map(function (array $emp) use ($builder) {
            $extras = [
                'photo_url' => $emp['photo']
                    ? base_url('uploads/employees/' . $emp['photo'])
                    : base_url('assets/img/default-avatar.png'),
                'status_badge' => match ($emp['status']) {
                    'Active' => 'bg-success-subtle text-success',
                    'Inactive' => 'bg-warning-subtle text-warning',
                    'Resigned' => 'bg-danger-subtle text-danger',
                    default => 'bg-secondary-subtle text-secondary',
                },
            ];

            return [
                ...$emp,
                ...$builder->forEdit($emp, 'modalEditEmployee' . $emp['id'], self::FIELDS, $extras),
            ];
        }, $employees);
    }
}
