<!DOCTYPE html>
<html lang="en">
<head>
    @include('frontend.layouts.includes.init.head')
    <title>@yield('pageTitle')</title>
</head>
<body>
<main class="page-wrapper compact-wrapper" id="pageWrapper">
    <!-- Page sidebar start-->
    @include('frontend.layouts.includes.overalls.sidebar')

    <div class="overlay"></div>

    <!-- Page body wrapper -->
    <div class="page-body-wrapper">
        <!-- Page header start -->
        @include('frontend.layouts.includes.overalls.header')
        <!-- Page header end-->

        @yield('pageWrapper')

        <!-- Footer -->
        @include('frontend.layouts.includes.overalls.footer')
    </div>
</main>

@include('frontend.layouts.includes.init.scripts')
</body>
</html>
