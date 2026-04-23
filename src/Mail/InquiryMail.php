<?php

/**
 * Real Estate - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\RealEstate\Mail;

use Contensio\RealEstate\Models\Listing;
use Contensio\RealEstate\Support\RealEstateConfig;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $listingUrl;

    public function __construct(
        public readonly Listing $listing,
        public readonly string  $name,
        public readonly string  $email,
        public readonly ?string $phone,
        public readonly string  $message,
    ) {
        $this->listingUrl = route('contensio-real-estate.public.show', $listing->slug);
    }

    public function envelope(): Envelope
    {
        $cfg  = RealEstateConfig::all();
        $from = $cfg['from_email'] ?: (string) config('mail.from.address');
        $name = $cfg['from_name']  ?: (string) config('mail.from.name');

        return new Envelope(
            from: new Address($from, $name),
            replyTo: [new Address($this->email, $this->name)],
            subject: __('contensio-real-estate::contensio-real-estate.mail.subject', ['title' => $this->listing->title]),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'contensio-real-estate::emails.inquiry');
    }
}
