<?php

namespace HelgeSverre\Snov\Resources;

use HelgeSverre\Snov\Requests\Campaigns\AddItemsToADoNotEmailListRequest;
use HelgeSverre\Snov\Requests\Campaigns\AddToDoNotEmailListRequest;
use HelgeSverre\Snov\Requests\Campaigns\ChangeCampaignStateRequest;
use HelgeSverre\Snov\Requests\Campaigns\ChangeRecipientsStatusRequest;
use HelgeSverre\Snov\Requests\Campaigns\CheckLinkClicksRequest;
use HelgeSverre\Snov\Requests\Campaigns\CheckRecipientStatusRequest;
use HelgeSverre\Snov\Requests\Campaigns\CreateADoNotEmailListRequest;
use HelgeSverre\Snov\Requests\Campaigns\CreateCampaignRequest;
use HelgeSverre\Snov\Requests\Campaigns\CreateEmailStepContentRequest;
use HelgeSverre\Snov\Requests\Campaigns\DeleteADoNotEmailListRequest;
use HelgeSverre\Snov\Requests\Campaigns\DeleteCampaignRequest;
use HelgeSverre\Snov\Requests\Campaigns\DeleteEmailStepContentRequest;
use HelgeSverre\Snov\Requests\Campaigns\DeleteItemsFromADoNotEmailListRequest;
use HelgeSverre\Snov\Requests\Campaigns\GetCampaignAnalyticsRequest;
use HelgeSverre\Snov\Requests\Campaigns\GetCampaignInfoRequest;
use HelgeSverre\Snov\Requests\Campaigns\GetCampaignRecipientsActivityReportRequest;
use HelgeSverre\Snov\Requests\Campaigns\GetEmailStepContentRequest;
use HelgeSverre\Snov\Requests\Campaigns\GetInfoAboutCampaignOpensRequest;
use HelgeSverre\Snov\Requests\Campaigns\MoveRecipientsToAStepRequest;
use HelgeSverre\Snov\Requests\Campaigns\SeeAllCampaignRepliesRequest;
use HelgeSverre\Snov\Requests\Campaigns\SeeCampaignEmailRepliesRequest;
use HelgeSverre\Snov\Requests\Campaigns\SeeListOfCompletedProspectsRequest;
use HelgeSverre\Snov\Requests\Campaigns\UpdateCampaignRequest;
use HelgeSverre\Snov\Requests\Campaigns\UpdateEmailStepContentRequest;
use HelgeSverre\Snov\Requests\Campaigns\ViewAllCampaignsRequest;
use HelgeSverre\Snov\Requests\Campaigns\ViewAllDoNotEmailListsRequest;
use HelgeSverre\Snov\Requests\Campaigns\ViewAllSchedulesRequest;
use HelgeSverre\Snov\Requests\Campaigns\ViewCampaignProgressRequest;
use HelgeSverre\Snov\Requests\Campaigns\ViewItemsOfADoNotEmailListRequest;
use HelgeSverre\Snov\Requests\Campaigns\ViewSentEmailsRequest;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class Campaigns extends BaseResource
{
    /**
     * This method shows a list of all user campaigns. If a user is in a team and has
     * permission to view team records, the method will also return all campaigns
     * created within that team.
     */
    public function viewAllCampaigns(): Response
    {
        return $this->connector->send(new ViewAllCampaignsRequest());
    }

    /**
     * This method creates a new outreach campaign in your snov.io workspace. The
     * campaign is created in the new status and can be saved in any
     * partially-configured state — only the fields needed for a runnable campaign
     * are validated as required, the rest can be filled in later. Both email-only,
     * LinkedIn-only and mixed multi-channel sequences are supported, including A/B
     * variants, triggers (open, click, reply, calendly, connection level, LinkedIn
     * in-mail sent, etc.), delays and goal blocks. This method creates a campaign
     * without content in its message blocks. You add the content afterwards by calling
     * the Create Email Step Content method. Returns 201 Created with the full campaign
     * object. Senders are optional at creation and validated on start.
     */
    public function createCampaign(
        mixed $title = null,
        mixed $priority = null,
        mixed $emailAccounts = null,
        mixed $linkedinAccounts = null,
        mixed $tracking = null,
        mixed $sendingSettings = null,
        mixed $recipients = null,
        mixed $scheduleId = null,
        mixed $startCampaignAt = null,
        mixed $completeCampaignAt = null,
        mixed $timezone = null,
        mixed $completeCampaignAfterLastStep = null,
        mixed $archiveInMonths = null,
        mixed $providerMatching = null,
        mixed $deals = null,
        mixed $sequence = null,
    ): Response {
        return $this->connector->send(new CreateCampaignRequest(
            title: $title,
            priority: $priority,
            emailAccounts: $emailAccounts,
            linkedinAccounts: $linkedinAccounts,
            tracking: $tracking,
            sendingSettings: $sendingSettings,
            recipients: $recipients,
            scheduleId: $scheduleId,
            startCampaignAt: $startCampaignAt,
            completeCampaignAt: $completeCampaignAt,
            timezone: $timezone,
            completeCampaignAfterLastStep: $completeCampaignAfterLastStep,
            archiveInMonths: $archiveInMonths,
            providerMatching: $providerMatching,
            deals: $deals,
            sequence: $sequence,
        ));
    }

    /**
     * This method allows you to retrieve information about a specific campaign, such
     * as: connected sender accounts, sending settings, information about the recipient
     * list, and details about the sequence steps.
     */
    public function getCampaignInfo(
        string|int $campaignId,
    ): Response {
        return $this->connector->send(new GetCampaignInfoRequest(
            campaignId: $campaignId,
        ));
    }

    /**
     * This method partially updates an existing outreach campaign in your snov.io
     * workspace. Only fields included in the request body are changed; omitted fields
     * remain unchanged. Nested objects (tracking, sending_settings, recipients, deals)
     * also merge — sending {"tracking": {"open": false}} does not clear link_click.
     * The accepted body has the same shape as Create campaign, so any subset of title,
     * priority, email_accounts, linkedin_accounts, tracking, sending_settings,
     * recipients, schedule_id, start_campaign_at, complete_campaign_at, timezone,
     * complete_campaign_after_last_step, archive_in_months, provider_matching,
     * sequence and deals can be sent. Core settings (marked with (core) below) are
     * writable only while the campaign is in new (draft) state — they are locked
     * once the campaign moves to paused, active, scheduled, completed or archived.
     * When sequence is provided, the array fully replaces the existing flowchart.
     * Steps whose _ref matches an existing numeric step ID are updated in place, steps
     * with a non-numeric _ref are created as new, and any existing steps missing from
     * the array are deleted.
     */
    public function updateCampaign(
        string|int $campaignId,
        mixed $title = null,
        mixed $priority = null,
        mixed $emailAccounts = null,
        mixed $linkedinAccounts = null,
        mixed $providerMatching = null,
        mixed $completeCampaignAfterLastStep = null,
        mixed $archiveInMonths = null,
        mixed $scheduleId = null,
        mixed $startCampaignAt = null,
        mixed $completeCampaignAt = null,
        mixed $timezone = null,
        mixed $recipients = null,
        mixed $tracking = null,
        mixed $sendingSettings = null,
        mixed $deals = null,
        mixed $sequence = null,
    ): Response {
        return $this->connector->send(new UpdateCampaignRequest(
            campaignId: $campaignId,
            title: $title,
            priority: $priority,
            emailAccounts: $emailAccounts,
            linkedinAccounts: $linkedinAccounts,
            providerMatching: $providerMatching,
            completeCampaignAfterLastStep: $completeCampaignAfterLastStep,
            archiveInMonths: $archiveInMonths,
            scheduleId: $scheduleId,
            startCampaignAt: $startCampaignAt,
            completeCampaignAt: $completeCampaignAt,
            timezone: $timezone,
            recipients: $recipients,
            tracking: $tracking,
            sendingSettings: $sendingSettings,
            deals: $deals,
            sequence: $sequence,
        ));
    }

    /**
     * This method allows you to manage the campaign state — launch it, pause it,
     * complete it, or archive it. start and resume return 422 if the sequence has an
     * email or LinkedIn step without matching sender accounts.
     */
    public function changeCampaignState(
        string|int $campaignId,
        mixed $action = null,
    ): Response {
        return $this->connector->send(new ChangeCampaignStateRequest(
            campaignId: $campaignId,
            action: $action,
        ));
    }

    /**
     * This method deletes a campaign by its ID. Deletion is allowed only for campaigns
     * in the new (draft), complete or archived status — campaigns in active, pause
     * or scheduled cannot be deleted until they are stopped first.
     */
    public function deleteCampaign(
        string|int $campaignId,
    ): Response {
        return $this->connector->send(new DeleteCampaignRequest(
            campaignId: $campaignId,
        ));
    }

    /**
     * This method shows a list of all campaign schedules.
     */
    public function viewAllSchedules(): Response
    {
        return $this->connector->send(new ViewAllSchedulesRequest());
    }

    /**
     * This method creates or updates a content block for an email sequence step in a
     * campaign. If a content block with the specified content_id already exists, it
     * will be overwritten. Content can only be modified when the campaign is in new,
     * paused or scheduled status.
     */
    public function createEmailStepContent(
        string|int $campaignId,
        string|int $stepId,
        mixed $contentId = null,
        mixed $subject = null,
        mixed $body = null,
        mixed $plainText = null,
        mixed $usage = null,
        mixed $listId = null,
    ): Response {
        return $this->connector->send(new CreateEmailStepContentRequest(
            campaignId: $campaignId,
            stepId: $stepId,
            contentId: $contentId,
            subject: $subject,
            body: $body,
            plainText: $plainText,
            usage: $usage,
            listId: $listId,
        ));
    }

    /**
     * This method returns a content block of an email sequence step by its content_id.
     */
    public function getEmailStepContent(
        string|int $campaignId,
        string|int $stepId,
        string|int $contentId,
    ): Response {
        return $this->connector->send(new GetEmailStepContentRequest(
            campaignId: $campaignId,
            stepId: $stepId,
            contentId: $contentId,
        ));
    }

    /**
     * This method partially updates a content block of an email sequence step. Only
     * the fields provided in the request body are updated; omitted fields remain
     * unchanged. At least one field must be included. Content can only be modified
     * when the campaign is in new, paused or scheduled status.
     */
    public function updateEmailStepContent(
        string|int $campaignId,
        string|int $stepId,
        string|int $contentId,
        mixed $subject = null,
        mixed $body = null,
        mixed $plainText = null,
        mixed $usage = null,
        mixed $listId = null,
    ): Response {
        return $this->connector->send(new UpdateEmailStepContentRequest(
            campaignId: $campaignId,
            stepId: $stepId,
            contentId: $contentId,
            subject: $subject,
            body: $body,
            plainText: $plainText,
            usage: $usage,
            listId: $listId,
        ));
    }

    /**
     * This method removes a content block from an email sequence step. Deleting the
     * last remaining content block in a step is not allowed — each step must have at
     * least one content block.
     */
    public function deleteEmailStepContent(
        string|int $campaignId,
        string|int $stepId,
        string|int $contentId,
    ): Response {
        return $this->connector->send(new DeleteEmailStepContentRequest(
            campaignId: $campaignId,
            stepId: $stepId,
            contentId: $contentId,
        ));
    }

    /**
     * This method checks whether the specified emails are present as recipients in a
     * particular campaign and returns their current status. It is intended for
     * deduplication before adding new recipients to a campaign — e.g. to avoid
     * contacting prospects who are already enrolled, finished or unsubscribed.
     */
    public function checkRecipientStatus(
        string|int $campaignId,
        mixed $emails = null,
    ): Response {
        return $this->connector->send(new CheckRecipientStatusRequest(
            campaignId: $campaignId,
            emails: $emails,
        ));
    }

    /**
     * Change the status of a recipient in a specific campaign.
     */
    public function changeRecipientsStatus(
        mixed $email = null,
        mixed $campaignId = null,
        mixed $status = null,
    ): Response {
        return $this->connector->send(new ChangeRecipientsStatusRequest(
            email: $email,
            campaignId: $campaignId,
            status: $status,
        ));
    }

    /**
     * This method moves campaign recipients to another step of the campaign, the same
     * way as Move to step on the Recipients tab. Pass the recipients by their emails,
     * LinkedIn profile URLs or both, up to 100 values per request. The campaign must
     * be paused: pause it before the call and resume it after with Change campaign
     * state. Recipients continue the campaign from the selected step when it is
     * resumed: if they have already passed it, they get its email or LinkedIn action
     * again. Finished recipients become active again. A person with several emails in
     * the campaign has several recipient records, and a LinkedIn profile URL moves all
     * of them. The method is not idempotent: a repeated call moves the same recipients
     * to the same step again, and their Delay or Condition wait starts anew.
     */
    public function moveRecipientsToAStep(
        string|int $campaignId,
        mixed $stepRef = null,
        mixed $emails = null,
        mixed $linkedinUrls = null,
    ): Response {
        return $this->connector->send(new MoveRecipientsToAStepRequest(
            campaignId: $campaignId,
            stepRef: $stepRef,
            emails: $emails,
            linkedinUrls: $linkedinUrls,
        ));
    }

    /**
     * This method returns prospects for whom the campaign has been completed.
     */
    public function seeListOfCompletedProspects(
        mixed $campaignId = null,
    ): Response {
        return $this->connector->send(new SeeListOfCompletedProspectsRequest(
            campaignId: $campaignId,
        ));
    }

    /**
     * This method creates a Do-not-email list in your account. The limits are the same
     * as in the app: the name must be unique among your lists, and you can have up to
     * 200 lists. If the name is taken or the limit is reached, the method returns 422
     * with the reason.
     */
    public function createADoNotEmailList(
        mixed $name = null,
    ): Response {
        return $this->connector->send(new CreateADoNotEmailListRequest(
            name: $name,
        ));
    }

    /**
     * Using this method you can add an email or a domain to your Do-not-email List.
     * After this email/domain has been added to the list, you won't be able to send
     * emails to it.
     *
     * @deprecated This endpoint is deprecated by Snov.io. Scheduled for removal on January 31, 2027.
     */
    public function addToDoNotEmailList(
        mixed $items = null,
        mixed $listId = null,
    ): Response {
        return $this->connector->send(new AddToDoNotEmailListRequest(
            items: $items,
            listId: $listId,
        ));
    }

    /**
     * This method adds emails, domains and LinkedIn profile URLs to a Do-not-email
     * list. Items are checked one by one, the same way as in the app: valid items are
     * added, and invalid items are returned with the reason, so one invalid item does
     * not reject the whole request. Items are added before the response is returned;
     * items that are already in the list are returned in duplicates. Every sent item
     * is returned once, in added, duplicates or rejected, as it was sent. If the list
     * does not exist or is not available to you, the method returns 404.
     */
    public function addItemsToADoNotEmailList(
        string|int $listId,
        mixed $items = null,
    ): Response {
        return $this->connector->send(new AddItemsToADoNotEmailListRequest(
            listId: $listId,
            items: $items,
        ));
    }

    /**
     * This method deletes emails, domains and LinkedIn profile URLs from a
     * Do-not-email list. Items are checked and normalized the same way as when they
     * are added, so John@Example.com deletes john@example.com. An item that is not in
     * the list is returned in not_found, an invalid item is returned in rejected with
     * the reason. Every sent item is returned once, in deleted, not_found or rejected,
     * as it was sent. Campaign recipients that were already blocked by a deleted item
     * stay blocked, as in the app. If the list does not exist or is not available to
     * you, the method returns 404.
     */
    public function deleteItemsFromADoNotEmailList(
        string|int $listId,
        mixed $items = null,
    ): Response {
        return $this->connector->send(new DeleteItemsFromADoNotEmailListRequest(
            listId: $listId,
            items: $items,
        ));
    }

    /**
     * This method returns a list of all do-not-email lists.
     */
    public function viewAllDoNotEmailLists(): Response
    {
        return $this->connector->send(new ViewAllDoNotEmailListsRequest());
    }

    /**
     * This method deletes a Do-not-email list that belongs to you. Campaigns that used
     * this list no longer check recipients against a Do-not-email list. You can't
     * delete your last list. A successful request returns 204 with an empty body. If
     * the list does not exist or does not belong to you, the method returns 404; for
     * your last list it returns 422.
     */
    public function deleteADoNotEmailList(
        string|int $listId,
    ): Response {
        return $this->connector->send(new DeleteADoNotEmailListRequest(
            listId: $listId,
        ));
    }

    /**
     * This method returns the items of a Do-not-email list (emails, domains and
     * LinkedIn profiles) page by page, in the order they were added. A page with fewer
     * items than per_page is the last one. If the list does not exist or is not
     * available to you, the method returns 404.
     */
    public function viewItemsOfADoNotEmailList(
        string|int $listId,
        mixed $page = null,
        mixed $perPage = null,
    ): Response {
        return $this->connector->send(new ViewItemsOfADoNotEmailListRequest(
            listId: $listId,
            page: $page,
            perPage: $perPage,
        ));
    }

    /**
     * This method shows campaign statistics based on the applied filters.
     */
    public function getCampaignAnalytics(
        mixed $campaignId = null,
        mixed $senderEmail = null,
        mixed $senderLinkedin = null,
        mixed $campaignOwner = null,
        mixed $dateFrom = null,
        mixed $dateTo = null,
    ): Response {
        return $this->connector->send(new GetCampaignAnalyticsRequest(
            campaignId: $campaignId,
            senderEmail: $senderEmail,
            senderLinkedin: $senderLinkedin,
            campaignOwner: $campaignOwner,
            dateFrom: $dateFrom,
            dateTo: $dateTo,
        ));
    }

    /**
     * This method returns the campaign progress and status.
     */
    public function viewCampaignProgress(
        string|int $campaignId,
    ): Response {
        return $this->connector->send(new ViewCampaignProgressRequest(
            campaignId: $campaignId,
        ));
    }

    /**
     * This method returns a detailed activity report for all recipients of a campaign
     * — sent, opened, clicked, replied, bounced, unsubscribed events — together
     * with prospect details. It mirrors the recipients activity report available in
     * the campaign UI and is suitable for syncing campaign activity into external
     * dashboards or CRMs. With email or linkedin_url, it returns the activity of one
     * recipient only.
     */
    public function getCampaignRecipientsActivityReport(
        string|int $campaignId,
        mixed $dateFrom = null,
        mixed $dateTo = null,
        mixed $email = null,
        mixed $linkedinUrl = null,
        mixed $offset = null,
        mixed $limit = null,
    ): Response {
        return $this->connector->send(new GetCampaignRecipientsActivityReportRequest(
            campaignId: $campaignId,
            dateFrom: $dateFrom,
            dateTo: $dateTo,
            email: $email,
            linkedinUrl: $linkedinUrl,
            offset: $offset,
            limit: $limit,
        ));
    }

    /**
     * This method shows the information about sent emails in the campaign.
     */
    public function viewSentEmails(
        mixed $campaignId = null,
        mixed $offset = null,
    ): Response {
        return $this->connector->send(new ViewSentEmailsRequest(
            campaignId: $campaignId,
            offset: $offset,
        ));
    }

    /**
     * This method shows the information about the opened emails in the campaign.
     */
    public function getInfoAboutCampaignOpens(
        mixed $campaignId = null,
        mixed $offset = null,
    ): Response {
        return $this->connector->send(new GetInfoAboutCampaignOpensRequest(
            campaignId: $campaignId,
            offset: $offset,
        ));
    }

    /**
     * This method returns information on all campaign recipients that have clicked a
     * link in one of campaign emails.
     */
    public function checkLinkClicks(
        mixed $campaignId = null,
        mixed $offset = null,
    ): Response {
        return $this->connector->send(new CheckLinkClicksRequest(
            campaignId: $campaignId,
            offset: $offset,
        ));
    }

    /**
     * This method shows a list of all replies received within a campaign — both
     * email replies and LinkedIn replies (connection request replies, LinkedIn message
     * replies, and InMail replies). Each record represents a unique pair of (prospect,
     * reply type); replies within a record are sorted chronologically so the thread
     * reads top to bottom.
     */
    public function seeAllCampaignReplies(
        string|int $campaignId,
        mixed $offset = null,
    ): Response {
        return $this->connector->send(new SeeAllCampaignRepliesRequest(
            campaignId: $campaignId,
            offset: $offset,
        ));
    }

    /**
     * This method returns the email replies received within a campaign, including the
     * prospect’s name, ID, campaign, etc. To get LinkedIn replies (connection
     * request, direct message, InMail) in addition to email replies, use the See all
     * campaign replies method.
     */
    public function seeCampaignEmailReplies(
        mixed $campaignId = null,
        mixed $offset = null,
    ): Response {
        return $this->connector->send(new SeeCampaignEmailRepliesRequest(
            campaignId: $campaignId,
            offset: $offset,
        ));
    }
}
