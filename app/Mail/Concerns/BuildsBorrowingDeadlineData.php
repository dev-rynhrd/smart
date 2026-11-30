<?php

namespace App\Mail\Concerns;

use App\Models\Request\Request as SmartRequest;

/**
 * Shared formatting helpers for borrowing deadline email notifications.
 */
trait BuildsBorrowingDeadlineData
{
    public SmartRequest $smartRequest;
    public int $daysRemaining;
    public string $borrowingTypeLabel;
    public string $dueDateFormatted;
    public string $milestoneLabel;
    public string $statusBadgeText;
    public string $statusBadgeBg;
    public string $statusBadgeColor;
    public array $borrowedItems;

    /**
     * Populate common request metadata, milestone labels, and formatted borrowed assets.
     */
    protected function initializeBorrowingData(SmartRequest $request, int $daysRemaining): void
    {
        $this->smartRequest = $request->loadMissing([
            'user',
            'department',
            'project',
            'items.fulfillments.asset.lot.organizer',
            'items.model.brand',
            'items.type',
        ]);

        $this->daysRemaining = $daysRemaining;
        $this->borrowingTypeLabel = $this->smartRequest->specific_type_key === 'rent'
            ? 'Rent (Sewa)'
            : 'Short-Term (ST)';

        $this->dueDateFormatted = $this->smartRequest->end_date
            ? $this->smartRequest->end_date->format('d M Y')
            : '-';

        $absDays = abs($daysRemaining);
        if ($daysRemaining > 0) {
            $this->milestoneLabel = "D-{$daysRemaining}";
            $this->statusBadgeText = "Due in {$daysRemaining} day(s)";
            $this->statusBadgeBg = '#eff6ff';
            $this->statusBadgeColor = '#1d4ed8';
        } elseif ($daysRemaining === 0) {
            $this->milestoneLabel = 'D-0';
            $this->statusBadgeText = 'Due Today';
            $this->statusBadgeBg = '#fef3c7';
            $this->statusBadgeColor = '#b45309';
        } else {
            $this->milestoneLabel = "D+{$absDays}";
            $this->statusBadgeText = "Overdue by {$absDays} day(s)";
            $this->statusBadgeBg = '#fef2f2';
            $this->statusBadgeColor = '#b91c1c';
        }

        $items = [];
        foreach ($this->smartRequest->items as $item) {
            $brand = $item->model?->brand?->name ?? '';
            $modelName = $item->model?->name ?? $item->type?->name ?? 'Asset';
            $itemName = trim("{$brand} {$modelName}") ?: 'Asset';
            $spec = $item->model?->specification ?? '-';

            if ($item->fulfillments->isNotEmpty()) {
                foreach ($item->fulfillments as $fulfillment) {
                    $asset = $fulfillment->asset;
                    $items[] = [
                        'asset_number' => $asset?->number ?? '-',
                        'name' => $itemName,
                        'specification' => $asset?->comp_specification ?: $spec,
                        'organizer' => strtoupper((string) ($asset?->lot?->organizer?->name ?? '-')),
                    ];
                }
            } else {
                $items[] = [
                    'asset_number' => '-',
                    'name' => $itemName,
                    'specification' => $spec,
                    'organizer' => '-',
                ];
            }
        }

        $this->borrowedItems = $items;
    }
}
