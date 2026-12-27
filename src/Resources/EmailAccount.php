<?php

namespace HelgeSverre\Snov\Resources;

use HelgeSverre\Snov\Requests\EmailAccount\AddNewEmailAccountRequest;
use HelgeSverre\Snov\Requests\EmailAccount\CheckSenderSMTPIMAPStatusRequest;
use HelgeSverre\Snov\Requests\EmailAccount\DeleteEmailAccountRequest;
use HelgeSverre\Snov\Requests\EmailAccount\GetAListOfAllEmailAccountsRequest;
use HelgeSverre\Snov\Requests\EmailAccount\UpdateEmailAccountRequest;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class EmailAccount extends BaseResource
{
    /**
     * This method connects a new SMTP/IMAP email account to your snov.io workspace so
     * it can be used as a sender in campaigns. The account is created even if the
     * SMTP/IMAP connection check has not yet finished — the connection status is
     * returned asynchronously in the smtp.status / imap.status fields and can be
     * polled afterwards. Only SMTP/IMAP accounts (other provider type) are supported;
     * Gmail and Microsoft OAuth flows are out of scope.
     */
    public function addNewEmailAccount(
        mixed $senderName = null,
        mixed $emailFrom = null,
        mixed $password = null,
        mixed $smtp = null,
        mixed $imap = null,
        mixed $replyTo = null,
        mixed $limitation = null,
        mixed $delayType = null,
        mixed $delayFixed = null,
        mixed $delayFrom = null,
        mixed $delayTo = null,
        mixed $signature = null,
        mixed $bccEmail = null,
        mixed $tags = null,
        mixed $timezoneId = null,
    ): Response {
        return $this->connector->send(new AddNewEmailAccountRequest(
            senderName: $senderName,
            emailFrom: $emailFrom,
            password: $password,
            smtp: $smtp,
            imap: $imap,
            replyTo: $replyTo,
            limitation: $limitation,
            delayType: $delayType,
            delayFixed: $delayFixed,
            delayFrom: $delayFrom,
            delayTo: $delayTo,
            signature: $signature,
            bccEmail: $bccEmail,
            tags: $tags,
            timezoneId: $timezoneId,
        ));
    }

    /**
     * This method updates an existing SMTP/IMAP sender account. All fields are
     * optional, but at least one valid field must be provided — only the supplied
     * fields are changed, the rest stay untouched. When any SMTP or IMAP field is
     * included, a fresh asynchronous connection check is triggered and the resulting
     * status is returned in smtp.status / imap.status. If tags is provided, the new
     * array fully replaces the account's current tag list (replace, not merge).
     */
    public function updateEmailAccount(
        string|int $id,
        mixed $senderName = null,
        mixed $emailFrom = null,
        mixed $password = null,
        mixed $smtp = null,
        mixed $imap = null,
        mixed $replyTo = null,
        mixed $limitation = null,
        mixed $delayType = null,
        mixed $delayFixed = null,
        mixed $delayFrom = null,
        mixed $delayTo = null,
        mixed $signature = null,
        mixed $bccEmail = null,
        mixed $tags = null,
        mixed $timezoneId = null,
    ): Response {
        return $this->connector->send(new UpdateEmailAccountRequest(
            id: $id,
            senderName: $senderName,
            emailFrom: $emailFrom,
            password: $password,
            smtp: $smtp,
            imap: $imap,
            replyTo: $replyTo,
            limitation: $limitation,
            delayType: $delayType,
            delayFixed: $delayFixed,
            delayFrom: $delayFrom,
            delayTo: $delayTo,
            signature: $signature,
            bccEmail: $bccEmail,
            tags: $tags,
            timezoneId: $timezoneId,
        ));
    }

    /**
     * This method deletes an SMTP/IMAP sender account by its ID. Emails synced with
     * Unibox will be removed, and warm-up for this account will be stopped. Returns
     * 404 if the account is not found. Returns 422 if the account has an active
     * mailbox subscription — cancel the subscription on the Billing page first.
     * Returns 500 if the service is temporarily unavailable — retry the request
     * later.
     */
    public function deleteEmailAccount(
        string|int $id,
    ): Response {
        return $this->connector->send(new DeleteEmailAccountRequest(
            id: $id,
        ));
    }

    /**
     * This method checks the SMTP and (optionally) IMAP connection status of a
     * connected email sender account. Use it to verify whether a sender account is
     * currently valid and operational, and to retrieve any connection errors.
     */
    public function checkSenderSMTPIMAPStatus(
        mixed $senderAccountId = null,
    ): Response {
        return $this->connector->send(new CheckSenderSMTPIMAPStatusRequest(
            senderAccountId: $senderAccountId,
        ));
    }

    /**
     * This method shows a list of all connected email accounts.
     */
    public function getAListOfAllEmailAccounts(): Response
    {
        return $this->connector->send(new GetAListOfAllEmailAccountsRequest());
    }
}
