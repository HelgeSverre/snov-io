<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class CreateCampaignRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $title  String. Campaign display name. Max 255 characters.
     * @param  mixed  $priority  String enum. Campaign sending priority: low, medium, high.
     * @param  mixed  $emailAccounts  Array of integers. IDs of email sender accounts. Optional at creation. Start returns 422 "Email accounts are required when the sequence contains an Email step." if the sequence has an email step and no accounts. Not allowed when the sequence has no email step (422). A string instead of an array returns 422 "The email accounts must be an array."
     * @param  mixed  $linkedinAccounts  Array of integers, up to 5. IDs of LinkedIn accounts. Optional at creation. Start returns 422 "LinkedIn accounts are required when the sequence contains a LinkedIn step." if the sequence has a LinkedIn step and no accounts. Not allowed when the sequence has no LinkedIn step (422).
     * @param  mixed  $tracking  Object. Email tracking settings. Required for sequences with an email step; not allowed for LinkedIn-only sequences — 422 "Tracking settings must not be provided when the sequence contains no Email steps."
     * @param  mixed  $sendingSettings  Object. Controls how emails are sent and which recipients are skipped.
     * @param  mixed  $recipients  Object. Defines who receives the campaign.
     * @param  mixed  $scheduleId  Integer. ID of the sending schedule. See View all schedules.
     * @param  mixed  $startCampaignAt  String (YYYY-MM-DD HH:MM:SS) or null. Datetime when the campaign should automatically start, e.g. 2027-03-25 09:00:00.
     * @param  mixed  $completeCampaignAt  String (YYYY-MM-DD HH:MM:SS) or null. Datetime when the campaign should automatically stop.
     * @param  mixed  $timezone  String. Campaign timezone. For the list of supported timezones, see the Timezones table below.
     * @param  mixed  $completeCampaignAfterLastStep  Boolean. Stop the campaign once all recipients have passed the last sequence step.
     * @param  mixed  $archiveInMonths  Integer. Auto-archive the campaign after this many months. Allowed values: 1, 2, 3, 6.
     * @param  mixed  $providerMatching  Boolean. Match recipient email provider to sender account provider when possible. Can only be true when at least two email accounts are connected. Required for sequences with an email step; not allowed for LinkedIn-only sequences (422).
     * @param  mixed  $deals  Object or null. CRM deal creation settings triggered by campaign events.
     * @param  mixed  $sequence  Object. The automation flow of steps the campaign executes.
     */
    public function __construct(
        protected mixed $title = null,
        protected mixed $priority = null,
        protected mixed $emailAccounts = null,
        protected mixed $linkedinAccounts = null,
        protected mixed $tracking = null,
        protected mixed $sendingSettings = null,
        protected mixed $recipients = null,
        protected mixed $scheduleId = null,
        protected mixed $startCampaignAt = null,
        protected mixed $completeCampaignAt = null,
        protected mixed $timezone = null,
        protected mixed $completeCampaignAfterLastStep = null,
        protected mixed $archiveInMonths = null,
        protected mixed $providerMatching = null,
        protected mixed $deals = null,
        protected mixed $sequence = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v2/campaigns/create';
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'title' => $this->title,
            'priority' => $this->priority,
            'email_accounts' => $this->emailAccounts,
            'linkedin_accounts' => $this->linkedinAccounts,
            'tracking' => $this->tracking,
            'sending_settings' => $this->sendingSettings,
            'recipients' => $this->recipients,
            'schedule_id' => $this->scheduleId,
            'start_campaign_at' => $this->startCampaignAt,
            'complete_campaign_at' => $this->completeCampaignAt,
            'timezone' => $this->timezone,
            'complete_campaign_after_last_step' => $this->completeCampaignAfterLastStep,
            'archive_in_months' => $this->archiveInMonths,
            'provider_matching' => $this->providerMatching,
            'deals' => $this->deals,
            'sequence' => $this->sequence,
        ], fn (mixed $value): bool => $value !== null);
    }
}
