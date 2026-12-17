# Academy preview — 18 December 2026

Goal: a separate private Academy preview following Kayla's 16 December PDF, with the existing marketing brand, photos, navigation and footer. Homepage appearance and application processing stay unchanged.

Files: Academy controller/route, Blade view and scoped CSS, shared mentorship form partial, feature tests and project memory.

Checks: prove the missing route fails first; cover preview access, referral buttons disabled, section order, full shared mentorship fields and homepage regression; run relevant application tests, Pint, Vite build, desktop/phone browser checks, scanloop and independent review, then push and check CI.

Preview limitations: no referral URL supplied. Independent registration is a disabled form preview; it does not collect data, notify staff or grant training access. Real referral intake and manual approval must be implemented/tested before publication. Referral payout wording needs checking against the platform terms. The separate original Why Academy introduction is missing; use the supplied mission copy as interim wording. All photos are interim existing assets.

No deployment or public navigation link is authorized. Production access is restricted to administrators; local/testing environments support guest preview. The route sends noindex headers. Existing mentorship submissions continue through the existing application endpoint.

Package source consulted: installed Laravel `vendor/laravel/framework/src/Illuminate/View/Concerns/ManagesComponents.php` (Blade composition); no new dependency.
