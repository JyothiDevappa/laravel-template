
<!DOCTYPE html>
<html lang="en">

@include('layout.header')

<body>

    @include('layout.navbar')

    <main class="main">
        @yield('content')
    </main>

    @include('layout.footer')
    
</body>
</html>
