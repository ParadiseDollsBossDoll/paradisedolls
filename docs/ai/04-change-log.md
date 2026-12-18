# Change Log

## 2026-12-18 ? Academy referral and intake follow-up

Wired the exact supplied referral URL to both actions, replaced active Doll After Dark navigation/editor/route with Academy, and applied the confirmed introduction. Added separate registration and business enquiries with durable admin inbox, business email queueing, consent, CSRF/throttle/honeypot validation and evidence-based manual review statuses. No automatic accounts or course grants. Existing full mentorship processing retained. 69 relevant tests/452 assertions, Pint and build passed. Local-only additive migration applied. Browser connection recovered: desktop/393px enabled registration/enquiry layouts checked. Fixed minor staff validation input recovery with failing-then-passing coverage. Actual mailbox delivery and third-party signup unverified. Current-diff scanners passed; full history retains six older credential findings and remaining review panel is quota-blocked. Not deployed.

## 2026-12-18 ? Academy private preview

Added the separate Academy page from the 16 December PDF, retaining homepage copy/layout, shared navigation/footer and full mentorship application processing. Referral URL remains missing, so the independent intake is a disabled visual preview with no account creation or course grants. Dark referral explanation and light pathway cards follow the written brief. Current photos and missing Why introduction are interim. Relevant 55 tests/325 assertions passed; build and targeted Pint passed. Desktop and 393px phone hero/pathways/form anchor inspected. Not deployed.

## 2026-12-16 - WhatsApp contact and course screen logo

- Added Contact Us actions in the hero, desktop/mobile public navigation and footer, sharing one existing editable WhatsApp field and safe configured fallback.
- Course laptop screen now uses the supplied white Boss Doll Creators logo as its edit reference; original course artwork retained. Built-in image_gen output saved as `public/images/brand/boss-doll-creators-course-laptop.png`.
- Feature tests cover all placements, custom URL precedence and unsafe URL fallback. Local relevant suite: 18 tests/101 assertions passed; Vite build passed with existing font/chunk warnings. Desktop hero/navigation/course and 393px mobile hero/menu inspected; external wa.me chat check stopped at browser certificate error. No bypass, message send, deployment or email/DNS changes.


## 2026-12-11 Application validation error rendering

- Production logs identified `htmlspecialchars(): ... array given` in `input-error.blade.php` when invalid upload errors are returned by `MessageBag::get('photos.*')` as nested arrays.
- Flatten the message groups with Laravel's existing `Arr::flatten` before rendering; Blade escaping and validation rules are unchanged. No migration, dependencies, CSS/JS build or account changes required.
- Regression tests reproduced the component failure and the actual invalid-photo POST/redirect/GET HTTP 500 before the fix; coverage also preserves ordinary/empty messages and escapes HTML.
- Resend sender-domain rejection is a separate DNS issue. The dashboard marks the DKIM TXT and sending MX/TXT records failed; public lookup found the domain delegated to Wix nameservers. Restore exact dashboard record values at the authoritative DNS provider without replacing existing Google mail records. Do not claim email restored until a real delivery is checked.

## 2026-12-11 Shared menu startup and navbar logo

- Finished the paused server-rendered pink logo fix for solid marketing headers. Transparent headers retain their white/pink switching; five branding tests passed (32 assertions).
- Shared realtime startup guard was previously pushed in fd94699 with CI and gitleaks/semgrep checks passing. Read-only live bundle inspection still found the old unguarded app-B5ETIpgH.js; failed activation had rolled back. No production activation performed by this agent.
- Local Edge 440px phone preview verified pink logo, public menu opening and Members navigation, admin sidebar opening/backdrop dismissal, notification panel opening and profile access. Success Stories also verified white logo at the top, pink on menu open and after scrolling. Physical Safari/model-account checks remain outstanding. Ten homepage tests (56 assertions), five branding tests (32 assertions) and fourteen frontend tests passed; Vite build passed. Independent scoped review returned no blocking or major findings.
- Earlier root umask 077 activation instructions made generated caches root-only and caused HTTP 500. User repaired generated file ownership/modes and confirmed homepage HTTP 200. Subsequent activation must retain cache ownership; build with production settings and do not recache as root under a restrictive umask.

## 2026-12-09 Original live photos and heading fidelity

- Full CI exposed an older Site Editor test that expected the retired hero-to-intro image substitution. Updated it to assert that an explicitly saved legacy hero is rendered as the hero on all widths, without applying the new original-photo crop. No runtime changes were needed.
- Validation on `fb12e00`: gitleaks and semgrep scans clean; independent correctness/security reviewers each returned 5/5 with no findings. The quality reviewer failed on account usage quota, so the required full review panel remains incomplete. Evidence is in ignored `.greploop/photo-heading-report.md` and `.scanloop-homepage/report.json`.

- Replaced substitute default/preview photos with the five unmodified public homepage assets downloaded from `https://bossdollcreators.com/storage/marketing/site-editor/`: hero `HL62MvpXkOPiA69gAKtVSBxv2lFmNsdigfFQGXWf.png`, intro `BIYwrqCZdi66g3fSAGNMrFsMlqMO2FF5821dcq5P.jpg`, villa `9lXPVBikPTGugAHgEBOEH4uUaYR7GCLl391vk1qT.png`, studio `gnUR4nQo4lt9QaciNHfe9nheWpSVbQ8SI2OAS9vI.png`, community `RauB3aEf5eI2pB4g9ciou8Jm00376P4WQ4037WNw.png`. Stored as descriptive `creator-*` files in `public/images/home/`. The live community photo has two women; it is intentionally retained rather than replacing it with the illustrative mock-up's three-person version.
- Added self-hosted Allura for the hero script, selective curved underlines, founder brand line breaks, centered values eyebrow dividers and solid pink list ticks. Allura source: Google Fonts `https://fonts.gstatic.com/s/allura/v23/9oRPNYsQpS4zjuAPjA.ttf`; license retained beside the font (`google/fonts/ofl/allura/OFL.txt`). Font is a visual match, not a proven identification from the raster reference.
- Saved Site Editor photo/copy selections still take precedence. Explicit local-only preview `--sync-reference-images` backs up settings before selecting reference photos; its default behavior preserves existing images. Original hero crop keeps both women visible; custom photos keep their default crop.
- Desktop and 375px Edge checks covered hero, creator intro, lifestyle, founder and values. Sixteen homepage/review tests passed (138 assertions); frontend build passed with existing font-resolution/chunk warnings. No deployment or separately quoted features added.

## 2026-12-09 Individual homepage comparison layouts

- Follow-up verification: 375px phone checks completed after capture recovered, including company overview, founder, multistreaming, course benefits, values and application consent/submit reachability. Code CI and deterministic scans passed. Independent reviewer agents hit an account quota; the independent review gate remains incomplete. No production deployment.

- Added company overview, earning opportunities, process, figures and slogan. Updated creator intro, three lifestyle cards, four founder values, five multistreaming benefits, four Blueprint benefit cards and six community values with native line icons and reference typography treatment.
- Centralized approved defaults in `database/content/homepage-reference.php`, retained saved CMS precedence and added editable overview fields. Local preview update retains selected photos, backs up settings and replaces list rows exactly.
- Fourteen homepage/review tests passed (125 assertions), twenty-two editor/homepage tests passed (159 assertions), frontend build passed. Desktop sections and phone intro inspected in Edge; remaining phone captures were intermittently unavailable. Not deployed.
- Laravel helper source checked before using default lookup: `vendor/laravel/framework/src/Illuminate/Collections/helpers.php` (`data_get`); source located with `opensrc path laravel/framework`. PDF visual inspection used the existing isolated PyMuPDF install and its `tests/test_pixmap.py` source.

## 2026-12-08 Compact blush navbar and hero ribbon

- Refined homepage navigation proportions/background and active-page indication. Unified header offsets and menu bounds using one responsive height token.
- Feathered the existing hero photo into blush and added a full-width layered pink ribbon. Removed an older padding override that let the ribbon overlap phone CTAs.
- Twelve homepage/review tests passed (109 assertions), frontend build passed, and Edge desktop/mobile menu and hero spacing checks completed. No deployment.

## 2026-12-08 Smoother section reveals

- Adapted the user's video reference into eased text/image glides and staggered card reveals. Added motion to supporting intro copy, section descriptions and review CTA/carousel wrapper, keeping form inputs static.
- Eight native-motion tests, eleven homepage/review tests (104 assertions) and frontend build passed. Desktop and 375px preview layouts inspected. New timing/reduced-motion/focus behavior covered by automated tests; exact timing was not independently measured in the browser inspector. Not deployed.

## 2026-12-08 Compact homepage reviews

- Replaced tall homepage review posters with compact branded excerpt cards, retaining original names and full-image links. Unknown uploaded reviews and the Success Stories gallery retain original images.
- Removed visible pause/resume controls as requested; desktop hover/focus and reduced-motion behavior remain. Touch uses swipe without automatic movement. Added layered pink wave borders and reference heading/CTA.
- Eleven homepage/review tests passed (104 assertions), including saved heading/CTA escaping. Edge desktop and 375px layouts inspected. No production deployment.

## 2026-12-08 - Uniform Public Primary Buttons

- Promoted the course CTA appearance to one public marketing primary-button rule, including hover/focus/disabled states and matching submit spinner. Removed the course-specific duplicate. Header, hero and form-submit checked in Edge; text contrast is at least 4.83:1 on the gradient. No deployment.

## 2026-12-08 - Screen-height Homepage Composition

- Grouped the hero and support strip in one opening screen. Added full-screen minimum section heights beneath the fixed navbar, centered content and desktop proximity snapping; preserved natural growth for long/mobile content and the application form.
- Kept snap disabled for touch, short viewports and reduced motion; constrained grid tracks so the review carousel cannot widen the page. Added a structural homepage regression. No deployment.

## 2026-12-08 - Review Cards, Feathered Artwork and Public Fonts

- Restored the original moving homepage review carousel as individual cards, with a pause/resume control and original review images/names retained.
- Feathered the Blueprint artwork into the blush section with CSS masks; tightened its typography/CTA and added a wave edge matching the supplied reference direction.
- Added approximately 64 KB of self-hosted Poppins/Inter WOFF2 files with OFL licenses, scoped to the public marketing layout. Reviewed rendered PDF pages 7 and 9 and checked the desktop/375px preview in Edge. No deployment.

## 2026-12-08 - Softer, Later Homepage Motion

- Delay reveals until 15% of the target enters a viewport inset by 48px at the bottom; enforce visibility on the initial observer notification too. Reduce travel/scale and use a slower-starting ease over 800ms desktop / 600ms mobile. Added a regression for barely visible content triggering too early.

## 2026-12-07 - Homepage Scroll Reveals

- Added homepage-only rise/fade, staggered card-settle and image reveals through native browser APIs. Preserve layout, saved content, original reviews, hero loading and application behavior.
- Added reduced-motion/focus cancellation, mobile timing, visible no-JS fallback, and CI behavioral tests. Edge's Animations panel captured 620ms desktop and 420ms mobile effects; reduced-motion emulation showed no reveals. No deployment.

## 2026-12-02 - Downloadable Application Agreements

- Added admin-only downloadable PDFs for accepted model applications, including the full agreement, accepted timestamp, readable agreement date, applicant email, electronic acceptance statement, and legal onboarding name when available.
- New applications retain an HTML snapshot of the agreement accepted at submission. Existing accepted applications remain downloadable using the recorded version and current matching terms.
- Added agreement actions to Applications, Model Progress, and Onboarding quick/full profiles. The implementation adds Dompdf and an additive nullable `terms_snapshot` database migration. Not deployed.

## 2026-10-22 - Add Review Upload Rows

- Added Add Review to the Success Stories Site Editor, allowing more than two new photo reviews in a single save. Preserves existing review rows and restores extra titles/rows after validation failures.
- Added regressions for controls, five uploads/public rendering, preservation, and rejected-batch recovery. Reuses existing Alpine and upload endpoint. No production deployment.

## 2026-10-22 - Four Supplied Review Images

- Added unchanged Ruby/Precious/Jhon Paul/Alina image files and gallery defaults. Shared gallery displays them on homepage and Success Stories.
- Added an idempotent saved-content migration and regressions for both pages, preserving custom content and existing reviews. No production update yet.

## 2026-10-20 - Doll After Dark Reference Page

- Added a separate public page matching the client-provided draft's section order, imagery, serif headings, paired persona panels, FAQ, and dark course/agency section. Inherits the Boss Doll Creators navbar/footer and appears under Explore.
- Agency CTA uses the existing application route; course marked Coming Soon with no active purchase/waitlist. Preserved saved Site Editor values and all application processing. Not deployed.

## 2026-10-20 - Focused Frontend Dependency Security Update

- Updated PDF.js across its security-fix major boundary and refreshed compatible locked dependencies without force-upgrading Tailwind. Preserved custom canvas rendering through the documented PDF.js 6 API.
- Added a patched-version regression (observed failing before update), PDF parse/text/pixel smoke coverage, and production dependency audit in CI. Remaining seven build-tool findings are explicitly deferred by the user, not suppressed. Not deployed.

## 2026-10-20 - Badge Migration Compatibility

- Deployment review reproduced admin HTTP 500s when the new badge table is absent. Added a narrow schema-availability guard: hide badges and skip acknowledgement until the migration is applied, without swallowing other database errors.
- Regression test first failed with the table removed, then checks both dashboard and application-list availability and unchanged pending status. Release remains blocked on historical credential triage and fresh VPS preflight evidence; nothing deployed.

## 2026-10-20 - Notification Read-State Styling

- Read notification titles use regular weight and muted text in the bell dropdown and notifications page. Unread titles remain semibold with a dot; read dots are hidden without changing alignment. Existing read/open actions remain unchanged.
- Added a rendered-HTML regression test for both views, observed failing before the styling change. Not deployed.

## 2026-10-20 - Per-Admin Unseen Sidebar Badges

- Replaced shared pending-work sidebar counts with per-admin unseen counts. Successful section-list visits acknowledge current pending items; new or updated pending records reappear. No approvals, rejections, payroll states, or notification-bell read flags are changed.
- Added an isolated visit table, guarded admin acknowledgement, and regression coverage for admin isolation, new records, updates, out-of-order tabs, and payroll-week readiness without row writes. Production deployment remains pending.

## 2026-10-20 - Isolated CI Checks

- Added a read-only GitHub CI job for PHP/JavaScript syntax, Laravel tests against disposable SQLite, and locked-dependency frontend builds. Added workflow regression checks, first observed failing before implementation.
- Removed automatic production deployment on main pushes; the deployment workflow is manual-only and main-only. CI setup is not a production release.
- The first local and Linux full-suite runs reproduced an existing course verification bypass. Moved verification ahead of the enrollment allow rule, retaining the existing failing regression test. This application fix is not deployed.

## 2026-10-19 - Homepage Review Photo Marquee

- Homepage review photos move right to left in a seamless strip, preserving equal frames and full-size image links. Added pause checkbox, hover/focus pause, inert duplicate images, and manual scrolling when reduced motion is enabled. Success Stories retains the static gallery.

## 2026-10-19 - Uniform Review Gallery On Homepage And Reviews

- Shared one responsive photo gallery across homepage and Success Stories. Equal 4:5 frames are capped at 340px wide with uncropped contained images and full-size links. Added subtle hover lift and progressive scroll reveal, disabled for reduced motion. Removed the homepage's old duplicated text-review carousel and unused testimonial query; existing review records remain intact.

## 2026-10-19 - Client Review Photo Gallery

- Replaced text testimonial cards on the public Success Stories page with five supplied review photos, displayed uncropped with full-size links. Site Editor supports additional/reordered review photos through the Success Stories fields. Existing testimonial records and member/admin workflows are preserved; no database migration or saved-copy replacement is required.

## 2026-10-19 - Restore Blank Page Layout And Add Navigation

- Restored the original blank-page layout with banner followed by logo, title, and content. Published pages appear under Explore on desktop and in mobile navigation using their saved title; drafts remain hidden. Existing saved fields are not deleted.

## 2026-10-19 - Draft Page Image Heroes

- Both editable draft pages now use the existing marketing image-hero layout with transparent top navigation, overlaid page title, optional eyebrow, logo, and separate hero paragraphs. Introduction and image/text sections remain below the banner, matching the Our Story composition. Saved content and draft/publication controls are preserved.

## 2026-10-19 - Two Editable Draft Pages

- Added Blank Page 1 and Blank Page 2 to Site Editor with empty logo, banner, title, introduction, and repeatable content sections. Both default to unpublished and public requests return 404; admin-only previews are private/no-store and noindex.
- Publishing requires a title and exposes a public link in Site Editor; unpublishing hides the URL again. No public navigation or sitemap links are added. Existing homepage settings are preserved. Uses existing site_settings storage; no database migration required.

## 2026-10-18 - Application Copy Approved By Client

- Updated public agreement and acceptance text to Boss Doll Creators and changed the message placeholder to the client's supplied wording. No saved marketing content or agreement obligations were changed.

## 2026-10-18 - Responsive Homepage Hero Prepared

- Added the client-supplied extended lounge image as the default hero, removed the separate navbar gap, and adjusted mobile framing for the extra image headroom. Production's saved hero image remains editable and must be selected through Site Editor; no saved text is overwritten.
- Added homepage-specific responsive art direction for the current Boss Doll Creators group image: the full five-person composition remains visible on desktop and the central three-person composition is prioritized on phones.
- Moved all hero copy below the photograph, stacked phone actions within the viewport, prevented horizontal overflow, and suppressed the single-dot title placeholder without changing Kayla's database-managed wording or uploaded image.
- Added regression coverage confirming saved site-editor hero content remains authoritative.

## 2026-10-17 - Boss Doll Creators Rebrand Prepared

- Replaced visible Paradise Dolls naming across public pages, application areas, emails, admin/member/chatter layouts, exports, seeded content, and metadata with Boss Doll Creators.
- Added the supplied Boss Doll Creators horizontal and compact logos, centralized brand configuration/logo rendering, and applied the approved pink, blush, cream, white, and deep-ink palette with DejaVu Sans typography.
- Unified public primary actions around a contrast-aware Boss Pink button, fixed washed-out dynamic hover colors, improved hero sizing and strategy-step readability, and made guest/authentication logos match their light or dark surface.
- Bundled DejaVu Sans Regular and Bold locally, applied them through every shared layout, and rebalanced the home hero headline around the brand font instead of the browser fallback.
- Added a shared premium UI treatment for glossy pink actions, secondary controls, panels, fields, badges, navigation surfaces, and short hero reveals with accessible focus and reduced-motion behavior.
- Restored the marketing header's fully transparent top state over image heroes while retaining the polished solid header after scrolling or opening navigation.
- Added shared responsive image-hero padding so descriptions and CTA rows have consistent breathing room above the next section on desktop and mobile.
- Replaced the squeezed wide browser-tab icon with a dedicated square glossy pink heart/B favicon and connected it through the centralized brand configuration across every shared layout.
- Added a migration for saved marketing content, course content, and site-theme values while retaining the existing domain, email addresses, social URLs, infrastructure identifiers, and legal agreement wording pending confirmed replacements.
- Added regression coverage for visible branding, supplied logo usage, and retained contact/social identifiers.

## 2026-10-04 - Marketing Withdrawal Prepared (Not Live)

- Prepared eight SEO/guide URLs to return 404 with noindex, removed their navigation/footer links and sitemap entries, and restored Work From Home and Multistreaming from `5bee4c8^`. Templates/history are retained for review. Added direct GET/HEAD, public-link, sitemap and established-page regression coverage. Deployment is pending; this entry does not claim a live takedown.

## 2026-09-22

- Added a public Webcam Model Guides hub with grouped paths for getting started, safety/support, and operations/earnings, plus CollectionPage, BreadcrumbList, and ItemList structured data.
- Added focused guides for how to become a webcam model, webcam model safety/privacy, webcam agency versus independent modelling, and webcam model earnings/payments.
- Rebuilt the Work From Home and Multistreaming pages as complete search-intent guides with practical sections, candid eligibility/privacy/income/platform caveats, FAQs, and structured data.
- Added a reusable responsive marketing guide layout, connected the guide cluster through the header, footer, breadcrumbs, commercial landing pages, related-guide navigation, and sitemap, and expanded SEO rendering tests.
- Rebuilt the Model Agency landing page around accurate online creator representation, including its distinction from fashion casting, remote country/platform eligibility, agency services, founder experience, application stages, comparison guidance, training terms, internal links, and expanded FAQs.
- Added Organization, WebPage, BreadcrumbList, and FAQPage structured data to the Model Agency page, updated its sitemap modification date, and added focused rendering tests.
- Rebuilt the Webcam Agency landing page as a detailed agency guide covering services, responsibilities, founder experience, application stages, transparent training terms, income limitations, internal links, and applicant FAQs.
- Added Organization, WebPage, BreadcrumbList, and FAQPage structured data to the Webcam Agency page, updated its sitemap modification date, and added focused rendering tests.
- Rebuilt the Webcam Jobs landing page around useful applicant information, including role expectations, eligibility, self-employed status, support, application steps, earning disclaimers, internal guidance links, and expanded FAQs.
- Added reusable marketing-layout support for social preview images and JSON-LD, then added Organization, WebPage, BreadcrumbList, and FAQPage structured data to the Webcam Jobs page.
- Updated the Webcam Jobs sitemap modification date and added SEO rendering tests.
- Added Home as the first public navigation destination and moved Webcam Jobs to the end of the direct navigation links.

## 2026-09-20

- Kept shared SEO-page hero actions inside the image with content-aware hero spacing and a bounded responsive CTA layout that stacks safely on phones.
- Polished the shared marketing header with a focused desktop navigation, an Explore menu for secondary pages, and a responsive scroll-safe mobile menu with larger tap targets.
- Added public SEO landing pages for `webcam jobs`, `webcam agency`, and `model agency`, with internal links, keyword-focused page copy, metadata, sitemap entries, and route tests.
- Expanded the marketing layout to support per-page meta descriptions, optional keyword metadata, Open Graph descriptions, and Twitter summary metadata.

## 2026-08-31

- Polished the Admin Chatter Hours attendance and weekly payroll tables by grouping related time, earning, commission, adjustment, and total-pay fields into more compact responsive rows.
- Compacted the Admin Chatter Hours attendance KPI strip so the summary cards are shorter, wrap more gracefully, and show GBP commission conversion without awkward line breaks.
- Added automatic GBP-to-USD conversion for Babestation chatter commission so GBP commission is still shown separately but is included in total USD pay and PHP payroll totals with approved snapshot protection.
- Added a GBP/USD payroll reference-rate service, configured fallback, timesheet conversion snapshot fields, admin payroll labels, and XLSX export output for converted GBP commission.
- Fixed chatter commission display/export so generated earning rows recover the 3% commission when older snapshot data has generated earnings but a zero stored commission value.
- Updated Admin Chatter Hours attendance/payroll to default to the current UK payroll week while keeping older weeks available through date filters and matching XLSX export filters.
- Fixed the Admin Chatter Hours Export Excel button to pass the resolved current UK payroll week dates, so a no-filter click exports the same week shown in the admin tables.
- Fixed chatter payroll XLSX filenames and "PAYROLL AS OF" labels to use the selected/default filter date range instead of expanding backward to the first overlapping timesheet week.
- Added a UK payroll time indicator to Admin Chatter Hours attendance controls so the current London date/time and active payroll-week range are visible beside the filters.
- Clarified Admin Chatter Hours payroll labels so final columns read as total pay in USD/PHP and the USD total explicitly shows base pay plus USD commission plus adjustments.
- Added balance in/out, generated earnings, and commission details to admin recorded work sessions, plus generated earning totals in weekly payroll rows and timesheet review summary cards.
- Reworked chatter commission tracking from token-only balances to platform-aware earning balances with stored shift snapshots for earning unit, currency, token/GBP value, generated earnings, and 3% commission.
- Added confirmed platform rates: Stripchat/SC, Chaturbate/CB, Camsoda, and MyFreeCams/MFC use $0.05 per token; CAM4 uses $0.10 per token; Bongacams uses $0.025 per token; Babestation uses GBP balances directly.
- Kept Babestation commission separate as GBP in admin review and Excel export instead of converting it into USD/PHP payroll totals without a confirmed GBP-to-USD rule.

## 2026-08-29

- Added chatter shift token tracking: chatters now enter starting tokens at clock-in and ending tokens at clock-out, with generated tokens stored on the shift.
- Added 3% chatter token commission calculation on completed shifts while preserving hourly pay, break exclusion, platform/model/role/rate snapshots, and approved payroll protection.
- Split chatter payroll display/export into base hourly pay, token commission, manual adjustments, and final pay; admin timesheet review and Excel export now include token/commission details.

## 2026-08-27

- Fixed the Admin Chatter Hours Working now panel text contrast so platform/model, clock-in, and role/rate details remain readable on the pale live-status card.
- Optimized the Admin Chatter Hours Working now panel into a compact, scroll-contained live roster with expandable details so many active chatters do not stretch the page.
- Polished the admin Chatter Hours account, live-working, account-manager modal, attendance, payroll, and timesheet review UI for cleaner scanning, long-label handling, responsive controls, and clearer account-vs-working status separation without changing payroll or clock behavior.
- Added a separate Admin Chatter Hours account-page "Working now" panel for open chatter shifts, showing live chatter, platform, selected model, UK clock-in time, and frozen role/rate context.
- Renamed the chatter account employment badge from raw "Active" wording to "Account active" / "Account suspended" so account access is distinct from live working status.

## 2026-08-24

- Split chatter payroll reporting at the UK Sunday-to-Monday cutoff without creating extra real clock events, so cross-week shifts are paid and displayed only for the portion inside each payroll week.
- Updated admin attendance, timesheet review, and Excel payroll export output to use the same clipped shift segments while preserving platform, model, work role, and frozen hourly rate context.
- Allowed admin approval of a completed payroll week when an open real shift continued past the cutoff, while keeping the active shift open.

## 2026-08-19

- Restored the Laravel Collection import required by the admin Chatter Hours timezone option builder, fixing the production account-manager type error.
- Hid zero-work chatter payroll periods and zero-minute shifts from Admin Chatter Hours tables and Excel exports while retaining adjustment/payable rows and direct timesheet access.
- Simplified chatter timesheets into an admin-driven workflow: current weeks show In progress, finished unapproved weeks show Ready for review, and chatter submission is no longer required or exposed.
- Moved required weekly model-review checks to admin payroll approval while preserving approved payroll snapshots and all existing payroll calculations.
- Replaced chatter correction requests with audit-only problem reports that notify admin without reopening or changing payroll, and added scheduled creation of missing weekly timesheets for active chatters.
- Added assigned-model selection to chatter clock-in, validated against active chatter/model assignments, and stored the selected model on recorded shifts.
- Displayed the selected model beside website/platform context in chatter dashboards, admin attendance, timesheet review, payroll snapshots, and payroll exports.
- Fixed the admin chatter timesheet shift summary Blade markup so role/rate, platform, and selected-model badges render without a template parse error.

## 2026-08-17

- Added an admin-only Weekly Model Draw feature with weekly draw creation, manual/imported model earnings, qualified model marking, plain-text Wheel of Names export, prize management, winner/prize recording, OBS recording link storage, and draw history.

## 2026-08-10

- Updated the admin chatter creation timezone combobox to show friendly UTC-offset labels while preserving valid PHP timezone identifiers as stored values.
- Added an editable friendly timezone combobox to existing chatter account manager modals, with backend timezone validation and audit tracking.
- Fixed existing chatter timezone edit layout so long friendly timezone labels truncate cleanly and the Save button wraps within the account manager modal.
- Added manual academy course unlocks for chatter accounts, chatter-only academy routes, protected media access via enrollment, and a chatter dashboard training panel.
- Hid course community links from chatter academy pages and prevented chatter course enrollments from granting course community chat access.
- Made existing chatter work-role assignments editable for role name, USD/hr rate, and clock-in availability while switching the chatter assignment instead of renaming shared roles.
- Polished the admin Chatter Hours assigned work roles editor so role/rate inputs, availability, and save actions align cleanly across desktop and smaller widths.
- Kept assigned work role rows in the side-by-side role/rate/save layout at narrower modal widths so local and production render consistently.

## 2026-08-09

- Simplified chatter account setup to name, email, searchable timezone, role, and fixed USD/hr rate.
- Paired chatter roles with their rates for account creation, request approval, account management, clock-in, payroll snapshots, and exports.
- Added a platform field to chatter clock-in and stored it on shifts for dashboards, admin attendance, payroll review, and payroll snapshots.
- Removed active overtime/night/weekend premium payroll calculations in favor of fixed shift role rates.
- Expanded the AI feature index into a KOS-style project map with 20 feature areas, start-here files, related files, notes, and watch points.
- Added root AI router files:
  - `AGENTS.md`
  - `CODEX.md`

## 2026-08-04

- Added starter AI documentation for Obsidian:
  - Project map
  - Feature index
  - Current state
  - Decisions log
  - Change log
- Added git ignore rule for Obsidian workspace layout state.
# 2026-10-22: Review Photo Dropzone

- Added batch photo selection/drop handling to the Success Stories Site Editor, preserving existing reviews and append-only row indices.
- Added JavaScript validation/append tests and CI execution, plus review-only control assertions in the Site Editor integration tests. No production deployment.

# 2026-10-27: Doll After Dark Site Editor

- Registered Doll After Dark in the existing editor and connected public copy, images, lists, FAQs and button labels to shared marketing settings. Preserved defaults, navigation, application destination and disabled course status.
- Added integration tests for page registration, saves/uploads, other-page preservation, every field rendering, authorization and escaped content. No migration or deployment.

# 2026-10-27: Remove Multistreaming Comparison

- Removed the requested Premium/freemium comparison band and obsolete editor fields. Existing saved data is not deleted; the template no longer reads it.
- Regression tests cover default and saved comparisons staying absent, with surrounding content retained. No deployment.

# 2026-11-08: Google Domain Indexing

- Replaced old-domain robots/sitemap references, added Doll After Dark, excluded redirect-only /apply, and omitted inaccurate static dates. Public page layout, saved content, application/privacy/auth flows unchanged.
- Added Google indexing regression tests and manual Search Console/Analytics migration guide. Not deployed; no external account settings changed.

# 2026-12-07 — Homepage reference redesign

- Reworked the public homepage toward Kayla's supplied blush/pink layout, including the selected creator lists, mission cards, Blueprint benefits and centered application. Kept existing application processing and legal consent.
- Generated a replacement Blueprint laptop/mug/notebook illustration with the built-in image tool; stored at `public/images/brand/boss-doll-blueprint-course.png`. Prompt: pink photorealistic course laptop with white “Boss Doll Blueprint ♡” screen, pink mug/notebook, blurred office and heart light; no people or UI.
- Local-only preview script backs up saved editor content before applying selected approved text. Production content is not seeded automatically.
- Validation and review results are recorded in the local homepage review report; not deployed.


## 2026-12-18 Academy public publication

User requested public access after private deployment. Default publication enabled; sitemap includes /academy and existing shared access logic exposes the anonymous Explore link. Explicit false retains private preview. Staff inbox and course permissions are unchanged. Nineteen focused tests / 194 assertions passed; no migration or frontend build changes. Not yet deployed.
