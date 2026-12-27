<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetCampaignRecipientsActivityReportRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string|int  $campaignId  Unique identifier of the campaign.
     * @param  mixed  $dateFrom  Start of the date range in Y-m-d format (UTC). Required unless email or linkedin_url is passed.
     * @param  mixed  $dateTo  End of the date range in Y-m-d format (UTC), inclusive. Required unless email or linkedin_url is passed. Without them, the maximum range between date_from and date_to is 31 days.
     * @param  mixed  $email  Email address of the recipient (case-insensitive) to return only their activity. Cannot be used together with linkedin_url. With it, date_from and date_to are optional (without them, the whole history of the recipient in the campaign is returned); if passed, both are required and the period is not limited to 31 days.
     * @param  mixed  $linkedinUrl  LinkedIn profile URL of the recipient to return only their activity, in any form (with or without https://, www, trailing slash or query). If the person has several recipients in the campaign (different emails), the activity of all of them is returned. Cannot be used together with email. Dates — as for email.
     * @param  mixed  $offset  Pagination offset (default: 0).
     * @param  mixed  $limit  Number of records per page (default: 100, maximum: 1000).
     */
    public function __construct(
        protected string|int $campaignId,
        protected mixed $dateFrom = null,
        protected mixed $dateTo = null,
        protected mixed $email = null,
        protected mixed $linkedinUrl = null,
        protected mixed $offset = null,
        protected mixed $limit = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/campaigns/{$this->campaignId}/recipients-activity";
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'date_from' => $this->dateFrom,
            'date_to' => $this->dateTo,
            'email' => $this->email,
            'linkedin_url' => $this->linkedinUrl,
            'offset' => $this->offset,
            'limit' => $this->limit,
        ], fn (mixed $value): bool => $value !== null);
    }
}
