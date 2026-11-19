<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <link rel="icon" href="{{ asset('assets/img/image1.jpg') }}">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: Poppins;
            background: #f5f5f5;
            transition: .3s;
        }

        body.dark {
            background: #1c1c1c;
            color: white;
        }

        /* LOGO */
.logo-box {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
}

    .logo-img {
        width: 200px;
        height: 200px;
        margin-left: 120px;
        object-fit: contain;
    }

    body.dark .logo-box {
        background: rgba(0, 0, 0, 0.4);
    }
        /* SIDEBAR */
        .sidebar {
            height: auto;                  
            width: 170px; 
            background: rgba(255, 0, 0, 0.08);
            backdrop-filter: blur(5px);
            border-radius: 20px;
            padding: 20px 10px;
            position: fixed;
            top: 150px;
            left: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 25px;
            transition: 0.3s;
        }

        /* SIDEBAR */
        .sidebar {
            height: auto;                  
            width: 170px; 
            background: rgba(255, 0, 0, 0.08);
            backdrop-filter: blur(5px);
            border-radius: 20px;
            padding: 20px 10px;
            position: fixed;
            top: 150px;
            left: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 25px;
            transition: 0.3s;
        }

        .sidebar a {
            font-size: 20px;
            color: #333;
            transition: 0.2s;
            text-decoration: none !important;
        }

        body.dark .sidebar a {
            color: #fff;
        }

        .sidebar a i {
            font-size: 20px;
            color: #ffc300;     
        }

        .sidebar a:hover {
            transform: scale(1.25);
            color: #fceb04ff;
        }

        /* CARTE + ANIMATION */
        .content {
            margin-left: 130px;
            padding: 30px;
            animation: slide 0.6s ease-out;
        }

        @keyframes slide {
            from { opacity: 0; transform: translateX(50px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        /* BARRE DE RECHERCHE */
        .search-bar {
            width: 350px;
            border-radius: 25px;
            padding-left: 40px;
            background: #f5f5f5;
            border: 1px solid #ddd;
            transition: 0.2s;
        }

        

        .search-bar:focus {
            background: white;
            border-color: #d62828;
            box-shadow: 0 0 6px rgba(214, 40, 40, 0.4);
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 10px;
            color: #999;
        }

        body.dark .search-bar {
            background: #2d2d2d;
            color: white;
            border: 1px solid #444;
        }

        body.dark .search-icon {
            color: #ccc;
        }

        /* MODE SOMBRE SWITCH */
        #modeToggle {
            cursor: pointer;
            font-size: 22px;
        }

        .sidebar button {
            background: none;
            border: none;
            font-size: 20px;
            color: #333;
            transition: 0.2s;
        }

        body.dark .sidebar button {
            color: #fff;
        }

        .sidebar button i {
            color: #ffc300;
        }

        .sidebar button:hover {
            transform: scale(1.25);
            color: #fceb04ff;
        }

    /* ****** Messages session connexion****** */
        .alert {
                animation: fadeSlide 0.5s ease-out;
            }

            @keyframes fadeSlide {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            body.dark .bg-white {
                background-color: #2d2d2d !important;
                color: white;
            }

            /* ===== BLOC BIENVENUE UTILISATEUR ===== */
.user-welcome-wrapper {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 15px;
}

    .user-welcome {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(6px);
        border-radius: 12px;
        padding: 8px 18px;
        width: fit-content;
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.12);
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .user-welcome i {
        color: #28a745;
    }

    .user-welcome .role-badge {
        background: #ff0000ff;
        color: white;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
    }

    /* MODE SOMBRE */
    body.dark .user-welcome {
        background: rgba(45, 45, 45, 0.9);
        color: white;
    }
    .user-welcome {
    animation: fadeSlide 0.5s ease-out;
    }

    @keyframes fadeSlide {
        from {
            opacity: 0;
            transform: translateY(-8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    </style>

    @yield('styles')
</head>

<body>

<!-- LOGO -->
    <div class="logo-box text-center mb-3">
        <img src="{{asset('assets/img/logo.png') }}" class="logo-img" alt="Logo">
    </div>

<!-- SIDEBAR -->
<div class="sidebar">

    <a href="{{ route('template.PageAccueil') }}">
        <i class="fa-solid fa-house"></i>
        <span>Accueil</span>
    </a>

    <a href="{{ route('formulaires.index') }}">
        <i class="fa-duotone fa-solid fa-file-pen"></i>
        <span>formulaires</span>
    </a>

    @auth
    @if(auth()->user()->isDirecteur()) 
        <a href="{{ route('utilisateurs.index') }}">
            <i class="fa-solid fa-users"></i>
            <span>Utilisateurs</span>
        </a>
    @endif
    @endauth


    @auth
    <form action="{{ route('logout') }}" method="POST" class="mt-3">
        @csrf
        <button type="submit" class="btn btn-danger btn-sm w-100">
            <i class="fa-solid fa-right-from-bracket"></i> Quitter
        </button>
    </form>
    @endauth


</div>

<!-- CONTENU -->
<div class="content">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="position-relative">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input id="searchInput" class="form-control search-bar" placeholder="Rechercher...">
        </div>

        <i id="modeToggle" class="fa fa-moon fs-4" style="cursor:pointer"></i>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa fa-ban"></i> {{ session('error') }}
    </div>
    @endif


    @auth
     @auth
        <div class="user-welcome-wrapper">
            <div class="user-welcome">
                <i class="fa-solid fa-circle-check"></i>
                Bienvenue
                <strong>{{ Auth::user()->nom }} {{ Auth::user()->prenom }}</strong>
                <span class="role-badge">
                   <strong> {{ Auth::user()->role->role_nom }}</strong>
                </span>
            </div>
        </div>
    @endauth
    @endauth


    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
   // MODE SOMBRE / CLAIR
    const toggle = document.getElementById("modeToggle");

    toggle.addEventListener("click", () => {
        document.body.classList.toggle("dark");

        if (document.body.classList.contains("dark")) {
            toggle.classList.replace("fa-moon", "fa-sun");
        } else {
            toggle.classList.replace("fa-sun", "fa-moon");
        }
    });

    // Animation balayage quand un lien sidebar est cliqué
    document.querySelectorAll(".sidebar a").forEach(link => {
        link.addEventListener("click", () => {
            document.querySelector(".content").style.animation = "none";
            setTimeout(() => {
                document.querySelector(".content").style.animation = "slide 0.6s ease-out";
            }, 10);
        });
    });
</script>

</script>
@yield('scripts')

</body>
</html>
