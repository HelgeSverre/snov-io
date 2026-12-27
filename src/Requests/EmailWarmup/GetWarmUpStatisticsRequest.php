<?php

namespace HelgeSverre\Snov\Requests\EmailWarmup;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetWarmUpStatisticsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string|int  $id  Integer. ID of the warm-up campaign.
     * @param  mixed  $period  Preset period. Allowed values: two_weeks, month. Required when date_from / date_to are not provided.
     * @param  mixed  $dateFrom  String (YYYY-MM-DD). Start of a custom date range. Required when period is not provided.
     * @param  mixed  $dateTo  String (YYYY-MM-DD). End of a custom date range. Must be ≥ date_from and ≥ the campaign start date. Required when period is not provided.
     */
    public function __construct(
        protected string|int $id,
        protected mixed $period = null,
        protected mixed $dateFrom = null,
        protected mixed $dateTo = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/warm-up/statistics/{$this->id}";
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'period' => $this->period,
            'date_from' => $this->dateFrom,
            'date_to' => $this->dateTo,
        ], fn (mixed $value): bool => $value !== null);
    }
}
