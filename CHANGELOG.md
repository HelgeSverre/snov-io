# Changelog

All notable changes to `helgesverre/snov-io` will be documented in this file.

## v2.0.0 - 2026-12-27

### Breaking Changes

- **Snov.io v2 API migration:** Replaced removed v1 finder and verifier endpoints with Snov.io's async v2 `start` → `result` endpoints:
  - `EmailFinder::domainSearchV2()` → `startDomainSearch()`, `getDomainSearchResult()`, `startDomainSearchProspects()`, `getDomainSearchProspectsResult()`, `startDomainSearchProspectsEmails()`, `getDomainSearchProspectsEmailsResult()`, `startDomainSearchEmails()`, `getDomainSearchEmailsResult()`, `startDomainSearchGenericContacts()`, `getDomainSearchGenericContactsResult()`
  - `EmailFinder::emailFinder()` & `addNamesToFindEmails()` → `startEmailsByDomainByName()`, `getEmailsByDomainByNameResult()`
  - `EmailFinder::addURLToSearchForProspect()` & `getProspectWithURL()` → `startLinkedInProfilesByURLs()`, `getLinkedInProfilesByURLsResult()`
  - `EmailFinder::emailCount()` → `checkNumberOfAvailableEmails()`
  - `EmailFinder::getProfileWithEmail()` → `enrichPersonProfileFromEmail()`
  - `EmailVerifier::emailVerifier()` & `addEmailsForVerification()` → `startEmailVerification()`, `getEmailVerificationResult()`
- **Renamed resource:** `DripCampaigns` (`$snov->dripCampaigns()`) has been renamed and expanded to `Campaigns` (`$snov->campaigns()`).
- **Webhook path parameter:** `Webhooks::changeWebhookStatus()` and `Webhooks::deleteAWebhook()` now require `$webhookId` as the first argument (fixing the previously hardcoded `/v2/webhooks/webhook_id` path).

### Added

- **New Resources & Endpoints (85 total endpoints across 9 resources):**
  - `EmailAccount` (`$snov->emailAccount()`): list, add, update, delete email accounts, and check sender SMTP/IMAP status.
  - `EmailWarmup` (`$snov->emailWarmup()`): warm-up campaign CRUD, statistics, and global inbox filter tag management.
  - `Campaigns` (`$snov->campaigns()`): campaign CRUD, state actions, schedules, email step content CRUD, recipient status & move-to-step, v2 Do-not-email blacklists CRUD, and v2 analytics/progress/activity/replies.
  - `EmailFinder` (`$snov->emailFinder()`): async Domain Search, Database Search (prospects & companies), Company Domain by Name, and LinkedIn Profiles by URLs.
  - `ProspectManagement` (`$snov->prospectManagement()`): `addTagsToProspect()`, `removeTagsFromProspect()`, and `createDuplicates` support on `addProspectToList()`.
  - `Crm` (`$snov->crm()`): `getListOfPipelines()` and `getListOfPipelineStages()`.
- Added `offset` pagination parameter to `viewSentEmails`, `getInfoAboutCampaignOpens`, `checkLinkClicks`, and `seeCampaignEmailReplies`.
- Added `@method` annotations to the `Snov` facade for IDE autocompletion across all 9 resources.
- Added `@deprecated` annotation to `AddToDoNotEmailListRequest` (scheduled for sunset by Snov.io on January 31, 2027).
- Added live-recorded, sanitized Saloon fixtures (44 fixtures) and Pest resource test suites covering all 9 resources.

### Fixed

- Implemented `Saloon\Contracts\Body\HasBody` on all request classes using `HasJsonBody` (fixes Saloon v3 `ChecksForHasBody` exception; thanks to [@alexrandom](https://github.com/alexrandom) in [#1](https://github.com/HelgeSverre/snov-io/pull/1)).
- Preserved `false` and `0` payload values in `defaultBody()` / `defaultQuery()` instead of stripping them with bare `array_filter()`.
- Avoided property name collisions between request parameters (e.g. `$body`) and Saloon's `HasJsonBody` trait.
- Updated `bin/generate.php` and `bin/codegen.php` to support Snov.io's v2 multi-endpoint docs, path parameter interpolation, and Saloon v3 contracts.
- Replaced broken Packagist README badges with working `flat.badgen.net` badges.

## v1.0.1 - 2024-02-16

- Automatically authenticate the client when using resource methods on `Snov`.
- Make request fields nullable by default.
- Add Webhook API endpoints and update README.

## v1.0.0 - 2024-02-16

- Initial release with Saloon v3 support for Snov.io v1 API (`DripCampaigns`, `EmailFinder`, `EmailVerifier`, `ProspectManagement`, `UserAccount`).
