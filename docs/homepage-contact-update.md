# Homepage contact and course logo - 16 December 2026

Goal: give brands and business enquiries a direct Contact Us action using Kayla's confirmed https://wa.me/447346924436?s=p, and show the actual Boss Doll Creators logo on the course laptop screen.

Scope: homepage hero/course image, shared contact-link component/helper, public navbar/footer and existing WhatsApp editor default. No new form/account/email changes. Saved WhatsApp setting remains the shared source. Check default/custom/unsafe-link rendering with feature tests, existing homepage/branding tests, frontend build, desktop/mobile browser checks, scanloop and greploop. Commit/push only this task, wait for CI; deployment requires a separate request.

Real package source consulted after opensrc path laravel/framework: C:/Users/Futdev/.opensrc/repos/github.com/laravel/framework/13.x/src/Illuminate/View/ComponentAttributeBag.php (class merging) and src/Illuminate/Testing/TestResponse.php (assertSee). No new dependency planned.

Image provenance: built-in image_gen edit; original `boss-doll-blueprint-course.png` and configured white Creators logo supplied as references. Prompt: replace only the laptop screen's Blueprint text with the supplied actual white Creators logo, retaining heart, script/CREATORS proportions, pink display, perspective, laptop, room, mug, notebook, flowers and neon heart; no extra wording. Selected output: `public/images/brand/boss-doll-creators-course-laptop.png` (1536x1024); original remains. The generated rendering was visually checked against the supplied logo.

Validation so far: default/custom/unsafe destination regressions failed before implementation, then relevant suite passed (18 tests,101 assertions). Vite build passed with pre-existing font resolution/chunk-size warnings. Desktop1536px and mobile393px hero/menu inspected; desktop course logo inspected. wa.me navigation hit a browser certificate error; no bypass or message sent. No physical-phone/WhatsApp chat delivery test claimed.
