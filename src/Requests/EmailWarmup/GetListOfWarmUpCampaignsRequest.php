<?php

namespace HelgeSverre\Snov\Requests\EmailWarmup;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetListOfWarmUpCampaignsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  mixed  $page  Integer. Page number. Default: 1. Minimum: 1.
     * @param  mixed  $perPage  Integer. Number of results per page. Allowed values: 20, 50, 100. Default: 20.
     * @param  mixed  $status  Filter by status. Allowed values: active, paused, completed, error. Omit to return all.
     */
    public function __construct(
        protected mixed $page = null,
        protected mixed $perPage = null,
        protected mixed $status = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v2/warm-up';
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'page' => $this->page,
            'per_page' => $this->perPage,
            'status' => $this->status,
        ], fn (mixed $value): bool => $value !== null);
    }
}
