<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DeleteEmailStepContentRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  string|int  $campaignId  Integer. ID of the campaign.
     * @param  string|int  $stepId  Integer. ID of the email sequence step.
     * @param  string|int  $contentId  Integer. ID of the content block to delete.
     */
    public function __construct(
        protected string|int $campaignId,
        protected string|int $stepId,
        protected string|int $contentId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/campaigns/{$this->campaignId}/steps/{$this->stepId}/content/{$this->contentId}";
    }
}
