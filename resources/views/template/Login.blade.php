<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>

        <link rel="icon" type="image" href="{{ asset('assets/img/image1.jpg') }}">

       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #f32e2eff, #fcd03eff, #ff9966, #ffd26f);
            background-size: 300% 300%;
            animation: gradientBG 10s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: "Poppins", sans-serif;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .card {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 18px;
            padding: 35px;
            color: #fff;
            width: 400px;
        }

        .input-group-text {
            background: none;
            border: none;
            color: white;
        }

        input.form-control {
            background: rgba(255, 255, 255, 0.45);
            border-radius: 10px;
            color: #fff;
        }

        input::placeholder {
            color: #f2f2f2;
            opacity: 0.8;
        }

        .btn-login {
            background: #ff0404ff;
            color: #fff;
            border-radius: 25px;
            padding: 10px;
            width: 100%;
            border: none;
        }

        .btn-login:hover {
            background: #646463ff;
        }

        .logo{
            
        }
    </style>

</head>

<body class="d-flex justify-content-center align-items-center vh-100">

    <div class="text-center">

        <!-- LOGO -->
        <div class="mb-4">
            <img src="{{ asset('assets/img/logo.png') }}" 
                 alt="Logo" 
                 style="width:120px;">
        </div>

        <!-- CARD LOGIN -->
        <div class="card shadow-lg p-4" style="width: 350px;">
            <h3 class="mb-4 fw-bold">CONNEXION</h3>
            <!-- MON FORMULAIRE-->

             <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="input-group mb-3">
                <span class="input-group-text">
                    <i class="fa fa-user"></i>
                </span>
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text">
                    <i class="fa fa-lock"></i>
                </span>
                <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
            </div>

            <button class="btn-login mt-3" type="submit">Se connecter</button>

            <p class="mt-3">
                <a href="#" class="text-white-50" style="text-decoration:none;">Mot de passe oublié ?</a>
            </p>
        </form>
    </div>
        </div>

    </div>

        

</body>
</html>
