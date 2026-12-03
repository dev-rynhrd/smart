@extends('emails.layouts.smart_base')

@section('title', 'Asset Assignment Updated via Opname - SMART')

@section('content')
    <div class="greeting">
        Dear {{ $recipientName ?? 'User' }},
    </div>

    <p class="message">
        @if($isNewHolder)
            During <strong>Asset Opname</strong>, the following asset was confirmed in your possession and its Long-Term (LT) Assignment has been updated to you.
        @else
            During <strong>Asset Opname</strong>, the following asset previously assigned to you was found with another employee and its Long-Term (LT) Assignment has been transferred.
        @endif
    </p>

    <div class="info-box">
        <table class="info-table">
            <tr>
                <td class="info-label">Asset Number</td>
                <td class="info-value info-code">{{ $asset->number }}</td>
            </tr>
            <tr>
                <td class="info-label">Item Name</td>
                <td class="info-value">{{ $brandAndName }}</td>
            </tr>
            <tr>
                <td class="info-label">Previous Holder</td>
                <td class="info-value">{{ $fromUserName }}</td>
            </tr>
            <tr>
                <td class="info-label">New Holder</td>
                <td class="info-value">{{ $toUserName }}</td>
            </tr>
            <tr>
                <td class="info-label">Location</td>
                <td class="info-value">{{ $locationText }}</td>
            </tr>
            <tr>
                <td class="info-label">Verified By</td>
                <td class="info-value">{{ $auditorName }}</td>
            </tr>
            @if($opname->note)
            <tr>
                <td class="info-label">Notes</td>
                <td class="info-value" style="font-weight: 500; font-style: italic; color: #475569;">"{{ $opname->note }}"</td>
            </tr>
            @endif
        </table>
    </div>

    @if($actionUrl)
        <div class="btn-container">
            <a href="{{ $actionUrl }}" class="btn-primary" target="_blank">View Asset Details</a>
        </div>
        <div class="fallback-text">
            If the button above does not work, open the following link in your browser:<br>
            <a href="{{ $actionUrl }}">{{ $actionUrl }}</a>
        </div>
    @endif
@endsection
