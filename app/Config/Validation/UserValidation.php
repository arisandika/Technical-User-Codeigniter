<?php

namespace App\Config\Validation;

class UserValidation
{
    public array $storeRules = [
        'name' => [
            'rules' => 'required',
            'errors' => [
                'required' => 'Nama lengkap tidak boleh kosong.'
            ]
        ],
        'username' => [
            'rules' => 'required|is_unique[users.username]',
            'errors' => [
                'required' => 'Username wajib diisi.',
                'is_unique' => 'Username ini sudah digunakan, silakan pilih yang lain.'
            ]
        ],
        'password' => [
            'rules' => 'required|min_length[5]',
            'errors' => [
                'required' => 'Password wajib diisi untuk keamanan.',
                'min_length' => 'Password terlalu pendek! Minimal harus 5 karakter.'
            ]
        ]
    ];

    public function getUpdateRules(int $id): array
    {
        return [
            'name' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama lengkap tidak boleh kosong.'
                ]
            ],
            'username' => [
                'rules' => "required|is_unique[users.username,id,{$id}]",
                'errors' => [
                    'required' => 'Username wajib diisi.',
                    'is_unique' => 'Gagal! Username tersebut sudah digunakan orang lain.'
                ]
            ],
            'password' => [
                'rules' => 'permit_empty|min_length[5]',
                'errors' => [
                    'min_length' => 'Password terlalu pendek! Minimal harus 5 karakter.'
                ]
            ]
        ];
    }
}