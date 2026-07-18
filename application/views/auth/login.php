<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMSKRIP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css?v=' . time()); ?>" rel="stylesheet">
</head>
<body class="login-page">

<!-- Animated Background -->
<div class="login-bg">
    <div class="floating-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
        <div class="shape shape-5"></div>
        <div class="shape shape-6"></div>
    </div>
</div>

<div class="login-container">
    <div class="login-card glass-card">
        <!-- Login Header -->
        <div class="login-header">
            <div class="login-logo">
                <div class="logo-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
            </div>
            <h1 class="login-title">SIM<span class="text-accent">SKRIP</span></h1>
            <p class="login-subtitle">Sistem Informasi Manajemen & Monitoring Skripsi Terpadu</p>
        </div>

        <!-- Login Form -->
        <form method="POST" action="<?= base_url('auth/login'); ?>" class="login-form">
            <?php if (validation_errors()): ?>
                <div class="alert alert-danger alert-glass animate__fadeIn">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?= validation_errors(); ?>
                </div>
            <?php endif; ?>

            <div class="form-floating-group">
                <div class="input-icon-wrapper">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" name="username" id="username" 
                           class="form-control glass-input" 
                           placeholder="Username" 
                           value="<?= set_value('username'); ?>" 
                           autocomplete="username" required>
                    <label for="username">Username</label>
                </div>
            </div>

            <div class="form-floating-group">
                <div class="input-icon-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" id="password" 
                           class="form-control glass-input" 
                           placeholder="Password" 
                           autocomplete="current-password" required>
                    <label for="password">Password</label>
                    <button type="button" class="password-toggle" onclick="togglePassword()">
                        <i class="fas fa-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-login">
                <span class="btn-text">Masuk</span>
                <i class="fas fa-arrow-right ms-2"></i>
                <div class="btn-glow"></div>
            </button>
        </form>

        <!-- Demo Accounts -->
        <div class="demo-accounts">
            <p class="demo-title"><i class="fas fa-info-circle me-1"></i> Akun Demo</p>
            <div class="demo-grid">
                <button class="demo-btn" onclick="fillDemo('admin', 'password123')">
                    <i class="fas fa-user-shield"></i>
                    <span>Admin</span>
                </button>
                <button class="demo-btn" onclick="fillDemo('dosen1', 'password123')">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <span>Dosen</span>
                </button>
                <button class="demo-btn" onclick="fillDemo('mhs1', 'password123')">
                    <i class="fas fa-user-graduate"></i>
                    <span>Mahasiswa</span>
                </button>
            </div>
        </div>

        <!-- Footer -->
        <div class="login-footer">
            <p>&copy; 2026 SIMSKRIP - Universitas IPDB</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('toggleIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

function fillDemo(username, password) {
    document.getElementById('username').value = username;
    document.getElementById('password').value = password;
    // Add animation effect
    document.querySelector('.login-form').classList.add('demo-filled');
    setTimeout(() => document.querySelector('.login-form').classList.remove('demo-filled'), 500);
}
</script>

<?php if ($this->session->flashdata('success')): ?>
<script>
    Swal.fire({ icon:'success', title:'Berhasil!', text:'<?= $this->session->flashdata('success'); ?>', timer:2500, showConfirmButton:false, background:'#ffffff', color:'#1e293b' });
</script>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
<script>
    Swal.fire({ icon:'error', title:'Gagal!', text:'<?= $this->session->flashdata('error'); ?>', background:'#ffffff', color:'#1e293b' });
</script>
<?php endif; ?>

</body>
</html>
