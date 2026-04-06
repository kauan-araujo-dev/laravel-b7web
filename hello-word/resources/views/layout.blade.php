<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title> @yield('title', 'Meu site')</title>
</head>

<body>
    <header><a href="{{Route('home_page')}}">Home</a> |
    <a href="{{Route('services_page')}}">Conheca nossos servicos</a> |
<a href="{{Route('contact_page')}}">Entre em contato</a></header>
    <hr>
        <main>
            @yield('content')
        </main>
        <hr>
        <section>
            @yield('info')
        </section>
    <hr>
    <footer>
        @includeWhen($mostrarRodape ?? false, 'footer')
    </footer>
</body>
</html>

