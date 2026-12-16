<!DOCTYPE html>
<html lang="en" data-gw-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function () {
            try {
                if (localStorage.getItem('gw_store_theme') === 'dark') {
                    document.documentElement.setAttribute('data-gw-theme', 'dark');
                }
            } catch (e) {}
        })();
    </script>
    <title>@yield('title', 'Godwin Furniture')</title>
    <link rel="icon" type="image/png" href="{{ asset('store/images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Jost:wght@300;400;500;600&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ vasset('store/css/style.css') }}">
    <link href="{{ vasset('assets/css/required-fields.css') }}" rel="stylesheet" type="text/css">
    @stack('styles')
</head>
<body class="@yield('body_class')">
    @yield('content')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>