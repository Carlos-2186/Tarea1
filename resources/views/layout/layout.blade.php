<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<footer>
        <p>Esta es la cabezera de la pagina</p>
    </footer>
    <header>
        <nav>
            <ul>
                
                <li><a href="/cursos">Cursos</a></li>
                <li><a href="/acerca">Acerca de nuestros servicios</a></li>
            </ul>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>Pagina de pie de pagina</p>
    </footer>
</body>
</html>