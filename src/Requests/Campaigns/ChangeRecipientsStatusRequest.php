<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class ChangeRecipientsStatusRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $email  The prospect’s email address.
     * @param  mixed  $campaignId  The campaign’s id. You can find it in the URL when you view the campaign info (show an example).
     * @param  mixed  $status  Can contain Active, Paused or Unsubscribed. You can not change the recipients' status if their status is Finished or Moved.
     */
    public function __construct(
        protected mixed $email = null,
        protected mixed $campaignId = null,
        protected mixed $status = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/change-recipient-status';
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'email' => $this->email,
            'campaign_id' => $this->campaignId,
            'status' => $this->status,
        ], fn (mixed $value): bool => $value !== null);
    }
}
