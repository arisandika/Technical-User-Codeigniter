<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb filament-breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{base_url}dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Manajemen User</li>
            </ol>
        </nav>
        <h3 class="filament-page-title mb-0">Manajemen User</h3>
    </div>
    <button class="btn filament-btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal"
        data-bs-target="#modalTambahUser">
        Tambah User <i class="bi bi-plus-lg"></i>
    </button>
</div>

{if $success_msg}
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {success_msg}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
{endif}

{if $error_msg}
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {error_msg}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
{endif}

<div class="filament-card">
    <div class="filament-card-header py-4">
        <h6 class="mb-0 fw-bold text-dark">Daftar User</h6>
    </div>
    <div class="table-responsive">
        <table class="table filament-table mb-0">
            <thead>
                <tr>
                    <th class="text-center" width="5%">No</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th class="text-start" width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {if $has_users}
                {users}
                <tr>
                    <td class="text-center fw-semibold text-dark">{no}</td>
                    <td class="fw-semibold text-dark">{name}</td>
                    <td class="fw-semibold text-dark">{username}</td>
                    <td class="text-start">
                        <div class="d-flex justify-content-start gap-2">
                            <button type="button" class="filament-action-btn edit-btn" data-bs-toggle="modal"
                                data-bs-target="#modalEditUser{id}" title="Edit User">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button type="button" class="filament-action-btn delete-btn"
                                data-delete-url="{base_url}users/delete/{id}" title="Hapus User">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                {/users}
                {endif}

                {if $empty_users}
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <div class="d-flex flex-column align-items-center text-muted">
                            <i class="bi bi-x-circle fs-1 mb-2"></i>
                            <span class="fw-medium">Belum ada data user.</span>
                        </div>
                    </td>
                </tr>
                {endif}
            </tbody>
        </table>
    </div>
</div>

{if $has_users}
{users}
<div class="modal fade" id="modalEditUser{id}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content filament-modal">
            <form action="{base_url}users/update/{id}" method="POST" novalidate>
                {! csrf_field !}
                <div class="modal-header filament-modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body filament-modal-body">
                    <div class="mb-4">
                        <label class="filament-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control filament-input" name="name" value="{form_name}" required>
                        {! err_name !}
                    </div>
                    <div class="mb-4">
                        <label class="filament-label">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control filament-input" name="username" value="{form_username}"
                            required>
                        {! err_username !}
                    </div>
                    <div class="mb-2">
                        <label class="filament-label">Password Baru</label>
                        <input type="password" class="form-control filament-input" name="password"
                            placeholder="Kosongkan jika tidak diubah">
                        {! err_password !}
                        <div class="filament-help-text mt-2">
                            <i class="bi bi-info-circle me-1"></i> Biarkan kosong jika tidak ingin mengubah kata sandi.
                        </div>
                    </div>
                </div>
                <div class="modal-footer filament-modal-footer">
                    <button type="button" class="btn filament-btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn filament-btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
{/users}
{endif}

<div class="modal fade" id="modalTambahUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content filament-modal">
            <form action="{base_url}users/store" method="POST" novalidate>
                {! csrf_field !}
                <div class="modal-header filament-modal-header">
                    <h5 class="modal-title">Tambah User</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body filament-modal-body">
                    <div class="mb-4">
                        <label class="filament-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control filament-input" name="name" placeholder="Masukkan nama"
                            value="{old_name}" required>
                        {! err_name !}
                    </div>
                    <div class="mb-4">
                        <label class="filament-label">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control filament-input" name="username"
                            placeholder="Masukkan username" value="{old_username}" required>
                        {! err_username !}
                    </div>
                    <div class="mb-2">
                        <label class="filament-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control filament-input" name="password"
                            placeholder="Buat password" required>
                        {! err_password !}
                    </div>
                </div>
                <div class="modal-footer filament-modal-footer">
                    <button type="button" class="btn filament-btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn filament-btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{noparse}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const openModalId = '{/noparse}{open_modal}{noparse}';
        if (openModalId) {
            const el = document.getElementById(openModalId);
            if (el) bootstrap.Modal.getOrCreateInstance(el).show();
        }

        const createModal = document.getElementById('modalTambahUser');
        if (createModal) {
            createModal.addEventListener('hidden.bs.modal', function () {
                this.querySelectorAll('input, textarea').forEach(el => el.value = '');

                this.querySelectorAll('.text-danger.mt-1.small').forEach(el => el.remove());
            });
        }

        document.querySelectorAll('[data-delete-url]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const url = this.dataset.deleteUrl;
                Swal.fire({
                    title: 'Hapus User?',
                    text: 'Data yang dihapus tidak dapat dipulihkan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#ffffff',
                    cancelButtonText: '<span style="color:#374151;font-weight:500">Batal</span>',
                    confirmButtonText: 'Ya, Hapus!',
                    customClass: {
                        popup: 'filament-swal-popup',
                        cancelButton: 'filament-swal-cancel',
                        confirmButton: 'filament-swal-confirm',
                    },
                }).then(function (result) {
                    if (result.isConfirmed) window.location.href = url;
                });
            });
        });

        document.querySelectorAll('.filament-avatar').forEach(function (el) {
            el.textContent = el.textContent.trim().charAt(0).toUpperCase();
        });
    });
</script>
{/noparse}