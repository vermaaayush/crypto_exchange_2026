@extends('emails.layout')
@php 
    $base = rtrim(optional(\App\Models\Config::first())->url ?? env('APP_URL') ?? '', '/'); 
    $isApproved = ($status ?? '') !== 'Rejected';
@endphp

@section('title', 'Withdrawal Request ' . ($isApproved ? 'Approved' : 'Rejected'))
@section('preheader', 'Update on your recent withdrawal request.')
@section('emoji', $isApproved ? '💸' : '⚠️')

@section('content')
    <p style="margin:0 0 16px;">Hi {{ $name ?? 'there' }},</p>
    
    @if($isApproved)
        <p style="margin:0 0 16px;">Great news! Your withdrawal request has been approved and successfully processed. Here are the details of your transaction:</p>
    @else
        <p style="margin:0 0 16px;">We're writing to let you know that your recent withdrawal request could not be processed and has been <strong>rejected</strong>. Your funds remain safe in your account balance.</p>
    @endif

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0;background-color:#f3f4f6;border:1px solid rgba(0,0,0,0.08);border-radius:14px;">
        <tr><td style="padding:2px 20px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                @isset($amount)@include('emails._row', ['label' => 'Amount', 'value' => '$' . number_format((float) $amount, 2)])@endisset
                @isset($transaction_id)@include('emails._row', ['label' => 'Reference / Tx ID', 'value' => '<span style="font-family:monospace;font-size:12px;">' . e($transaction_id) . '</span>'])@endisset
                
                @if($isApproved)
                    @include('emails._row', ['label' => 'Status', 'value' => '<span style="color:#22c55e;font-weight:bold;">✓ Approved</span>'])
                @else
                    @include('emails._row', ['label' => 'Status', 'value' => '<span style="color:#ef4444;font-weight:bold;">✗ Rejected</span>'])
                    @isset($reason)
                        @include('emails._row', ['label' => 'Reason', 'value' => '<span style="color:#374151;">' . e($reason) . '</span>'])
                    @endisset
                @endif
            </table>
        </td></tr>
    </table>

    @if(!$isApproved)
        <p style="margin:16px 0 0;font-size:14px;color:#6b7280;">If you have any questions or believe this was an error, please contact our support team.</p>
    @endif

    @include('emails._button', ['url' => $base . '/all_withrawal', 'label' => 'View withdrawal history'])
@endsection
