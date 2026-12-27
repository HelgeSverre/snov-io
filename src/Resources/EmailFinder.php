<?php

namespace HelgeSverre\Snov\Resources;

use HelgeSverre\Snov\Requests\EmailFinder\CheckNumberOfAvailableEmailsRequest;
use HelgeSverre\Snov\Requests\EmailFinder\EnrichPersonProfileFromEmailRequest;
use HelgeSverre\Snov\Requests\EmailFinder\GetCompanyDomainByNameResultRequest;
use HelgeSverre\Snov\Requests\EmailFinder\GetDatabaseSearchCompaniesResultRequest;
use HelgeSverre\Snov\Requests\EmailFinder\GetDatabaseSearchProspectsEmailsResultRequest;
use HelgeSverre\Snov\Requests\EmailFinder\GetDatabaseSearchProspectsResultRequest;
use HelgeSverre\Snov\Requests\EmailFinder\GetDomainSearchEmailsResultRequest;
use HelgeSverre\Snov\Requests\EmailFinder\GetDomainSearchGenericContactsResultRequest;
use HelgeSverre\Snov\Requests\EmailFinder\GetDomainSearchProspectsEmailsResultRequest;
use HelgeSverre\Snov\Requests\EmailFinder\GetDomainSearchProspectsResultRequest;
use HelgeSverre\Snov\Requests\EmailFinder\GetDomainSearchResultRequest;
use HelgeSverre\Snov\Requests\EmailFinder\GetEmailsByDomainByNameResultRequest;
use HelgeSverre\Snov\Requests\EmailFinder\GetLinkedInProfilesByURLsResultRequest;
use HelgeSverre\Snov\Requests\EmailFinder\StartCompanyDomainByNameRequest;
use HelgeSverre\Snov\Requests\EmailFinder\StartDatabaseSearchCompaniesRequest;
use HelgeSverre\Snov\Requests\EmailFinder\StartDatabaseSearchProspectsEmailsRequest;
use HelgeSverre\Snov\Requests\EmailFinder\StartDatabaseSearchProspectsRequest;
use HelgeSverre\Snov\Requests\EmailFinder\StartDomainSearchEmailsRequest;
use HelgeSverre\Snov\Requests\EmailFinder\StartDomainSearchGenericContactsRequest;
use HelgeSverre\Snov\Requests\EmailFinder\StartDomainSearchProspectsEmailsRequest;
use HelgeSverre\Snov\Requests\EmailFinder\StartDomainSearchProspectsRequest;
use HelgeSverre\Snov\Requests\EmailFinder\StartDomainSearchRequest;
use HelgeSverre\Snov\Requests\EmailFinder\StartEmailsByDomainByNameRequest;
use HelgeSverre\Snov\Requests\EmailFinder\StartLinkedInProfilesByURLsRequest;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class EmailFinder extends BaseResource
{
    /**
     * Enter a domain name and Snov.io will return company info, emails and prospect
     * profiles. 1 credit per each POST request. You won’t be charged if you get no
     * results. 1 credit for every prospect profile with an email.
     */
    public function startDomainSearch(
        mixed $domain = null,
    ): Response {
        return $this->connector->send(new StartDomainSearchRequest(
            domain: $domain,
        ));
    }

    /**
     * Enter a domain name and Snov.io will return company info, emails and prospect
     * profiles. 1 credit per each POST request. You won’t be charged if you get no
     * results. 1 credit for every prospect profile with an email.
     */
    public function getDomainSearchResult(
        string|int $taskHash,
    ): Response {
        return $this->connector->send(new GetDomainSearchResultRequest(
            taskHash: $taskHash,
        ));
    }

    /**
     * Enter a domain name and Snov.io will return company info, emails and prospect
     * profiles. 1 credit per each POST request. You won’t be charged if you get no
     * results. 1 credit for every prospect profile with an email.
     */
    public function startDomainSearchProspects(
        mixed $domain = null,
        mixed $positions = null,
        mixed $page = null,
    ): Response {
        return $this->connector->send(new StartDomainSearchProspectsRequest(
            domain: $domain,
            positions: $positions,
            page: $page,
        ));
    }

    /**
     * Enter a domain name and Snov.io will return company info, emails and prospect
     * profiles. 1 credit per each POST request. You won’t be charged if you get no
     * results. 1 credit for every prospect profile with an email.
     */
    public function getDomainSearchProspectsResult(
        string|int $taskHash,
    ): Response {
        return $this->connector->send(new GetDomainSearchProspectsResultRequest(
            taskHash: $taskHash,
        ));
    }

    /**
     * Enter a domain name and Snov.io will return company info, emails and prospect
     * profiles. 1 credit per each POST request. You won’t be charged if you get no
     * results. 1 credit for every prospect profile with an email.
     */
    public function startDomainSearchProspectsEmails(
        string|int $prospectHash,
    ): Response {
        return $this->connector->send(new StartDomainSearchProspectsEmailsRequest(
            prospectHash: $prospectHash,
        ));
    }

    /**
     * Enter a domain name and Snov.io will return company info, emails and prospect
     * profiles. 1 credit per each POST request. You won’t be charged if you get no
     * results. 1 credit for every prospect profile with an email.
     */
    public function getDomainSearchProspectsEmailsResult(
        string|int $taskHash,
    ): Response {
        return $this->connector->send(new GetDomainSearchProspectsEmailsResultRequest(
            taskHash: $taskHash,
        ));
    }

    /**
     * Enter a domain name and Snov.io will return company info, emails and prospect
     * profiles. 1 credit per each POST request. You won’t be charged if you get no
     * results. 1 credit for every prospect profile with an email.
     */
    public function startDomainSearchEmails(
        mixed $domain = null,
    ): Response {
        return $this->connector->send(new StartDomainSearchEmailsRequest(
            domain: $domain,
        ));
    }

    /**
     * Enter a domain name and Snov.io will return company info, emails and prospect
     * profiles. 1 credit per each POST request. You won’t be charged if you get no
     * results. 1 credit for every prospect profile with an email.
     */
    public function getDomainSearchEmailsResult(
        string|int $taskHash,
    ): Response {
        return $this->connector->send(new GetDomainSearchEmailsResultRequest(
            taskHash: $taskHash,
        ));
    }

    /**
     * Enter a domain name and Snov.io will return company info, emails and prospect
     * profiles. 1 credit per each POST request. You won’t be charged if you get no
     * results. 1 credit for every prospect profile with an email.
     */
    public function startDomainSearchGenericContacts(
        mixed $domain = null,
    ): Response {
        return $this->connector->send(new StartDomainSearchGenericContactsRequest(
            domain: $domain,
        ));
    }

    /**
     * Enter a domain name and Snov.io will return company info, emails and prospect
     * profiles. 1 credit per each POST request. You won’t be charged if you get no
     * results. 1 credit for every prospect profile with an email.
     */
    public function getDomainSearchGenericContactsResult(
        string|int $taskHash,
    ): Response {
        return $this->connector->send(new GetDomainSearchGenericContactsResultRequest(
            taskHash: $taskHash,
        ));
    }

    /**
     * Search the database for prospects and companies. Use filters to narrow down your
     * search.
     */
    public function startDatabaseSearchProspects(
        mixed $filters = null,
        mixed $page = null,
    ): Response {
        return $this->connector->send(new StartDatabaseSearchProspectsRequest(
            filters: $filters,
            page: $page,
        ));
    }

    /**
     * Search the database for prospects and companies. Use filters to narrow down your
     * search.
     */
    public function getDatabaseSearchProspectsResult(
        string|int $taskHash,
    ): Response {
        return $this->connector->send(new GetDatabaseSearchProspectsResultRequest(
            taskHash: $taskHash,
        ));
    }

    /**
     * Search the database for prospects and companies. Use filters to narrow down your
     * search.
     */
    public function startDatabaseSearchProspectsEmails(
        string|int $taskHash,
    ): Response {
        return $this->connector->send(new StartDatabaseSearchProspectsEmailsRequest(
            taskHash: $taskHash,
        ));
    }

    /**
     * Search the database for prospects and companies. Use filters to narrow down your
     * search.
     */
    public function getDatabaseSearchProspectsEmailsResult(
        string|int $taskHash,
    ): Response {
        return $this->connector->send(new GetDatabaseSearchProspectsEmailsResultRequest(
            taskHash: $taskHash,
        ));
    }

    /**
     * Search the database for prospects and companies. Use filters to narrow down your
     * search.
     */
    public function startDatabaseSearchCompanies(
        mixed $filters = null,
        mixed $page = null,
    ): Response {
        return $this->connector->send(new StartDatabaseSearchCompaniesRequest(
            filters: $filters,
            page: $page,
        ));
    }

    /**
     * Search the database for prospects and companies. Use filters to narrow down your
     * search.
     */
    public function getDatabaseSearchCompaniesResult(
        string|int $taskHash,
    ): Response {
        return $this->connector->send(new GetDatabaseSearchCompaniesResultRequest(
            taskHash: $taskHash,
        ));
    }

    /**
     * With this API method, you can find out the number of email addresses from a
     * certain domain in our database. It`s completely free, so you don`t need credits
     * to use it!
     */
    public function checkNumberOfAvailableEmails(
        mixed $domain = null,
    ): Response {
        return $this->connector->send(new CheckNumberOfAvailableEmailsRequest(
            domain: $domain,
        ));
    }

    /**
     * Enter the prospect's name and company domain, and Snov.io will return their
     * verified email address. The easiest way to send this request is through a raw
     * JSON body. That said, here's an example if you prefer using Params
     */
    public function startEmailsByDomainByName(
        mixed $rows = null,
        mixed $firstName = null,
        mixed $lastName = null,
        mixed $domain = null,
        mixed $webhookUrl = null,
    ): Response {
        return $this->connector->send(new StartEmailsByDomainByNameRequest(
            rows: $rows,
            firstName: $firstName,
            lastName: $lastName,
            domain: $domain,
            webhookUrl: $webhookUrl,
        ));
    }

    /**
     * Enter the prospect's name and company domain, and Snov.io will return their
     * verified email address. The easiest way to send this request is through a raw
     * JSON body. That said, here's an example if you prefer using Params
     */
    public function getEmailsByDomainByNameResult(
        mixed $taskHash = null,
    ): Response {
        return $this->connector->send(new GetEmailsByDomainByNameResultRequest(
            taskHash: $taskHash,
        ));
    }

    /**
     * Enter company names, and Snov.io will return their domain addresses
     */
    public function startCompanyDomainByName(
        mixed $names = null,
        mixed $webhookUrl = null,
    ): Response {
        return $this->connector->send(new StartCompanyDomainByNameRequest(
            names: $names,
            webhookUrl: $webhookUrl,
        ));
    }

    /**
     * Enter company names, and Snov.io will return their domain addresses
     */
    public function getCompanyDomainByNameResult(
        mixed $taskHash = null,
    ): Response {
        return $this->connector->send(new GetCompanyDomainByNameResultRequest(
            taskHash: $taskHash,
        ));
    }

    /**
     * Enter LinkedIn members’ URLs, and Snov.io will retrieve their complete profile
     * information.
     */
    public function startLinkedInProfilesByURLs(
        mixed $urls = null,
        mixed $webhookUrl = null,
    ): Response {
        return $this->connector->send(new StartLinkedInProfilesByURLsRequest(
            urls: $urls,
            webhookUrl: $webhookUrl,
        ));
    }

    /**
     * Enter LinkedIn members’ URLs, and Snov.io will retrieve their complete profile
     * information.
     */
    public function getLinkedInProfilesByURLsResult(
        mixed $taskHash = null,
    ): Response {
        return $this->connector->send(new GetLinkedInProfilesByURLsResultRequest(
            taskHash: $taskHash,
        ));
    }

    /**
     * Provide an email address and Snov.io will return all the profile information
     * connected to the provided email address owner from the database.If we find no
     * information about the email owner in our database, you will not be charged for
     * the request.
     */
    public function enrichPersonProfileFromEmail(
        mixed $email = null,
    ): Response {
        return $this->connector->send(new EnrichPersonProfileFromEmailRequest(
            email: $email,
        ));
    }
}
