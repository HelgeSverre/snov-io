<?php

namespace HelgeSverre\Snov\Resources;

use HelgeSverre\Snov\Requests\EmailVerifier\GetEmailVerificationResultRequest;
use HelgeSverre\Snov\Requests\EmailVerifier\StartEmailVerificationRequest;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class EmailVerifier extends BaseResource
{
    /**
     * Providing emails
     */
    public function startEmailVerification(
        mixed $emails = null,
        mixed $webhookUrl = null,
    ): Response {
        return $this->connector->send(new StartEmailVerificationRequest(
            emails: $emails,
            webhookUrl: $webhookUrl,
        ));
    }

    /**
     * Providing emails
     */
    public function getEmailVerificationResult(
        mixed $taskHash = null,
    ): Response {
        return $this->connector->send(new GetEmailVerificationResultRequest(
            taskHash: $taskHash,
        ));
    }
}
