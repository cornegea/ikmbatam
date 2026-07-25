<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page_title', 'Dashboard') | SIMBA IKM</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body {
            background-color: #f8f9fa;
            overflow-x: hidden;
        }
        
    </style>
    
    @stack('styles')
</head>
<body>

    <div class="d-flex">
        @include('partials.sidebar')

        <div class="d-flex flex-column flex-grow-1" style="min-width: 0;">
            
            @include('partials.navbar')

            <main class="p-4 flex-grow-1 overflow-auto" style="height: calc(100vh - 75px);">
                @yield('content')
            </main>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>