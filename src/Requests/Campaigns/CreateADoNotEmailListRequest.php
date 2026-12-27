<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class CreateADoNotEmailListRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $name  String. Name of the list, up to 100 characters, with HTML special characters counted in their encoded form (& as &amp;). HTML tags are removed from the name.
     */
    public function __construct(
        protected mixed $name = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v2/blacklists';
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'name' => $this->name,
        ], fn (mixed $value): bool => $value !== null);
    }
}
