<?php

namespace HelgeSverre\Snov\Requests\Webhooks;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DeleteAWebhookRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  string|int  $webhookId  The webhook_id path parameter.
     */
    public function __construct(
        protected string|int $webhookId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/webhooks/{$this->webhookId}";
    }
}
