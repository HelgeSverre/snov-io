<?php

namespace HelgeSverre\Snov\Requests\EmailFinder;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class StartLinkedInProfilesByURLsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $urls  An array of LinkedIn profile URLs for which you want to receive the full profile info.To retrieve profile info for multiple LinkedIn members at the same time, add each URL in a separate parameter.You can provide up to 10 LinkedIn URLs at the same time.
     * @param  mixed  $webhookUrl  Enter your webhook URL to receive results instantly rather than using a hash task.
     */
    public function __construct(
        protected mixed $urls = null,
        protected mixed $webhookUrl = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v2/li-profiles-by-urls/start';
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'urls' => $this->urls,
            'webhook_url' => $this->webhookUrl,
        ], fn (mixed $value): bool => $value !== null);
    }
}
