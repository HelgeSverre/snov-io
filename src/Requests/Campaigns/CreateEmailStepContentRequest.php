<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class CreateEmailStepContentRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    protected mixed $bodyParam;

    /**
     * @param  string|int  $campaignId  Integer. ID of the campaign.
     * @param  string|int  $stepId  Integer. ID of the email sequence step.
     * @param  mixed  $contentId  Integer. ID of the content block to write. Posting the same content_id again overwrites the existing block.
     * @param  mixed  $subject  String. Email subject line. Supports {{variables}}.
     * @param  mixed  $body  String (HTML). Email body.
     * @param  mixed  $plainText  Boolean. true sends the email as plain text, false sends as HTML.
     * @param  mixed  $usage  String. Content block state. Allowed values: "active", "pause".
     * @param  mixed  $listId  Integer. ID of the prospect list that enrichment variables in subject and body are validated against; variables the list does not provide are rejected. Omit it or pass null to use the list saved in the campaign; pass 0 if no list is selected. Applies only while the campaign is in new status. If the list differs from the saved one, all enrichment variables in the block are validated, not only newly added ones.
     */
    public function __construct(
        protected string|int $campaignId,
        protected string|int $stepId,
        protected mixed $contentId = null,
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
        return "/v2/campaigns/{$this->campaignId}/steps/{$this->stepId}/content/create";
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'content_id' => $this->contentId,
            'subject' => $this->subject,
            'body' => $this->bodyParam,
            'plain_text' => $this->plainText,
            'usage' => $this->usage,
            'list_id' => $this->listId,
        ], fn (mixed $value): bool => $value !== null);
    }
}
