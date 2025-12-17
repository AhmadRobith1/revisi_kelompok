<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login - MUA Ainun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* ===============================
           BACKGROUND SENADA DASHBOARD
        ================================ */
        body {
            background: linear-gradient(135deg, #fce4ec, #f8bbd0, #f48fb1);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
        }

        /* ===============================
           LOGIN CARD
        ================================ */
        .login-card {
            width: 360px;
            background: #ffffffcc;
            backdrop-filter: blur(4px);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
            animation: fadeIn 0.6s ease;
        }

        .login-title {
            font-weight: 700;
            font-size: 1.6rem;
            color: #d81b60;
        }

        /* ===============================
           INPUT FIELD
        ================================ */
        .form-control {
            border-radius: 10px;
            padding: 10px 12px;
        }

        /* ===============================
           BUTTON THEME
        ================================ */
        .btn-pink {
            background: linear-gradient(135deg, #ec407a, #d81b60);
            border: none;
            border-radius: 10px;
            color: white;
            padding: 10px 0;
            font-weight: 600;
            transition: 0.25s ease;
        }

        .btn-pink:hover {
            opacity: 0.88;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(216, 27, 96, 0.3);
        }

        /* ===============================
           ANIMASI MASUK
        ================================ */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="login-card">

        <h4 class="text-center login-title mb-4">Login</h4>

        <?php if (isset($_SESSION['error'])) : ?>
            <div class="alert alert-danger p-2 text-center">
                <?= $_SESSION['error'];
                unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="index.php?action=loginProcess" method="POST">

            <div class="form-group mb-3">
                <label class="mb-1">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
            </div>

            <div class="form-group mb-2">
                <label class="mb-1">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-pink w-100 mt-3">Login</button>

        </form>

    </div>

</body>

</html>
