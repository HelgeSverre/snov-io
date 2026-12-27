<?php

namespace HelgeSverre\Snov\Requests\EmailFinder;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class StartEmailsByDomainByNameRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $rows  An array of objects that contain prospect details (first name, last name and domain).Each request can have up to 10 objects.
     * @param  mixed  $firstName  Prospect’s first name.
     * @param  mixed  $lastName  Prospect’s last name.
     * @param  mixed  $domain  The domain of the company for which the prospect works.
     * @param  mixed  $webhookUrl  Enter your webhook URL to receive results instantly rather than using a hash task.
     */
    public function __construct(
        protected mixed $rows = null,
        protected mixed $firstName = null,
        protected mixed $lastName = null,
        protected mixed $domain = null,
        protected mixed $webhookUrl = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v2/emails-by-domain-by-name/start';
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'rows' => $this->rows,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'domain' => $this->domain,
            'webhook_url' => $this->webhookUrl,
        ], fn (mixed $value): bool => $value !== null);
    }
}
