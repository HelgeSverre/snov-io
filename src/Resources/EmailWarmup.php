<?php

namespace HelgeSverre\Snov\Resources;

use HelgeSverre\Snov\Requests\EmailWarmup\CreateWarmUpCampaignRequest;
use HelgeSverre\Snov\Requests\EmailWarmup\DeleteWarmUpCampaignRequest;
use HelgeSverre\Snov\Requests\EmailWarmup\GetGlobalInboxFilterTagRequest;
use HelgeSverre\Snov\Requests\EmailWarmup\GetListOfWarmUpCampaignsRequest;
use HelgeSverre\Snov\Requests\EmailWarmup\GetWarmUpCampaignInfoRequest;
use HelgeSverre\Snov\Requests\EmailWarmup\GetWarmUpStatisticsRequest;
use HelgeSverre\Snov\Requests\EmailWarmup\UpdateGlobalInboxFilterTagRequest;
use HelgeSverre\Snov\Requests\EmailWarmup\UpdateWarmUpCampaignRequest;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class EmailWarmup extends BaseResource
{
    /**
     * This method creates and starts a new warm-up campaign for the specified email
     * account. Warm-up gradually improves the account's sending reputation by
     * exchanging short emails with a curated network of recipients. Choose the
     * progressive strategy to ramp up daily volume from a small starting point, or the
     * steady strategy to send a fixed number of warm-up emails per day; provide your
     * own subject and body or let snov.io auto-generate them.
     */
    public function createWarmUpCampaign(
        mixed $emailAccountId = null,
        mixed $strategy = null,
        mixed $perDay = null,
        mixed $from = null,
        mixed $increase = null,
        mixed $emailContent = null,
        mixed $subject = null,
        mixed $body = null,
        mixed $replyRate = null,
        mixed $campaignDeadline = null,
        mixed $providers = null,
        mixed $sendToPaidDomain = null,
        mixed $enableCtd = null,
        mixed $enableProxy = null,
        mixed $scheduleId = null,
        mixed $templateName = null,
        mixed $inboxFilterTag = null,
        mixed $inboxFilterTagPlacement = null,
    ): Response {
        return $this->connector->send(new CreateWarmUpCampaignRequest(
            emailAccountId: $emailAccountId,
            strategy: $strategy,
            perDay: $perDay,
            from: $from,
            increase: $increase,
            emailContent: $emailContent,
            subject: $subject,
            body: $body,
            replyRate: $replyRate,
            campaignDeadline: $campaignDeadline,
            providers: $providers,
            sendToPaidDomain: $sendToPaidDomain,
            enableCtd: $enableCtd,
            enableProxy: $enableProxy,
            scheduleId: $scheduleId,
            templateName: $templateName,
            inboxFilterTag: $inboxFilterTag,
            inboxFilterTagPlacement: $inboxFilterTagPlacement,
        ));
    }

    /**
     * This method returns a paginated list of all warm-up campaigns in the account,
     * optionally filtered by status. Each item has the same shape as the response of
     * Get warm-up campaign info.
     */
    public function getListOfWarmUpCampaigns(
        mixed $page = null,
        mixed $perPage = null,
        mixed $status = null,
    ): Response {
        return $this->connector->send(new GetListOfWarmUpCampaignsRequest(
            page: $page,
            perPage: $perPage,
            status: $status,
        ));
    }

    /**
     * This method returns full details of a single warm-up campaign by its ID —
     * including strategy settings, daily limits, current deliverability stats and the
     * connected email account.
     */
    public function getWarmUpCampaignInfo(
        string|int $id,
    ): Response {
        return $this->connector->send(new GetWarmUpCampaignInfoRequest(
            id: $id,
        ));
    }

    /**
     * This method partially updates an existing warm-up campaign. Only the fields you
     * pass are changed; all other settings stay as they were. Use this method to
     * change campaign settings on the fly, switch the status (active, paused,
     * completed, deleted), or remove the deadline by sending make_endless: true.
     */
    public function updateWarmUpCampaign(
        string|int $id,
        mixed $status = null,
        mixed $strategy = null,
        mixed $perDay = null,
        mixed $from = null,
        mixed $increase = null,
        mixed $emailContent = null,
        mixed $subject = null,
        mixed $body = null,
        mixed $replyRate = null,
        mixed $campaignDeadline = null,
        mixed $makeEndless = null,
        mixed $providers = null,
        mixed $sendToPaidDomain = null,
        mixed $enableCtd = null,
        mixed $enableProxy = null,
        mixed $scheduleId = null,
        mixed $templateName = null,
        mixed $inboxFilterTag = null,
        mixed $inboxFilterTagPlacement = null,
    ): Response {
        return $this->connector->send(new UpdateWarmUpCampaignRequest(
            id: $id,
            status: $status,
            strategy: $strategy,
            perDay: $perDay,
            from: $from,
            increase: $increase,
            emailContent: $emailContent,
            subject: $subject,
            body: $body,
            replyRate: $replyRate,
            campaignDeadline: $campaignDeadline,
            makeEndless: $makeEndless,
            providers: $providers,
            sendToPaidDomain: $sendToPaidDomain,
            enableCtd: $enableCtd,
            enableProxy: $enableProxy,
            scheduleId: $scheduleId,
            templateName: $templateName,
            inboxFilterTag: $inboxFilterTag,
            inboxFilterTagPlacement: $inboxFilterTagPlacement,
        ));
    }

    /**
     * This method deletes a warm-up campaign by its ID. Once deleted, the campaign and
     * its statistics are no longer accessible through other warm-up API methods.
     */
    public function deleteWarmUpCampaign(
        string|int $id,
    ): Response {
        return $this->connector->send(new DeleteWarmUpCampaignRequest(
            id: $id,
        ));
    }

    /**
     * This method returns daily and per-provider deliverability statistics for a
     * warm-up campaign — either over a preset window (two_weeks / month) or a custom
     * date range. Useful for monitoring inbox-rate progress and spotting providers
     * where the warm-up is underperforming.
     */
    public function getWarmUpStatistics(
        string|int $id,
        mixed $period = null,
        mixed $dateFrom = null,
        mixed $dateTo = null,
    ): Response {
        return $this->connector->send(new GetWarmUpStatisticsRequest(
            id: $id,
            period: $period,
            dateFrom: $dateFrom,
            dateTo: $dateTo,
        ));
    }

    /**
     * This method returns the inbox filter tag shared by all your warm-up campaigns.
     * While it is on, it goes into the warm-up emails your email accounts receive
     * instead of the tag of each campaign.
     */
    public function getGlobalInboxFilterTag(): Response
    {
        return $this->connector->send(new GetGlobalInboxFilterTagRequest());
    }

    /**
     * This method turns the global inbox filter tag on or off, or changes it. While it
     * is on, it goes into the emails of all your warm-up campaigns instead of their
     * own tags; the campaigns keep their own tags, which come back into use when you
     * turn the global tag off. Turning the global tag off keeps the phrase; Get global
     * inbox filter tag returns it, so you can turn the tag on again with the same
     * phrase.
     */
    public function updateGlobalInboxFilterTag(
        mixed $enabled = null,
        mixed $tag = null,
        mixed $placement = null,
    ): Response {
        return $this->connector->send(new UpdateGlobalInboxFilterTagRequest(
            enabled: $enabled,
            tag: $tag,
            placement: $placement,
        ));
    }
}
