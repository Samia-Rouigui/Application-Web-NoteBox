<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NoteBox')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
        
        .navbar-brand img {
            height: 100px;
            width: auto;
        }
    </style>
    @yield('styles')
</head>
<body>
    @yield('content')
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
