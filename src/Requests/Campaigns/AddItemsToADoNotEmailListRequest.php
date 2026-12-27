<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class AddItemsToADoNotEmailListRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string|int  $listId  Integer. ID of the Do-not-email list. See View all Do-not-email lists.
     * @param  mixed  $items  Array of strings. Emails, domains or LinkedIn profile URLs (linkedin.com/in/...), up to 100 items per request.
     */
    public function __construct(
        protected string|int $listId,
        protected mixed $items = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/blacklists/{$this->listId}/items";
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'items' => $this->items,
        ], fn (mixed $value): bool => $value !== null);
    }
}
