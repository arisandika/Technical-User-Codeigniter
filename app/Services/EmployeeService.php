<?php

namespace App\Services;

use App\Models\EmployeeModel;

class EmployeeService
{
    public function __construct(protected EmployeeModel $employeeModel = new EmployeeModel())
    {
    }

    public function getAllEmployees(): array
    {
        $employees = $this->employeeModel->asArray()->findAll();

        return array_map(
            fn($index, $employee) => [...$employee, 'no' => $index + 1],
            array_keys($employees),
            $employees
        );
    }

    public function findEmployee(int $id): ?array
    {
        return $this->employeeModel->asArray()->find($id);
    }

    public function createEmployee(array $data, ?array $photoFile): bool
    {
        if ($photoFile && $photoFile['error'] === UPLOAD_ERR_OK) {
            $data['photo'] = $this->uploadPhoto($photoFile);
        }

        return $this->employeeModel->insert($data) !== false;
    }

    public function updateEmployee(int $id, array $data, ?array $photoFile): bool
    {
        if ($photoFile && $photoFile['error'] === UPLOAD_ERR_OK) {
            $existing = $this->findEmployee($id);
            $this->deletePhoto($existing['photo'] ?? null);
            $data['photo'] = $this->uploadPhoto($photoFile);
        } else {
            unset($data['photo']);
        }

        return $this->employeeModel->update($id, $data);
    }

    public function deleteEmployee(int $id): bool
    {
        $employee = $this->findEmployee($id);
        $this->deletePhoto($employee['photo'] ?? null);

        return $this->employeeModel->delete($id);
    }

    // Private Helpers
    private function uploadPhoto(array $file): string
    {
        $filename = time() . '_' . bin2hex(random_bytes(6)) . '.jpg';
        $uploadDir = FCPATH . 'uploads/employees/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        move_uploaded_file($file['tmp_name'], $uploadDir . $filename);

        return $filename;
    }

    private function deletePhoto(?string $filename): void
    {
        if (!$filename)
            return;

        $path = FCPATH . 'uploads/employees/' . $filename;
        if (file_exists($path)) {
            unlink($path);
        }
    }
}