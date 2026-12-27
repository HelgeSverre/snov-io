<?php

namespace HelgeSverre\Snov\Requests\EmailWarmup;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DeleteWarmUpCampaignRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  string|int  $id  Integer. ID of the warm-up campaign to delete.
     */
    public function __construct(
        protected string|int $id,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/warm-up/{$this->id}";
    }
}
