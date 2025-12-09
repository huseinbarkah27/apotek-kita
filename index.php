<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Selamat Datang - Apotek Kita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #121213ff 0%, #7c773aff 100%);
            height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }


        .welcome-container {
            max-width: 600px;
            padding: 40px;
        }


        .floating-icon {
            font-size: 8rem;
            margin-bottom: 20px;
            animation: float 3s ease-in-out infinite;
            text-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .fade-in-up {
            animation: fadeInUp 1.2s ease-out;
        }

        .btn-start {
            background-color: white;
            color: #c5b238ff;
            font-weight: bold;
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 1.2rem;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            text-decoration: none;
            display: inline-block;
            margin-top: 30px;
        }

        .btn-start:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            background-color: #f8f9fa;
            color: #e0ae44ff;
        }

        /* Keyframes */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

    <div class="welcome-container">
        <div class="fade-in-up">
            <i class="fa-solid fa-staff-snake floating-icon"></i>
        </div>

        <h1 class="fw-bold display-4 fade-in-up" style="animation-delay: 0.3s; animation-fill-mode: both;">
            Apotek Kita
        </h1>
        <p class="lead mt-3 fade-in-up" style="animation-delay: 0.6s; animation-fill-mode: both;">
            Sistem Manajemen Obat Untuk Kesehatan Anda
        </p>

        <a href="dashboard.php" class="btn-start fade-in-up" style="animation-delay: 0.9s; animation-fill-mode: both;">
            Masuk Aplikasi<i class="fa-solid fa-arrow-right ms-2"></i>
        </a>
    </div>

</body>
</html>
