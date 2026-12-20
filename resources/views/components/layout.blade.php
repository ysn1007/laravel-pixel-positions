<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pixel Positions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:ital,wght@0,100..600;1,100..600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-black text-white font-hankenGrotesk pb-20">
    <div class="px-10">
        <nav class="flex justify-between items-center p-4 border-b border-white/10">
            <div class="logo">
                <a href="/">
                    <img src="{{ Vite::asset('resources/images/logo.svg') }}" alt="">
                </a>
            </div>
            <div class="space-x-6 font-bold">
                <a href="#">Jobs</a>
                <a href="#">Careers</a>
                <a href="#">Saleries</a>
                <a href="#">Companies</a>
            </div>

            @auth
                <div class="space-x-6 font-bold flex">
                    <a href="jobs/create">Post a Job</a>
                    
                    <form method="POST" action="/logout">
                        @csrf
                        @method('DELETE')
                        <button>logut</button>
                    </form>
                    
                </div>  
            @endauth

            @guest
                <div class="space-x-6 font-bold">
                    <a href="/register">register</a>
                    <a href="/login">Login</a>
                </div>
            @endguest            
        </nav>
        <main class="mt-10 max-w-242 mx-auto">
            {{ $slot }}
        </main>

    </div>
</body>
</html>