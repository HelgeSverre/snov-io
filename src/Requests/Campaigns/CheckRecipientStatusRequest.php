<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class CheckRecipientStatusRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string|int  $campaignId  Unique identifier of the campaign.
     * @param  mixed  $emails  Array of email addresses to check. Minimum 1, maximum 100 per request. Each email must be unique and no longer than 100 characters.
     */
    public function __construct(
        protected string|int $campaignId,
        protected mixed $emails = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/campaigns/{$this->campaignId}/recipient";
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'emails' => $this->emails,
        ], fn (mixed $value): bool => $value !== null);
    }
}
