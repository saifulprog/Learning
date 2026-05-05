<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>{{ config('app.name', 'Laravel') }}</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="{{ asset('frontend-asset/assets/favicon.ico') }}" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="{{ asset('frontend-asset/css/styles.css') }}" rel="stylesheet" />
    </head>
    <body>
        @includeIf('frontend.layouts.partial.header')

        <!-- Page Content-->
        <div class="container px-4 px-lg-5">
            @yield('front-content')
        </div>

        @includeIf('frontend.layouts.partial.footer')
        
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="{{ asset('frontend-asset/js/scripts.js') }}"></script>
    </body>
</html>
