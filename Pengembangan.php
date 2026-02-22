<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembangan Website Masjid</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            max-width: 600px;
        }

        .glass-card h1 {
            font-weight: 700;
            margin-bottom: 15px;
        }

        .glass-card p {
            font-size: 16px;
            opacity: 0.9;
        }

        .icon-box {
            font-size: 60px;
            margin-bottom: 20px;
            color: #00d4ff;
        }

        .btn-home {
            background: #00d4ff;
            border: none;
            padding: 10px 25px;
            border-radius: 30px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-home:hover {
            background: #00a3cc;
            transform: translateY(-3px);
        }

        .progress {
            height: 10px;
            border-radius: 10px;
            margin-top: 20px;
        }

        .footer-text {
            margin-top: 20px;
            font-size: 14px;
            opacity: 0.7;
        }
    </style>
</head>
<body>

    <div class="glass-card">
        <div class="icon-box">
            <i class="fas fa-mosque"></i>
        </div>

        <h1>Pengembangan Website Masjid</h1>
        <p>
            Website Masjid sedang dalam proses pengembangan fitur terbaru.  
            Kami sedang menyiapkan sistem yang lebih modern, informatif, dan bermanfaat bagi jamaah.
        </p>

        <div class="progress">
            <div class="progress-bar bg-info progress-bar-striped progress-bar-animated" 
                 role="progressbar" style="width: 65%">
            </div>
        </div>
        <small>Progress Pengembangan: 65%</small>

        <div class="mt-4">
            <a href="index.php" class="btn btn-home">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
            </a>
        </div>

        <div class="footer-text">
            © 2026 Sistem Informasi Masjid | Dalam Tahap Pengembangan 🚧
        </div>
    </div>

</body>
</html>
