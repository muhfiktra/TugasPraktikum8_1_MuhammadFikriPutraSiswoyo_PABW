<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Stack styles dari view --}}
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-light bg-light mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">Dashboard</span>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

{{-- jQuery --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

{{-- Stack scripts dari view --}}
@stack('scripts')

</body>
</html>
