<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetInfoAboutCampaignOpensRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  mixed  $campaignId  Unique identifier of the campaign for which you want to view information about email opens.
     * @param  mixed  $offset  You can collect up to 10,000 opens per each request. If your campaign has more emails opened, use offset to indicate how many previous opens you want to skip. For example, if your campaign has 20,000 opens and you want to request opens 10,001- 20,000, set the offset as 10,000. If the offset is not specified, you'll get the last 10,000 opened emails.
     */
    public function __construct(
        protected mixed $campaignId = null,
        protected mixed $offset = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/get-emails-opened';
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'campaignId' => $this->campaignId,
            'offset' => $this->offset,
        ], fn (mixed $value): bool => $value !== null);
    }
}
