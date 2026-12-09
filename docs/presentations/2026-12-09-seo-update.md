# Pabili Po website: SEO update

**9 December 2026** · The slide version is [2026-12-09-seo-update.html](2026-12-09-seo-update.html) (download it and open it in a browser).

The site now runs on Laravel with an SEO admin panel. It's live on staging and has passed every check.

- **Staging:** https://lucid-darkslategray-tapir-60.hostingersite.com/ (hidden from search engines on purpose)
- **Live site:** pabilipo.ph is still WordPress until we switch it over.

## Where we are

The new site is built, set up on Hostinger staging and checked.

| Built | Tested | Staging | Next |
|---|---|---|---|
| 7 phases, from moving the homepage to the cutover check | 47 automated tests pass on every push to GitHub | Running on Laravel, hidden from search engines | Final decisions, then the switch on pabilipo.ph |

## Measured result: old site vs new site

| Lighthouse (mobile) | WordPress today | New site (staging) | Change |
|---|--:|--:|--:|
| SEO score | 92 | 100 | +8 |
| Performance score | 62 | 82 | +20 |
| Accessibility score | 82 | 96 | +14 |
| Best practices score | 79 | 100 | +21 |
| Main image shows (LCP) | 5.4 s | 2.8 s | 2× faster |
| Page download size | 1,083 KB | 313 KB | 71% smaller |

Median of 3 runs each, 9 Dec 2026, Lighthouse 12 mobile. Staging skips the "page can be indexed" check, because staging is blocked from Google on purpose.

## What we built: seven phases, each tested before the next

1. **New foundation:** the homepage moved to Laravel 12, looking exactly the same as before.
2. **SEO admin:** an admin panel for pages, SEO fields, redirects and users.
3. **Sharing and rich results:** Facebook and X previews, and structured data for Google.
4. **Sitemap and robots:** built automatically from the pages that are switched on.
5. **Speed:** self-hosted fonts, compression and browser caching.
6. **Analytics:** GA4, Tag Manager, and Google and Bing verification, on the live site only.
7. **Switching from WordPress:** redirects for all 35 old URLs, the privacy and terms pages, and an automatic check that runs before launch.

## Control without a developer: the admin panel at /admin

| Screen | What it does |
|---|---|
| **Pages** | SEO for every page: title, description, focus keyword, canonical link, index/follow, sitemap on or off, share image and structured data type. Shows a Google search preview and a checklist. |
| **Redirects** | 301, 302 and 410 rules, with a hit count for each. Changing a live page's URL adds a 301 redirect automatically, so old links keep working. |
| **SEO Settings** | Site name, default description and share image, organization details, GA4 or Tag Manager ID, Google and Bing verification codes, robots.txt. |
| **Users** | Admins manage everything; SEO Editors change SEO only; Developers can view and pick up new page templates. |

New pages work like WordPress templates: a developer adds a template file and pushes it to Git, and it appears in the admin as a **disabled** page. An admin checks its SEO and switches it on.

## What Google and social apps see

- **Search result:** title, description and canonical link on every page, set in the admin.
- **Link previews:** Open Graph and X cards, with a title, text and a 1200 × 630 share image for Facebook, Messenger, LinkedIn and X.
- **Structured data:** Organization, WebSite and the page itself, as JSON-LD that Google reads for rich results.
- **XML sitemap:** `/sitemap.xml` lists only pages that are on and indexable, with last-changed dates.
- **robots.txt:** built per request. On the live site it blocks `/admin` and points to the sitemap.
- **Safety net:** only the live server can be indexed. Staging and testing copies tell search engines "noindex".

## Keeping what WordPress earned

Every one of the **35** old WordPress URLs has a planned destination:

| What happens | URLs | Examples |
|---|--:|---|
| 301 to the matching homepage section | 13 | /about-us/ → /#offer, /how-it-works/ → /#how |
| 301 to the homepage | 8 | Blog posts, city pages, /blogs/ |
| 301 to the new sitemap | 5 | The old Yoast sitemaps |
| 410 Gone (removed on purpose) | 6 | Feeds, empty archives, a draft page |
| Rebuilt as new pages | 2 | Privacy Policy, Terms and Conditions |
| 302 for now (temporary) | 1 | /report-a-violation/ until its form is rebuilt |

## Confirmed working: what we checked on staging today

| Check | Result on staging | Status |
|---|---|---|
| Title, description, canonical, share tags | All present on the homepage, from the admin settings | Pass |
| Share image | 1200 × 630 JPEG loads (200 OK) | Pass |
| Structured data | Valid JSON-LD: Organization, WebSite, WebPage | Pass |
| XML sitemap | /sitemap.xml lists the homepage with its date | Pass |
| Old WordPress URLs | 33 of 35 land where planned, in one hop | Pass |
| Privacy and Terms pages | Built; waiting to be switched on in the admin | To do |
| Hidden from Google (staging only) | Every page and /admin send "noindex" | Pass |
| Speed settings | Compression on; CSS, JS and fonts cached for a year | Pass |
| Automated tests | 47 tests and Lighthouse pass on GitHub | Pass |

## Check it yourself, no developer needed

1. **Speed and SEO score:** go to https://pagespeed.web.dev and paste the site address. All four scores should be green; staging loses SEO points for being hidden.
2. **Rich results:** use https://search.google.com/test/rich-results. Test the URL on the live site; on staging, paste the page source in the "Code" tab.
3. **Link previews:** go to https://developers.facebook.com/tools/debug and paste the address. The title, text and share image should show.
4. **Sitemap and redirects:** open `/sitemap.xml`. Then open an old address like `/about-us/` and see it land on the right section.
5. **Admin changes show up:** change a page title in `/admin`, reload the page, and read the new title in the browser tab.
6. **After launch, in Search Console:** submit the sitemap, then watch the Pages and redirect reports daily for the first week.

## Before we switch pabilipo.ph

- **Decide the homepage keyword focus:** water, LPG and laundry delivery, or local shopping and business tools. This sets the homepage title and description.
- **Decide on the footer and legal text:** link the footer's Privacy, Terms and Report links, and fix the drafting notes and the .ph vs .com email in the legal text.
- **Set up the admin:** switch on Privacy and Terms, and add the social links and the GA4 or Tag Manager ID in SEO Settings.
- **Launch:** back up WordPress, switch pabilipo.ph, run the launch check, and submit the sitemap in Search Console.
