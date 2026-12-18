# Academy preview — 18 December 2026

Goal: a separate private Academy preview following Kayla's 16 December PDF, with the existing marketing brand, photos, navigation and footer. Homepage appearance and application processing stay unchanged.

Files: Academy controller/route, Blade view and scoped CSS, shared mentorship form partial, feature tests and project memory.

Checks: prove the missing route fails first; cover preview access, referral buttons disabled, section order, full shared mentorship fields and homepage regression; run relevant application tests, Pint, Vite build, desktop/phone browser checks, scanloop and independent review, then push and check CI.

Preview limitations: no referral URL supplied. Independent registration is a disabled form preview; it does not collect data, notify staff or grant training access. Real referral intake and manual approval must be implemented/tested before publication. Referral payout wording needs checking against the platform terms. The separate original Why Academy introduction is missing; use the supplied mission copy as interim wording. All photos are interim existing assets.

No deployment or public navigation link is authorized. Production access is restricted to administrators; local/testing environments support guest preview. The route sends noindex headers. Existing mentorship submissions continue through the existing application endpoint.

Package source consulted: installed Laravel `vendor/laravel/framework/src/Illuminate/View/Concerns/ManagesComponents.php` (Blade composition); no new dependency.

## Validation and review status

Code commit `46f3bc4`: relevant PHPUnit run passed (55 tests, 325 assertions); Academy rerun passed (3 tests, 44 assertions). Targeted Pint and Vite production build passed. Desktop and 393px phone hero, pathway cards and mentorship anchor checked in Edge. Shared application section was compared exactly against the previous homepage. No production deployment.

Scanloop passed configured gitleaks and Semgrep checks on the code commit; no dependency files changed, so dependency scanning was not applicable. Runtime reviewers reported 5/5 with no findings for correctness, security and quality; the security reply coverage format was rejected by the review runner. The remaining presentation panel and security schema correction could not finish because the reviewer account reached its usage limit. The full independent review gate is therefore INCOMPLETE, not passed.

CI passed on code commit `46f3bc4` and notes commit `dbc9f0f` (run 50147671337). Referral intake, staff notifications, approval and independent course access are not implemented by this visual preview. Publication still needs the URL, referral terms check, final photos/intro and completed review.
