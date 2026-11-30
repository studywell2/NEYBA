<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#35116F">

    <title>@yield('title', 'NEYBA')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="neyba-guest-app">

        <main class="neyba-guest-content">
            @yield('content')
        </main>

    </div>

</body>

</html>