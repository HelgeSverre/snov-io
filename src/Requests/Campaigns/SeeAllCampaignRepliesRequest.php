<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class SeeAllCampaignRepliesRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string|int  $campaignId  Unique identifier of the campaign.
     * @param  mixed  $offset  Number of records to skip (default: 0). Each request returns up to 100 records, newest first; to get the next page, increase offset by 100. An empty data array means there are no more records.
     */
    public function __construct(
        protected string|int $campaignId,
        protected mixed $offset = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/campaigns/{$this->campaignId}/all-replies";
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'offset' => $this->offset,
        ], fn (mixed $value): bool => $value !== null);
    }
}
