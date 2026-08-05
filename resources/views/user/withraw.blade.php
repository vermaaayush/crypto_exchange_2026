@extends('layouts.app')

@section('title', 'Withdraw Funds')
@section('page-title', 'Withdraw Funds')
@section('page-subtitle', 'Request a withdrawal from your balance')

@section('content')
    @php
        $authUser = $authenticatedUser ?? $user ?? null;
        if (!$authUser && session()->has('s_user')) {
            $authUser = \App\Models\User::find(session('s_user')['id']);
        }
        $btcPrice = app(\App\Services\CryptoPriceService::class)->cached();
        $cryptoUsd = ((float) ($authUser->btc_fund ?? 0) * $btcPrice) + (float) ($authUser->usdt_fund ?? 0);
        $balance = (float) ($authUser->balance ?? 0) + $cryptoUsd;
    @endphp

    @if (session('error'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-negative/30 bg-negative/10 px-4 py-3 text-sm text-negative">
            <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ session('error') }}</span>
        </div>
    @endif
    @if (session('success'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-positive/30 bg-positive/10 px-4 py-3 text-sm text-positive">
            <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid gap-5 lg:grid-cols-3">
        {{-- Form --}}
        <div class="lg:col-span-2 card p-6 sm:p-8">
            {{-- Method selector (UI context; backend stores destination + amount) --}}
            <label class="field-label">Withdrawal method</label>
            <div class="seg mb-6 mt-1" id="method-seg">
                <button type="button" class="seg-tab tab-active" data-method="Crypto" data-label="Wallet address" data-ph="Enter your wallet address">
                    <x-icon name="wallet" class="h-4 w-4"/> Crypto
                </button>
                <button type="button" class="seg-tab" data-method="Bank" data-label="Account / IBAN" data-ph="Enter account number or IBAN">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M4 10h16M5 10l7-6 7 6M6 10v11M18 10v11M10 10v11M14 10v11"/></svg>
                    Bank
                </button>
                <button type="button" class="seg-tab" data-method="Card" data-label="Card number" data-ph="Enter your card number">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="M3 10h18"/></svg>
                    Card
                </button>
            </div>

            <form action="/add_withrawal" method="post" class="space-y-5" id="withdraw-form">
                @csrf
                {{-- Amount --}}
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="amount" class="field-label mb-0">Amount (USDT)</label>
                        <button type="button" id="max-btn" class="text-xs font-semibold text-primary hover:underline">Max</button>
                    </div>
                    <input type="number" step="0.01" min="1" name="amount" id="amount" placeholder="0.00"
                           class="input tnum text-lg" required>
                    <p id="amount-error" class="mt-1.5 hidden text-xs text-negative">Amount exceeds your available balance.</p>
                </div>

                <input type="hidden" name="method" id="withdrawal_method" value="Crypto">

                {{-- Crypto Details --}}
                <div id="crypto-fields" class="space-y-4 field-group">
                    <div>
                        <label for="network" class="field-label">Network</label>
                        <select name="network" id="network" class="input">
                            <option value="TRC20">TRC20 (Tron)</option>
                            <option value="ERC20">ERC20 (Ethereum)</option>
                            <option value="BEP20">BEP20 (Binance Smart Chain)</option>
                            <option value="BTC">BTC (Bitcoin)</option>
                        </select>
                    </div>
                    <div>
                        <label for="wallet_address" class="field-label">Wallet Address</label>
                        <input type="text" name="wallet_address" id="wallet_address" placeholder="Enter your wallet address" class="input">
                    </div>
                </div>

                {{-- Bank Details --}}
                <div id="bank-fields" class="space-y-4 hidden field-group">
                    <div>
                        <label for="bank_name" class="field-label">Bank Name</label>
                        <input type="text" name="bank_name" id="bank_name" placeholder="Enter your bank name" class="input">
                    </div>
                    <div>
                        <label for="account_name" class="field-label">Account Holder Name</label>
                        <input type="text" name="account_name" id="account_name" placeholder="Enter account holder name" class="input">
                    </div>
                    <div>
                        <label for="account_number" class="field-label">Account Number</label>
                        <input type="text" name="account_number" id="account_number" placeholder="Enter account number" class="input">
                    </div>
                    <div>
                        <label for="swift_iban" class="field-label">SWIFT / IBAN</label>
                        <input type="text" name="swift_iban" id="swift_iban" placeholder="Enter SWIFT or IBAN code" class="input">
                    </div>
                </div>

                {{-- Card Details --}}
                <div id="card-fields" class="space-y-4 hidden field-group">
                    <div>
                        <label for="cardholder_name" class="field-label">Cardholder Name</label>
                        <input type="text" name="cardholder_name" id="cardholder_name" placeholder="Enter cardholder name" class="input">
                    </div>
                    <div>
                        <label for="card_number" class="field-label">Card Number</label>
                        <input type="text" name="card_number" id="card_number" placeholder="Enter card number" class="input">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="expiry_date" class="field-label">Expiry Date</label>
                            <input type="text" name="expiry_date" id="expiry_date" placeholder="MM/YY" class="input">
                        </div>
                        <div>
                            <label for="cvv" class="field-label">CVV</label>
                            <input type="text" name="cvv" id="cvv" placeholder="123" class="input">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-gradient w-full py-3 text-[15px]" id="submit-btn">Request withdrawal</button>
                <p class="text-center text-xs text-faint">Withdrawals are reviewed and processed within 1–24 hours.</p>
            </form>
        </div>

        {{-- Balance card --}}
        <div class="relative overflow-hidden rounded-3xl p-6 bg-brand-gradient shadow-glow-lg h-fit">
            <div class="absolute -top-12 -right-10 h-40 w-40 rounded-full bg-white/15 blur-2xl"></div>
            <p class="text-white/80 text-sm font-medium">Available balance</p>
            <p class="tnum text-white text-3xl sm:text-4xl font-display font-extrabold mt-2">{{ number_format($balance, 2) }} USDT</p>
            <div class="mt-6 space-y-3 text-sm text-white/85">
                <div class="flex items-center gap-2"><x-icon name="shield" class="h-4 w-4"/> Secured & insured custody</div>
                <div class="flex items-center gap-2"><x-icon name="transfer" class="h-4 w-4"/> Fast global settlement</div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var balance = {{ $balance }};
        var seg = document.getElementById('method-seg');
        var amount = document.getElementById('amount');
        var amountErr = document.getElementById('amount-error');
        var form = document.getElementById('withdraw-form');

        // Method switch adjusts visible field groups
        var methodInput = document.getElementById('withdrawal_method');
        
        // Initial setup for required attributes
        document.getElementById('crypto-fields').querySelectorAll('input, select').forEach(function(input) { input.setAttribute('required', 'required'); });

        seg.querySelectorAll('[data-method]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                seg.querySelectorAll('[data-method]').forEach(function (b) { b.classList.remove('tab-active'); });
                btn.classList.add('tab-active');
                
                var method = btn.getAttribute('data-method');
                methodInput.value = method;
                
                // Hide all and remove required
                document.querySelectorAll('.field-group').forEach(function(el) {
                    el.classList.add('hidden');
                    el.querySelectorAll('input, select').forEach(function(input) { input.removeAttribute('required'); });
                });
                
                // Show selected and add required
                var activeGroup = document.getElementById(method.toLowerCase() + '-fields');
                if (activeGroup) {
                    activeGroup.classList.remove('hidden');
                    activeGroup.querySelectorAll('input, select').forEach(function(input) { input.setAttribute('required', 'required'); });
                }
            });
        });

        // Max button
        document.getElementById('max-btn').addEventListener('click', function () {
            amount.value = balance.toFixed(2);
            amountErr.classList.add('hidden');
        });

        // Client-side balance guard (server also enforces)
        function overBalance() { return parseFloat(amount.value || '0') > balance; }
        amount.addEventListener('input', function () { amountErr.classList.toggle('hidden', !overBalance()); });
        form.addEventListener('submit', function (e) {
            if (overBalance()) { e.preventDefault(); amountErr.classList.remove('hidden'); amount.focus(); }
        });
    })();
</script>
@endpush
