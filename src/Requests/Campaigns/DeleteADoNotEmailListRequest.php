<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DeleteADoNotEmailListRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  string|int  $listId  Integer. ID of the Do-not-email list. See View all Do-not-email lists.
     */
    public function __construct(
        protected string|int $listId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/blacklists/{$this->listId}";
    }
}
