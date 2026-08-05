@extends('layouts.app')

@section('title', 'Account Activation')
@section('page-title', 'Account Activation')
@section('page-subtitle', 'Activate your account to unlock all features')

@section('content')
<div class="max-w-2xl mx-auto mt-10">
    <div class="card p-6 sm:p-10 border border-primary/20 bg-white/50 backdrop-blur-xl shadow-glow-sm relative overflow-hidden rounded-3xl">
        <div class="absolute -top-16 -right-10 h-48 w-48 rounded-full bg-primary/5 blur-2xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-1/3 h-32 w-32 rounded-full bg-primary/5 blur-xl pointer-events-none"></div>

        <div class="relative z-10 text-center space-y-6">
            @if($u_info->activation_status == 1)
                <div class="inline-flex h-20 w-20 items-center justify-center rounded-full bg-positive/10 text-positive mb-2 shadow-inner">
                    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h2 class="text-3xl font-display font-bold text-content tracking-tight">Account Activated</h2>
                <p class="text-muted mt-2">Your account has been fully activated and you can now access all features, including withdrawals and transfers.</p>
                <div class="mt-8">
                    <a href="/dashboard" class="btn-primary w-full py-4 text-lg font-bold rounded-xl block text-center">Return to Dashboard</a>
                </div>
            @else
                <div class="inline-flex h-20 w-20 items-center justify-center rounded-full bg-primary/10 text-primary mb-2 shadow-inner">
                    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                
                <h2 class="text-3xl font-display font-bold text-content tracking-tight">Activation Pending!!!</h2>
            
            <div class="h-px w-full bg-gradient-to-r from-transparent via-line to-transparent my-6"></div>

            <div class="space-y-4 text-left">
                <div class="flex items-start gap-3">
                    <div class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-positive/20 text-positive">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <p class="text-content font-medium">A transactional deposit of $500 will be placed into the platform to cover account setup and administrative charges.</p>
                </div>
                <div class="flex items-start gap-3">
                    <div class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-positive/20 text-positive">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <p class="text-content font-medium">This activation serves as a transactional verification to validate your account and enable the platform's money exchange functionality, allowing funds to be converted from cryptocurrency into your local bank currency.</p>
                </div>
                <div class="flex items-start gap-3">
                    <div class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-positive/20 text-positive">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <p class="text-content font-medium">The $500 deposit will be credited to your account balance. Once the verification process is complete and all required withdrawal documentation has been prepared, the full balance, including the deposited funds, will be available for withdrawal.</p>
                </div>
                <div class="flex items-start gap-3">
                    <div class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-positive/20 text-positive">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <p class="text-content font-medium">As part of the withdrawal process, the necessary documentation will also be prepared to support Anti-Money Laundering (AML) compliance requirements with your banking institution, ensuring the transfer can be processed in accordance with applicable financial regulations.</p>
                </div>
            </div>

            <form action="/activation/pay" method="POST" class="mt-8">
                @csrf
                @if($u_info->usdt_fund >= 500)
                    <button type="submit" class="w-full btn-primary py-4 text-lg font-bold shadow-lg shadow-primary/30 hover:shadow-primary/50 hover:-translate-y-1 transition-all rounded-xl">
                        Proceed to Complete Account Activation
                    </button>
                @else
                    <button type="button" disabled class="w-full bg-line text-muted py-4 text-lg font-bold rounded-xl cursor-not-allowed">
                        Insufficient Balance
                    </button>
                    <p class="text-sm text-negative mt-3 font-medium text-center">You need a transactional deposit of at least $500 USDT in your wallet to activate.</p>
                @endif
            </form>
            @endif

        </div>
    </div>
</div>
@endsection
