<?php

namespace App\Libraries;

class FormDataBuilder
{
    private array $errors;
    private array $oldInput;
    private string $openModal;

    public function __construct(string $openModal, array $errors, array $oldInput)
    {
        $this->openModal = $openModal;
        $this->errors = $errors;
        $this->oldInput = $oldInput;
    }

    /**
     * Build flat key-value array untuk create modal.
     * Prefix old_ dan err_ otomatis ditambahkan.
     *
     * @param string $modalId     ID modal create, e.g. 'modalTambahEmployee'
     * @param array  $fields      Daftar nama field
     * @param array  $defaults    Default value per field jika tidak ada old input, e.g. ['status' => 'Active']
     */
    public function forCreate(string $modalId, array $fields, array $defaults = []): array
    {
        $isFailed = ($this->openModal === $modalId);
        $result = [];

        foreach ($fields as $field) {
            $default = $defaults[$field] ?? '';
            $result["old_{$field}"] = $isFailed ? ($this->oldInput[$field] ?? $default) : $default;
            $result["err_{$field}"] = $isFailed ? $this->wrapError($this->errors[$field] ?? '') : '';
        }

        return $result;
    }

    /**
     * Build data untuk satu baris record di loop (modal edit).
     * Prefix form_ untuk value, err_ untuk error.
     *
     * @param array  $record      Data asli dari database
     * @param string $modalId     ID modal edit unik, e.g. 'modalEditEmployee42'
     * @param array  $fields      Daftar nama field
     * @param array  $extras      Data tambahan non-field, e.g. ['photo_url' => '...']
     */
    public function forEdit(array $record, string $modalId, array $fields, array $extras = []): array
    {
        $isEditing = ($this->openModal === $modalId);
        $result = $extras;

        foreach ($fields as $field) {
            $result["form_{$field}"] = $isEditing
                ? ($this->oldInput[$field] ?? $record[$field] ?? '')
                : ($record[$field] ?? '');

            $result["err_{$field}"] = $isEditing
                ? $this->wrapError($this->errors[$field] ?? '')
                : '';
        }

        return $result;
    }

    private function wrapError(string $message): string
    {
        return $message
            ? '<div class="text-danger mt-1 small">' . esc($message) . '</div>'
            : '';
    }
}