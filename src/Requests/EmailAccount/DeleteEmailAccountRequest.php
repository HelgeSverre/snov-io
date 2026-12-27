<?php

namespace HelgeSverre\Snov\Requests\EmailAccount;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DeleteEmailAccountRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  string|int  $id  Integer. ID of the sender account to delete.
     */
    public function __construct(
        protected string|int $id,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/sender-accounts/emails/{$this->id}";
    }
}
