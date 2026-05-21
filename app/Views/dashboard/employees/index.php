<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb filament-breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{base_url}dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Manajemen Pegawai</li>
            </ol>
        </nav>
        <h3 class="filament-page-title mb-0">Manajemen Pegawai</h3>
    </div>
    <button class="btn filament-btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal"
        data-bs-target="#modalTambahEmployee">
        Tambah Pegawai <i class="bi bi-plus-lg"></i>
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
        <h6 class="mb-0 fw-bold text-dark">Daftar Pegawai</h6>
    </div>
    <div class="table-responsive">
        <table class="table filament-table mb-0">
            <thead>
                <tr>
                    <th class="text-center" width="5%">No</th>
                    <th width="5%">Foto</th>
                    <th>Nama Lengkap</th>
                    <th>No. Telepon</th>
                    <th>Departemen</th>
                    <th>Jabatan</th>
                    <th>Status</th>
                    <th class="text-start" width="12%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {if $has_employees}
                {employees}
                <tr>
                    <td class="text-center fw-semibold text-dark">{no}</td>
                    <td>
                        <img src="{photo_url}" alt="{full_name}" class="rounded-circle object-fit-cover" width="36"
                            height="36" onerror="this.src='{base_url}assets/img/default-avatar.png'">
                    </td>
                    <td class="fw-semibold text-dark">{full_name}</td>
                    <td>{phone_number}</td>
                    <td>{department}</td>
                    <td>{position}</td>
                    <td>
                        <span class="fw-semibold text-dark">{status}</span>
                    </td>
                    <td class="text-start">
                        <div class="d-flex justify-content-start gap-2">
                            <button type="button" class="filament-action-btn edit-btn" data-bs-toggle="modal"
                                data-bs-target="#modalEditEmployee{id}" title="Edit Pegawai">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button type="button" class="filament-action-btn delete-btn"
                                data-delete-url="{base_url}employees/delete/{id}" title="Hapus Pegawai">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                {/employees}
                {endif}

                {if $empty_employees}
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <div class="d-flex flex-column align-items-center text-muted">
                            <span class="fw-medium">Belum ada data pegawai.</span>
                        </div>
                    </td>
                </tr>
                {endif}
            </tbody>
        </table>
    </div>
</div>

{if $has_employees}
{employees}
<div class="modal fade" id="modalEditEmployee{id}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content filament-modal">
            <form action="{base_url}employees/update/{id}" method="POST" enctype="multipart/form-data" novalidate>
                {! csrf_field !}

                <div class="modal-header filament-modal-header">
                    <h5 class="modal-title">Edit Pegawai</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body filament-modal-body">

                    <div class="mb-4">
                        <label class="filament-label">Foto Pegawai</label>
                        <div class="dropzone-wrapper" id="dropzone-edit-{id}">
                            <div class="dropzone-preview" id="preview-edit-{id}">
                                <img src="{photo_url}" alt="Foto"
                                    onerror="this.src='{base_url}assets/img/default-avatar.png'">
                            </div>
                            <div class="dropzone-overlay" id="overlay-edit-{id}">
                                <i class="bi bi-cloud-upload fs-3"></i>
                                <span>Klik atau seret foto ke sini</span>
                                <span class="dropzone-hint">JPG/JPEG · Maks. 300KB</span>
                            </div>
                            <input type="file" name="photo" accept=".jpg,.jpeg" class="dropzone-input"
                                data-preview="preview-edit-{id}" data-overlay="overlay-edit-{id}"
                                data-error="photo-err-edit-{id}">
                        </div>
                        <div id="photo-err-edit-{id}" class="text-danger mt-1 small"></div>
                        {! err_photo !}
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="filament-label">No. Identitas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control filament-input" name="identity_number"
                                value="{form_identity_number}" required>
                            {! err_identity_number !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control filament-input" name="full_name"
                                value="{form_full_name}" required>
                            {! err_full_name !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Email</label>
                            <input type="email" class="form-control filament-input" name="email" value="{form_email}">
                            {! err_email !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Nomor Telepon</label>
                            <input type="text" class="form-control filament-input" name="phone_number"
                                value="{form_phone_number}">
                            {! err_phone_number !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Tempat Lahir</label>
                            <input type="text" class="form-control filament-input" name="birth_place"
                                value="{form_birth_place}">
                            {! err_birth_place !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Tanggal Lahir</label>
                            <input type="date" class="form-control filament-input" name="birth_date"
                                value="{form_birth_date}">
                            {! err_birth_date !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Jenis Kelamin</label>
                            <select class="form-select filament-input" name="gender" data-selected="{form_gender}">
                                <option value="">Pilih salah satu opsi</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                            {! err_gender !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Status Pernikahan</label>
                            <select class="form-select filament-input" name="marital_status"
                                data-selected="{form_marital_status}">
                                <option value="">Pilih salah satu opsi</option>
                                <option value="Belum Menikah">Belum Menikah</option>
                                <option value="Menikah">Menikah</option>
                                <option value="Cerai">Cerai</option>
                            </select>
                            {! err_marital_status !}
                        </div>
                        <div class="col-12">
                            <label class="filament-label">Alamat</label>
                            <textarea class="form-control filament-input" name="address"
                                rows="2">{form_address}</textarea>
                            {! err_address !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Pendidikan Terakhir</label>
                            <select class="form-select filament-input" name="education_level"
                                data-selected="{form_education_level}">
                                <option value="">Pilih salah satu opsi</option>
                                <option value="SD">SD</option>
                                <option value="SMP">SMP</option>
                                <option value="SMA/SMK">SMA/SMK</option>
                                <option value="D3">D3</option>
                                <option value="S1">S1</option>
                                <option value="S2">S2</option>
                                <option value="S3">S3</option>
                            </select>
                            {! err_education_level !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Departemen</label>
                            <input type="text" class="form-control filament-input" name="department"
                                value="{form_department}">
                            {! err_department !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Jabatan</label>
                            <select class="form-select filament-input" name="position" data-selected="{form_position}">
                                <option value="">Pilih salah satu opsi</option>
                                <option value="Staff">Staff</option>
                                <option value="Manager">Manager</option>
                                <option value="Direktur">Direktur</option>
                            </select>
                            {! err_position !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Tanggal Bergabung</label>
                            <input type="date" class="form-control filament-input" name="join_date"
                                value="{form_join_date}">
                            {! err_join_date !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Tipe Kontrak</label>
                            <select class="form-select filament-input" name="contract_type"
                                data-selected="{form_contract_type}">
                                <option value="">Pilih salah satu opsi</option>
                                <option value="Tetap">Tetap</option>
                                <option value="Kontrak">Kontrak</option>
                                <option value="Magang">Magang</option>
                                <option value="Freelance">Freelance</option>
                            </select>
                            {! err_contract_type !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select filament-input" name="status" data-selected="{form_status}">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                                <option value="Resigned">Resigned</option>
                            </select>
                            {! err_status !}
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
{/employees}
{endif}

<div class="modal fade" id="modalTambahEmployee" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content filament-modal">
            <form action="{base_url}employees/store" method="POST" enctype="multipart/form-data" novalidate>
                {! csrf_field !}

                <div class="modal-header filament-modal-header">
                    <h5 class="modal-title">Tambah Pegawai</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body filament-modal-body">

                    <div class="mb-4">
                        <label class="filament-label">Foto Pegawai</label>
                        <div class="dropzone-wrapper" id="dropzone-create">
                            <div class="dropzone-preview" id="preview-create" style="display:none">
                                <img src="" alt="Preview">
                            </div>
                            <div class="dropzone-overlay" id="overlay-create">
                                <i class="bi bi-cloud-upload fs-3"></i>
                                <span>Klik atau seret foto ke sini</span>
                                <span class="dropzone-hint">JPG/JPEG · Maks. 300KB</span>
                            </div>
                            <input type="file" name="photo" accept=".jpg,.jpeg" class="dropzone-input"
                                data-preview="preview-create" data-overlay="overlay-create"
                                data-error="photo-err-create">
                        </div>
                        <div id="photo-err-create" class="text-danger mt-1 small"></div>
                        {! err_photo !}
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="filament-label">No. Identitas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control filament-input" name="identity_number"
                                value="{old_identity_number}" placeholder="Masukkan nomor identitas" required>
                            {! err_identity_number !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control filament-input" name="full_name"
                                value="{old_full_name}" placeholder="Masukkan nama lengkap" required>
                            {! err_full_name !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Email</label>
                            <input type="email" class="form-control filament-input" name="email" value="{old_email}"
                                placeholder="contoh@email.com">
                            {! err_email !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Nomor Telepon</label>
                            <input type="text" class="form-control filament-input" name="phone_number"
                                value="{old_phone_number}" placeholder="08xxxxxxxxxx">
                            {! err_phone_number !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Tempat Lahir</label>
                            <input type="text" class="form-control filament-input" name="birth_place"
                                value="{old_birth_place}" placeholder="Kota kelahiran">
                            {! err_birth_place !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Tanggal Lahir</label>
                            <input type="date" class="form-control filament-input" name="birth_date"
                                value="{old_birth_date}">
                            {! err_birth_date !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Jenis Kelamin</label>
                            <select class="form-select filament-input" name="gender" data-selected="{old_gender}">
                                <option value="">Pilih salah satu opsi</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                            {! err_gender !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Status Pernikahan</label>
                            <select class="form-select filament-input" name="marital_status"
                                data-selected="{old_marital_status}">
                                <option value="">Pilih salah satu opsi</option>
                                <option value="Belum Menikah">Belum Menikah</option>
                                <option value="Menikah">Menikah</option>
                                <option value="Cerai">Cerai</option>
                            </select>
                            {! err_marital_status !}
                        </div>
                        <div class="col-12">
                            <label class="filament-label">Alamat</label>
                            <textarea class="form-control filament-input" name="address" rows="2"
                                placeholder="Alamat lengkap">{old_address}</textarea>
                            {! err_address !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Pendidikan Terakhir</label>
                            <select class="form-select filament-input" name="education_level"
                                data-selected="{old_education_level}">
                                <option value="">Pilih salah satu opsi</option>
                                <option value="SD">SD</option>
                                <option value="SMP">SMP</option>
                                <option value="SMA/SMK">SMA/SMK</option>
                                <option value="D3">D3</option>
                                <option value="S1">S1</option>
                                <option value="S2">S2</option>
                                <option value="S3">S3</option>
                            </select>
                            {! err_education_level !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Departemen</label>
                            <input type="text" class="form-control filament-input" name="department"
                                value="{old_department}" placeholder="Nama departemen">
                            {! err_department !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Jabatan</label>
                            <input type="text" class="form-control filament-input" name="position"
                                value="{old_position}" placeholder="Nama jabatan">
                            {! err_position !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Tanggal Bergabung</label>
                            <input type="date" class="form-control filament-input" name="join_date"
                                value="{old_join_date}">
                            {! err_join_date !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Tipe Kontrak</label>
                            <select class="form-select filament-input" name="contract_type"
                                data-selected="{old_contract_type}">
                                <option value="">Pilih salah satu opsi</option>
                                <option value="Tetap">Tetap</option>
                                <option value="Kontrak">Kontrak</option>
                                <option value="Magang">Magang</option>
                                <option value="Freelance">Freelance</option>
                            </select>
                            {! err_contract_type !}
                        </div>
                        <div class="col-md-6">
                            <label class="filament-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select filament-input" name="status" data-selected="{old_status}">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                                <option value="Resigned">Resigned</option>
                            </select>
                            {! err_status !}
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

{noparse}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const openModalId = '{/noparse}{open_modal}{noparse}';
        if (openModalId) {
            const el = document.getElementById(openModalId);
            if (el) bootstrap.Modal.getOrCreateInstance(el).show();
        }

        document.querySelectorAll('select[data-selected]').forEach(function (sel) {
            const val = sel.dataset.selected;
            if (!val) return;
            const opt = sel.querySelector(`option[value="${val}"]`);
            if (opt) opt.selected = true;
        });

        const MAX_SIZE_BYTES = 300 * 1024; // 300KB

        function initDropzone(input) {
            const previewEl = document.getElementById(input.dataset.preview);
            const overlayEl = document.getElementById(input.dataset.overlay);
            const errorEl = document.getElementById(input.dataset.error);
            const wrapper = input.closest('.dropzone-wrapper');

            if (!previewEl || !overlayEl || !wrapper) return;

            const previewImg = previewEl.querySelector('img');

            function showPreview(file) {
                errorEl.textContent = '';

                if (!['image/jpeg'].includes(file.type)) {
                    errorEl.textContent = 'Format file harus JPG/JPEG.';
                    input.value = '';
                    return;
                }

                if (file.size > MAX_SIZE_BYTES) {
                    errorEl.textContent = 'Ukuran file maksimal 300KB.';
                    input.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImg.src = e.target.result;
                    previewEl.style.display = 'block';
                    overlayEl.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }

            input.addEventListener('change', function () {
                if (this.files && this.files[0]) showPreview(this.files[0]);
            });

            wrapper.addEventListener('dragover', function (e) {
                e.preventDefault();
                this.classList.add('dragover');
            });

            wrapper.addEventListener('dragleave', function () {
                this.classList.remove('dragover');
            });

            wrapper.addEventListener('drop', function (e) {
                e.preventDefault();
                this.classList.remove('dragover');
                const file = e.dataTransfer.files[0];
                if (file) {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    input.files = dt.files;
                    showPreview(file);
                }
            });
        }

        document.querySelectorAll('.dropzone-input').forEach(initDropzone);

        const createModal = document.getElementById('modalTambahEmployee');
        if (createModal) {
            createModal.addEventListener('hidden.bs.modal', function () {
                this.querySelectorAll('input, textarea').forEach(el => el.value = '');
                this.querySelectorAll('select').forEach(function (sel) {
                    sel.selectedIndex = 0;
                });

                const preview = this.querySelector('.dropzone-preview');
                const overlay = this.querySelector('.dropzone-overlay');
                if (preview) preview.style.display = 'none';
                if (overlay) overlay.classList.remove('hidden');

                this.querySelectorAll('.text-danger').forEach(el => el.innerHTML = '');
            });
        }

        document.querySelectorAll('[data-delete-url]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const url = this.dataset.deleteUrl;
                Swal.fire({
                    title: 'Hapus Pegawai?',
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

    });
</script>
{/noparse}