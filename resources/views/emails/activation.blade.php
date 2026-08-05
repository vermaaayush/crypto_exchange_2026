@extends('emails.layout')
@php
    $base = rtrim(optional(\App\Models\Config::first())->url ?? env('APP_URL') ?? '', '/');
@endphp

@section('title', 'Account Activated Successfully!')
@section('preheader', 'Your account has been fully verified and activated.')
@section('emoji', '🎉')

@section('content')
    <p style="margin:0 0 16px;">Hi {{ $user->name ?? 'there' }},</p>
    <p style="margin:0 0 16px;">Congratulations! Your account activation fee has been processed successfully.</p>
    
    <p style="margin:0 0 16px;">Your account is now fully verified for transactional exchanges from crypto to your local bank currency, and all administrative setups are complete.</p>

    <p style="margin:0 0 16px;">If you have any questions, please contact our support team.</p>

    @include('emails._button', ['url' => $base . '/dashboard', 'label' => 'Go to Dashboard'])
@endsection
