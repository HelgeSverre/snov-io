<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetCampaignAnalyticsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  mixed  $campaignId  Campaign ID. You can find it in the URL when you view the campaign info (example). If you leave this field empty, you’ll get data for all active campaigns within the specified time period.To get data for multiple campaigns, separate IDs with commas.
     * @param  mixed  $senderEmail  Email sender account ID. You can find it in the URL when viewing or editing the email account info (example). To see analytics for multiple email accounts, separate IDs with commas.Alternatively, leave this parameter empty if you don’t want to apply an email account filter.
     * @param  mixed  $senderLinkedin  LinkedIn sender account ID. You can find it in the URL when viewing or editing the LinkedIn account info. To see analytics for multiple accounts, separate IDs with commas.Leave this parameter empty if you don’t want to apply a LinkedIn account filter.
     * @param  mixed  $campaignOwner  To view campaign data for a specific team member, enter their email address. To filter by multiple campaign owners, list the email addresses separated by commas (no spaces).Example: example1@gmail.com,example2@gmail.comPlease note that to use this filter, your account must have the ‘View team records’ permission enabled, and you need to be on a Pro plan or higher.
     * @param  mixed  $dateFrom  The start date of the period for which you want to receive statistics. Format: yyyy-mm-dd.
     * @param  mixed  $dateTo  The end date of the period for which you want to receive statistics. Format: yyyy-mm-dd.
     */
    public function __construct(
        protected mixed $campaignId = null,
        protected mixed $senderEmail = null,
        protected mixed $senderLinkedin = null,
        protected mixed $campaignOwner = null,
        protected mixed $dateFrom = null,
        protected mixed $dateTo = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v2/statistics/campaign-analytics';
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'campaign_id' => $this->campaignId,
            'sender_email' => $this->senderEmail,
            'sender_linkedin' => $this->senderLinkedin,
            'campaign_owner' => $this->campaignOwner,
            'date_from' => $this->dateFrom,
            'date_to' => $this->dateTo,
        ], fn (mixed $value): bool => $value !== null);
    }
}
