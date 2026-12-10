# Mobile Navigation Startup Fix (2026-12-11)

## Cause and Scope

The live homepage bundle `app-B5ETIpgH.js` was fetched read-only and contained
`broadcaster:"reverb",key:void 0`. The archived release was built without the
production environment. Pusher throws when the key is missing, aborting shared
module evaluation before Alpine starts. Admin and member sidebar, account and
notification buttons depend on Alpine; this is not evidence of lost accounts.

`resources/js/echo.js` now skips realtime when the public key or host is absent
and catches synchronous connection setup errors. Configured authenticated
subscriptions are unchanged. Community code already handles absent Echo.
No database, authentication, saved content or dependency changes.

## Verification

- New regression tests failed for absent settings and a throwing constructor
  before the fix, then passed after it; configured connection is also tested.
- Fourteen combined realtime, homepage-motion and review-editor tests passed.
- Vite production build passed (existing font/chunk warnings remain).
- Tests use a constructor stub; real iPhone/admin/member end-to-end checks and
  live authenticated notification delivery remain required after activation.

## Build Requirement

Build using the server's existing production environment, not an unconfigured
archive. For a temporary release, securely copy the server `.env` into that
release before building; never print, commit or copy it into `public/`.
Keep file permissions restricted. Never create dummy production keys.
Back up the live build manifest before activation and retain old hashed assets
for rollback. Both missing-config resilience and correct production settings
are required: gracefully disabling realtime is not restored realtime delivery.
