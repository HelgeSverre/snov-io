<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class UpdateCampaignRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PATCH;

    /**
     * @param  string|int  $campaignId  Integer. ID of the campaign to update.
     * @param  mixed  $title  String. Campaign display name. Max 255 characters.
     * @param  mixed  $priority  String enum. Sending priority: low, medium, high.
     * @param  mixed  $emailAccounts  Array of integers. IDs of email sender accounts. Replaces the whole set; use it to add senders to a campaign created without them. Not allowed without email steps. Required once the campaign has left the new status (422). An empty array removes all senders from a campaign in the new status.
     * @param  mixed  $linkedinAccounts  Array of integers. IDs of LinkedIn accounts. LinkedIn accounts cannot be added if the active campaign does not contain any LinkedIn steps.
     * @param  mixed  $providerMatching  Boolean. Match recipient email provider to sender account provider. Always false for LinkedIn-only campaigns.
     * @param  mixed  $completeCampaignAfterLastStep  Boolean. Stop the campaign once all recipients pass the last sequence step.
     * @param  mixed  $archiveInMonths  Integer. Auto-archive after this many months. Allowed values: 1, 2, 3, 6.
     * @param  mixed  $scheduleId  Integer or null. ID of the sending schedule. A non-existent ID returns 404/422.
     * @param  mixed  $startCampaignAt  String (YYYY-MM-DD HH:MM:SS) or null. Datetime when the campaign should auto-start. Cannot be added if the field was absent at creation; null is a no-op (the existing value is not cleared).
     * @param  mixed  $completeCampaignAt  String (YYYY-MM-DD HH:MM:SS) or null. Datetime when the campaign should auto-stop. Must be after start_campaign_at. null is a no-op.
     * @param  mixed  $timezone  String or null. Timezone used for date fields, accepts IANA time zone identifiers in the Region/City format, e.g. America/New_York. Only takes effect when start_campaign_at is present on the campaign.
     * @param  mixed  $recipients  Object. Recipient configuration. Locked on started campaigns, writable in draft.
     * @param  mixed  $tracking  Object. Email tracking settings. Ignored for LinkedIn-only campaigns.
     * @param  mixed  $sendingSettings  Object. Controls how emails are sent and which recipients are skipped.
     * @param  mixed  $deals  Object or null. CRM deal creation settings. Pass null to remove deals configuration.
     * @param  mixed  $sequence  Object. Full replacement of the campaign sequence — when provided, replaces the entire flowchart.
     */
    public function __construct(
        protected string|int $campaignId,
        protected mixed $title = null,
        protected mixed $priority = null,
        protected mixed $emailAccounts = null,
        protected mixed $linkedinAccounts = null,
        protected mixed $providerMatching = null,
        protected mixed $completeCampaignAfterLastStep = null,
        protected mixed $archiveInMonths = null,
        protected mixed $scheduleId = null,
        protected mixed $startCampaignAt = null,
        protected mixed $completeCampaignAt = null,
        protected mixed $timezone = null,
        protected mixed $recipients = null,
        protected mixed $tracking = null,
        protected mixed $sendingSettings = null,
        protected mixed $deals = null,
        protected mixed $sequence = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/campaigns/{$this->campaignId}";
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'title' => $this->title,
            'priority' => $this->priority,
            'email_accounts' => $this->emailAccounts,
            'linkedin_accounts' => $this->linkedinAccounts,
            'provider_matching' => $this->providerMatching,
            'complete_campaign_after_last_step' => $this->completeCampaignAfterLastStep,
            'archive_in_months' => $this->archiveInMonths,
            'schedule_id' => $this->scheduleId,
            'start_campaign_at' => $this->startCampaignAt,
            'complete_campaign_at' => $this->completeCampaignAt,
            'timezone' => $this->timezone,
            'recipients' => $this->recipients,
            'tracking' => $this->tracking,
            'sending_settings' => $this->sendingSettings,
            'deals' => $this->deals,
            'sequence' => $this->sequence,
        ], fn (mixed $value): bool => $value !== null);
    }
}
