<?php

namespace HelgeSverre\Snov\Requests\EmailWarmup;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class UpdateGlobalInboxFilterTagRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  mixed  $enabled  Boolean. true to turn the global tag on, false to turn it off.
     * @param  mixed  $tag  String. Required when enabled is true, also to turn the tag on again with the stored phrase. Same format as in Create warm-up campaign. When turning the tag off, omit it to keep the current tag.
     * @param  mixed  $placement  String. Where the tag goes: body or subject. Omit to keep the current placement; body by default.
     */
    public function __construct(
        protected mixed $enabled = null,
        protected mixed $tag = null,
        protected mixed $placement = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v2/warm-up/inbox-filter-tag';
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'enabled' => $this->enabled,
            'tag' => $this->tag,
            'placement' => $this->placement,
        ], fn (mixed $value): bool => $value !== null);
    }
}
