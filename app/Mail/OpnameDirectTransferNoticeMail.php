<?php

namespace App\Mail;

use App\Models\Inventory\Asset;
use App\Models\Inventory\AssetOpname;
use App\Support\ItemDisplayNameFormatter;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Mailable sent to previous and new LT assignees when a low-risk Asset Opname transfer executes.
 */
class OpnameDirectTransferNoticeMail extends Mailable
{
    use Queueable, SerializesModels;

    public AssetOpname $opname;
    public Asset $asset;
    public string $brandAndName;
    public string $locationText;
    public string $fromUserName;
    public string $toUserName;
    public string $auditorName;
    public ?string $recipientName;
    public bool $isNewHolder;
    public ?string $actionUrl;

    public function __construct(AssetOpname $opname, ?string $recipientName = null, bool $isNewHolder = false)
    {
        $this->opname = $opname->loadMissing([
            'asset.lot.model.brand',
            'asset.location.parent.parent',
            'expectedHolder',
            'observedHolder',
            'auditor',
        ]);

        $this->asset = $this->opname->asset;
        $brand = $this->asset?->lot?->model?->brand?->name ?? '';
        $modelName = $this->asset?->lot?->model?->name ?? '';
        $this->brandAndName = ItemDisplayNameFormatter::format($brand, $modelName, $this->asset?->number ?? '-');
        $this->locationText = $this->asset?->location?->full_name ?? '-';
        $this->fromUserName = $this->opname->expectedHolder?->name ?? '-';
        $this->toUserName = $this->opname->observedHolder?->name ?? '-';
        $this->auditorName = $this->opname->auditor?->name ?? '-';
        $this->recipientName = $recipientName;
        $this->isNewHolder = $isNewHolder;
        $this->actionUrl = $this->asset ? url('/smart/scan/' . $this->asset->getRouteKey()) : null;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[SMART] Asset Assignment Updated via Opname: {$this->asset->number} ({$this->brandAndName})",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.opname_direct_transfer_notice',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
