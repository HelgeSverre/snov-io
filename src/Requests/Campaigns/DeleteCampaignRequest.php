<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DeleteCampaignRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  string|int  $campaignId  Integer. ID of the campaign to delete.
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
