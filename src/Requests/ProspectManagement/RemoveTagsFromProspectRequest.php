<?php

namespace HelgeSverre\Snov\Requests\ProspectManagement;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class RemoveTagsFromProspectRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::DELETE;

    /**
     * @param  string|int  $prospectId  String. ID of the prospect, as Find prospect by ID and Find prospect by email return it. The prospect must be in one of your lists.
     * @param  mixed  $tags  Array of strings. Names of the tags to remove: from 1 up to 100 names, up to 50 characters each.
     */
    public function __construct(
        protected string|int $prospectId,
        protected mixed $tags = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/prospects/{$this->prospectId}/tags";
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'tags' => $this->tags,
        ], fn (mixed $value): bool => $value !== null);
    }
}
