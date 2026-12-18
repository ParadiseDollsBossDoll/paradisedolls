# Academy referral and page replacement — 18 December 2026

Goal: apply Kayla's follow-up to the Academy preview. The old Doll After Dark URL redirects to Academy; its active navigation/editor entry is replaced. Existing homepage layout and full mentorship processing remain. Use the exact user-supplied referral URL for both external registration actions; public labels do not name the platform.

Add two distinct, validated and throttled forms: independent registration (name, creator username, email, optional WhatsApp, privacy acknowledgement) and business enquiries (name, email, message). Save both to an admin inbox before notifying staff at the confirmed business address. Independent requests remain pending; staff record evidence and mark referral verified/rejected. This does not create an agency account or grant courses automatically. Staff must fulfil access through the existing member/course process after verification.

Keep the page private in production until explicitly published; no deployment is authorized. Final logo/photos and payout-terms confirmation remain outstanding. Global identity/email migration is separate; do not change production credentials or DNS.

Files: Academy config/access helper/controller/view/CSS; submission model, migration, public/admin controllers and inbox; shared admin alert recipient option; navigation/editor definition and legacy route/sitemap; feature tests and project notes.

Checks: failing feature tests first, then submission persistence/validation/notifications, admin-only review, zero automatic accounts/enrolments, URL fidelity, legacy redirect, editor/homepage regression, browser desktop/mobile, Pint/build, configured scanners, independent review if available, commit/push/CI. Reviewer quota previously blocked the full review and must not be reported as passed.

Laravel source consulted after `opensrc path laravel/framework`: installed `vendor/laravel/framework/src/Illuminate/Validation/Validator.php` (`validateWithBag`), `Illuminate/Database/Schema/Blueprint.php`, and `Illuminate/Foundation/Http/FormRequest.php`.

Mockery test source: `vendor/mockery/mockery/library/Mockery/Expectation.php` (`times`, `andThrow`); `opensrc path mockery/mockery` was attempted but stalled and was interrupted. No dependency was added.

## Public publication follow-up - 18 December 2026

The user explicitly requested public access after private release 33b491d. This supersedes the earlier private-only publication instructions above: Academy now defaults to published, appears in Explore for anonymous visitors and is included in the sitemap. An explicit ACADEMY_PUBLISHED=false remains an operational override; staff inbox and course access remain protected. Nineteen focused tests passed (194 assertions), including production public navigation, sitemap/canonical behavior, private override and form/admin regressions. No new migration or asset build is needed for this follow-up. Server publication remains pending.
