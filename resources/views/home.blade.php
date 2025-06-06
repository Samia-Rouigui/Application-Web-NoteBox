<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f8f8;
        }
        
        .navbar {
            background-color: #f8f8f8;
            padding: 20px 0;
        }
        
        .navbar-brand {
            font-weight: bold;
            font-size: 24px;
            letter-spacing: 1px;
        }
        
        .nav-link {
            font-weight: 600;
            color: #000 !important;
            margin-left: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        
        
        .hero-section h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .hero-section h2 {
            font-size: 38px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .hero-section p {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: -30px;
        }
        
        .hero-image {
            width: 100%;
            height: auto;
            border-radius: 5px;
        }
        navbar {
      background-color: #333; /* Couleur de fond de la barre de navigation */
    }

    .navbar-brand img {
      height: 100px; /* Ajuste la taille du logo */
      width: auto;
    }

    /* Si tu veux enlever l'image de fond */
    .navbar {
      background-image: none;
    }
        
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
        <a class="navbar-brand" href="#">
                <img  src="{{ asset('images/logo.png') }}" alt="Logo">
              </a>
              
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">HOME</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">LOGIN</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="{{ route('signup') }}">SIGN UP</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <img src="{{ asset('images/home.jpg') }}" alt="" class="hero-image">
                </div>
                <div class="col-md-6">
                    <h1>Hi!</h1>
                    <h2>Bienvenue sur NoteBox.</h2>
                    <p>NoteBox est une application simple et pratique pour écrire, organiser et gérer vos notes facilement. Profitez d'une interface claire, rapide et sécurisée pour garder vos idées bien rangées.</p>
                </div>
            </div>
        </div>
        <div class="diagonal-bg"></div>
    </section>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation for smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>