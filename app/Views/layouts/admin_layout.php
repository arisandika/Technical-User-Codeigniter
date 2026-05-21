<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{title} | HRIS App</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link href="{base_url}assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="{base_url}assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
</head>

<body>
    <div id="sidebar">
        <div class="sidebar-brand">
            <img src="{base_url}assets/images/logo.png" alt="Logo">
            <span class="sidebar-brand-text">#CREATINGTHEFUTURE</span>
        </div>

        <ul class="sidebar-nav">
            <li>
                <a class="nav-link" href="{base_url}dashboard">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>
            </li>
            <li class="sidebar-label">Master Data</li>
            <li>
                <a class="nav-link" href="{base_url}users">
                    <i class="bi bi-people"></i> Manajemen User
                </a>
            </li>
            <li>
                <a class="nav-link" href="{base_url}employees">
                    <i class="bi bi-person-badge"></i> Manajemen Pegawai
                </a>
            </li>
        </ul>
    </div>

    <div id="sidebarOverlay" onclick="closeSidebar()"></div>

    <div id="page-content">

        <nav class="top-navbar">
            <button class="btn-toggle-sidebar" id="sidebarToggle" aria-label="Toggle sidebar">
                <i class="bi bi-list"></i>
            </button>

            <span class="navbar-page-title">{title}</span>

            <div class="navbar-actions">
                <div class="dropdown">
                    <button class="profile-btn dropdown-toggle" id="profileDropdown" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <span class="profile-btn-name">{user_name}</span>
                        <i class="bi bi-chevron-down profile-btn-chevron"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end profile-dropdown-menu" aria-labelledby="profileDropdown">
                        <li>
                            <div class="profile-dropdown-header">
                                <div>
                                    <div class="profile-dropdown-name">{user_name}</div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item text-danger" href="{base_url}logout">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="content-area">
            {! content !}
        </div>

    </div>

    <script src="{base_url}assets/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        { noparse }
        const sidebar = document.getElementById('sidebar');
        const pageContent = document.getElementById('page-content');
        const overlay = document.getElementById('sidebarOverlay');
        const profileBtn = document.getElementById('profileDropdown');
        const isMobile = () => window.innerWidth < 769;

        function closeSidebar() {
            if (isMobile()) {
                sidebar.classList.remove('show-mobile');
                overlay.classList.remove('active');
            }
        }

        document.getElementById('sidebarToggle').addEventListener('click', function () {
            if (isMobile()) {
                sidebar.classList.toggle('show-mobile');
                overlay.classList.toggle('active');
            } else {
                sidebar.classList.toggle('collapsed');
                pageContent.classList.toggle('expanded');
            }
        });

        if (profileBtn) {
            profileBtn.addEventListener('show.bs.dropdown', () => profileBtn.classList.add('show'));
            profileBtn.addEventListener('hide.bs.dropdown', () => profileBtn.classList.remove('show'));
        }

        const currentUrl = window.location.href.split(/[?#]/)[0];
        const navLinks = document.querySelectorAll('.sidebar-nav .nav-link');

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (currentUrl === link.href || currentUrl.startsWith(link.href + '/')) {
                link.classList.add('active');
            }
        });
        {/noparse }
    </script>

    {if $success_msg != ''}
    <script>
        var successMessage = "{success_msg}";
        { noparse }
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: successMessage });
        {/noparse }
    </script>
    {endif}

    {if $error_msg != ''}
    <script>
        var errorMessage = "{error_msg}";
        { noparse }
        Swal.fire({ icon: 'error', title: 'Gagal!', text: errorMessage });
        {/noparse }
    </script>
    {endif}

</body>

</html>