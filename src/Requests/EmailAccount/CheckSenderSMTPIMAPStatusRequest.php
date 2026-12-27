<?php

namespace HelgeSverre\Snov\Requests\EmailAccount;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class CheckSenderSMTPIMAPStatusRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  mixed  $senderAccountId  ID of the sender email account to check. Integer, minimum value: 1.
     */
    public function __construct(
        protected mixed $senderAccountId = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v2/sender-accounts/check-sender-status';
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'sender_account_id' => $this->senderAccountId,
        ], fn (mixed $value): bool => $value !== null);
    }
}
