<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title','Connexion')</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            /* Page épurée, pas de filigrane ni header */
            body { background:#f8fafc; }
            .card { background:#fff; border:1px solid #e5e7eb; border-radius:1rem; }
            .btn { display:inline-flex; align-items:center; justify-content:center; padding:.6rem .9rem; border-radius:.6rem }
            .btn-primary { background:#4f46e5; color:#fff }
            .btn-primary:hover { background:#4338ca }
            .inp { width:100%; border:1px solid #cbd5e1; border-radius:.6rem; padding:.6rem .75rem }
            .inp:focus { outline:none; box-shadow:0 0 0 3px rgba(99,102,241,.25); border-color:#6366f1 }
        </style>
        @stack('head')
    </head>
    <body class="min-h-screen grid place-items-center">
        <main class="w-full max-w-md mx-auto p-6">
            @yield('content')
        </main>
    </body>
</html>
