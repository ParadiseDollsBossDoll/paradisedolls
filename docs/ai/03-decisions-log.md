# Decisions Log

## 2026-12-18 ? Academy replaces the legacy creator page

Kayla's follow-up clarifies that the homepage is the layout master while the current Doll After Dark entry becomes Academy. Preserve the actual homepage. Use the exact user-supplied creator referral URL in both buttons, with generic public labels. Independent submissions record pending referrals for staff; do not create managed accounts or grant courses automatically. New Academy enquiry/registration notices use the confirmed business mailbox; global mail/DNS migration is separate. Original retired settings/assets remain archived rather than deleted. Publication remains gated pending approval.

## 2026-12-16 - Direct business contact

- User confirmed https://wa.me/447346924436?s=p for general/brand enquiries. Reuse the existing shared footer WhatsApp editor field across all contact actions, with one brand-config fallback; saved custom destinations take precedence. No new application/contact form or mail configuration change. The user requested the actual Creators logo on the existing course laptop; retain original artwork alongside the edited derivative.


## 2026-12-09 - Individual Proposed Homepage Sections

- Latest user-selected individual comparisons on PDF pages 2–8 supersede the earlier full-page mock-up wording/layout (including “One Mission” and side-column Blueprint benefits). Preserve the existing photos as the written PDF instructions require; mock-up artwork and type are illustrative, so do not replace original photos with generated comparison screenshots.
- Include the full marketing company overview and use the written correction of 150+ active models. 15+ years and 25+ platform partners are client-supplied reference figures, not independent verification. Referral-reward wording is supplied marketing copy; this change does not implement referral payouts, shop, forum, payment or academy account features. Use “All adult ages” in place of “All ages” to remain consistent with the existing 18+ application requirement.
- New overview fields and approved defaults remain editable. Do not automatically overwrite saved production content: the explicit local preview helper backs up settings and replaces selected reference copy/card lists, preserving saved lifestyle photos. Heading accents use escaped text, never raw client HTML.

## 2026-12-08 - Compact Header and Feathered Hero

- User requested smaller blush navigation, blended photo edges and stronger curves like the PDF. Scope visual navbar changes to the homepage; retain original images, copy, routes, language controls and mobile menus. Reuse the existing decorative SVG ribbon rather than editing the source photo or adding a package.
- Supersedes the earlier 80px/64px homepage offsets: define one inherited header-height token at the root (64px desktop / 60px phone) for navbar height, content offset, viewport frames, anchor snapping and mobile menu bounds. Keep action targets at least 44px and allow long hero content to grow naturally. Phone image uses only bottom feathering; ribbon stays clear of buttons.

## 2026-12-08 - Match & Move Inspired Scroll Reveals

- User requested the smooth element movement in [the supplied Canva transition short](https://www.youtube.com/shorts/ek26pIhX25s). Inspected the video in Edge; adapt the direction and easing to scrolling rather than implementing Canva page transitions or replacing the approved layout.
- Supersedes the earlier short-rise/no-mobile-delay tuning: use opposing text/image glides and card sequences, 1100ms desktop / 750ms phone, delays capped at 440ms / 90ms. No animation package or scroll interception. Keep hero and application controls static, preserve once-only triggers, visible fallback content, focus cancellation and reduced-motion support.

## 2026-12-08 - Screen-height Homepage Sections

- User requested one section per screen. Use header-aware minimum heights (100svh minus 80px desktop / 64px phone), rather than fixed heights; long content, expanded agreements and zoom must remain reachable. Hero and support strip form a single opening frame.
- Use native proximity snapping only on desktop fine-pointer screens at least 600px tall and when motion is allowed. Do not intercept wheel/touch/keyboard events, use mandatory snap or add nested scroll containers. Touch/mobile and reduced-motion users retain normal scrolling.

## 2026-12-08 - Review Carousel and Public Typography

- User supersedes the static homepage review grid: restore the moving carousel using original review images, preserving all wording/names and full-size links. Keep duplicate loop content inert/hidden from assistive technology, supply pause/resume, and retain reduced-motion handling.
- Public website typography now uses self-hosted Poppins headings and Inter body copy as a visual match to the raster mock-ups. Exact mock-up typeface cannot be established from the PDF's embedded annotation fonts. This supersedes DejaVu Sans for public marketing pages only; internal/authentication surfaces retain the existing brand fonts. Font files and SIL OFL licenses are under `public/fonts/marketing/`.

## 2026-12-07 - Homepage Scroll Motion

- Keep the supplied layout and native scrolling. Use short once-only rise/fade and card-settle effects, capped stagger on desktop and no delay on mobile. Keep the hero, form inputs and legal controls static. No pinning, parallax, continuous loops, or new animation package.
- Use IntersectionObserver and Element.animate with backwards fill: markup remains visible without JavaScript and no finished effect retains a transform. Cancel animation on keyboard focus and reduced-motion changes. Disable the shared gallery scroll effect on this homepage to avoid competing animation systems.
- Research: [MDN IntersectionObserver](https://developer.mozilla.org/en-US/docs/Web/API/Intersection_Observer_API), [MDN Element.animate](https://developer.mozilla.org/en-US/docs/Web/API/Element/animate), [web.dev animation performance](https://web.dev/articles/animations-guide), [W3C animation from interactions](https://www.w3.org/WAI/WCAG21/Understanding/animation-from-interactions). UI/UX Pro Max search confirmed reduced-motion support and avoiding forced parallax. Existing browser APIs suffice; no skill or package installation needed.

## 2026-10-20 - CI Does Not Publish

- Run tests and builds on GitHub without VPS credentials or production database access. Keep deployment explicitly manual and separate from CI success.
- Isolate CI setup from unfinished domain-integration work by starting from the code commit currently on the VPS. Require CI for the actual selected release commit, not an earlier or unrelated branch.

## 2026-10-18 - Approved Application Agreement Brand Update

- Client explicitly approved replacing Paradise Dolls with Boss Doll Creators in the public application agreement and acceptance information. Retain Lux Dolls LTD, agreement obligations, amounts, and existing email/social/infrastructure identifiers.

## 2026-10-18 - Preserve Live Site-Editor Content During Visual Releases

- Kayla's saved `marketing_content` site settings are the source of truth for current public wording and uploaded marketing images.
- Visual-only homepage releases must change Blade structure or CSS without adding a content migration, running a content seeder, or replacing saved site-editor values.
- The homepage hero uses one uploaded image with responsive art direction: the full group on desktop and the central group on mobile, with mobile copy flowing below the image rather than covering faces.
- A hero title containing only `.` is treated as an editor placeholder and is not rendered; meaningful saved titles continue to render normally.

## 2026-10-17 - Boss Doll Creators Visible Rebrand

- Boss Doll Creators is the primary visible website and application brand, using the client-supplied logo assets and brand-kit palette and typography.
- The existing `getrichwithparadisedolls.com` domain, email addresses, social profile URLs, server/database identifiers, and Paradise Dolls legal agreement wording remain unchanged until Kayla confirms replacements.
- Visible branding is centralized in `config/brand.php` and a shared logo component. Database-backed marketing and course copy is updated through a migration so production content does not retain stale display branding.
- The migration does not automatically roll the retired display brand back because doing so could overwrite later administrator-edited content.
- Brand typography is self-hosted as DejaVu Sans Regular for body copy and DejaVu Sans Bold for headings and emphasized interface text; declaring the family without shipping the font files is not sufficient.
- Premium gloss is a shared interface material, strongest on buttons and interactive surfaces. Motion stays brief and purposeful, ordinary content remains static, and `prefers-reduced-motion` disables decorative reveals.
- The marketing navbar must not inherit the global glass treatment while it is over an image hero. Transparent hero pages start with no navbar background, blur, border, or shadow; the solid glass state activates only after scroll or while a menu is open.
- Public image heroes own responsive top and bottom padding in the shared hero class so variable titles, descriptions, and CTA rows retain clear space from both the fixed navigation and the next page section.
- Browser tabs use a dedicated square favicon with the heart/B silhouette instead of the full or `3:2` logo artwork, because fine brand lettering is not legible at 16px and wide artwork appears compressed in a square favicon slot.

## 2026-10-04 - Client Approval Before Marketing Publication

- The client requested withdrawal of unapproved Webcam Jobs and Guides content. Withdraw the related SEO landing pages and dedicated guides, preserve source for private review, and restore the two established pages rewritten by the guide-cluster commit. Do not publish new/revised marketing copy or restore withdrawn pages without client/head-office approval. This supersedes the September SEO publication decisions. Deployment still requires the user's explicit instruction.

## 2026-09-22 - People-First Webcam Guide Topic Cluster

- Paradise Dolls will build organic visibility through a connected learning centre rather than placing every target keyword on one landing page.
- Each public guide owns one primary search intent to reduce keyword cannibalisation: getting started, work from home, safety/privacy, agency-versus-independent decisions, earnings/payments, and multistreaming.
- Guide content must explain adult eligibility, self-employed responsibilities, variable earnings, anonymity limits, platform-rule changes, and the need for qualified local tax/legal advice where relevant.
- Structured data must match visible content. The guide system uses WebPage, BreadcrumbList, FAQPage, CollectionPage, and ItemList types where supported and excludes invented authorship, review dates, ratings, earnings promises, and unsupported claims.
- Organic improvements cannot guarantee a number-one position. Search Console data, qualified applications, and query-level performance should guide later expansion after the new URLs have had time to be crawled and measured.

## 2026-09-22 - Accurate Global Model Agency Positioning

- The Model Agency landing page targets `online model agency` and related remote creator searches while explaining the broader `model agency` term accurately.
- Paradise Dolls must not imply that it offers fashion, runway, editorial, or commercial casting. Remote international applications are described as subject to age, legal, platform, payment, and agency eligibility rather than universally available.
- Global SEO work will use useful English content and legitimate authority building first. Localized indexable URLs and `hreflang` should only be added for countries/languages the agency genuinely supports with reviewed translations and country-appropriate information.
- Organization, WebPage, BreadcrumbList, and FAQPage structured data must match visible content; unverified reviews, casting credentials, locations, and guarantees are excluded.

## 2026-09-22 - People-First Webcam Agency SEO

- The Webcam Agency landing page answers applicant decision questions instead of relying on visible keyword lists, unsupported superlatives, or copied competitor claims.
- The page publishes the verified agency services, adult and self-employed nature of the work, shared responsibilities, application process, founder experience, training commitment, and lack of guaranteed earnings.
- Organization, WebPage, BreadcrumbList, and FAQPage structured data must remain aligned with visible page content. No review ratings, LocalBusiness details, or unverifiable claims are marked up.

## 2026-09-22 - People-First Webcam Jobs SEO

- The Webcam Jobs landing page prioritizes complete, candid applicant information over visible keyword lists or search-engine-facing copy.
- The page clearly describes adult creator work, 18+ eligibility, self-employed status, variable earnings, agency support, and application terms to align search intent with the real opportunity.
- Organization, WebPage, BreadcrumbList, and FAQPage structured data are supported by visible page content. `JobPosting` markup will not be added until Paradise Dolls has a specific current vacancy with accurate required fields such as posting dates, location, employment type, and compensation.

## 2026-09-20 - Public SEO Keyword Pages

- Paradise Dolls targets competitive Google searches through dedicated, useful public landing pages instead of keyword stuffing.
- The first organic SEO pages target `webcam jobs`, `webcam agency`, and `model agency` with visible page copy, page titles, meta descriptions, canonical URLs, footer/internal links, and sitemap entries.
- Organic SEO does not guarantee a number-one ranking; paid search remains a separate Google Ads strategy if immediate top placement is needed.

## 2026-08-31 - Babestation GBP Commission Conversion

- Babestation remains a GBP earning source: chatter clock-in/out balances, generated earnings, and commission are stored and displayed as GBP.
- Chatter payroll converts Babestation GBP commission into USD using an automatic GBP/USD reference rate, then includes that converted amount in total USD pay and PHP conversion.
- Approved chatter payroll snapshots store the GBP/USD rate, rate metadata, converted GBP commission amount, and final PHP total so later exchange-rate changes do not alter approved payroll.
- If the automatic GBP/USD provider is unavailable, payroll uses the protected configured fallback/last-known rate and marks the rate as fallback/stale in the same pattern as USD/PHP.

## 2026-08-31 - Chatter Commission Display And Report Defaults

- Admin Chatter Hours attendance/payroll views and XLSX exports default to the current Europe/London payroll week when no date filters are selected.
- Older chatter payroll and attendance records remain accessible and exportable through explicit `from` and `to` filters.
- Display/export code may derive commission from snapshot generated earnings and frozen commission basis points when an unapproved or stale snapshot row has generated earnings but a zero stored commission value.
- Approved payroll snapshots remain protected; correcting an approved stale commission still requires the existing reopen/refresh/reapprove flow.
- Weekly payroll tables show generated earning totals and commission totals, but balance in/out stays per shift to avoid misleading summaries across multiple shifts.

## 2026-08-31 - Platform-Aware Chatter Commission

- Chatter shift earning balances are platform-aware instead of token-only.
- Token sites store token counts and a frozen USD micro-value per token on the shift. Confirmed rates are Stripchat/SC, Chaturbate/CB, Camsoda, and MyFreeCams/MFC at $0.05/token; CAM4 at $0.10/token; Bongacams at $0.025/token.
- Babestation stores GBP balances in pence, calculates generated GBP and 3% GBP commission directly, then converts that commission into USD/PHP payroll totals through the automatic GBP/USD payroll reference rate.
- Unknown manually typed platforms currently fall back to the standard token-site rule of $0.05/token so existing flexible platform entry keeps working.
- Ending earning balance below starting earning balance is blocked at chatter clock-out; any future override needs an admin correction flow with audit reason.

## 2026-08-29 - Chatter Token Commission

- New chatter shifts require a starting earning balance at clock-in and an ending earning balance at clock-out.
- Generated shift earnings are calculated from the ending balance minus starting balance; if a legacy/admin-closed shift is missing either balance, commission is $0 for that shift.
- Chatter commission is calculated as 3% of generated shift earnings using the platform-specific snapshot stored on the shift.
- USD commission is stored separately from hourly base pay and manual adjustments; USD final gross pay is base hourly pay plus USD commission plus adjustments. Non-USD commission is stored separately.
- For Phase 1/2, full shift commission is counted in the payroll week that contains the real clock-out time. Exact week-split commission would require future cutoff earning checkpoints.

## 2026-08-24 - Chatter Payroll Week Cutoff

- Chatter payroll uses Europe/London payroll weeks that start Monday at 12:00 AM UK time and end Sunday at 11:59 PM UK time.
- Shifts that cross the Sunday-to-Monday cutoff remain one real clock session, but payroll, attendance display, timesheet review, and exports use virtual reporting segments clipped to the selected UK week/date window.
- Breaks are clipped to the same reporting segment before paid minutes are calculated, including breaks that cross the weekly cutoff.
- Approved payroll snapshots remain protected; historical unapproved periods recalculate with the split only when payroll is refreshed.

## 2026-08-19 - Admin-Driven Chatter Timesheets

- Chatter-facing timesheet status is derived as In progress for the current week, Ready for review for a finished unapproved week, Approved for approved payroll, or Closed for a legacy rejected record.
- Chatters do not submit timesheets. Admin/Kayla reviews and approves completed weeks directly, and required weekly model reviews are enforced at admin approval.
- Existing internal status values remain readable for legacy records, but Draft and Submitted are not chatter-facing workflow states.
- Reporting a timesheet problem creates an audit record and admin notification only; it does not reopen a timesheet, edit time, or alter an approved payroll snapshot.
- An idempotent daily scheduler command creates missing weekly timesheet records for active chatters, including zero-hour weeks.

## 2026-08-19 - Chatter Shift Model Attribution

- Chatter shifts may store a nullable `model_id` for historical/legacy rows, but new chatter clock-ins require a model whenever that chatter has active model assignments.
- Chatter users can only clock in against models actively assigned to their chatter account.
- Payroll snapshots keep the selected website/platform and model name/email as immutable shift context.

## 2026-08-17 - Weekly Model Draws

- Weekly model draws are admin-only operational records for Kayla/admin.
- Model earnings are added or imported manually per draw; the app does not calculate model earnings from another system yet.
- Qualified model names are copied/exported as plain text for Wheel of Names.
- The live spin stays outside the app in OBS using Wheel of Names; the app stores the winner, selected prize, and recording link after the draw.
- Member/model dashboards and workflows do not expose weekly draw prep or earnings records.

## 2026-08-10 - Manual Chatter Course Access

- Chatter academy access reuses `course_enrollments` as the manual unlock record.
- Chatters do not receive automatic access to all published courses; admin/Kayla must grant each course per chatter account.
- Chatter course routes reuse the existing member course display and protected asset controllers, but use chatter route names and skip member course access requests.
- Model/member course access remains verification plus enrollment/access-request based.

## 2026-08-10 - Chatter Role Assignment Edits

- Editing a chatter's assigned role name creates or switches that chatter's assignment to a role resolved by name.
- Editing one chatter assignment does not rename the shared `chatter_work_roles` record, so other chatter assignments and historical shift/payroll labels are not unexpectedly changed.
- New shifts use the chatter's current assigned role/rate pair after the edit.

## 2026-08-09 - Chatter Fixed Role Rates

- Treat each chatter's work role and USD hourly rate as a paired assignment.
- New chatter setup requires only name, email, timezone, role, and fixed USD/hr rate.
- Payroll uses the role/rate frozen onto each shift at clock-in; overtime, premium, night-start, and night-end settings are no longer part of active payroll calculation.
- Chatter shifts record the website/platform selected or entered at clock-in.

## 2026-08-04 - Obsidian Project Notes

- Use the existing project folder as the Obsidian vault so VS Code and Obsidian share the same Markdown files.
- Keep shared notes under `docs/ai`.
- Keep Obsidian workspace layout out of git by ignoring `.obsidian/workspace.json`.
- Use concise feature entries instead of duplicating the entire codebase in notes.

## 2026-08-04 - Model Status Language

- Treat `Fully onboarded` as readiness/completion: real onboarding completion or manual admin mark.
- Treat `Active model` as a separate working status for models who are fully onboarded and currently working.
- Treat `Inactive model` as a separate working status for models who are no longer working or did not continue.
- Track approved websites separately from onboarding completion and working status.

## 2026-12-18 Academy public publication

User requested public access after private deployment. Default publication enabled; sitemap includes /academy and existing shared access logic exposes the anonymous Explore link. Explicit false retains private preview. Staff inbox and course permissions are unchanged. Nineteen focused tests / 194 assertions passed; no migration or frontend build changes. Not yet deployed.
