<?php

namespace HelgeSverre\Snov\Requests\EmailAccount;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetAListOfAllEmailAccountsRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct()
    {
    }

    public function resolveEndpoint(): string
    {
        return '/v2/sender-accounts/emails';
    }
}
