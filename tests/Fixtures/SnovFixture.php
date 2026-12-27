<?php

namespace HelgeSverre\Snov\Tests\Fixtures;

use Saloon\Http\Faking\Fixture;

class SnovFixture extends Fixture
{
    protected function defineSensitiveHeaders(): array
    {
        return [
            'Set-Cookie' => 'REDACTED',
        ];
    }

    protected function defineSensitiveJsonParameters(): array
    {
        if (getenv('SNOV_RECORDING')) {
            return [];
        }

        return [
            'access_token' => 'REDACTED_ACCESS_TOKEN',
        ];
    }
}
