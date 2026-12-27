<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class CheckLinkClicksRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  mixed  $campaignId  Unique identifier of the campaign you want to view link clicks for.
     * @param  mixed  $offset  You can collect up to 10,000 clicks per each request. If your campaign has more clicks, use offset to indicate how many previous clicks you want to skip. For example, if your campaign has 20,000 clicks and you want to request clicks 10,001- 20,000, set the offset as 10,000. If the offset is not specified, you'll get the last 10,000 emails that clicked a link within the campaign.
     */
    public function __construct(
        protected mixed $campaignId = null,
        protected mixed $offset = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/get-emails-clicked';
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'campaignId' => $this->campaignId,
            'offset' => $this->offset,
        ], fn (mixed $value): bool => $value !== null);
    }
}
