<nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                </a>
                 <div>
        <img src="{{ asset('images/logo.png') }}"  alt="Logo" width="100" height="auto" alt="Logo" class="img-fluid">
    </div>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item"><a class="nav-link" href="{{ route('inicio') }}">Inicio</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('inicio') }}">Empresa</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('inicio') }}">Servicios</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('inicio') }}">Blog</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('inicio') }}">Contacto</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Acceso</a></li>
                    </ul>


                </div>
            </div>
        </nav>
