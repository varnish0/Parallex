<div class="header-container">
    <button id="toggle-header" class="glass-btn toggle-left" title="Toggle Menu">
        <span class="line"></span>
        <span class="line"></span>
    </button>
    <header id="main-header" class="main-header glass-panel">
        <nav>
            <ul>
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Inicio</a></li>
                <li><a href="{{ route('aboutUs') }}" class="{{ request()->routeIs('aboutUs') ? 'active' : '' }}">Nosotros</a></li>
                <li><a href="{{ route('museum') }}" class="{{ request()->routeIs('museum') ? 'active' : '' }}">Colección</a></li>
                <li><a href="{{ route('booking') }}" class="{{ request()->routeIs('booking') ? 'active' : '' }}">Reservas</a></li>
                <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contacto</a></li>
                <li><a href="{{ route('usuario.login') }}" class="{{ request()->routeIs('usuario.login') ? 'active' : '' }}">Login</a></li>
            </ul>
        </nav>
    </header>
</div>
