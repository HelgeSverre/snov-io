<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class ViewSentEmailsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  mixed  $campaignId  Unique identifier of the campaign for which you want to see sent emails.
     * @param  mixed  $offset  You can collect up to 10,000 sent emails per each request. If your campaign sent more emails, use offset to indicate how many previous emails you want to skip. For example, if your campaign has 20,000 sent emails and you want to request emails 10,001- 20,000, set the offset as 10,000. If the offset is not specified, you'll get the last 10,000 emails that were sent within the campaign.
     */
    public function __construct(
        protected mixed $campaignId = null,
        protected mixed $offset = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/emails-sent';
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'campaignId' => $this->campaignId,
            'offset' => $this->offset,
        ], fn (mixed $value): bool => $value !== null);
    }
}
