<?php

namespace HelgeSverre\Snov\Requests\ProspectManagement;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class AddProspectToListRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $email  The prospect’s email address.
     * @param  mixed  $fullName  The prospect’s full name.
     * @param  mixed  $firstName  The prospect’s first name.
     * @param  mixed  $lastName  The prospect’s last name.
     * @param  mixed  $phones  Array with prospect's phone numbers.
     * @param  mixed  $country  The prospect’s country. The country names are defined here. Please, only use countries from this list.
     * @param  mixed  $locality  The prospect’s locality.
     * @param  mixed  $position  The prospect’s job title.
     * @param  mixed  $companyName  The name of the prospect’s company.
     * @param  mixed  $companySite  The prospect’s company website. Please, use the http://example.com format.
     * @param  mixed  $updateContact  Updates an existing prospect. Accepts true or false.If true and a prospect with this email address already exists in one of the lists, the system updates the existing profile.If false, the system does not update the existing profile.
     * @param  mixed  $createDuplicates  Creates a duplicate prospect. Accepts true or false.If true and a prospect with this email address already exists in one of the lists, the system creates a duplicate profile.If false, the system does not create a duplicate profile.Only one parameter, updateContact or createDuplicates, can be set to true.
     * @param  mixed  $customFields  You can add custom values into previously created custom fields. To do this specify the name of the custom field in the [brackets].
     * @param  mixed  $socialLinks  A link to the prospect’s social media profile. Specify the name of the social network in the [brackets] (LinkedIn, Facebook, or X).
     * @param  mixed  $listId  The identifier of the list the prospect belongs to.
     */
    public function __construct(
        protected mixed $email = null,
        protected mixed $fullName = null,
        protected mixed $firstName = null,
        protected mixed $lastName = null,
        protected mixed $phones = null,
        protected mixed $country = null,
        protected mixed $locality = null,
        protected mixed $position = null,
        protected mixed $companyName = null,
        protected mixed $companySite = null,
        protected mixed $updateContact = null,
        protected mixed $createDuplicates = null,
        protected mixed $customFields = null,
        protected mixed $socialLinks = null,
        protected mixed $listId = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/add-prospect-to-list';
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'email' => $this->email,
            'fullName' => $this->fullName,
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'phones' => $this->phones,
            'country' => $this->country,
            'locality' => $this->locality,
            'position' => $this->position,
            'companyName' => $this->companyName,
            'companySite' => $this->companySite,
            'updateContact' => $this->updateContact,
            'createDuplicates' => $this->createDuplicates,
            'customFields' => $this->customFields,
            'socialLinks' => $this->socialLinks,
            'listId' => $this->listId,
        ], fn (mixed $value): bool => $value !== null);
    }
}
