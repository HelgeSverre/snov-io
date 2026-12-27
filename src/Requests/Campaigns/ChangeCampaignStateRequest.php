<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class ChangeCampaignStateRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string|int  $campaignId  Unique identifier of the campaign whose state you want to change.
     * @param  mixed  $action  The state to which a campaign can be transitioned. Allowed values: start, pause, resume, complete, archived.
     */
    public function __construct(
        protected string|int $campaignId,
        protected mixed $action = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/campaigns/{$this->campaignId}/action";
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'action' => $this->action,
        ], fn (mixed $value): bool => $value !== null);
    }
}
