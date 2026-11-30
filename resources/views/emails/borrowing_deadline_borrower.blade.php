@extends('emails.layouts.smart_base')

@section('title', 'Asset Return Reminder - SMART')

@section('content')
    <div class="greeting">
        Dear {{ $recipientName }},
    </div>

    <p class="message">
        @if($daysRemaining > 0)
            This is a reminder that your borrowed asset(s) under request <strong>{{ $smartRequest->request_number }}</strong> are due for return in <strong>{{ $daysRemaining }} day(s)</strong> on <strong>{{ $dueDateFormatted }}</strong>.
        @elseif($daysRemaining === 0)
            Your borrowed asset(s) under request <strong>{{ $smartRequest->request_number }}</strong> are due for return <strong>today ({{ $dueDateFormatted }})</strong>.
        @else
            Your borrowed asset(s) under request <strong>{{ $smartRequest->request_number }}</strong> are <strong>overdue by {{ abs($daysRemaining) }} day(s)</strong> (due on <strong>{{ $dueDateFormatted }}</strong>). Please return them as soon as possible.
        @endif
    </p>

    <div class="info-box">
        <table class="info-table">
            <tr>
                <td class="info-label">Request Number</td>
                <td class="info-value info-code">{{ $smartRequest->request_number }}</td>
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
                        <th style="text-align: left; padding: 8px 6px; color: #64748b; border-bottom: 1px solid #e2e8f0;">Specification</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($borrowedItems as $item)
                        <tr>
                            <td style="padding: 8px 6px; border-bottom: 1px solid #f1f5f9; font-family: monospace; font-weight: 600; color: #0f172a;">{{ $item['asset_number'] }}</td>
                            <td style="padding: 8px 6px; border-bottom: 1px solid #f1f5f9; font-weight: 600; color: #0f172a;">{{ $item['name'] }}</td>
                            <td style="padding: 8px 6px; border-bottom: 1px solid #f1f5f9; color: #475569;">{{ $item['specification'] ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div style="background-color: #f8fafc; border-left: 4px solid #4f46e5; border-radius: 6px; padding: 14px 18px; margin-bottom: 20px; font-size: 13px; color: #334155; line-height: 1.6;">
        <div style="font-weight: 700; color: #0f172a; margin-bottom: 6px;">How to Return Your Assets:</div>
        <ol style="margin: 0; padding-left: 18px;">
            <li><strong>Prepare the items:</strong> Ensure all borrowed assets and their accessories (e.g., chargers, cables, cases) are complete, clean, and in good condition.</li>
            <li><strong>Back up your data</strong> (if applicable for laptops or devices) before handover.</li>
            <li><strong>Report back to the Asset Admin (CFS / ICT):</strong> Contact the relevant Admin team to coordinate the physical return and complete the warehouse check-in.</li>
        </ol>
    </div>
@endsection
