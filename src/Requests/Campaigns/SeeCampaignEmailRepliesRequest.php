<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class SeeCampaignEmailRepliesRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  mixed  $campaignId  Unique identifier of the campaign you want to view replies from.
     * @param  mixed  $offset  You can collect up to 100 replies per request. If your campaign has more replies, use offset to indicate how many previous replies you want to skip. For example, to request replies 101–200, set the offset as 100. An empty array in the response means there are no more replies. If the offset is not specified, you'll get the last 100 replies received.
     */
    public function __construct(
        protected mixed $campaignId = null,
        protected mixed $offset = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/get-emails-replies';
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'campaignId' => $this->campaignId,
            'offset' => $this->offset,
        ], fn (mixed $value): bool => $value !== null);
    }
}
