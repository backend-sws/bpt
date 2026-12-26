@extends('admin.layouts.app')

@section('title', 'Admin Profile & Password')
@section('heading', 'Admin Profile & Password')

@section('content')
    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Update Name & Login Email -->
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs sm:p-8">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="font-display text-lg font-bold text-slate-950">Account Name &amp; Login Email</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Update your admin display name or change the email address used to log into this panel.
                </p>
            </div>

            <form action="{{ route('admin.profile.update') }}" method="POST" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="profile_name" class="block text-sm font-semibold text-slate-700">Admin Name</label>
                    <input
                        type="text"
                        id="profile_name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        autocomplete="name"
                        class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-[#1A685B] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="profile_email" class="block text-sm font-semibold text-slate-700">Admin Login Email</label>
                    <input
                        type="email"
                        id="profile_email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        autocomplete="email"
                        class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-[#1A685B] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="current_password_for_email" class="block text-sm font-semibold text-slate-700">
                        Current Password <span class="font-normal text-slate-500">(required if changing email)</span>
                    </label>
                    <input
                        type="password"
                        id="current_password_for_email"
                        name="current_password_for_email"
                        autocomplete="current-password"
                        placeholder="Enter current password to confirm email change"
                        class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-[#1A685B] focus:outline-none"
                    >
                </div>

                <button
                    type="submit"
                    class="inline-flex min-h-[46px] w-full items-center justify-center rounded-xl bg-[#1A685B] px-6 py-2.5 text-sm font-bold text-white transition hover:bg-[#122F2A] sm:w-auto"
                >
                    Save Name &amp; Email
                </button>
            </form>
        </section>

        <!-- Change Password -->
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs sm:p-8">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="font-display text-lg font-bold text-slate-950">Change Password</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Choose a strong password (minimum 8 characters) to keep your admin panel secure.
                </p>
            </div>

            <form action="{{ route('admin.profile.password') }}" method="POST" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-sm font-semibold text-slate-700">Current Password</label>
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        required
                        autocomplete="current-password"
                        class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-[#1A685B] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="new_password" class="block text-sm font-semibold text-slate-700">New Password</label>
                    <input
                        type="password"
                        id="new_password"
                        name="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Minimum 8 characters"
                        class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-[#1A685B] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="new_password_confirmation" class="block text-sm font-semibold text-slate-700">Confirm New Password</label>
                    <input
                        type="password"
                        id="new_password_confirmation"
                        name="password_confirmation"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Re-enter new password"
                        class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-[#1A685B] focus:outline-none"
                    >
                </div>

                <button
                    type="submit"
                    class="inline-flex min-h-[46px] w-full items-center justify-center rounded-xl bg-[#122F2A] px-6 py-2.5 text-sm font-bold text-white transition hover:bg-[#1A685B] sm:w-auto"
                >
                    Update Password
                </button>
            </form>
        </section>
    </div>
@endsection
