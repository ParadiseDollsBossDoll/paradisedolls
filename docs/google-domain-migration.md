# Google Domain Migration

Target: https://bossdollcreators.com. Google account changes are manual, not performed by deploying code.

## Website Release

- Deploy corrected public/robots.txt and public/sitemap.xml after exact-commit CI, live-state checks and rollback backups. Do not overwrite .env, CMS settings, uploads or verification files.
- Sitemap lists eight approved public marketing pages, including Doll After Dark. /apply redirects to the homepage form and is not a separate entry. Private member/admin content, drafts and withdrawn pages remain excluded. Sitemap exclusion is not access control; existing authentication remains required.
- No fabricated lastmod dates: CMS edits do not update this static file. Add new approved public pages explicitly and extend GoogleDomainIndexingTest.
- Verify production APP_URL is https://bossdollcreators.com. Inspect every live sitemap URL for HTTP 200, self-canonical new-domain URL and absence of noindex headers/meta tags. Tests cover application defaults; server/CDN headers and saved CMS copy require live checks.
- Recheck old .com/.net and www variants: permanent redirects must lead to corresponding new-domain paths, preserve queries and have valid TLS. Keep old domains/certificates maintained and allow crawlers to follow redirects.

## Search Console

1. Sign in at https://search.google.com/search-console using the site owner's account. Verify bossdollcreators.com with the token Google supplies. Do not invent DNS tokens or replace existing DNS/verification records.
2. After the website release is verified, submit https://bossdollcreators.com/sitemap.xml under Sitemaps in the new property.
3. Use URL Inspection / Test Live URL for important public pages; request indexing when eligible. Check Page indexing, Security issues and Manual actions reports. Address actual exclusions instead of repeatedly submitting the same URL.
4. Check migration status first. For applicable verified old-domain properties/hostnames, use Settings / Change of Address after validating permanent redirects. The same Google account must own both old and new properties. Do not restart an already-running move unnecessarily. Do not use Removals as a substitute for migration.
5. Monitor Search results performance and indexing. Submission does not guarantee indexing, rankings or immediate replacement of old search snippets. Keep redirects for at least a year, ideally indefinitely for visitors and backlinks.

## Analytics Branding

- Retain the existing GA4 property, web stream and measurement ID to preserve reporting history. No replacement property is needed just for a name change.
- Admin / Account details: rename to Boss Doll Creators only if the account is dedicated to this business; confirm before renaming a shared/agency account.
- Admin / Property details: rename the existing property to Boss Doll Creators.
- Admin / Data streams / existing web stream / edit: set Stream name to Boss Doll Creators and Website URL to https://bossdollcreators.com. Leave unrelated settings unchanged.
- Check Realtime and hostname reporting on the new domain; ensure GA and GTM do not duplicate tracking. Analytics naming does not control Google Search names or indexing.

## Official References

- https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap
- https://developers.google.com/search/docs/crawling-indexing/site-move-with-url-changes
- https://support.google.com/webmasters/answer/9370220
- https://developers.google.com/search/docs/crawling-indexing/ask-google-to-recrawl
- https://support.google.com/analytics/answer/9304776
