<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class UpdateEmailStepContentRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PATCH;

    protected mixed $bodyParam;

    /**
     * @param  string|int  $campaignId  Integer. ID of the campaign.
     * @param  string|int  $stepId  Integer. ID of the email sequence step.
     * @param  string|int  $contentId  Integer. ID of the content block.
     * @param  mixed  $subject  String. Email subject line. Supports {{variables}}.
     * @param  mixed  $body  String (HTML). Email body.
     * @param  mixed  $plainText  Boolean. true for plain text, false for HTML.
     * @param  mixed  $usage  String. Content block state. Allowed values: "active", "pause".
     * @param  mixed  $listId  Integer. ID of the prospect list that enrichment variables in subject and body are validated against; variables the list does not provide are rejected. Omit it or pass null to use the list saved in the campaign; pass 0 if no list is selected. Applies only while the campaign is in new status. If the list differs from the saved one, all enrichment variables in the block are validated, not only newly added ones. Applied only when subject or body is sent in the same request; list_id on its own does not count as a field to update.
     */
    public function __construct(
        protected string|int $campaignId,
        protected string|int $stepId,
        protected string|int $contentId,
        protected mixed $subject = null,
        mixed $body = null,
        protected mixed $plainText = null,
        protected mixed $usage = null,
        protected mixed $listId = null,
    ) {
        $this->bodyParam = $body;
    }

    public function resolveEndpoint(): string
    {
        return "/v2/campaigns/{$this->campaignId}/steps/{$this->stepId}/content/{$this->contentId}";
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'subject' => $this->subject,
            'body' => $this->bodyParam,
            'plain_text' => $this->plainText,
            'usage' => $this->usage,
            'list_id' => $this->listId,
        ], fn (mixed $value): bool => $value !== null);
    }
}
