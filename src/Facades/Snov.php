<?php

namespace HelgeSverre\Snov\Facades;

use HelgeSverre\Snov\Resources\Campaigns;
use HelgeSverre\Snov\Resources\Crm;
use HelgeSverre\Snov\Resources\EmailAccount;
use HelgeSverre\Snov\Resources\EmailFinder;
use HelgeSverre\Snov\Resources\EmailVerifier;
use HelgeSverre\Snov\Resources\EmailWarmup;
use HelgeSverre\Snov\Resources\ProspectManagement;
use HelgeSverre\Snov\Resources\UserAccount;
use HelgeSverre\Snov\Resources\Webhooks;
use Illuminate\Support\Facades\Facade;

/**
 * @method static Campaigns campaigns()
 * @method static Crm crm()
 * @method static EmailAccount emailAccount()
 * @method static EmailFinder emailFinder()
 * @method static EmailVerifier emailVerifier()
 * @method static EmailWarmup emailWarmup()
 * @method static ProspectManagement prospectManagement()
 * @method static UserAccount userAccount()
 * @method static Webhooks webhooks()
 *
 * @see \HelgeSverre\Snov\Snov
 */
class Snov extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \HelgeSverre\Snov\Snov::class;
    }
}
