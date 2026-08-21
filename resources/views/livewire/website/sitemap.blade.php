<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">Sitemap</h1>

        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Main Pages</h2>
            <ul class="space-y-2">
                <li><a href="{{ route('home') }}" class="text-primary hover:underline">Home</a></li>
                <li><a href="{{ route('about') }}" class="text-primary hover:underline">About</a></li>
                <li><a href="{{ route('departments') }}" class="text-primary hover:underline">Departments</a></li>
                <li><a href="{{ route('services') }}" class="text-primary hover:underline">Services</a></li>
                <li><a href="{{ route('doctors') }}" class="text-primary hover:underline">Doctors</a></li>
                <li><a href="{{ route('blog.index') }}" class="text-primary hover:underline">Blog</a></li>
                <li><a href="{{ route('packages') }}" class="text-primary hover:underline">Health Packages</a></li>
                <li><a href="{{ route('careers') }}" class="text-primary hover:underline">Careers</a></li>
                <li><a href="{{ route('contact') }}" class="text-primary hover:underline">Contact</a></li>
            </ul>
        </div>

        @if(count($departments))
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Departments ({{ count($departments) }})</h2>
            <ul class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                @foreach($departments as $dept)
                <li><a href="{{ route('departments.show', $dept['slug']) }}" class="text-primary hover:underline text-sm">{{ $dept['name'] }}</a></li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(count($services))
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Services ({{ count($services) }})</h2>
            <ul class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                @foreach($services as $svc)
                <li><a href="{{ route('services.show', $svc['slug']) }}" class="text-primary hover:underline text-sm">{{ $svc['title'] }}</a></li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(count($doctors))
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Doctors ({{ count($doctors) }})</h2>
            <ul class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                @foreach($doctors as $doc)
                <li><a href="{{ route('doctors.show', $doc['slug']) }}" class="text-primary hover:underline text-sm">{{ $doc['name'] }}</a></li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(count($posts))
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Blog Posts ({{ count($posts) }})</h2>
            <ul class="space-y-1">
                @foreach($posts as $post)
                <li><a href="{{ route('blog.show', $post['slug']) }}" class="text-primary hover:underline text-sm">{{ $post['title'] }}</a></li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(count($careers))
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Career Openings ({{ count($careers) }})</h2>
            <ul class="space-y-1">
                @foreach($careers as $career)
                <li><a href="{{ route('careers.show', $career['slug']) }}" class="text-primary hover:underline text-sm">{{ $career['title'] }}</a></li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(count($packages))
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Health Packages ({{ count($packages) }})</h2>
            <ul class="space-y-1">
                @foreach($packages as $pkg)
                <li><a href="{{ route('packages.show', $pkg['slug']) }}" class="text-primary hover:underline text-sm">{{ $pkg['name'] }}</a></li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</div>
