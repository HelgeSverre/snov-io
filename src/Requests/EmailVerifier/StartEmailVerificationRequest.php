<?php

namespace HelgeSverre\Snov\Requests\EmailVerifier;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class StartEmailVerificationRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $emails  Emails you want to verify.To verify multiple emails at the same time, add each email as a separate parameter. For example: emails[] | help@snov.io emails[] | partnerships@snov.io You can check up to 10 emails at the same time.
     * @param  mixed  $webhookUrl  Enter your webhook URL to receive results instantly rather than using a hash task.
     */
    public function __construct(
        protected mixed $emails = null,
        protected mixed $webhookUrl = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v2/email-verification/start';
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'emails' => $this->emails,
            'webhook_url' => $this->webhookUrl,
        ], fn (mixed $value): bool => $value !== null);
    }
}
