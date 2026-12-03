@extends('emails.layouts.smart_base')

@section('title', 'Borrowing Return Deadline Notice - SMART')

@section('content')
    <div class="greeting">
        Dear {{ $recipientName }},
    </div>

    <p class="message">
        @if($daysRemaining > 0)
            Borrowing request <strong>{{ $smartRequest->request_number }}</strong> by <strong>{{ $borrowerName }}</strong> is due for return in <strong>{{ $daysRemaining }} day(s)</strong> on <strong>{{ $dueDateFormatted }}</strong>.
        @elseif($daysRemaining === 0)
            Borrowing request <strong>{{ $smartRequest->request_number }}</strong> by <strong>{{ $borrowerName }}</strong> is due for return <strong>today ({{ $dueDateFormatted }})</strong>.
        @else
            Borrowing request <strong>{{ $smartRequest->request_number }}</strong> by <strong>{{ $borrowerName }}</strong> is <strong>overdue by {{ abs($daysRemaining) }} day(s)</strong> (due on <strong>{{ $dueDateFormatted }}</strong>). Please follow up with the borrower.
        @endif
    </p>

    <div class="info-box">
        <table class="info-table">
            <tr>
                <td class="info-label">Request Number</td>
                <td class="info-value info-code">{{ $smartRequest->request_number }}</td>
            </tr>
            <tr>
                <td class="info-label">Borrower</td>
                <td class="info-value">{{ $borrowerName }}</td>
            </tr>
            <tr>
                <td class="info-label">Utilization</td>
                <td class="info-value">{{ $destinationName }}</td>
            </tr>
            <tr>
                <td class="info-label">Borrowing Type</td>
                <td class="info-value">{{ $borrowingTypeLabel }}</td>
            </tr>
            <tr>
                <td class="info-label">Due Date</td>
                <td class="info-value">{{ $dueDateFormatted }}</td>
            </tr>
            <tr>
                <td class="info-label">Status</td>
                <td class="info-value">
                    <span style="display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 12px; font-weight: 700; background-color: {{ $statusBadgeBg }}; color: {{ $statusBadgeColor }};">
                        {{ $statusBadgeText }}
                    </span>
                </td>
            </tr>
        </table>

        @if(!empty($borrowedItems))
            <table style="width: 100%; border-collapse: collapse; margin-top: 14px; border-top: 1px solid #e2e8f0; font-size: 12px;">
                <thead>
                    <tr>
                        <th style="text-align: left; padding: 8px 6px; color: #64748b; border-bottom: 1px solid #e2e8f0;">Asset Number</th>
                        <th style="text-align: left; padding: 8px 6px; color: #64748b; border-bottom: 1px solid #e2e8f0;">Item Name</th>
                        <th style="text-align: left; padding: 8px 6px; color: #64748b; border-bottom: 1px solid #e2e8f0;">Organizer</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($borrowedItems as $item)
                        <tr>
                            <td style="padding: 8px 6px; border-bottom: 1px solid #f1f5f9; font-family: monospace; font-weight: 600; color: #0f172a;">{{ $item['asset_number'] }}</td>
                            <td style="padding: 8px 6px; border-bottom: 1px solid #f1f5f9; font-weight: 600; color: #0f172a;">{{ $item['name'] }}</td>
                            <td style="padding: 8px 6px; border-bottom: 1px solid #f1f5f9; color: #475569;">{{ $item['organizer'] ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="btn-container">
        <a href="{{ $actionUrl }}" class="btn-primary" target="_blank">View Request Details</a>
    </div>
    <div class="fallback-text">
        If the button above does not work, open the following link in your browser:<br>
        <a href="{{ $actionUrl }}">{{ $actionUrl }}</a>
    </div>
@endsection
