<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login — {{ $settings['site_name'] ?? 'Bihar Private Detective Agency' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Nunito+Sans:opsz,wght@6..12,400;6..12,600;6..12,700;6..12,800&family=Onest:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[#F9FDF7] px-4 py-12 text-[#1F1F1F] antialiased">
    <main class="w-full max-w-md rounded-3xl border border-[#D8DDE1] border-t-4 border-t-[#1A685B] bg-white p-8 shadow-xl">
        <div class="mb-6 text-center">
            <h1 class="font-display text-2xl font-extrabold tracking-tight text-slate-950">Admin Sign In</h1>
            <p class="mt-1.5 text-sm text-slate-600">Manage leads, branding, email &amp; SEO settings</p>
        </div>

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', 'admin@example.com') }}"
                    required
                    autocomplete="username"
                    autocorrect="off"
                    autocapitalize="none"
                    spellcheck="false"
                    class="mt-1.5 block min-h-[48px] w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-indigo-600 focus:outline-none"
                >
                @error('email')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="mt-1.5 block min-h-[48px] w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-indigo-600 focus:outline-none"
                >
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-indigo-600">
                    <span>Remember me</span>
                </label>
                <a href="{{ route('landing') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">&larr; Back to Site</a>
            </div>

            <button type="submit" class="inline-flex min-h-[48px] w-full items-center justify-center rounded-full bg-[#1A685B] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#122F2A]">
                Sign In to Admin Panel
            </button>
        </form>
    </main>
</body>
</html>
