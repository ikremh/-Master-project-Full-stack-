<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'الشرق لمواد البناء')</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #007BFF; 
            --dark-bg: #212529;
            --light-bg: #f8f9fa;
        }
        body { font-family: 'Cairo', sans-serif; background-color: var(--light-bg); }
        .navbar-custom { background-color: #ffffff; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        .footer-custom { background-color: var(--dark-bg); color: white; padding: 40px 0; }
        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
        .btn-primary:hover { background-color: #0056b3; border-color: #0056b3; }
        .cart-badge {
            position: absolute; top: 0; right: 0; padding: 3px 7px; border-radius: 50%;
            background-color: #dc3545; color: white; font-size: 0.75rem; font-weight: bold;
        }
    </style>

    @yield('styles')
</head>
<body>

    @include('layouts.navbar')

    <main class="py-4">
        @yield('content')
    </main>

    @include('layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
</body>
</html>