<?php

namespace HelgeSverre\Snov\Requests\EmailFinder;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class StartCompanyDomainByNameRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $names  An array of company names for which you want to receive the domains.To retrieve domains for multiple companies, add each one as a separate parameter. For example: names[] | Snov.io names[] | Sendpulse You can provide up to 10 company names at the same time.
     * @param  mixed  $webhookUrl  Enter your webhook URL to receive results instantly rather than using a hash task.
     */
    public function __construct(
        protected mixed $names = null,
        protected mixed $webhookUrl = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v2/company-domain-by-name/start';
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'names' => $this->names,
            'webhook_url' => $this->webhookUrl,
        ], fn (mixed $value): bool => $value !== null);
    }
}
