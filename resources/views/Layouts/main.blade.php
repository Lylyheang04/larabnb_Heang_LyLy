<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>LaraBnb | @yield('title')</title>
        <!-- iconify cdn link -->
        <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
        @vite('resources/css/app.css')
    </head>
    <body class="pt-15 bg-gray-100">
        @include('Layouts.header')

        <div class="w-275 mx-auto py-8">
            @yield('content')
        </div>

        @include('Layouts.footer')
    </body>
</html>
