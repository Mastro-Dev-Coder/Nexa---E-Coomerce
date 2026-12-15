@extends('layouts.app')

@section('title', 'Accedi — Nexa')

@section('content')
    <div class="container-page flex justify-center py-12">
        <div class="w-full max-w-md">
            <div class="text-center">
                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-accent text-xl font-black text-ink">N</span>
                <h1 class="mt-4 text-2xl font-extrabold tracking-tight">Accedi a Nexa</h1>
                <p class="mt-1 text-sm text-gray-500">Ritrova i tuoi ordini e le tue recensioni.</p>
            </div>

            <div class="card mt-6 p-6 sm:p-8">
                <form action="{{ route('login.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="field-label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                               autocomplete="email" class="field" placeholder="mario@esempio.it">
                        @error('email')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="password" class="field-label">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               class="field" placeholder="••••••••">
                        @error('password')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                    </div>

                    <label class="flex items-center gap-2 text-sm text-gray-600">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-gray-300 text-ink focus:ring-ink">
                        Ricordami
                    </label>

                    <button type="submit" class="btn-buy w-full py-3">Accedi</button>
                </form>

                <div class="mt-5 rounded-xl bg-gray-50 p-3 text-xs text-gray-600">
                    <p class="font-semibold text-gray-700">Account demo</p>
                    <p class="mt-1">Cliente: demo@nexa.it · Password: password</p>
                    <p class="mt-1">Admin: admin@nexa.it · Password: password</p>
                </div>

                <p class="mt-5 text-center text-sm text-gray-600">
                    Non hai un account? <a href="{{ route('register') }}" class="link font-semibold">Registrati</a>
                </p>
            </div>
        </div>
    </div>
@endsection
