<html>
    <head>
        <title>{{ config('app.name', 'Laravel') }}</title>
        
        @vite(['resources/js/app.js', 'resources/css/app.css'])
        @inertiaHead
    </head>
    <body>
        @inertia
    </body>
</html>