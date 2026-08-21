<x-ui.guest-layout title="Admin Login">
    <div class="mx-auto w-full max-w-md">
        <div class="mb-8 text-center">
            <span class="brand__mark mx-auto mb-4">+</span>
            <h1 class="text-2xl">{{ \App\Models\Setting::get('site.name') }}</h1>
            <p class="mt-1 text-sm text-content-muted">Sign in to the CMS control panel</p>
        </div>

        <form method="POST" action="{{ route('admin.login.store') }}" class="card space-y-5 p-6 sm:p-8">
            @csrf

            @if ($errors->any())
                <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
            @endif

            <div class="field">
                <label class="field__label" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                    autocomplete="username" placeholder="admin@example.com" class="input" />
            </div>

            <div class="field">
                <label class="field__label" for="password">Password</label>
                <input id="password" name="password" type="password" required
                    autocomplete="current-password" placeholder="••••••••" class="input" />
            </div>

            <label class="inline-flex cursor-pointer items-center gap-2.5 select-none">
                <input type="checkbox" name="remember" class="checkbox" />
                <span class="text-sm font-medium text-content-strong">Remember me</span>
            </label>

            <button type="submit" class="btn btn--primary w-full">Sign In</button>
        </form>

        <p class="mt-6 text-center text-xs text-content-muted">
            Seeded credentials: admin@example.com / password (or ADMIN_PASSWORD env)
        </p>
    </div>
</x-ui.guest-layout>
