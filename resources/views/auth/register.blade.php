@extends('layouts.app')

@section('title', 'Registrati — Nexa')

@section('content')
    <div class="container-page flex justify-center py-12">
        <div class="w-full max-w-lg">
            <div class="text-center">
                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-accent text-xl font-black text-ink">N</span>
                <h1 class="mt-4 text-2xl font-extrabold tracking-tight">Crea il tuo account</h1>
                <p class="mt-1 text-sm text-gray-500">Ordini più veloci, resi facili e offerte personalizzate.</p>
            </div>

            <div class="card mt-6 p-6 sm:p-8">
                <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="field-label">Nome e cognome</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                               autocomplete="name" class="field" placeholder="Mario Rossi" maxlength="80">
                        @error('name')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="email" class="field-label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                               autocomplete="email" class="field" placeholder="mario@esempio.it">
                        @error('email')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="password" class="field-label">Password</label>
                            <input id="password" name="password" type="password" required autocomplete="new-password"
                                   class="field" placeholder="Almeno 8 caratteri">
                            @error('password')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="field-label">Conferma password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required
                                   autocomplete="new-password" class="field" placeholder="Ripeti la password">
                        </div>
                    </div>

                    <button type="submit" class="btn-buy w-full py-3">Crea account</button>
                </form>

                <p class="mt-5 text-center text-sm text-gray-600">
                    Hai già un account? <a href="{{ route('login') }}" class="link font-semibold">Accedi</a>
                </p>
            </div>
        </div>
    </div>
@endsection
