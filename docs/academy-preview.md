# Academy review preview

## Current state ? 18 December 2026

Kayla's exact creator referral URL is configured in `config/academy.php` and used by both external registration actions in new tabs. Public labels use ?our designated referral link?. The introduction is ?Boss Doll Creators Presents Boss Doll Academy.?

The Academy replaces the active Doll After Dark page: the legacy URL redirects to `/academy`; navigation and Site Editor use Boss Doll Academy. Retired settings and original photo files are retained without being rendered. The old URL has been removed from the static sitemap; add Academy's canonical URL only at approved publication.

The independent registration and business enquiry forms save to the admin-only Academy Inbox, validate separately and use CSRF, consent, honeypot and throttling. Submissions notify admins and queue email to `admin@bossdollcreators.com`, independently of the legacy onboarding recipient. Notification outages do not remove saved submissions. Staff record the referral check and mark verified/rejected; enquiries can be resolved. Neither submission nor verification creates accounts, enrolments or managed-model applications. Staff must arrange member access separately after verification. The full existing mentorship form still posts through its original workflow.

Production stays private by default (`ACADEMY_PUBLISHED=false`); local preview and authenticated administrators can review it. Both GET and POST share the same access rule. Publication requires a separate explicit deployment decision, final logo/photos, payout-terms confirmation and completed review. This change does not migrate the whole system's mail identities, DNS, passwords or legal identity.

## Validation

The initial feature tests failed on the missing routes/model/table and old introduction. After implementation, 70 relevant tests / 458 assertions passed, including exact referral URLs, redirect/editor replacement, form persistence, validation, staff email queueing, permission checks, throttling, notification outage recovery and no automatic course access. Targeted Pint and Vite build passed. The additive migration was applied only to the guarded local database.

The browser connection recovered after timeouts. Enabled registration and business enquiry fields, consent and submit layouts were inspected on desktop and at 393px phone width. Form submissions were tested by HTTP feature tests rather than sending browser-generated emails. Actual outbound delivery to the business mailbox and third-party account registration have not been tested. Independent intake and admin reviews returned no blocking/major findings. One minor admin validation-recovery issue was reproduced with a failing test and fixed. The remaining presentation/documentation panel hit the reviewer account usage limit; the full review gate is incomplete.

Detailed follow-up plan and source provenance: `docs/academy-referral-completion.md`.

## Security scan scope

The code commit passed the configured current-diff gitleaks and Semgrep checks. The required full-history scan found six historical credential findings in old `.env` / `.env.example` commits. Prior notes report old credentials revoked, but this run does not independently verify revocation. These historical findings remain unresolved release checks; the full history is not described as clean. No current credentials or private uploads were committed.

## Preview notice removal

Removed the visible approval/photo notice at the user's request. Preview access restrictions remain unchanged. The existing page-render regression failed while the notice was present, then all four Academy preview tests passed (52 assertions) after removal.

## Public publication follow-up - 18 December 2026

The user explicitly requested public access after private release 33b491d. This supersedes the earlier private-only publication instructions above: Academy now defaults to published, appears in Explore for anonymous visitors and is included in the sitemap. An explicit ACADEMY_PUBLISHED=false remains an operational override; staff inbox and course access remain protected. Nineteen focused tests passed (194 assertions), including production public navigation, sitemap/canonical behavior, private override and form/admin regressions. No new migration or asset build is needed for this follow-up. Server publication remains pending.
