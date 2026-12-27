<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * @deprecated This endpoint is deprecated by Snov.io. Scheduled for removal on January 31, 2027.
 */
class AddToDoNotEmailListRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $items  Email or domain you want to add to your Do-not-email List.
     * @param  mixed  $listId  The Do-not-email List identifier that emails and domains belong to.
     */
    public function __construct(
        protected mixed $items = null,
        protected mixed $listId = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/do-not-email-list';
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'items' => $this->items,
            'listId' => $this->listId,
        ], fn (mixed $value): bool => $value !== null);
    }
}
