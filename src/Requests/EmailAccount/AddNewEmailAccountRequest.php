<?php

namespace HelgeSverre\Snov\Requests\EmailAccount;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class AddNewEmailAccountRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $senderName  Sender display name, max 100 characters.
     * @param  mixed  $emailFrom  Sender email address.
     * @param  mixed  $password  Password or app-password for the SMTP/IMAP account. Stored encrypted.
     * @param  mixed  $smtp  Object with SMTP settings.
     * @param  mixed  $imap  Object with IMAP settings. Optional, but if provided all sub-fields are required.
     * @param  mixed  $replyTo  Reply-to email address.
     * @param  mixed  $limitation  Daily sending limit. Integer, min 1. Default: 50. Cannot exceed the maximum amount of emails the account could send within 24 hours given the configured delay.
     * @param  mixed  $delayType  Delay type between emails. Allowed values: fixed, random. Default: random.
     * @param  mixed  $delayFixed  Fixed delay in seconds (used when delay_type=fixed). Integer, min 5, max 3600. Default: 600.
     * @param  mixed  $delayFrom  Minimum delay in seconds (used when delay_type=random). Integer, min 5, max 3600. Default: 600.
     * @param  mixed  $delayTo  Maximum delay in seconds (used when delay_type=random). Integer, min 5, max 3600, must be greater than delay_from. Default: 900.
     * @param  mixed  $signature  HTML signature appended to outgoing emails.
     * @param  mixed  $bccEmail  BCC email address.
     * @param  mixed  $tags  Array of strings. Existing tags are matched by name, new ones are created and attached to the account.
     * @param  mixed  $timezoneId  Integer ID of the account timezone. Min 1, max 458.
     */
    public function __construct(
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
        return '/v2/sender-accounts/emails';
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
