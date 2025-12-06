<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-radius: 12px;
            border: none;
            overflow: hidden;
        }
        .login-header {
            background: #435ebe; /* Warna Biru Elegan */
            padding: 25px;
            text-align: center;
            color: white;
        }
        .btn-login {
            background: #435ebe;
            border: none;
            width: 100%;
            padding: 10px;
        }
        .btn-login:hover { background: #324c9e; }
        .info-login {
            font-size: 13px;
            background: #e7f1ff;
            color: #0c5460;
            padding: 10px;
            border-radius: 8px;
            border-left: 5px solid #435ebe;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card login-card">
                <div class="login-header">
                    <h4 class="mb-0">SISTEM GUDANG</h4>
                    <small>Silakan masuk untuk melanjutkan</small>
                </div>
                <div class="card-body p-4">
                    
                    <div class="info-login">
                        <strong>Info Akun Demo:</strong><br>
                        👑 <b>Admin:</b> admin / admin123<br>
                        📦 <b>Kepala Gudang:</b> gudang / gudang123
                    </div>

                    <form action="cek_login.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label text-muted">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Masukan username" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukan password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-login">MASUK SISTEM</button>
                    </form>

                </div>
            </div>
            <div class="text-center mt-3 text-muted small">
                &copy; 2025 Manajemen Inventaris
            </div>
        </div>
    </div>
</div>

</body>
</html>