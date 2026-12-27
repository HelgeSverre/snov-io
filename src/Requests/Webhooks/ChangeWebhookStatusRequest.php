<?php

namespace HelgeSverre\Snov\Requests\Webhooks;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class ChangeWebhookStatusRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  string|int  $webhookId  The webhook_id path parameter.
     * @param  mixed  $status  active or deactivated
     */
    public function __construct(
        protected string|int $webhookId,
        protected mixed $status = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/webhooks/{$this->webhookId}";
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'status' => $this->status,
        ], fn (mixed $value): bool => $value !== null);
    }
}
