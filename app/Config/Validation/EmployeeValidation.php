<?php

namespace App\Config\Validation;

class EmployeeValidation
{
    public array $storeRules = [
        'identity_number' => [
            'label' => 'Nomor Identitas',
            'rules' => 'required|numeric|min_length[5]|max_length[20]|is_unique[employees.identity_number]',
            'errors' => [
                'required' => '{field} wajib diisi.',
                'numeric' => '{field} hanya boleh berisi angka.',
                'min_length' => '{field} minimal {param} karakter.',
                'max_length' => '{field} maksimal {param} karakter.',
                'is_unique' => '{field} ini sudah terdaftar di sistem.'
            ]
        ],
        'full_name' => [
            'label' => 'Nama Lengkap',
            'rules' => 'required|string|min_length[3]|max_length[100]',
            'errors' => [
                'required' => '{field} wajib diisi.',
                'min_length' => '{field} minimal {param} karakter.',
            ]
        ],
        'email' => [
            'label' => 'Email',
            'rules' => 'permit_empty|valid_email|max_length[100]|is_unique[employees.email]',
            'errors' => [
                'valid_email' => 'Format {field} tidak valid.',
                'is_unique' => '{field} ini sudah terdaftar di sistem.'
            ]
        ],
        'phone_number' => [
            'label' => 'Nomor Telepon',
            'rules' => 'permit_empty|numeric|min_length[9]|max_length[15]',
            'errors' => [
                'numeric' => '{field} hanya boleh berisi angka.',
                'min_length' => '{field} minimal {param} digit angka.',
                'max_length' => '{field} maksimal {param} digit angka.'
            ]
        ],
        'birth_place' => [
            'label' => 'Tempat Lahir',
            'rules' => 'permit_empty|string|max_length[100]',
        ],
        'birth_date' => [
            'label' => 'Tanggal Lahir',
            'rules' => 'permit_empty|valid_date[Y-m-d]',
            'errors' => [
                'valid_date' => 'Format {field} tidak valid (gunakan format YYYY-MM-DD).'
            ]
        ],
        'gender' => [
            'label' => 'Jenis Kelamin',
            'rules' => 'permit_empty|in_list[Laki-laki,Perempuan]',
            'errors' => [
                'in_list' => 'Pilihan {field} tidak valid.'
            ]
        ],
        'marital_status' => [
            'label' => 'Status Pernikahan',
            'rules' => 'permit_empty|in_list[Belum Menikah,Menikah,Cerai]',
        ],
        'address' => [
            'label' => 'Alamat',
            'rules' => 'permit_empty|string|max_length[500]',
            'errors' => [
                'max_length' => '{field} maksimal {param} karakter.'
            ]
        ],
        'education_level' => [
            'label' => 'Pendidikan Terakhir',
            'rules' => 'permit_empty|in_list[SD,SMP,SMA/SMK,D3,D4,S1,S2,S3]', // D4 ditambahkan karena umum di Indonesia
        ],
        'department' => [
            'label' => 'Departemen',
            'rules' => 'permit_empty|string|max_length[100]',
        ],
        'position' => [
            'label' => 'Jabatan',
            'rules' => 'permit_empty|string|max_length[100]',
        ],
        'join_date' => [
            'label' => 'Tanggal Bergabung',
            'rules' => 'permit_empty|valid_date[Y-m-d]',
        ],
        'contract_type' => [
            'label' => 'Tipe Kontrak',
            'rules' => 'permit_empty|in_list[Tetap,Kontrak,Magang,Freelance]',
        ],
        'status' => [
            'label' => 'Status',
            'rules' => 'required|in_list[Active,Inactive,Resigned]',
            'errors' => [
                'required' => '{field} wajib dipilih.',
                'in_list' => 'Pilihan {field} tidak valid.'
            ]
        ],
        'photo' => [
            'label' => 'Foto',
            'rules' => 'permit_empty|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png]|ext_in[photo,jpg,jpeg,png]|max_size[photo,300]',
            'errors' => [
                'is_image' => 'File yang diupload harus berupa gambar.',
                'mime_in' => 'Format {field} tidak didukung.',
                'ext_in' => 'Ekstensi {field} harus jpg, jpeg, atau png.',
                'max_size' => 'Ukuran {field} tidak boleh lebih dari 300KB.'
            ]
        ],
    ];

    public function getUpdateRules(int $id): array
    {
        $rules = $this->storeRules;

        $rules['identity_number']['rules'] = "required|numeric|min_length[5]|max_length[20]|is_unique[employees.identity_number,id,{$id}]";
        $rules['email']['rules'] = "permit_empty|valid_email|max_length[100]|is_unique[employees.email,id,{$id}]";

        return $rules;
    }
}