<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Distribusi Barang</title>

    <link rel="icon" href="{{ asset('logo-kabupaten.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('logo-kabupaten.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #00b4d8, #0096c7);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            flex-direction: column;
            overflow: hidden;
            position: relative;
            animation: bgMove 10s infinite alternate ease-in-out;
        }

        @keyframes bgMove {
            0% { background: linear-gradient(135deg, #00b4d8, #0096c7); }
            100% { background: linear-gradient(135deg, #0096c7, #023e8a); }
        }

        /* HEADER KIRI ATAS */
        .header {
            position: absolute;
            top: 20px;
            left: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            opacity: 0;
            animation: fadeSlideDown 1.2s ease forwards;
        }

        .header img {
            width: 60px;
            height: auto;
        }

        .header h2 {
            color: #fff;
            font-size: 17px;
            line-height: 1.3;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }

        /* TITLE */
        .title {
            color: #fff;
            text-align: center;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 25px;
            text-shadow: 1px 2px 3px rgba(0,0,0,0.2);
            opacity: 0;
            animation: fadeInUp 1.5s ease forwards;
        }

        .sidibar {
            font-size: 36px;
            font-weight: 800;
            color: #FFD700;
            letter-spacing: 2px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 6px rgba(0,0,0,0.3);
            animation: fadeInUp 1.2s ease forwards;
        }

        /* BOX LOGIN */
        .login-box {
            background-color: #fff;
            padding: 40px 35px;
            border-radius: 15px;
            width: 360px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
            text-align: center;
            transform: translateY(30px);
            opacity: 0;
            animation: fadeUpBox 1.2s ease forwards 0.8s;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeSlideDown {
            from { opacity: 0; transform: translateY(-15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeUpBox {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-box h3 {
            margin-bottom: 25px;
            font-size: 22px;
            color: #0077b6;
            position: relative;
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            font-weight: 600;
            display: block;
            margin-bottom: 6px;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 10px 40px 10px 15px;
            border-radius: 25px;
            border: 1.5px solid #ccc;
            font-size: 14px;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #00b4d8;
            box-shadow: 0 0 6px rgba(0,180,216,0.4);
            outline: none;
        }

        .form-group i {
            position: absolute;
            right: 15px;
            top: 36px;
            cursor: pointer;
            color: #777;
        }

        .login-button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, #00b4d8, #0077b6);
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-button:hover {
            background: linear-gradient(90deg, #0096c7, #023e8a);
            transform: translateY(-2px);
        }

        /* FOOTER */
        footer {
            position: absolute;
            bottom: 15px;
            left: 25px;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            opacity: 0;
            animation: fadeInUp 1s ease forwards 1.5s;
        }

        /* RESPONSIVE */
        @media (max-width: 480px) {
            .login-box {
                width: 85%;
                padding: 30px 25px;
            }
            .title {
                font-size: 22px;
            }
            .header {
                flex-direction: column;
                top: 15px;
                left: 15px;
                align-items: flex-start;
            }
            .header h2 {
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <img src="{{ asset('logo-kabupaten.png') }}" alt="Logo Kabupaten Jombang">
        <h2>Dinas Komunikasi dan Informatika<br>Kabupaten Jombang</h2>
    </div>

    <!-- TITLE -->
    <div class="title">
        <div class="sidibar ">SIDIBAR</div>
        Selamat Datang!<br>
        Di Sistem Distribusi Barang Habis Pakai
    </div>

    <!-- LOGIN BOX -->
    <div class="login-box">
        <h3>Login</h3>
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nip_pegawai">NIP</label>
                <input type="text" id="nip_pegawai" name="nip_pegawai" placeholder="Masukkan NIP Anda" required
                    oninput="this.value = this.value.replace(/[^0-9]/g, '');">
            </div>
            <div class="form-group">
                <label for="password">Sandi</label>
                <input type="password" id="password" name="password" placeholder="Masukkan sandi Anda" required>
                <i class="fa-solid fa-eye" id="togglePassword"></i>
            </div>
            <button type="submit" class="login-button">Masuk</button>
        </form>
    </div>

    <!-- FOOTER -->
    <footer>
        © 2025 KOMINFO JOMBANG. All rights reserved.
    </footer>

    <script>
        const togglePassword = document.getElementById("togglePassword");
        const passwordInput = document.getElementById("password");

        togglePassword.addEventListener("click", function () {
            const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
            passwordInput.setAttribute("type", type);
            this.classList.toggle("fa-eye");
            this.classList.toggle("fa-eye-slash");
        });
    </script>

</body>
</html>
