<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class MoveRecipientsToAStepRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string|int  $campaignId  Integer. ID of the campaign. The campaign must belong to you.
     * @param  mixed  $stepRef  Integer. ID of the step to move the recipients to: _ref of a step in sequence.steps of Get campaign info. To restart the sequence from the beginning, pass sequence.entry.
     * @param  mixed  $emails  Array of strings. Recipient emails, case-insensitive, without duplicates. Required if linkedin_urls[] is empty.
     * @param  mixed  $linkedinUrls  Array of strings. LinkedIn profile URLs of the recipients, without duplicates: linkedin.com/in/{slug} with or without https://, www., a trailing slash or query parameters. Required if emails[] is empty. emails[] and linkedin_urls[] together take up to 100 values.
     */
    public function __construct(
        protected string|int $campaignId,
        protected mixed $stepRef = null,
        protected mixed $emails = null,
        protected mixed $linkedinUrls = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/campaigns/{$this->campaignId}/move-to-step";
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'step_ref' => $this->stepRef,
            'emails' => $this->emails,
            'linkedin_urls' => $this->linkedinUrls,
        ], fn (mixed $value): bool => $value !== null);
    }
}
