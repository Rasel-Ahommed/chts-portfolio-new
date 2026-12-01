@extends('admin.layouts.app')

@section('content')

    <div class="docs-wrap">

        {{-- ================= LEFT DOC NAVIGATION ================= --}}
        <aside class="docs-nav">
            <div class="docs-nav-inner">
                <div class="docs-nav-group">
                    <a href="#dashboard" class="docs-nav-link"><i class="bx bx-home-circle"></i> @lang('Dashboard')</a>
                </div>

                <div class="docs-nav-group">
                    <div class="docs-nav-title">@lang('Frontend Area')</div>
                    <a href="#manage-pages" class="docs-nav-link">@lang('Manage Pages')</a>
                    <a href="#manage-frontend" class="docs-nav-link">@lang('Manage Frontend')</a>
                    <a href="#policy-pages" class="docs-nav-link">@lang('Policy Pages')</a>
                    <a href="#cookies-page" class="docs-nav-link">@lang('Cookies Page')</a>
                </div>

                <div class="docs-nav-group">
                    <div class="docs-nav-title">@lang('SEO Settings')</div>
                    <a href="#seo" class="docs-nav-link">@lang('SEO')</a>
                    <a href="#robots-txt" class="docs-nav-link">@lang('Robots.txt')</a>
                    <a href="#sitemap-txt" class="docs-nav-link">@lang('Sitemap.txt')</a>
                </div>

                <div class="docs-nav-group">
                    <div class="docs-nav-title">@lang('Visitors')</div>
                    <a href="#all-visitors" class="docs-nav-link">@lang('All Visitors')</a>
                    <a href="#visitor-statistics" class="docs-nav-link">@lang('Statistics')</a>
                </div>

                <div class="docs-nav-group">
                    <div class="docs-nav-title">@lang('System Setting')</div>
                    <a href="#general-setting" class="docs-nav-link">@lang('General')</a>
                    <a href="#logo-favicon" class="docs-nav-link">@lang('Logo & Favicon')</a>
                    <a href="#ip-blocklist" class="docs-nav-link">@lang('IP Blocklist')</a>
                    <a href="#isp-blocklist" class="docs-nav-link">@lang('ISP Blocklist')</a>
                    <a href="#extensions" class="docs-nav-link">@lang('Extensions')</a>
                </div>

                <div class="docs-nav-group">
                    <div class="docs-nav-title">@lang('Notifications')</div>
                    <a href="#send-notification" class="docs-nav-link">@lang('Send Notification')</a>
                    <a href="#notification-history" class="docs-nav-link">@lang('Notification History')</a>
                    <a href="#notification-settings" class="docs-nav-link">@lang('Settings')</a>
                </div>

                <div class="docs-nav-group">
                    <div class="docs-nav-title">@lang('Your Admin Account')</div>
                    <a href="#my-profile" class="docs-nav-link">@lang('My Profile')</a>
                    <a href="#change-password" class="docs-nav-link">@lang('Change Password')</a>
                </div>
            </div>
        </aside>

        {{-- ================= RIGHT DOC CONTENT ================= --}}
        <div class="docs-content">

            <div class="docs-intro">
                <h4><i class="bx bx-book-open me-2"></i>@lang('User Manual')</h4>
                <p class="mb-0">
                    @lang('This page explains every menu of this admin panel in plain language: what it is, where to find it, how to use it step by step, and — most importantly — what actually happens on your live website when you change something. Use the menu on the left to jump straight to a topic, in the same order it appears in your sidebar.')
                </p>
            </div>

            {{-- ================= DASHBOARD ================= --}}
            <div class="docs-section" id="dashboard">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> <strong>@lang('Dashboard')</strong></div>
                <h2><i class="bx bx-home-circle"></i> @lang('Dashboard')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; <strong>@lang('Dashboard')</strong></p>

                <p>@lang('This is the very first screen you see after logging in. It is a read-only summary — you cannot edit anything here. It simply shows you, at a glance:')</p>
                <ul>
                    <li>@lang('How many static pages exist on your site')</li>
                    <li>@lang('How many extensions (third-party tools) are installed, and how many are currently switched on')</li>
                    <li>@lang('How many unread admin notifications you have')</li>
                    <li>@lang('How many admin accounts exist')</li>
                    <li>@lang('Your 5 most recent unread notifications, so you can jump straight to them')</li>
                </ul>
                <div class="docs-callout docs-callout-info">
                    <i class="bx bx-info-circle"></i>
                    <div>@lang('Impact of changes: none — this page has no settings. Think of it as your "morning briefing". If a number here looks wrong (e.g. Extensions), go fix it in its own section; the Dashboard will update automatically.')</div>
                </div>
            </div>

            {{-- ================= 2.1 MANAGE PAGES ================= --}}
            <div class="docs-section" id="manage-pages">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('Frontend Area') <i class="bx bx-chevron-right"></i> <strong>@lang('Manage Pages')</strong></div>
                <h2><i class="bx bx-file"></i> @lang('Manage Pages')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; @lang('Frontend Area') &rarr; <strong>@lang('Manage Pages')</strong></p>

                <p>@lang('A "page" is one address on your website, such as your homepage or an "About Us" page. Here you create the page record itself: a Name (shown to you, the admin) and a Slug (the web address, e.g. "about-us" becomes yourdomain.com/about-us).')</p>
                <p><strong>@lang('How to use it:')</strong></p>
                <ol>
                    <li>@lang('Click "Add New Page", type a Name and a Slug, and save.')</li>
                    <li>@lang('The new page appears in the list. Click its "Manage Section" button to choose which content blocks (Hero, About, Features, Gallery, Footer, etc.) appear on that page, and in what order.')</li>
                    <li>@lang('Click "SEO" on a page to set what Google and social media show for that specific page (see the SEO Settings topic for what each field means).')</li>
                </ol>
                <div class="docs-callout docs-callout-warning">
                    <i class="bx bx-error-circle"></i>
                    <div>@lang('Impact of changes: changing a Slug immediately changes that page\'s public web address. Any old links, bookmarks, or search-engine results pointing to the old address will stop working. A few pages are marked "default" (like the homepage) and cannot be deleted, to make sure your site never ends up without a homepage. Deleting a page removes it from the live site instantly — there is no undo.')</div>
                </div>
            </div>

            {{-- ================= 2.2 MANAGE FRONTEND ================= --}}
            <div class="docs-section" id="manage-frontend">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('Frontend Area') <i class="bx bx-chevron-right"></i> <strong>@lang('Manage Frontend')</strong></div>
                <h2><i class="bx bx-layout"></i> @lang('Manage Frontend')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; @lang('Frontend Area') &rarr; <strong>@lang('Manage Frontend')</strong></p>

                <p>@lang('This is where you edit the actual content shown inside each section/block (Hero banner, About text, Features, Team, Testimonials, Footer, etc.) that you assigned to a page above. Each section has two kinds of content:')</p>
                <ul>
                    <li>@lang('"Content" fields — a single, one-time set of text/images for that section (e.g. the Hero title and background image).')</li>
                    <li>@lang('"Elements" — a repeatable list of items (e.g. multiple testimonials or team members) that you can add, edit, or remove one by one.')</li>
                </ul>
                <p><strong>@lang('How to use it:')</strong></p>
                <ol>
                    <li>@lang('Open a section from the list.')</li>
                    <li>@lang('Fill in the content fields (text, images) and click Save — or, for element-based sections, click "Add New" to create an item, fill its fields, and save.')</li>
                    <li>@lang('Use the edit/delete icons next to any existing element to update or remove it.')</li>
                </ol>
                <div class="docs-callout docs-callout-warning">
                    <i class="bx bx-error-circle"></i>
                    <div>@lang('Impact of changes: there is no draft mode — the moment you click Save, the change is live on your public website. Uploading a new image replaces the old one everywhere it was used. Deleting an element also permanently deletes its uploaded image files from the server, not just the text.')</div>
                </div>
            </div>

            {{-- ================= 2.3 POLICY PAGES ================= --}}
            <div class="docs-section" id="policy-pages">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('Frontend Area') <i class="bx bx-chevron-right"></i> <strong>@lang('Policy Pages')</strong></div>
                <h2><i class="bx bx-file-blank"></i> @lang('Policy Pages')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; @lang('Frontend Area') &rarr; <strong>@lang('Policy Pages')</strong></p>

                <p>@lang('A ready-made place to add legal pages such as Privacy Policy, Terms & Conditions, or Refund Policy. Each one you add gets its own title, slug (web address), and rich-text body — and appears on the live site automatically.')</p>
                <div class="docs-callout docs-callout-info">
                    <i class="bx bx-info-circle"></i>
                    <div>@lang('Impact of changes: works exactly like the "Elements" described under Manage Frontend — publishing is instant, and the slug becomes the public URL. Keep these pages accurate; they are often legally required for payment providers, ad platforms, and app stores.')</div>
                </div>
            </div>

            {{-- ================= 2.4 COOKIES PAGE ================= --}}
            <div class="docs-section" id="cookies-page">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('Frontend Area') <i class="bx bx-chevron-right"></i> <strong>@lang('Cookies Page')</strong></div>
                <h2><i class="bx bx-cookie"></i> @lang('Cookies Page')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; @lang('Frontend Area') &rarr; <strong>@lang('Cookies Page')</strong></p>

                <p>@lang('Controls the cookie-consent notice/banner shown to visitors (the small strip that says "This site uses cookies"). You set a Short Description (the quick line shown in the banner) and a full Description (the detailed cookie policy text), plus a single on/off switch.')</p>
                <div class="docs-callout docs-callout-warning">
                    <i class="bx bx-error-circle"></i>
                    <div>@lang('Impact of changes: turning the switch OFF removes the cookie banner from your entire site immediately. Turning it ON shows it to every visitor again. If your site targets EU/GDPR visitors, keep this ON and the wording accurate.')</div>
                </div>
            </div>

            {{-- ================= 3.1 SEO ================= --}}
            <div class="docs-section" id="seo">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('SEO Settings') <i class="bx bx-chevron-right"></i> <strong>@lang('SEO')</strong></div>
                <h2><i class="bx bx-search-alt"></i> @lang('SEO')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; @lang('SEO Settings') &rarr; <strong>@lang('SEO')</strong></p>

                <p>@lang('Sets the sitewide search-engine and social-sharing details: meta Keywords, meta Description (the paragraph shown under your link in Google results), Social Title/Description (shown when someone shares your link on Facebook/WhatsApp/Twitter), a share Image, and Meta Robots (tells search engines whether they are allowed to index the page).')</p>
                <div class="docs-callout docs-callout-warning">
                    <i class="bx bx-error-circle"></i>
                    <div>@lang('Impact of changes: takes effect immediately, but search engines only re-read this the next time they re-crawl your site, so Google results can take days to update. Note: individual pages can override this with their own SEO set on the "Manage Pages" screen.')</div>
                </div>
            </div>

            {{-- ================= 3.2 ROBOTS.TXT ================= --}}
            <div class="docs-section" id="robots-txt">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('SEO Settings') <i class="bx bx-chevron-right"></i> <strong>@lang('Robots.txt')</strong></div>
                <h2><i class="bx bx-file-blank"></i> @lang('Robots.txt')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; @lang('SEO Settings') &rarr; <strong>@lang('Robots.txt')</strong></p>

                <p>@lang('A plain text file (found at yourdomain.com/robots.txt) that tells search-engine crawlers which parts of your site they may or may not visit and index. This box lets you edit that raw text directly.')</p>
                <div class="docs-callout docs-callout-danger">
                    <i class="bx bx-error"></i>
                    <div>@lang('Impact of changes: this is powerful and easy to get wrong. A misplaced "Disallow: /" line can tell every search engine to stop indexing your entire website, which can silently remove you from Google. Only edit this if you understand robots.txt syntax, and double-check after saving.')</div>
                </div>
            </div>

            {{-- ================= 3.3 SITEMAP.TXT ================= --}}
            <div class="docs-section" id="sitemap-txt">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('SEO Settings') <i class="bx bx-chevron-right"></i> <strong>@lang('Sitemap.txt')</strong></div>
                <h2><i class="bx bx-sitemap"></i> @lang('Sitemap.txt')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; @lang('SEO Settings') &rarr; <strong>@lang('Sitemap.txt')</strong></p>

                <p>@lang('A raw text file listing your page addresses, to help search engines discover every page on your site faster.')</p>
                <div class="docs-callout docs-callout-info">
                    <i class="bx bx-info-circle"></i>
                    <div>@lang('Impact of changes: takes effect immediately at yourdomain.com/sitemap.txt. Low risk compared to robots.txt — worst case, an outdated sitemap just means search engines find new pages a little slower.')</div>
                </div>
            </div>

            {{-- ================= 4.1 ALL VISITORS ================= --}}
            <div class="docs-section" id="all-visitors">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('Visitors') <i class="bx bx-chevron-right"></i> <strong>@lang('All Visitors')</strong></div>
                <h2><i class="bx bx-list-ul"></i> @lang('All Visitors')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; @lang('Visitors') &rarr; <strong>@lang('All Visitors')</strong></p>

                <p>@lang('A table of every recorded visit: IP address, country, city, internet provider (ISP), and browser. Above the table you also get quick totals: Total Visits, Unique Visitors (counted by IP), and Average Visits per Day. You can search by IP, or filter by country, city, ISP, browser, or a date range.')</p>
                <div class="docs-callout docs-callout-info">
                    <i class="bx bx-info-circle"></i>
                    <div>@lang('Impact: this page is read-only (just for viewing). It only fills up if the "Allow Visitor Record" switch is turned ON in Settings → General. It also respects the "Visitor Throttle" limits set there, and never records IPs/ISPs you have blocked in the Blocklist pages.')</div>
                </div>
            </div>

            {{-- ================= 4.2 VISITOR STATISTICS ================= --}}
            <div class="docs-section" id="visitor-statistics">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('Visitors') <i class="bx bx-chevron-right"></i> <strong>@lang('Statistics')</strong></div>
                <h2><i class="bx bx-bar-chart-alt-2"></i> @lang('Statistics')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; @lang('Visitors') &rarr; <strong>@lang('Statistics')</strong></p>

                <p>@lang('The same visitor data shown as charts: top 5 countries, top 5 browsers, and a visits trend chart. Pick a Year to see monthly totals for that year, or additionally pick a Month to zoom into daily totals for that month.')</p>
                <div class="docs-callout docs-callout-info">
                    <i class="bx bx-info-circle"></i>
                    <div>@lang('Impact: read-only, purely for insight. Nothing you do on this page changes your website.')</div>
                </div>
            </div>

            {{-- ================= 5.1 GENERAL ================= --}}
            <div class="docs-section" id="general-setting">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('System Setting') <i class="bx bx-chevron-right"></i> <strong>@lang('General')</strong></div>
                <h2><i class="bx bx-slider"></i> @lang('General')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; @lang('System Setting') &rarr; <strong>@lang('General')</strong></p>

                <p>@lang('The most important settings screen in the whole panel. It holds two separate forms, each with its own Submit button — saving one does not save the other.')</p>

                <h3>@lang('A) "General Setting" form — field by field')</h3>
                <div class="table-responsive mb-3">
                    <table class="table table-bordered table-sm align-middle docs-table">
                        <thead>
                            <tr>
                                <th style="width:18%">@lang('Field')</th>
                                <th style="width:42%">@lang('What it is')</th>
                                <th>@lang('What happens when you change it')</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>@lang('Site Title')</td>
                                <td>@lang('The name of your website/business.')</td>
                                <td>@lang('Updates the browser tab title and every place the site name is printed (emails, notifications) immediately.')</td>
                            </tr>
                            <tr>
                                <td>@lang('Currency + Currency Symbol')</td>
                                <td>@lang('The word (e.g. "USD") and symbol (e.g. "$") used for money anywhere on the site.')</td>
                                <td>@lang('Every price shown from that moment on uses the new text/symbol. Past records are not recalculated — this only changes how numbers are displayed, not their value.')</td>
                            </tr>
                            <tr>
                                <td>@lang('Timezone')</td>
                                <td>@lang('Which real-world timezone the system\'s clock is set to.')</td>
                                <td>@lang('Every date and time shown anywhere — admin tables, notification timestamps, "time ago" labels — shifts immediately to match. Pick this once, early, and avoid changing it later since it can make old timestamps confusing to compare.')</td>
                            </tr>
                            <tr>
                                <td>@lang('Record to Display Per Page')</td>
                                <td>@lang('How many rows show on one page in admin tables (Visitors, Notification History, Pages, etc.) — 20, 50, or 100.')</td>
                                <td>@lang('Applies the next time any list page loads. A higher number shows more data at once but makes each page load slightly slower.')</td>
                            </tr>
                            <tr>
                                <td>@lang('Currency Showing Format')</td>
                                <td>@lang('Whether prices display as "Text + Symbol", "Text only", or "Symbol only".')</td>
                                <td>@lang('Purely cosmetic — changes how existing prices are written, not their value.')</td>
                            </tr>
                            <tr>
                                <td>@lang('Site Base Color / Secondary Color')</td>
                                <td>@lang('The two brand colors used for buttons, links, and highlights.')</td>
                                <td>@lang('Re-colors the public website theme immediately for every visitor.')</td>
                            </tr>
                            <tr>
                                <td>@lang('Visitor Throttle — Requests per IP')</td>
                                <td>@lang('How many page requests a single visitor (by IP) is allowed to make.')</td>
                                <td>@lang('Works together with the next two fields as one rule (see below). A very low number can accidentally block real, fast-clicking visitors as if they were bots.')</td>
                            </tr>
                            <tr>
                                <td>@lang('Visitor Throttle — Per Time Set (Minutes)')</td>
                                <td>@lang('The time window the request count is measured over.')</td>
                                <td>@lang('Example: "60 requests" + "1 minute" means a visitor is blocked only after 60 requests inside any single minute; the counter then resets.')</td>
                            </tr>
                            <tr>
                                <td>@lang('Visitor Throttle — Lockout Time (Minutes)')</td>
                                <td>@lang('How long a visitor stays blocked once they cross the limit above.')</td>
                                <td>@lang('While locked out, that visitor cannot load pages until the lockout time passes — this is what actually protects the site described under Visitors.')</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="docs-callout docs-callout-warning">
                    <i class="bx bx-error-circle"></i>
                    <div>@lang('Impact of "General Setting": everything in this form saves and applies the instant you click Submit, sitewide, for every visitor and every admin. There is no preview and no undo — if a color or timezone looks wrong, you simply change it back and save again.')</div>
                </div>

                <h3>@lang('B) "Configuration" form — each switch explained')</h3>
                <div class="table-responsive mb-3">
                    <table class="table table-bordered table-sm align-middle docs-table">
                        <thead>
                            <tr>
                                <th style="width:20%">@lang('Switch')</th>
                                <th>@lang('When turned ON')</th>
                                <th>@lang('When turned OFF')</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>@lang('User Registration')</td>
                                <td>@lang('New visitors can create an account on your site.')</td>
                                <td>@lang('The sign-up option is hidden/blocked — only existing users can log in.')</td>
                            </tr>
                            <tr>
                                <td>@lang('Force SSL')</td>
                                <td>@lang('Every page is required to load over secure HTTPS.')</td>
                                <td>@lang('The site may be reachable over plain, unencrypted HTTP as well. Only turn this ON once you have a valid SSL certificate installed, or visitors may see errors.')</td>
                            </tr>
                            <tr>
                                <td>@lang('Agree Policy')</td>
                                <td>@lang('Users must tick "I agree to the Terms/Policy" before their registration is accepted.')</td>
                                <td>@lang('Users can register without confirming they read any policy.')</td>
                            </tr>
                            <tr>
                                <td>@lang('Force Secure Password')</td>
                                <td>@lang('New passwords must mix uppercase, lowercase, numbers, and symbols.')</td>
                                <td>@lang('Users may set simple, weak passwords.')</td>
                            </tr>
                            <tr>
                                <td>@lang('Email Verification')</td>
                                <td>@lang('New users must click a confirmation link in their email before they can use their dashboard.')</td>
                                <td>@lang('Users get full access right after registering, with an unverified email.')</td>
                            </tr>
                            <tr>
                                <td>@lang('Email Notification')</td>
                                <td>@lang('The system is allowed to send emails at all (verification, alerts, manual notifications).')</td>
                                <td>@lang('No email is sent by the system for any reason, even if a specific template in Notifications is enabled — this master switch overrides it.')</td>
                            </tr>
                            <tr>
                                <td>@lang('Mobile Verification')</td>
                                <td>@lang('New users must confirm an SMS code before they can use their dashboard.')</td>
                                <td>@lang('Users get full access without confirming a mobile number.')</td>
                            </tr>
                            <tr>
                                <td>@lang('SMS Notification')</td>
                                <td>@lang('The system is allowed to send SMS messages at all.')</td>
                                <td>@lang('No SMS is ever sent, even if the SMS gateway is configured and a template is enabled.')</td>
                            </tr>
                            <tr>
                                <td>@lang('Push Notification')</td>
                                <td>@lang('The system is allowed to send push notifications at all.')</td>
                                <td>@lang('No push notification is ever sent, even if Firebase is configured and a template is enabled.')</td>
                            </tr>
                            <tr>
                                <td>@lang('Allow Visitor Record')</td>
                                <td>@lang('Every site visit is logged (IP, country, city, ISP, browser) — this is what feeds the Visitors pages.')</td>
                                <td>@lang('No new visits are recorded; the Visitors and Statistics pages stop receiving new data from that moment.')</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="docs-callout docs-callout-warning">
                    <i class="bx bx-error-circle"></i>
                    <div>@lang('Impact of "Configuration": each switch here is a master switch. A more specific setting elsewhere (e.g. a single Notification Template, or the SMS gateway credentials) only works if its matching master switch here is also ON — think of these as the main circuit breakers, and the settings in other topics as the individual light switches they feed.')</div>
                </div>
            </div>

            {{-- ================= 5.2 LOGO & FAVICON ================= --}}
            <div class="docs-section" id="logo-favicon">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('System Setting') <i class="bx bx-chevron-right"></i> <strong>@lang('Logo & Favicon')</strong></div>
                <h2><i class="bx bx-image"></i> @lang('Logo & Favicon')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; @lang('System Setting') &rarr; <strong>@lang('Logo & Favicon')</strong></p>

                <p>@lang('Upload your site Logo (jpg/jpeg/png) and Favicon (png, the small icon in the browser tab).')</p>
                <div class="docs-callout docs-callout-warning">
                    <i class="bx bx-error-circle"></i>
                    <div>@lang('Impact of changes: the new file overwrites the old one immediately, everywhere your logo/favicon is shown (admin panel and public site). There is no history — if you want the old logo back, you must re-upload it yourself.')</div>
                </div>
            </div>

            {{-- ================= 5.3 IP BLOCKLIST ================= --}}
            <div class="docs-section" id="ip-blocklist">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('System Setting') <i class="bx bx-chevron-right"></i> <strong>@lang('IP Blocklist')</strong></div>
                <h2><i class="bx bx-block"></i> @lang('IP Blocklist')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; @lang('System Setting') &rarr; <strong>@lang('IP Blocklist')</strong></p>

                <p>@lang('A list of specific visitor IP addresses you want to completely block from your site. Add an IP address plus an optional Reason, or remove one you no longer want blocked. The page also warns you if your own current IP address is on the list.')</p>
                <div class="docs-callout docs-callout-danger">
                    <i class="bx bx-error"></i>
                    <div>@lang('Impact of changes: blocking is instant. Be careful — if you accidentally block your own IP (or your office/home network\'s IP), you may lock yourself out of the site. If that happens, remove the entry directly from the database, or ask a developer for help.')</div>
                </div>
            </div>

            {{-- ================= 5.4 ISP BLOCKLIST ================= --}}
            <div class="docs-section" id="isp-blocklist">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('System Setting') <i class="bx bx-chevron-right"></i> <strong>@lang('ISP Blocklist')</strong></div>
                <h2><i class="bx bx-shield-quarter"></i> @lang('ISP Blocklist')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; @lang('System Setting') &rarr; <strong>@lang('ISP Blocklist')</strong></p>

                <p>@lang('Same idea as IP Blocklist, but by Internet Service Provider / organization name instead of a single IP — useful for blocking an entire hosting company or bot network in one go, instead of blocking IPs one at a time.')</p>
                <div class="docs-callout docs-callout-warning">
                    <i class="bx bx-error-circle"></i>
                    <div>@lang('Impact of changes: blocks every visitor whose provider name matches, which can be a large number of people at once. Changes may take up to 10 minutes to fully apply everywhere because matching results are temporarily cached for performance.')</div>
                </div>
            </div>

            {{-- ================= 5.5 EXTENSIONS ================= --}}
            <div class="docs-section" id="extensions">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('System Setting') <i class="bx bx-chevron-right"></i> <strong>@lang('Extensions')</strong></div>
                <h2><i class="bx bx-plug"></i> @lang('Extensions')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; @lang('System Setting') &rarr; <strong>@lang('Extensions')</strong></p>

                <p>@lang('Third-party tools you can plug into your site, such as a live chat widget, Google Analytics, reCAPTCHA (spam/bot protection on forms), or a Facebook integration. Each row has a "Configure" button to enter its API key/ID, a "Help" button explaining what it needs, and an Enable/Disable button.')</p>
                <div class="docs-callout docs-callout-info">
                    <i class="bx bx-info-circle"></i>
                    <div>@lang('Impact of changes: enabling/disabling an extension takes effect on the live site immediately. An extension only actually does anything on your site once it is both Configured with valid keys AND switched to Enabled — one without the other has no effect.')</div>
                </div>
            </div>

            {{-- ================= 6.1 SEND NOTIFICATION ================= --}}
            <div class="docs-section" id="send-notification">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('Notifications') <i class="bx bx-chevron-right"></i> <strong>@lang('Send Notification')</strong></div>
                <h2><i class="bx bx-send"></i> @lang('Send Notification')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; @lang('Notifications') &rarr; <strong>@lang('Send Notification')</strong></p>

                <p>@lang('Compose and send a message to one user (from their profile) or broadcast it to every user at once, through Email, SMS, or Push — you choose the channel per message. When sending to everyone, you also set a Batch size and a Cooling time (a short pause between batches), which prevents your email/SMS provider from blocking you for sending too fast.')</p>
                <div class="docs-callout docs-callout-warning">
                    <i class="bx bx-error-circle"></i>
                    <div>@lang('Impact of changes: sending is immediate and cannot be recalled once delivered. This screen is only usable if at least one channel (Email, SMS, or Push) is switched ON in Settings → General → Configuration — otherwise you will be redirected back with a warning.')</div>
                </div>
            </div>

            {{-- ================= 6.2 NOTIFICATION HISTORY ================= --}}
            <div class="docs-section" id="notification-history">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('Notifications') <i class="bx bx-chevron-right"></i> <strong>@lang('Notification History')</strong></div>
                <h2><i class="bx bx-history"></i> @lang('Notification History')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; @lang('Notifications') &rarr; <strong>@lang('Notification History')</strong></p>

                <p>@lang('A log of every notification ever sent to users, searchable by the recipient\'s name and filterable by date. Click into any email entry to see exactly what was sent ("Email Details").')</p>
                <div class="docs-callout docs-callout-info">
                    <i class="bx bx-info-circle"></i>
                    <div>@lang('Impact: read-only — a record-keeping/audit screen. Nothing here can be edited or un-sent.')</div>
                </div>
            </div>

            {{-- ================= 6.3 NOTIFICATION SETTINGS ================= --}}
            <div class="docs-section" id="notification-settings">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('Notifications') <i class="bx bx-chevron-right"></i> <strong>@lang('Settings')</strong></div>
                <h2><i class="bx bx-cog"></i> @lang('Notification Settings')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Sidebar') &rarr; @lang('Notifications') &rarr; <strong>@lang('Settings')</strong></p>

                <p>@lang('This is where the notification system is wired up, in several parts:')</p>
                <ul>
                    <li>@lang('Global Email/SMS/Push Template — the shared design "wrapper" (header, footer, styling) used by every notification sent through that channel.')</li>
                    <li>@lang('Notification Templates — a list of specific messages the system sends automatically for events like account verification or registration. Each template can be edited per channel and switched on/off individually.')</li>
                    <li>@lang('Email Setting — choose how emails are actually delivered: basic PHP mail, SMTP, SendGrid, or Mailjet, and enter that provider\'s credentials. A "Send Test Email" button lets you confirm it works before relying on it.')</li>
                    <li>@lang('SMS Setting — choose your SMS gateway (Twilio, Nexmo, Infobip, and others) and enter its credentials, with its own test-send button.')</li>
                    <li>@lang('Push Setting — enter your Firebase project details (or upload the Firebase config file) so push notifications can be delivered to the mobile/web app.')</li>
                </ul>
                <div class="docs-callout docs-callout-warning">
                    <i class="bx bx-error-circle"></i>
                    <div>@lang('Impact of changes: saving wrong or incomplete credentials here means every notification on that channel will silently fail to deliver until it is fixed — always use the test-send buttons after making a change. A template switched to "Disabled" here will stop sending even if the channel itself is enabled in General Settings.')</div>
                </div>
            </div>

            {{-- ================= 7.1 MY PROFILE ================= --}}
            <div class="docs-section" id="my-profile">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('Your Admin Account') <i class="bx bx-chevron-right"></i> <strong>@lang('My Profile')</strong></div>
                <h2><i class="bx bx-id-card"></i> @lang('My Profile')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Click your avatar picture in the top-right corner of any page') &rarr; <strong>@lang('My Profile')</strong></p>

                <p>@lang('Update your own admin Name, Email, and profile picture.')</p>
                <div class="docs-callout docs-callout-info">
                    <i class="bx bx-info-circle"></i>
                    <div>@lang('Impact: changes only affect your own account and how you appear inside the admin panel — visitors to your website never see this.')</div>
                </div>
            </div>

            {{-- ================= 7.2 CHANGE PASSWORD ================= --}}
            <div class="docs-section" id="change-password">
                <div class="docs-crumb">@lang('Docs') <i class="bx bx-chevron-right"></i> @lang('Your Admin Account') <i class="bx bx-chevron-right"></i> <strong>@lang('Change Password')</strong></div>
                <h2><i class="bx bx-key"></i> @lang('Change Password')</h2>
                <p class="text-muted docs-path"><i class="bx bx-map"></i> @lang('Click your avatar picture in the top-right corner of any page') &rarr; <strong>@lang('Change Password')</strong></p>

                <p>@lang('Change your own login password. You must correctly enter your current (old) password before a new one is accepted.')</p>
                <div class="docs-callout docs-callout-danger">
                    <i class="bx bx-error"></i>
                    <div>@lang('Impact: takes effect immediately — you will need the new password the next time you log in. Choose something you will remember, and keep it private; whoever knows this password has full control over everything described in this manual.')</div>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('style')
    <style>
        .docs-wrap {
            display: flex;
            align-items: flex-start;
            gap: 2rem;
        }

        .docs-nav {
            flex: 0 0 250px;
            max-width: 250px;
            position: sticky;
            top: 1.25rem;
            max-height: calc(100vh - 2.5rem);
            overflow-y: auto;
        }

        .docs-nav-inner {
            background: #fff;
            border: 1px solid #eceef1;
            border-radius: .5rem;
            padding: 1rem .75rem;
        }

        .docs-nav-group {
            margin-bottom: 1.1rem;
        }

        .docs-nav-group:last-child {
            margin-bottom: 0;
        }

        .docs-nav-title {
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #a1acb8;
            margin: 0 0 .4rem .7rem;
        }

        .docs-nav-link {
            display: flex;
            align-items: center;
            gap: .5rem;
            padding: .4rem .7rem;
            border-radius: .4rem;
            color: #566a7f;
            font-size: .85rem;
            text-decoration: none;
            line-height: 1.3;
        }

        .docs-nav-link:hover {
            background: #f5f5f9;
            color: #696cff;
        }

        .docs-nav-link.active {
            background: rgba(105, 108, 255, .1);
            color: #696cff;
            font-weight: 600;
        }

        .docs-content {
            flex: 1;
            min-width: 0;
        }

        .docs-intro {
            background: linear-gradient(135deg, #696cff 0%, #5f61ff 100%);
            color: #fff;
            border-radius: .5rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .docs-intro h4 {
            color: #fff;
            margin-bottom: .5rem;
        }

        .docs-intro p {
            opacity: .85;
        }

        .docs-section {
            padding-bottom: 2rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid #eceef1;
            scroll-margin-top: 1.25rem;
        }

        .docs-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .docs-crumb {
            font-size: .78rem;
            color: #a1acb8;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .25rem;
            margin-bottom: .35rem;
        }

        .docs-crumb strong {
            color: #696cff;
        }

        .docs-section h2 {
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: .5rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .5rem;
        }

        .docs-section h3 {
            font-size: 1.02rem;
            font-weight: 700;
            margin-top: 1.5rem;
            margin-bottom: .75rem;
        }

        .docs-path {
            font-size: .8rem;
            margin-bottom: 1rem;
            overflow-wrap: break-word;
        }

        .docs-section p,
        .docs-section li {
            overflow-wrap: break-word;
        }

        .docs-table th {
            background: #f8f8fa;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .03em;
            color: #8592a3;
        }

        .docs-table td {
            font-size: .875rem;
        }

        .docs-callout {
            display: flex;
            align-items: flex-start;
            gap: .65rem;
            border-radius: .5rem;
            border-left: 4px solid;
            padding: .9rem 1.1rem;
            margin: 1rem 0 0;
            font-size: .875rem;
        }

        .docs-callout i {
            font-size: 1.1rem;
            margin-top: .1rem;
            flex-shrink: 0;
        }

        .docs-callout > div {
            min-width: 0;
        }

        .docs-callout-info {
            background: rgba(3, 166, 235, .08);
            border-color: #03a6eb;
            color: #036694;
        }

        .docs-callout-tip {
            background: rgba(40, 199, 111, .08);
            border-color: #28c76f;
            color: #1a7a45;
        }

        .docs-callout-warning {
            background: rgba(255, 159, 67, .12);
            border-color: #ff9f43;
            color: #8a5416;
        }

        .docs-callout-danger {
            background: rgba(234, 84, 85, .1);
            border-color: #ea5455;
            color: #9c2b2c;
        }

        @media (max-width: 991px) {
            .docs-wrap {
                /* Plain block stacking instead of a flex column: the nav's desktop
                   "flex: 0 0 250px" sets a main-axis size, and in a column flex
                   container the main axis is height — that was forcing the nav
                   box to a fixed 250px tall regardless of its real (one-row)
                   content, leaving a large empty gap above the content below it. */
                display: block;
                max-width: 100%;
                overflow-x: hidden;
            }

            .docs-nav {
                position: static;
                max-width: 100%;
                width: 100%;
                max-height: none;
                margin-bottom: 1.5rem;
                flex: none;
            }

            .docs-content {
                width: 100%;
                max-width: 100%;
            }

            .docs-nav-inner {
                display: flex;
                flex-wrap: nowrap;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                gap: 1.25rem;
                padding-bottom: .35rem;
            }

            .docs-nav-group {
                flex: 0 0 auto;
                margin-bottom: 0;
                white-space: nowrap;
            }

            .docs-nav-title,
            .docs-nav-link {
                white-space: nowrap;
            }
        }

        @media (max-width: 575px) {
            .docs-intro {
                padding: 1.15rem;
            }

            .docs-section h2 {
                font-size: 1.15rem;
            }
        }
    </style>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";

            var $navLinks = $('.docs-nav-link');
            var $sections = $('.docs-section');

            function setActive(id) {
                $navLinks.removeClass('active');
                $navLinks.filter('[href="#' + id + '"]').addClass('active');
            }

            function scrollToSection($target, animate) {
                var top = $target.offset().top - 20;
                if (animate) {
                    $('html, body').stop().animate({ scrollTop: top }, 300);
                } else {
                    window.scrollTo(0, top);
                }
            }

            $navLinks.on('click', function(e) {
                e.preventDefault();
                var id = $(this).attr('href');
                var $target = $(id);
                if (!$target.length) {
                    return;
                }
                setActive(id.substring(1));
                scrollToSection($target, true);
            });

            function onScroll() {
                var scrollPos = $(window).scrollTop() + 90;
                var currentId = null;

                $sections.each(function() {
                    if ($(this).offset().top <= scrollPos) {
                        currentId = $(this).attr('id');
                    }
                });

                if (currentId) {
                    setActive(currentId);
                }
            }

            $(window).on('scroll', onScroll);

            if (window.location.hash) {
                var $initial = $(window.location.hash);
                if ($initial.length) {
                    setTimeout(function() {
                        scrollToSection($initial, false);
                        setActive(window.location.hash.substring(1));
                    }, 60);
                }
            } else {
                onScroll();
            }
        })(jQuery);
    </script>
@endpush
