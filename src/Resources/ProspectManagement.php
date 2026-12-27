<?php

namespace HelgeSverre\Snov\Resources;

use HelgeSverre\Snov\Requests\ProspectManagement\AddProspectToListRequest;
use HelgeSverre\Snov\Requests\ProspectManagement\AddTagsToProspectRequest;
use HelgeSverre\Snov\Requests\ProspectManagement\CreateNewProspectListRequest;
use HelgeSverre\Snov\Requests\ProspectManagement\FindProspectByEmailRequest;
use HelgeSverre\Snov\Requests\ProspectManagement\FindProspectByIDRequest;
use HelgeSverre\Snov\Requests\ProspectManagement\FindProspectsCustomFieldsRequest;
use HelgeSverre\Snov\Requests\ProspectManagement\RemoveTagsFromProspectRequest;
use HelgeSverre\Snov\Requests\ProspectManagement\SeeUserListsRequest;
use HelgeSverre\Snov\Requests\ProspectManagement\ViewProspectsInListRequest;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class ProspectManagement extends BaseResource
{
    /**
     * Add prospect to a specific list. This method will be useful for those who want
     * to automate adding prospects to lists with active email drip campaigns. This way
     * after a prospect is automatically added to a chosen list, an email drip campaign
     * will be started for them automatically.
     */
    public function addProspectToList(
        mixed $email = null,
        mixed $fullName = null,
        mixed $firstName = null,
        mixed $lastName = null,
        mixed $phones = null,
        mixed $country = null,
        mixed $locality = null,
        mixed $position = null,
        mixed $companyName = null,
        mixed $companySite = null,
        mixed $updateContact = null,
        mixed $createDuplicates = null,
        mixed $customFields = null,
        mixed $socialLinks = null,
        mixed $listId = null,
    ): Response {
        return $this->connector->send(new AddProspectToListRequest(
            email: $email,
            fullName: $fullName,
            firstName: $firstName,
            lastName: $lastName,
            phones: $phones,
            country: $country,
            locality: $locality,
            position: $position,
            companyName: $companyName,
            companySite: $companySite,
            updateContact: $updateContact,
            createDuplicates: $createDuplicates,
            customFields: $customFields,
            socialLinks: $socialLinks,
            listId: $listId,
        ));
    }

    /**
     * Find prospects from your lists by id. Knowing the id of a specific prospect you
     * can get full information on the prospect, including the lists and campaigns
     * they’ve been added to.
     */
    public function findProspectByID(
        mixed $id = null,
    ): Response {
        return $this->connector->send(new FindProspectByIDRequest(
            id: $id,
        ));
    }

    /**
     * Find prospect from your lists by email address. When you search by email, you
     * receive a list of all prospects tied to this email address. Every element of the
     * list contains full information on the prospect, including the lists and
     * campaigns they’ve been added to.
     */
    public function findProspectByEmail(
        mixed $email = null,
    ): Response {
        return $this->connector->send(new FindProspectByEmailRequest(
            email: $email,
        ));
    }

    /**
     * This method adds tags to a prospect, the same way as adding a tag on the
     * prospect card. The tags are added to the tags the prospect already has. If your
     * account already has a tag with the same name (case-insensitive), that tag is
     * assigned; otherwise a new tag without a color is created. A tag the prospect
     * already has is skipped without an error. HTML and surrounding spaces are removed
     * from the names, and a name that is empty after that is skipped. The change
     * appears on the prospect card right away and in the prospect history shortly
     * after.
     */
    public function addTagsToProspect(
        string|int $prospectId,
        mixed $tags = null,
    ): Response {
        return $this->connector->send(new AddTagsToProspectRequest(
            prospectId: $prospectId,
            tags: $tags,
        ));
    }

    /**
     * This method removes tags with the given names (case-insensitive) from a
     * prospect, the same way as × on the prospect card. The tag is removed only from
     * this prospect: it stays on your other prospects. A tag that no prospect has any
     * more is removed from your account, as in the app. A name the prospect has no tag
     * with is skipped without an error. If you have the permission to view team
     * records, the tags team members added to the prospect are removed too; otherwise
     * only your own tags are removed.
     */
    public function removeTagsFromProspect(
        string|int $prospectId,
        mixed $tags = null,
    ): Response {
        return $this->connector->send(new RemoveTagsFromProspectRequest(
            prospectId: $prospectId,
            tags: $tags,
        ));
    }

    /**
     * This method returns a list of all custom fields created by the user, including
     * the fields’ name, whether the field is optional or required, and the field’s
     * data type.
     */
    public function findProspectsCustomFields(): Response
    {
        return $this->connector->send(new FindProspectsCustomFieldsRequest());
    }

    /**
     * This method returns all lists created by the user. You can use this method to
     * review lists that can be used for an email drip campaign.
     */
    public function seeUserLists(): Response
    {
        return $this->connector->send(new SeeUserListsRequest());
    }

    /**
     * This method returns all the data on prospects in a specific list, including
     * prospect’s data like email addresses and their status.
     */
    public function viewProspectsInList(
        mixed $listId = null,
        mixed $page = null,
        mixed $perPage = null,
    ): Response {
        return $this->connector->send(new ViewProspectsInListRequest(
            listId: $listId,
            page: $page,
            perPage: $perPage,
        ));
    }

    /**
     * Use this method to create new prospect lists in your account.
     */
    public function createNewProspectList(
        mixed $name = null,
    ): Response {
        return $this->connector->send(new CreateNewProspectListRequest(
            name: $name,
        ));
    }
}
