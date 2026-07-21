<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Agency Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

<div class="d-flex">

    <!-- Sidebar -->
    @include('partials.sidebar')

    <!-- Main Content -->
    <div class="flex-grow-1">

        <!-- Navbar -->
        @include('partials.navbar')

        <!-- Page Content -->
        <div class="container-fluid p-4">
            @yield('content')
        </div>

        <!-- Footer -->
        @include('partials.footer')

    </div>

</div>

</body>
</html>