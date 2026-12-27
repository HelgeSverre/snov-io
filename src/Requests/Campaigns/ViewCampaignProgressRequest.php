<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class ViewCampaignProgressRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string|int  $campaignId  Campaign ID. You can find it in the URL when you view the campaign info (example).
     */
    public function __construct(
        protected string|int $campaignId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/campaigns/{$this->campaignId}/progress";
    }
}
