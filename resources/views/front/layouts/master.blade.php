@include('front.layouts.header')

<body>

    @include('front.layouts.navbar')
    @include('front.layouts.sidebar')

    <main id="main" class="main">
        @yield('content')
    </main>

@include('front.layouts.footer')

@yield('scripts')
</body>

</html>
