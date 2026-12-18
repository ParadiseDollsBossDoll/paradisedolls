# Academy review preview

## Current state ? 18 December 2026

Kayla's exact creator referral URL is configured in `config/academy.php` and used by both external registration actions in new tabs. Public labels use ?our designated referral link?. The introduction is ?Boss Doll Creators Presents Boss Doll Academy.?

The Academy replaces the active Doll After Dark page: the legacy URL redirects to `/academy`; navigation and Site Editor use Boss Doll Academy. Retired settings and original photo files are retained without being rendered. The old URL has been removed from the static sitemap; add Academy's canonical URL only at approved publication.

The independent registration and business enquiry forms save to the admin-only Academy Inbox, validate separately and use CSRF, consent, honeypot and throttling. Submissions notify admins and queue email to `admin@bossdollcreators.com`, independently of the legacy onboarding recipient. Notification outages do not remove saved submissions. Staff record the referral check and mark verified/rejected; enquiries can be resolved. Neither submission nor verification creates accounts, enrolments or managed-model applications. Staff must arrange member access separately after verification. The full existing mentorship form still posts through its original workflow.

Production stays private by default (`ACADEMY_PUBLISHED=false`); local preview and authenticated administrators can review it. Both GET and POST share the same access rule. Publication requires a separate explicit deployment decision, final logo/photos, payout-terms confirmation and completed review. This change does not migrate the whole system's mail identities, DNS, passwords or legal identity.

## Validation

The initial feature tests failed on the missing routes/model/table and old introduction. After implementation, 69 relevant tests / 452 assertions passed, including exact referral URLs, redirect/editor replacement, form persistence, validation, staff email queueing, permission checks, throttling, notification outage recovery and no automatic course access. Targeted Pint and Vite build passed. The additive migration was applied only to the guarded local database.

Earlier preview desktop/393px checks passed. A fresh visual check of the enabled forms was attempted but the Windows computer-use connection timed out; no new visual result is claimed. Actual outbound delivery to the business mailbox and third-party account registration have not been tested. Independent review was previously blocked by reviewer account usage limits; do not treat that gate as passed.

Detailed follow-up plan and source provenance: `docs/academy-referral-completion.md`.
