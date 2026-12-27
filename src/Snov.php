<?php

namespace HelgeSverre\Snov;

use HelgeSverre\Snov\Resources\Campaigns;
use HelgeSverre\Snov\Resources\Crm;
use HelgeSverre\Snov\Resources\EmailAccount;
use HelgeSverre\Snov\Resources\EmailFinder;
use HelgeSverre\Snov\Resources\EmailVerifier;
use HelgeSverre\Snov\Resources\EmailWarmup;
use HelgeSverre\Snov\Resources\ProspectManagement;
use HelgeSverre\Snov\Resources\UserAccount;
use HelgeSverre\Snov\Resources\Webhooks;
use Saloon\Helpers\OAuth2\OAuthConfig;
use Saloon\Http\Connector;
use Saloon\Traits\OAuth2\ClientCredentialsGrant;
use Saloon\Traits\Plugins\AcceptsJson;
use Saloon\Traits\Plugins\HasTimeout;
use SensitiveParameter;

class Snov extends Connector
{
    use AcceptsJson;
    use ClientCredentialsGrant;
    use HasTimeout;

    public function __construct(
        #[SensitiveParameter] protected readonly string $clientId,
        #[SensitiveParameter] protected readonly string $clientSecret,
    ) {
    }

    protected function defaultOauthConfig(): OAuthConfig
    {
        return OAuthConfig::make()
            ->setClientId($this->clientId)
            ->setClientSecret($this->clientSecret)
            ->setTokenEndpoint('/v1/oauth/access_token');
    }

    public function resolveBaseUrl(): string
    {
        return 'https://api.snov.io';
    }

    public function getAuthenticatedClient(): self
    {
        return $this->authenticate($this->getAccessToken());
    }

    public function campaigns(): Campaigns
    {
        return new Campaigns($this->getAuthenticatedClient());
    }

    public function crm(): Crm
    {
        return new Crm($this->getAuthenticatedClient());
    }

    public function emailAccount(): EmailAccount
    {
        return new EmailAccount($this->getAuthenticatedClient());
    }

    public function emailFinder(): EmailFinder
    {
        return new EmailFinder($this->getAuthenticatedClient());
    }

    public function emailVerifier(): EmailVerifier
    {
        return new EmailVerifier($this->getAuthenticatedClient());
    }

    public function emailWarmup(): EmailWarmup
    {
        return new EmailWarmup($this->getAuthenticatedClient());
    }

    public function prospectManagement(): ProspectManagement
    {
        return new ProspectManagement($this->getAuthenticatedClient());
    }

    public function userAccount(): UserAccount
    {
        return new UserAccount($this->getAuthenticatedClient());
    }

    public function webhooks(): Webhooks
    {
        return new Webhooks($this->getAuthenticatedClient());
    }
}
