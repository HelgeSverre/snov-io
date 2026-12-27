<?php

namespace HelgeSverre\Snov\Requests\EmailAccount;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class UpdateEmailAccountRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PATCH;

    /**
     * @param  string|int  $id  ID of the sender account to update.
     * @param  mixed  $senderName  New sender display name, max 100 characters.
     * @param  mixed  $emailFrom  New sender email address.
     * @param  mixed  $password  New password or app-password for the SMTP/IMAP account. Stored encrypted.
     * @param  mixed  $smtp  Object with new SMTP settings (host, port, encryption). When smtp is present, all three sub-fields are required and must satisfy the port/encryption pairing rules (465 → ssl, 587 → tls, 25 → none).
     * @param  mixed  $imap  Object with new IMAP settings (host, port, encryption). When imap is present, all three sub-fields are required (993 → ssl or tls, 143 → none)
     * @param  mixed  $replyTo  New reply-to email address. Pass null to clear.
     * @param  mixed  $limitation  New daily sending limit. Integer, min 1. Cannot exceed the maximum amount of emails the account could send within 24 hours given the configured delay.
     * @param  mixed  $delayType  New delay type. Allowed values: fixed, random.
     * @param  mixed  $delayFixed  Fixed delay in seconds (used when delay_type=fixed). Integer, min 5, max 3600.
     * @param  mixed  $delayFrom  Minimum delay in seconds (used when delay_type=random). Integer, min 5, max 3600.
     * @param  mixed  $delayTo  Maximum delay in seconds (used when delay_type=random). Integer, min 5, max 3600, must be greater than delay_from.
     * @param  mixed  $signature  New HTML signature. Pass null to clear.
     * @param  mixed  $bccEmail  New BCC email address. Pass null to clear.
     * @param  mixed  $tags  New array of tags. Fully replaces the current tag list. Pass null to clear all tags.
     * @param  mixed  $timezoneId  Integer ID of the account timezone. Min 1, max 458.
     */
    public function __construct(
        protected string|int $id,
        protected mixed $senderName = null,
        protected mixed $emailFrom = null,
        protected mixed $password = null,
        protected mixed $smtp = null,
        protected mixed $imap = null,
        protected mixed $replyTo = null,
        protected mixed $limitation = null,
        protected mixed $delayType = null,
        protected mixed $delayFixed = null,
        protected mixed $delayFrom = null,
        protected mixed $delayTo = null,
        protected mixed $signature = null,
        protected mixed $bccEmail = null,
        protected mixed $tags = null,
        protected mixed $timezoneId = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/sender-accounts/emails/{$this->id}";
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'sender_name' => $this->senderName,
            'email_from' => $this->emailFrom,
            'password' => $this->password,
            'smtp' => $this->smtp,
            'imap' => $this->imap,
            'reply_to' => $this->replyTo,
            'limitation' => $this->limitation,
            'delay_type' => $this->delayType,
            'delay_fixed' => $this->delayFixed,
            'delay_from' => $this->delayFrom,
            'delay_to' => $this->delayTo,
            'signature' => $this->signature,
            'bcc_email' => $this->bccEmail,
            'tags' => $this->tags,
            'timezoneId' => $this->timezoneId,
        ], fn (mixed $value): bool => $value !== null);
    }
}
