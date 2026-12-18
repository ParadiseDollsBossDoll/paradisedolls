# Current State

- 2026-12-18 Academy publication: user requested public access after private deployment of 33b491d. Public-by-default config, anonymous Explore link and sitemap entry; explicit ACADEMY_PUBLISHED=false still supports private preview. 19 focused tests / 194 assertions passed. Publication follow-up not yet deployed.

- 2026-12-18 Academy referral follow-up: confirmed external registration URL wired to both buttons; Academy replaces the active Doll After Dark navigation/editor entry and legacy route redirects. Separate pending registration and business enquiry intake, durable admin inbox and manual evidence-based review added; new intake email queues to admin@bossdollcreators.com. No automatic agency accounts/course grants. 70 tests/458 assertions, Pint and build passed; desktop/393px enabled form layouts checked. Current-diff scans passed; full history reports six older credential findings and remaining independent presentation review hit quota. Private production preview remains; not deployed. See docs/academy-preview.md.

- 2026-12-18: Academy private preview implemented at `/academy` from Kayla's 16 December PDF. Existing homepage retained; full application extracted unchanged into a shared partial. Referral URL missing: both referral CTAs and independent intake are disabled previews, with no account creation or course grants. Production preview is admin-only; no navigation/sitemap exposure. Existing photos and missing Why introduction remain interim. Relevant 55 tests/325 assertions, targeted Pint, Vite build, desktop/393px browser anchors and CI 50146378020 passed. Scoped gitleaks/Semgrep passed configured checks. Not deployed. See `docs/academy-preview.md`.

- 2026-12-16: Added general/business WhatsApp contact in homepage hero, desktop/mobile public navigation and footer, sharing the existing editor field and confirmed brand fallback. Course laptop displays the Creators logo using an edited illustration; original retained. Relevant18tests/101assertions and build passed; desktop/mobile placement checked. External wa.me browser check hit a certificate error. Configured scoped security checks and independent review5/5 passed; CI tracks the task branch head. Not deployed. See docs/homepage-contact-update.md.


- 2026-12-09 photo/heading follow-up: local preview now uses the exact five public live-site photos, self-hosted hero script, section-specific accent/heart treatments, founder brand line breaks, eyebrow dividers and filled list ticks. Desktop and 375px layouts inspected in Edge. Original uploaded community photo retained (two women), despite the mock-up illustration showing three. Saved custom CMS selections retain precedence; local image sync is explicit and backed up. Not deployed. Deterministic scans and independent correctness/security reviews passed on fb12e00; quality reviewer failed on account usage quota, leaving the required full panel incomplete.
## Homepage Reference Styling and Scroll Motion (2026-12-07)

- 2026-12-09 final verification: phone preview recovered. Checked 375px founder, multistreaming, Blueprint 2×2 benefits, values, company opportunities/process/figures/slogan, and access to both legal consents and application submit. Desktop banner left ready at `http://127.0.0.1:8001/?sections=4`. Code CI passed on `ac095e8d` (run 48126777136), and gitleaks/semgrep scans passed. Independent greploop review did not complete: all three content agents hit the account usage limit; presentation panel was not dispatched after the same quota block. Do not claim a clean independent review or production readiness. Not deployed.

- 2026-12-09 individual reference sections: completed the missing company overview (opportunities, four process steps, client-supplied figures and bottom slogan) and revised intro/lifestyle/founder/multistreaming/Blueprint/values layouts to the supplied “After” comparisons. Five multistreaming and six values cards now present; Blueprint benefits span beneath the two-column course overview. Original photo choices, full review links, motion and application processing retained. Client-approved reference copy now supplies defaults and editable overview fields; existing saved values still win. Explicit local preview update backed up settings and preserved lifestyle images. Fourteen homepage/review tests passed (125 assertions); twenty-two editor/homepage tests passed (159 assertions); build passed. All desktop sections inspected, phone intro stack inspected; remaining phone screenshots intermittently blocked by native Edge capture failures. Not deployed.

- 2026-12-08 header/hero refinement: homepage navbar reduced to 64px desktop / 60px phone with blush gradient, smaller logo, compact labels/buttons and current-page underline. All action targets remain at least 44px. Shared navbar adds semantic current-page state; visual sizing is homepage-only. Shared header-height token now drives hero offset, screen frames, anchor/snap spacing and mobile menu bounds. Hero photo feathers into blush at left/bottom (bottom-only on phones); full-width layered SVG ribbon replaces the half-width thin curve. Existing image, saved copy and links retained. Edge desktop Explore and 375px mobile menu/ribbon/button spacing checked. Twelve homepage/review tests passed (109 assertions); build passed. Not deployed.

- 2026-12-08 motion reference follow-up: user supplied a Canva Match & Move short. Adapted its gliding movement to native homepage scroll reveals: text from the left, images from the right with gentle scale, cards rising in sequence. Desktop duration 1100ms with capped 440ms stagger; phone 750ms with at most 90ms stagger and smaller travel. Added missing intro/body/CTA reveals without animating form fields or nesting animated elements. Once-only visibility trigger, focus cancellation, reduced-motion handling and natural scrolling remain. Eight motion tests and eleven homepage/review tests (104 assertions) passed; build passed. Desktop/375px layouts inspected in Edge. No deployment.

- 2026-12-08 reviews: homepage now uses compact landscape HTML cards with visually checked verbatim excerpts from the nine original review images; each links to its full original. Custom uploaded photos retain an image fallback; Success Stories stays a full-image grid. Removed the visible pause/resume control at the user's request. Desktop still scrolls automatically with hover/focus pause and reduced-motion support; touch devices use manual swipe. Added layered pink SVG wave borders around reviews and the reference heading/CTA, retaining editable CMS fields. Eleven homepage/review tests passed (104 assertions); desktop and 375px layout inspected in Edge. Local preview remains port 8001; no deployment.

- 2026-12-08 buttons: public marketing primary buttons (`pd-cta-primary` / `pd-btn-primary`) now share the course CTA's white Poppins text, deep pink gradient, 44px minimum height, rounded edge and soft shadow. Removed the course-only duplicate; navbar, hero and submit checked in Edge. Focus, disabled and reduced-motion behaviors retained; loader border matches white text. Admin/auth and secondary controls keep their existing styles. Gradient text contrast measured at least 4.83:1.

- 2026-12-08 screen-height composition: opening hero and support strip now share one viewport-height frame below the fixed header. Each subsequent homepage section has a header-aware minimum screen height with centered content and natural growth for long copy/form/mobile layouts. Zero-minimum grid tracks keep the carousel from widening the page. Desktop fine-pointer screens use proximity snap (not mandatory); touch, short screens and reduced-motion retain normal scrolling. No scroll-event interception or nested scrolling panels. Desktop hero/intro/mission checked as separate screens; 375px layout and scrolling to the form's consent/submit controls checked in Edge. Five homepage tests passed (22 assertions).

- 2026-12-08 visual follow-up: user explicitly restored moving homepage reviews. Each original review image remains intact in a fixed-size card, with a slow seamless carousel, pause/resume control, hover/focus pause and reduced-motion fallback. Blueprint artwork now has CSS feathered edges, a wider center column, compact white-label CTA and wave divider. Public marketing pages use self-hosted Poppins 700/800 headings and Inter 400–700 body text; dashboard/auth fonts are unchanged. These are visual matches, not fonts proven from raster mock-ups (the PDF only embeds Helvetica for its annotations). Desktop and 375px preview plus carousel pause/resume checked in Edge. Preview is currently `http://127.0.0.1:8001/`; restart of stalled port 8000 was blocked by automatic approval. No production changes.

- 2026-12-08 tuning: reveals wait for 15% visibility inside a viewport inset 48px from the bottom (including the initial observer callback). Shorter travel and gentler easing over 800ms desktop / 600ms mobile replace the original timing below. Reduced-motion/focus behavior is retained.

- User requested researched, brand-appropriate scroll motion after the reference redesign. Added native IntersectionObserver/Web Animations reveals scoped to `.bdc-home`: headings rise/fade, cards settle with a capped desktop stagger, images gently scale in, and application introduction fades. Hero and form controls stay static. One-shot effects, 620ms desktop / 420ms mobile, no mobile stagger. Reduced-motion disables reveals, cancels active effects on preference change, and disables homepage smooth scrolling/photo zoom. No animation dependency or saved-content change.
- Native Edge Animations inspector captured 620ms desktop and 420ms at 375px; reduced-motion emulation showed readable new cards without captured reveals. Portrait form and landscape layout checked. Automated behavior tests cover once-only animation, unsupported APIs, preference changes, focus and failure cleanup. See `resources/js/homepage-motion.js` and `tests/homepage-motion.test.mjs`. Not deployed.

- Follow-up: fixed header/hero overlap and dark-hero text inheritance, added fallback heading for placeholder title, tightened cards, added branded HTML Blueprint panel and login CTA, static original review gallery, and desktop side-by-side application introduction/form. Original content and application processing retained. Edge desktop and 440px responsive hero inspected; five feature tests passed (142 assertions), frontend build passed. Full design fidelity, original Blueprint artwork, approved shorter copy, full mobile/form interaction checks and review/scanner/CI gates remain outstanding. Not deployed.

- Local homepage now has section-scoped blush styling, pink card outlines, dark plum founder section, wider application form and split desktop hero. Existing saved copy, form fields and review gallery are retained. New `resources/css/homepage.css` is imported through app.css.
- Frontend build passed with font-runtime and chunk-size warnings. Visual browser review blocked by unavailable computer-use browser host. Full match to Kayla's reference, scanner/review gates and CI remain outstanding; not deployed or complete.

## Kayla's Academy and Ecosystem Brief (2026-12-05)

- Latest clarification (2026-12-06): separate academy site is only a marketing landing page linking back to Boss Doll Creators for registration; no separate accounts, dashboard, payments or course hosting. Repurpose Doll After Dark within Boss Doll Creators; independent applications, course access, forum, shop and recurring payments live in that platform under one account/dashboard. Client requests revised quote and estimated completion times; not yet agreed. Priority remains personal-site completion under existing ₱30,000 agreement and Boss Doll Creators homepage redesign under monthly maintenance.
- User proposes ₱6,400 for the academy landing page and includes the existing course-area name/branding/layout update in maintenance. Canva/video editing and voiceovers are separately quoted per course; no amount or client acceptance confirmed.

- Planning only; no implementation or deployment authorized by this note. Full brief and open decisions: `docs/ai/06-academy-ecosystem-brief.md`.
- Kayla confirmed all courses remain in the existing Boss Doll Creators internal course area. A separate course-focused academy website will introduce the new academy and guide signups. Independent creators get the foot/Findom course free after onboarding and an active account with the recommended platform using her referral; agency creators can access the other courses too.
- The referral platform is LoyalFans. Kayla wants applicants' full name and LoyalFans username for matching and says she receives an email after ID upload and full onboarding. Confirm the exact evidence of active status and the staff unlock procedure. She supplied two academy design references in the ecosystem brief.
- Kayla supplied an approved desktop/mobile personal-site homepage brief. PDF reference pages 1–3 and the separate local WordPress root theme were inspected: four World and three Era cards exist, but the Meet Kayla homepage section is absent and other styling needs alignment. Active/live theme and runtime behavior remain unverified; see ecosystem brief.
- Requested separately: homepage redesign, Boss Doll shop, academy add-on payments, private Skool-style forum on Boss Doll Creators, Canva course video/voiceovers, and completion of Kayla's personal site. Priorities, referral verification, access rules, payment-provider approval, and timelines remain open.

## Application Agreement PDFs (2026-12-02)

- Accepted model applications have an admin-only downloadable PDF agreement containing the full accepted terms, accepted date, agreement version, applicant email, and legal name when onboarding has captured one. The original application name remains the fallback for applicants without a legal name.
- New accepted applications store an agreement snapshot so later wording changes do not alter their generated record. Existing accepted applications can still be downloaded from the recorded agreement version.
- Download actions are available in Applications, Model Progress, and both the quick-view and full profile in Onboarding. The feature requires the Dompdf production dependency and an additive `terms_snapshot` migration. Not deployed.

## Google Domain Indexing (2026-11-08)

- Corrects public robots.txt and sitemap.xml to bossdollcreators.com; includes eight approved marketing pages, adds Doll After Dark and excludes redirect-only /apply. Removes static lastmod dates that do not track CMS edits. No private/draft/withdrawn pages enabled.
- Tests validate XML URLs, robots reference, public status/canonicals and absence of noindex. Live checks before release found old sitemap references; homepage canonical/title already use the new brand. No Google account changes or deployment performed.
- See docs/google-domain-migration.md for post-release Search Console verification/submission, Change of Address checks, and existing GA4 account/property/stream renaming while retaining measurement ID/history. Search indexing/ranking cannot be guaranteed.

## Multistreaming Comparison Removal (2026-10-27)

- Removed the client-identified Premium/freemium comparison heading and two cards from the public template and their editor field definitions. Other Multistreaming sections remain unchanged.
- Old stored values are retained but no longer rendered; no production data deletion or migration. Tests cover defaults and old saved content. Not deployed.
- User confirms Doll After Dark now appears in the live Site Editor.

## Doll After Dark Site Editor (2026-10-27)

- Adds Doll After Dark to Site Editor with page copy, four image uploads/alt text, lists, FAQ rows and button labels using existing marketing settings. Existing public defaults and layout are preserved.
- Application link and section anchors stay fixed; course button remains disabled. No checkout, schema changes, new endpoints or new dependencies. Not deployed.
- Related editor/public/draft-page HTTP tests cover saved content, uploads, isolation, authorization and escaped output. Browser editor checked using generated disposable admin HTML; saving covered by HTTP integration tests.
- Prior review-dropzone release at 42752c2 was activated per VPS output. PHP-FPM restart and homepage HTTP 200 were confirmed in user screenshots after the security package check; this is not a compromise audit.

## Review Photo Dropzone (2026-10-22)

- Success Stories Site Editor adds a multi-file picker and drag-and-drop target. Both append one existing-format upload/title row per accepted image; Add Review and existing reviews are retained.
- JPG/JPEG, PNG and WEBP, maximum 5 MB each; backend validation remains authoritative. Normal server request/upload limits still apply, so large collections may need separate saves.
- No new packages, migrations or upload endpoints. Prepared locally, not deployed.

## Review Upload Batches (2026-10-22)

- Site Editor's Success Stories review-photo section now has Add Review, which appends uniquely indexed upload/title rows before one Save Site Content submission. Other card editors are unchanged.
- Validation failures retain all submitted review titles/rows; file inputs must be selected again as normal browser behavior. Existing 5 MB/type validation and admin authorization remain unchanged. No schema migration or backend endpoint added.
- Tests cover five uploads in one save, existing reviews/home copy preservation, and invalid-batch recovery. Browser UI checked with disposable, generated admin HTML and five selected files; save handling checked by HTTP integration tests. Not deployed.
- Prior four-review release and HTTPS old-domain redirects are confirmed by user/server output. Old Bunny/Reverb secrets are revoked per user confirmation; historical scanner entries remain in Git history.

## Four Additional Review Images (2026-10-22)

- Added original Ruby, Precious, Jhon Paul, and Alina images to the shared homepage/Success Stories gallery defaults. Existing five images remain unchanged. No layout changes.
- Additive content migration appends missing new images to an existing saved review list without replacing custom reviews, titles, or other Site Editor content. Default-backed lists remain default-backed. Rollback intentionally retains approved review content.
- Not deployed. The previous Doll After Dark release at `71d6414` was activated and its public page/application link were checked live.

## Doll After Dark Page (2026-10-20)

- New `/doll-after-dark` page follows the client-supplied draft layout and four images, reusing the shared marketing navbar/footer. Explore links to the page. Agency CTA uses the existing application route; the course is Coming Soon, without checkout or a fake waitlist.
- Isolated Blade/CSS; no settings overwrite, migrations, or application workflow changes. Local review only; not deployed.
- Prior dependency/admin release at `13def4b` was activated in the supplied VPS screenshots; user reports everything works without errors. Earlier pending-release notes below describe historical pre-deployment state, not the current live status. Credential rotation is user-reported, not independently verified.

## Dependency Security Update (2026-10-20)

- `codex/frontend-dependency-security` updates PDF.js to 6.4.299 and compatible locked dependencies, with PDF rendering/audit CI checks. No production changes.
- Full npm audit: 16 -> 7 findings; no critical findings remain; production dependency graph reports zero. User chose to defer the Tailwind 4 migration; seven build-tool findings remain documented in `docs/dependency-security-update.md`.
- The VPS build staged from 8421a63 is obsolete for this candidate. Credential rotation is user-reported; video/chat confirmation and remaining deployment gates are still pending.

## Release Checks (2026-10-20)

- Candidate `codex/notification-read-styles` includes CI/manual deployment, the course verification fix, unseen sidebar badges, and read-notification styling. No backend release has been performed.
- Preflight confirms pushed code and passing exact-commit CI, but live `version.json` is missing. The VPS baseline, migration state, services, current backups, and rollback still require fresh server confirmation.
- Whole-release review found the new badge table could be absent during deployment. Badges now temporarily return zero and skip acknowledgement until the table exists, keeping admin pages available. The additive migration remains required to enable badge tracking.
- Historical Bunny API and Reverb private-secret exposures remain unresolved; user confirmed rotation is not done or uncertain. Never print these values or treat a candidate-only scan as clearing historical exposure.

## Admin Sidebar Badges (2026-10-20)

- Prepared on `codex/admin-unseen-badges`, not deployed: sidebar badges count pending items updated since each administrator last opened that section's list. Successful list visits acknowledge the section, including paginated/filtered lists; no approval or workflow status changes. Detail views do not acknowledge the entire section.
- New `admin_sidebar_visits` table stores per-admin section snapshots (record fingerprints, not private record contents). Do not release the PHP/Blade changes before running the additive migration. Pending totals inside pages and notification-bell read status remain unchanged.

## CI Setup In Progress (2026-10-20)

- `codex/ci-safety-checks` starts at the VPS code commit `f68e6be`, without the unfinished domain-integration changes. It adds isolated Linux syntax/test/build checks and makes deployment manual-only on main. See `docs/ci.md`.
- User screenshots show the new domain serving HTTP 200 over HTTPS directly from Hostinger, with new-domain cookies. Hostinger now manages DNS; earlier Cloudflare cutover plans are not the current production setup.
- User screenshots confirmed the new-hostname frontend manifest was published and the homepage returned HTTP 200. Backend candidate changes remain unshipped; this does not prove live chat works.
- First full-suite runs caught an existing enrolled-model verification bypass. The CI branch includes a narrow middleware ordering fix, not deployed; the earlier frontend-only approval does not authorize publishing this backend change.

Last updated: 2026-10-18

## Production Context

- Main production domain: `https://getrichwithparadisedolls.com`.
- Old `.net` domain redirects to `.com`.
- Production server path: `/var/www/paradisedollz`.
- Hostinger VPS uses Nginx, PHP-FPM, Supervisor queue/scheduler/Reverb services.
- Google Analytics and Google Tag Manager are installed through environment/configured partials.
- Prepared on `codex/withdraw-unapproved-marketing`, not deployed: withdraw Webcam Jobs, Guides, four dedicated guides, Webcam Agency, and Model Agency pending client/head-office approval. Direct URLs return 404 with noindex; navigation/footer and sitemap omit them.
- Content remains in Blade source and Git history for private review. Work From Home and Multistreaming are restored to their pre-guide-cluster templates from `5bee4c8^`; existing site-editor values remain in use.
- Client/head-office approval is required before publishing or restoring marketing copy. Earlier September SEO publication decisions are superseded by this withdrawal.
- Production remains unchanged until an explicitly authorized deployment. Pushing `main` triggers production deployment; use the review branch.

## Recent Work In Progress

- 2026-12-07: Homepage reference redesign implemented locally: blush split hero, outlined creator lists, One Mission photo cards, Blueprint artwork/checklist, and centered application with pink fields and wave footer. Local saved copy updated only for the four user-selected sections; original reviews, photos, legal agreements and form action remain. Original settings backup: `storage/app/homepage-before-reference-20261207-101448.json`. `scripts/preview-homepage-reference.php` is an explicit local-only helper, never a deployment step. Separately quoted shop/forum/payments/referral features are excluded. Desktop and 440px mobile form inspected in native Edge; tests/build passed before final polish. No deployment.

- Two empty editable pages are available in Site Editor as Blank Page 1 and Blank Page 2. Both default to draft; public URLs return 404 until published, and admin previews are private/noindex. Page uploads use protected storage, with access withdrawn when unpublished. No public navigation/sitemap links are added. This feature is separate from domain cutover and preserves existing homepage content.

- The homepage hero has a dedicated responsive composition for the current five-person Boss Doll image: desktop retains the full group, while mobile centers the main three people and places database-managed copy below the image so it does not cover faces. A single-dot site-editor title placeholder is not rendered. The layout change does not seed or replace Kayla's saved site-editor content.
- The visible product brand is being changed to Boss Doll Creators using the supplied logo kit, Boss Pink (`#FF0080`), Doll Blush (`#FFE6F0`), Warm Cream (`#FFF7EF`), Deep Ink (`#29212A`), and DejaVu Sans typography.
- DejaVu Sans Regular and Bold are now self-hosted under `public/fonts/dejavu` and loaded by the shared stylesheet, so public, guest, member, chatter, admin, and community layouts no longer depend on an unavailable system-font fallback.
- Shared layouts opt into one restrained premium material system: glossy Boss Pink primary actions, glass-like secondary controls and panels, clearer focus states, short hero reveals, and reduced-motion fallbacks.
- Marketing pages with image heroes render the fixed header fully transparent at the top, switch to the solid blurred header after scrolling or opening navigation, and use shared responsive hero padding so copy and CTA rows do not crowd the following section.
- All shared layouts use a dedicated square Boss Doll Creators favicon built around the glossy pink heart/B mark; the wider brand mark remains available for larger display contexts but is no longer squeezed into browser-tab dimensions.
- During the transition, retain the existing `getrichwithparadisedolls.com` domain, email addresses, social URLs, VPS/database identifiers, and Paradise Dolls legal agreement wording until Kayla supplies approved replacements.
- A data migration updates database-backed marketing/course copy and the saved site theme; it deliberately does not rewrite legal or technical identifiers.
- Public primary actions now use one contrast-aware Boss Pink button style, and runtime theme colors calculate a readable foreground and hover color instead of using Doll Blush as the hover state. Light guest/authentication screens use the pink Boss Doll logo; dark surfaces retain the white logo.
- Email campaign audiences were expanded to separate application/onboarding/readiness/working-status groups.
- Model profiles now distinguish:
  - Fully onboarded: real onboarding completion or manual full onboarding.
  - Active model: fully onboarded and currently working.
  - Inactive model: no longer working or decided not to continue.
  - Approved websites: checklist of platforms/sites the model has been approved or signed up for.
- Chatter system has account management, clock tracking, payroll summaries, role/rate assignments, exports, and review workflows.
- Admin Chatter Hours account management keeps account employment status separate from live working status; the account page has a Working now panel based on open shifts.
- Chatter account setup now requires name, email, timezone, role, and fixed USD/hr rate. Role and rate stay paired on chatter role assignments and are frozen onto shifts at clock-in.
- Chatter clock-in now requires the website/platform being worked on. Payroll remains fixed-rate and flexible-hours; overtime, premium rates, and night windows are no longer active payroll inputs.
- Chatter clock-in also captures the assigned model being worked with when the chatter has active model assignments; shifts, dashboards, timesheets, payroll snapshots, and exports preserve the selected website/platform and model.
- Chatter clock-in now requires the model's starting earning balance and chatter clock-out requires the ending earning balance. Token platforms use token counts; Babestation uses GBP amounts.
- Chatter commission is 3% of generated shift earnings using platform-specific values frozen on the shift: Stripchat/SC, Chaturbate/CB, Camsoda, and MyFreeCams/MFC at $0.05/token; CAM4 at $0.10/token; Bongacams at $0.025/token; Babestation directly in GBP.
- Chatter payroll separates hourly base pay, USD token-site commission, Babestation GBP commission, manual adjustments, and final USD/PHP pay in admin review and Excel export while preserving approved snapshot protection. Babestation GBP commission is converted into USD using an automatic GBP/USD reference rate, then included in total USD and PHP payroll.
- Admin Chatter Hours attendance/payroll defaults to the current Europe/London payroll week; older weeks remain available through explicit date filters, and exports follow the same default/filter behavior.
- Admin chatter attendance, payroll, timesheet review, and Excel export show shift balance in/out, generated earnings, and commission. For older unapproved snapshot rows where generated earnings exist but stored commission is zero, display/export recovers the commission from the generated earnings and frozen commission basis points without mutating approved payroll snapshots.
- Chatter payroll uses Europe/London weeks from Monday 12:00 AM through Sunday 11:59 PM UK time. Real shifts that cross the Sunday-to-Monday cutoff stay open/continuous, but payroll, admin attendance, timesheet review, and exports use virtual clipped segments for the relevant week or date range.
- Chatter timesheets now use an admin-driven weekly workflow: current weeks are In progress, finished unapproved weeks are automatically Ready for review, and admin/Kayla approves payroll after required model reviews are complete. Chatters report problems for admin follow-up instead of submitting or reopening timesheets.
- Admin Chatter Hours tables and Excel exports omit zero-work/zero-pay payroll periods and zero-minute shifts, while preserving records with paid minutes, adjustments, or final pay and keeping hidden timesheets directly accessible.
- Admin/Kayla can manually unlock specific published academy courses for individual chatter accounts. Chatters only see courses that were manually unlocked for them, using the same lesson/player and protected media flow as enrolled members.
- Chatter/model review workflows are private and intended for admin review, not public display.
- Admin/Kayla can prepare weekly model draws by creating a draw, importing or adding model earnings, marking qualified models, exporting qualified names for Wheel of Names, managing prizes, and recording the winner/prize/OBS recording link after the live draw.

## Working Rules For The Next Change

- Read `00-ai-project-map.md`, this file, and the relevant feature entry before editing.
- For database changes, add migrations and include `php artisan migrate --force` in VPS instructions.
- For Blade/CSS/JS changes, run `npm run build` and include it in VPS instructions.
- For route or view changes, run `php artisan route:cache` and `php artisan view:cache` checks where possible.

## Known Watch Points

- Do not commit `.env` files or API keys.
- Keep `.obsidian/workspace.json` uncommitted because it is personal layout state.
- Email campaign raw applicant delivery currently depends on a real `User` for safe unsubscribe handling.
- Fully onboarded and active are intentionally different states.
- Break time must never count toward chatter worked hours.
- Chatter shifts that cross the UK payroll cutoff must be split only in reporting/payroll output, not by creating automatic real clock-out/clock-in records.
- Phase 1/2 earning commission is calculated for the real shift and counted in the payroll week containing the real clock-out time; future exact split commission would need earning checkpoints at the UK cutoff.
- Approved chatter payroll snapshots remain immutable unless admin explicitly reopens the week; chatter problem reports never reopen payroll.
- Weekly model draws are admin-only and currently use manually entered/imported earnings; there is no in-app roulette wheel or automatic model earnings integration yet.
