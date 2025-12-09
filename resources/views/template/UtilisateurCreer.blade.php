<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Accueil - Gestion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        body {
            background: linear-gradient(to bottom right, #000000, #2b2b2b);
            color: white;
            overflow-x: hidden;
        }
        /* --- Sidebar --- */
        #sidebar {
            position: fixed;
            left: 20px;
            top: 120px;
            width: 190px;
            padding: 20px;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.4);
            transition: all 0.3s ease;
        }
        #sidebar a {
            display: block;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 8px;
            color: #ffcc00;
            font-weight: 500;
            text-decoration: none;
        }
        #sidebar a:hover {
            background: rgba(255,255,255,0.12);
            transform: translateX(5px);
        }

        /* --- Content animation --- */
        .page-section {
            opacity: 0;
            transform: translateX(60px);
            transition: all 0.7s ease;
        }
        .page-section.show {
            opacity: 1;
            transform: translateX(0);
        }

        /* --- Search bar --- */
        #searchBar {
            width: 350px;
            padding: 8px 14px;
            border-radius: 10px;
            border: none;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px;
        }
        .logo {
            font-size: 26px;
            font-weight: bold;
            color: #ffcc00;
        }
        /* Image section */
        .hero-img {
            display: block;
            margin: 20px auto;
            width: 260px;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header>
        <div class="logo"><i class="fa-solid fa-layer-group"></i> DoucSoft</div>
        <input type="text" id="searchBar" placeholder="Rechercher...">
    </header>

    <!-- SIDEBAR -->
    <nav id="sidebar">
        <a href="#" onclick="loadSection('dashboard')"><i class="fa-solid fa-house"></i> Accueil</a>
        <a href="#" onclick="loadSection('users')"><i class="fa-solid fa-users"></i> Utilisateurs</a>
        <a href="#" onclick="loadSection('jobs')"><i class="fa-solid fa-briefcase"></i> Offres</a>
        <a href="#" onclick="loadSection('candidatures')"><i class="fa-solid fa-file"></i> Candidatures</a>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="container" style="margin-left: 250px; margin-top: 40px;">
        <img src="img/hero.png" class="hero-img" alt="Illustration" />

        <div id="contentArea">
            <div id="dashboard" class="page-section">
                <h1>Bienvenue sur la plateforme de gestion</h1>
                <p>Choisissez une option dans le menu à gauche.</p>
            </div>
            <div id="users" class="page-section" style="display:none;">
                <h1>Gestion des utilisateurs</h1>
                <p>Section utilisateurs...</p>
            </div>
            <div id="jobs" class="page-section" style="display:none;">
                <h1>Gestion des offres</h1>
            </div>
            <div id="candidatures" class="page-section" style="display:none;">
                <h1>Gestion des candidatures</h1>
            </div>
        </div>
    </main>

    <script>
        function loadSection(id) {
            document.querySelectorAll('.page-section').forEach(sec => {
                sec.style.display = 'none';
                sec.classList.remove('show');
            });

            const el = document.getElementById(id);
            el.style.display = 'block';
            setTimeout(() => el.classList.add('show'), 50);
        }
    </script>
</body>
</html>
