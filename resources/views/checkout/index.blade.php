@extends('layouts.app')

@section('title', 'Checkout — Nexa')

@section('content')
    <div class="container-page py-8">
        <nav class="flex items-center gap-2 text-xs text-gray-500" aria-label="Passaggi">
            <a href="{{ route('cart.index') }}" class="link">Carrello</a>
            <x-icon name="chevron-right" class="h-3 w-3" />
            <span class="font-semibold text-ink">Dati e pagamento</span>
            <x-icon name="chevron-right" class="h-3 w-3" />
            <span>Conferma</span>
        </nav>

        <h1 class="mt-3 text-2xl font-extrabold tracking-tight sm:text-3xl">Completa il tuo ordine</h1>
        <p class="mt-1 text-sm text-gray-500">Bastano pochi dati. Nessun addebito: questa è una demo.</p>

        <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST" class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_380px]">
            @csrf

            <div class="space-y-4">
                <section class="card p-5 sm:p-6">
                    <div class="flex items-center gap-2">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-ink text-xs font-bold text-white">1</span>
                        <h2 class="text-base font-bold">Contatti</h2>
                    </div>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="full_name" class="field-label">Nome e cognome</label>
                            <input id="full_name" name="full_name" type="text" required maxlength="120"
                                   value="{{ old('full_name', $user?->name) }}" class="field" placeholder="Mario Rossi" autocomplete="name">
                            @error('full_name')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="field-label">Email</label>
                            <input id="email" name="email" type="email" required maxlength="150"
                                   value="{{ old('email', $user?->email) }}" class="field" placeholder="mario@esempio.it" autocomplete="email">
                            @error('email')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="phone" class="field-label">Telefono</label>
                            <input id="phone" name="phone" type="tel" required maxlength="30"
                                   value="{{ old('phone') }}" class="field" placeholder="+39 333 1234567" autocomplete="tel">
                            @error('phone')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    @guest
                        <p class="mt-4 rounded-xl bg-gray-50 p-3 text-xs text-gray-600">
                            Hai un account? <a href="{{ route('login') }}" class="link font-medium">Accedi</a> per ritrovare i tuoi ordini.
                        </p>
                    @endguest
                </section>

                <section class="card p-5 sm:p-6">
                    <div class="flex items-center gap-2">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-ink text-xs font-bold text-white">2</span>
                        <h2 class="text-base font-bold">Indirizzo di consegna</h2>
                    </div>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="address" class="field-label">Indirizzo e numero civico</label>
                            <input id="address" name="address" type="text" required maxlength="200"
                                   value="{{ old('address') }}" class="field" placeholder="Via Roma 12" autocomplete="street-address">
                            @error('address')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="city" class="field-label">Città</label>
                            <input id="city" name="city" type="text" required maxlength="100"
                                   value="{{ old('city') }}" class="field" placeholder="Milano" autocomplete="address-level2">
                            @error('city')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="postal_code" class="field-label">CAP</label>
                                <input id="postal_code" name="postal_code" type="text" required maxlength="10"
                                       value="{{ old('postal_code') }}" class="field" placeholder="20100" autocomplete="postal-code">
                                @error('postal_code')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="country" class="field-label">Paese</label>
                                <select id="country" name="country" class="field" required>
                                    <option value="Italia" @selected(old('country', 'Italia') === 'Italia')>Italia</option>
                                </select>
                                @error('country')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </section>

                <section class="card p-5 sm:p-6">
                    <div class="flex items-center gap-2">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-ink text-xs font-bold text-white">3</span>
                        <h2 class="text-base font-bold">Metodo di pagamento</h2>
                    </div>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-gray-200 p-4 transition hover:border-gray-300 has-[:checked]:border-ink has-[:checked]:bg-gray-50 has-[:checked]:ring-1 has-[:checked]:ring-ink">
                            <input type="radio" name="payment_method" value="card" class="mt-1 h-4 w-4 border-gray-300 text-ink focus:ring-ink"
                                   @checked(old('payment_method', 'card') === 'card')>
                            <span>
                                <span class="flex items-center gap-2 text-sm font-semibold"><x-icon name="credit-card" class="h-4 w-4" /> Carta di credito</span>
                                <span class="mt-1 block text-xs text-gray-500">Pagamento simulato: nessun addebito reale.</span>
                            </span>
                        </label>
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-gray-200 p-4 transition hover:border-gray-300 has-[:checked]:border-ink has-[:checked]:bg-gray-50 has-[:checked]:ring-1 has-[:checked]:ring-ink">
                            <input type="radio" name="payment_method" value="cod" class="mt-1 h-4 w-4 border-gray-300 text-ink focus:ring-ink"
                                   @checked(old('payment_method') === 'cod')>
                            <span>
                                <span class="flex items-center gap-2 text-sm font-semibold"><x-icon name="banknote" class="h-4 w-4" /> Alla consegna</span>
                                <span class="mt-1 block text-xs text-gray-500">Paghi in contanti al corriere.</span>
                            </span>
                        </label>
                    </div>
                    @error('payment_method')<p class="mt-2 text-xs text-sale">{{ $message }}</p>@enderror

                    <div class="mt-4">
                        <label for="notes" class="field-label">Note per la consegna (facoltativo)</label>
                        <textarea id="notes" name="notes" rows="2" maxlength="500" class="field" placeholder="Citofono, piano, orari preferiti...">{{ old('notes') }}</textarea>
                        @error('notes')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                    </div>
                </section>
            </div>

            <aside class="lg:sticky lg:top-36 lg:self-start">
                <div class="card p-5">
                    <h2 class="text-sm font-bold uppercase tracking-wide text-gray-500">Riepilogo ordine</h2>

                    <ul class="mt-4 space-y-3">
                        @foreach ($lines as $line)
                            <li class="flex items-center gap-3">
                                <img src="{{ $line['product']->imageUrl() }}" alt="{{ $line['product']->name }}" class="h-14 w-14 rounded-lg bg-gray-50 object-cover">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-xs font-semibold">{{ $line['product']->name }}</p>
                                    <p class="text-[11px] text-gray-500">Q.tà {{ $line['quantity'] }}</p>
                                </div>
                                <span class="text-xs font-semibold">{{ \App\Support\Money::format($line['line_total']) }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="mt-4 space-y-2 border-t border-gray-100 pt-4 text-sm">
                        <div class="flex justify-between"><dt class="text-gray-600">Subtotale</dt><dd class="font-medium">{{ \App\Support\Money::format(app(\App\Support\Cart::class)->subtotal()) }}</dd></div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Spedizione</dt>
                            <dd class="font-medium">{{ app(\App\Support\Cart::class)->shipping() > 0 ? \App\Support\Money::format(app(\App\Support\Cart::class)->shipping()) : 'Gratuita' }}</dd>
                        </div>
                        <div class="flex justify-between border-t border-gray-100 pt-3 text-base">
                            <dt class="font-semibold">Totale</dt>
                            <dd class="font-extrabold">{{ \App\Support\Money::format(app(\App\Support\Cart::class)->total()) }}</dd>
                        </div>
                    </dl>

                    <button type="submit" form="checkout-form" class="btn-buy mt-4 w-full py-3">
                        Conferma ordine <x-icon name="arrow-right" class="h-4 w-4" />
                    </button>
                    <a href="{{ route('cart.index') }}" class="btn-outline mt-2 w-full py-2.5 text-sm">Torna al carrello</a>

                    <p class="mt-3 text-center text-[11px] leading-relaxed text-gray-500">
                        Confermando accetti i termini di vendita. I dati sono trattati secondo la privacy policy.
                    </p>
                </div>

                <div class="card mt-4 flex items-center gap-3 p-4">
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-emerald-50 text-emerald-700"><x-icon name="shield" class="h-4 w-4" /></span>
                    <p class="text-[11px] leading-relaxed text-gray-600">Connessione protetta. I dati di pagamento non vengono salvati.</p>
                </div>
            </aside>
        </form>
    </div>
@endsection
