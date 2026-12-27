<?php

namespace HelgeSverre\Snov\Requests\EmailWarmup;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetWarmUpCampaignInfoRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string|int  $id  Integer. ID of the warm-up campaign.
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
