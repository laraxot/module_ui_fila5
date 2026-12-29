<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <x-dynamic-component component="cms::head" />
    <body>
        @yield('content')
        <x-dynamic-component component="cms::foot" />
    </body>
</html>
