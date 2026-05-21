<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card card-custom" style="width: 100%; max-width: 450px;">
        <div class="card-body p-5">

            <div class="text-center mb-4">
                <a href="{base_url}">
                    <img class="w-25 mb-3" src="{base_url}assets/images/logo.png" alt="logo">
                </a>
                <p class="text-muted">
                    <strong>Hi, Selamat Datang!</strong> <br>
                    Login untuk mengelola sistem
                </p>
            </div>

            <form action="{base_url}login" method="POST">
                {! csrf_field !}

                <div class="mb-3">
                    <label class="filament-label">Username</label>
                    <input type="text" class="form-control filament-input" name="username" placeholder="Masukkan username" required autofocus>
                </div>

                <div class="mb-4">
                    <label class="filament-label">Password</label>
                    <input type="password" class="form-control filament-input" name="password" placeholder="Masukkan password" required>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary fw-semibold">Login</button>
                </div>
            </form>

        </div>
    </div>
</div>