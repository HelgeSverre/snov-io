<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetCampaignInfoRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string|int  $campaignId  Unique identifier of the campaign for which you want to view information.
     */
    public function __construct(
        protected string|int $campaignId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/campaigns/{$this->campaignId}";
    }
}
