<nav class="nav-links" aria-label="Primary">
    @foreach ([
        'Home' => 'home',
        'Departments' => 'departments',
        'Services' => 'services',
        'Doctors' => 'doctors',
        'Blog' => 'blog.index',
        'Contact' => 'contact',
    ] as $label => $route)
        <a href="{{ route($route) }}"
            class="nav-links__link {{ request()->routeIs($route) ? 'is-active' : '' }}">{{ $label }}</a>
    @endforeach
</nav>
