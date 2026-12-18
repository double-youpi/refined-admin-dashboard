=== Double Youpï Refined Admin Dashboard - Admin Theme with Dark Mode & Media Folders ===
Contributors: doubleyoupi
Tags: admin theme, dark mode, admin menu editor, dashboard, admin menu
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.3.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A free admin theme for WordPress: every screen redrawn in dark or light, an admin menu editor, notices in one place, a dashboard per role.

== Description ==

Double Youpï Refined Admin Dashboard (RAD) is a free WordPress plugin, with no Pro version, that redraws the whole admin in dark or light using WordPress's own components, so your other plugins keep working. It includes Refined Media Library (RML), which adds folders and collections to the media library.

You get a menu you can reorder, every notice in one place, a dashboard per role and a media library with folders. Deactivating it brings the admin back as it was.

The admin is where you spend your days: a sidebar that every plugin adds a line to, a dashboard full of widgets nobody reads. It might as well be pleasant.

The 4-minute film, shot on the real interface:

https://www.youtube.com/watch?v=untjaB9-KSs

Raphaël talks about why he made it on WP Builds, episode 494: https://wpbuilds.com/2026/12/17/494-raphael-benitezs-vision-for-a-more-modern-wordpress-admin-experience/

**Dark or light, without the flash**

* Dark or light, like your computer, until you pick one from the admin bar. Your choice is remembered and applied before the first paint, so you never see the old interface flash past.
* One design system across every screen. Tables, forms, metaboxes, notices, tabs, buttons and fields all speak the same language.
* Your accent colour, picked once. Text contrast against it is computed for you, so it stays readable whatever you choose.
* Your logo, in the admin and on the login screen.
* Contrast meets WCAG AA in both themes, every control has a name for screen readers, and no text is smaller than 11px.

**A sidebar you can finally organise**

* Menu entries are grouped into themed lines rather than piled up in one long list.
* The rail is resizable and collapsible, and remembers how you left it.
* A second bar shows the sub-pages and the useful tabs of the current screen, so you stop going back and forth.
* An editor lets you reorder, move, hide, promote or demote any entry, without touching code. Menu entries from newly installed plugins go to the section that fits them best, and are listed in the Developer tab so you can move them.

**A dashboard you compose**

* Arrange widgets by dragging them, add headings and text, save the layout under a name.
* Assign a default layout per role, and let each person adjust their own.
* Ready-made presets if you would rather not start from a blank page.

Configurations by role: give editors, shop managers or clients their own menu, screens and dashboard, and see the admin as they see it with "View as…". Export the whole setup and lay it on your next site.

**Every notice in one place**

Plugins compete for the top of your screen. All those notices are collected into a single counter, opened when you want them. Action feedback still appears immediately, as a brief toast, because that one you asked for.

**Reimagined lists and editor**

* List tables keep every native action and every action your plugins add, deduplicated and shown on hover instead of stacked under each row.
* The classic post editor gets the same care, canvas included.

**A media library with folders**

Redrawing the admin and leaving the Media screen alone would have been a strange promise, so it is not the one made here.

* Folders and collections, by drag and drop. A file can sit in one folder and in as many collections as you like.
* A detail panel that opens beside the grid rather than over it, with the fields you actually edit.
* Where a file is used, before you delete it.
* WebP and AVIF generated on upload, and alt text filled from the filename when it is missing.
* Coming from FileBird, Real Media Library, HappyFiles or another folder plugin? Your folders are imported in one click, and nothing is deleted.
* Folders, collections and WebP/AVIF copies are available to headless fronts through WPGraphQL and the REST API.

This is the whole of [Double Youpï Refined Media Library](https://wordpress.org/plugins/doubleyoupi-refined-media-library/), a free plugin of ours that is also published on its own. Same folders, same collections, same settings: if you already run it, activate this one and everything is where you left it. If you only ever wanted the media library, that plugin on its own is the right choice.

**Made for sites you hand over**

* Keep Double Youpï settings to yourself: other administrators keep the redesigned admin, without its settings.
* Hide the Feedback button and review requests in one click.
* The rail only shows each account the pages it can open.

**It steps aside when it should**

Some plugins manage their own interface. When one of them owns the screen, this plugin stops theming it rather than fighting for control. Page builders, and anything that ships a full admin of its own, are left alone.

**Learn more**

Documentation and news: [doubleyoupi.com/plugins/refined-admin-dashboard](https://doubleyoupi.com/plugins/refined-admin-dashboard).

**Contributing**

The code of every release is on GitHub: [github.com/double-youpi/refined-admin-dashboard](https://github.com/double-youpi/refined-admin-dashboard). Found a bug? Open an issue there. Questions and help requests stay on the support forum here.

== Installation ==

1. Install it from the Plugins screen, or upload it to `/wp-content/plugins/doubleyoupi-refined-admin-dashboard` by hand if that's your thing.
2. Activate it.
3. Open Double Youpï Refined Admin Dashboard > Settings. Pick your accent colour and your logo if you want them. The rest already works.

== Frequently Asked Questions ==

= I build sites for clients. Can I keep the settings to myself? =

Yes. In Settings, Team, turn on "Keep Double Youpï settings to myself". Other administrators keep the redesigned admin, but not its settings, the Feedback button or review requests. The plugin stays listed in Plugins, like any other. To hide only the Feedback button and review requests, use the switch just above it.

= Do I also need Double Youpï Refined Media Library? =

No. This plugin includes the whole media library: folders, collections, the detail panel, unused media, WebP and AVIF on upload. If both are installed, Refined Media Library steps aside on its own and your folders stay as they are; you can deactivate it.

= I don't like the WordPress 7 admin. Does this change it? =

Yes. It redraws every admin screen, in dark or light, and it is tested up to WordPress 7.2. Deactivate it and the admin is back as it was before.

= Does it have a dark mode for the whole admin? =

Yes. By default the admin follows your computer's light or dark setting, and anyone can pick dark or light from the admin bar. An administrator can also set the default to dark or light for everyone who has not chosen. The choice is applied before the page is drawn, so the old interface never flashes past.

= Can I get rid of admin notices and plugin banners? =

They are collected rather than deleted. Every notice from WordPress and your plugins goes into a single counter at the top of the screen, opened when you want it. Feedback on something you just did still shows as a brief toast.

= Can I reorder or hide admin menu items without code? =

That is one of the main points. An editor lets you reorder entries, move them between themed lines, hide what you never use, and reset everything in one click if you change your mind. Menu entries from newly installed plugins go to the section that fits them best, and are listed in the Developer tab so you can move them.

= What is the difference with other admin themes? =

It restyles WordPress's own screens and components instead of drawing a new interface on top of them, so your plugins keep their pages, and deactivating it brings the admin back as it was. It is not a white-label tool: it stays listed in Plugins, where it can be deactivated like any other. It is also young: version 1.0 came out on October 14, 2026.

= I already use an admin theme or a menu editor plugin. Should I switch? =

It covers some of the same ground: a menu editor, a dark mode, your logo and colour, a dashboard per role. Its approach is to restyle WordPress's own components rather than draw a new interface, so your plugins keep their screens. It is free, with no Pro version. Try it on its own, with the other plugin deactivated; if it is not for you, deactivating it brings the admin back as it was.

= Is it really free? Will there be a Pro version? =

It is free and it will stay free. There is no Pro version, nothing held back, no banner asking you to upgrade.

= Does it work with my page builder and with WooCommerce? =

It was built and run on real sites, mostly with Bricks, and works with Bricks, Elementor, the block editor, WooCommerce, Yoast SEO, Rank Math, ACF and WPForms. Page builders keep their own interface: they are detected and left alone. With WooCommerce active, the dashboard offers widgets for this month's revenue, orders to process, low stock, best sellers and the last 7 days of sales.

= Can I lay out my ACF fields? =

Two classes do it, typed in the "Wrapper attributes > Class" setting of a field. `dy-half` keeps the field on its own row but limits its input to half the width. `dy-choice` goes on a choice (radio buttons, a true/false) followed by the fields it shows or hides: no rule between them, so they read as one question. Fields with a width set side by side get their help text under the input, so inputs on one row stay aligned.

= Is the interface translated? =

Yes. It ships in English, French, Spanish, German, Italian, Brazilian Portuguese, Hindi and Russian, plus British English.

= Does it break my other plugins? =

It shouldn't. The redesign styles WordPress's native components rather than replacing them, so a plugin that uses standard markup is styled along with everything else. A plugin that ships its own full interface is detected and left alone.

= Can I give each role its own menu and dashboard? =

Yes. Make a configuration per role (editors, shop managers, clients): its menu, its screens and its dashboard, and check the result with "View as…". Hiding a menu entry is not a permission, though: what a role can open is still decided by WordPress's roles and capabilities, and a hidden page stays reachable by its address for anyone allowed to see it.

= Can I turn it off for some users? =

Yes. By default it applies to everyone. You can switch on a mode where each account decides for itself, so one person can go back to the stock admin without affecting anyone else.

= Does it slow the admin down? =

No. The theme is CSS on native markup, the brand font is self-hosted, and the body text uses the fonts already on your machine. Nothing is fetched from a third party.

= Is the code open source? =

Yes. It is released under the GPL (version 2 or later), and the code of every release is published on GitHub: [github.com/double-youpi/refined-admin-dashboard](https://github.com/double-youpi/refined-admin-dashboard). Bug reports are welcome there as issues; for help, use the support forum here.

== External services ==

This plugin sends a report to doubleyoupi.com when you use the "Send feedback" tab, and only then. Nothing is sent while you use the admin, and nothing is sent in the background.

**When it happens.** Only when you open the feedback tab, write a message and tick the consent box. The dialog shows you the exact report before it leaves.

**What is sent.** Your message and, if you attached one, your screenshot. The title and address of the admin screen you were on, with any token removed. The plugin or theme that screen belongs to. Version numbers for WordPress, PHP, your theme and this plugin. Your browser's user agent string and window size. A site identifier that is a truncated one-way hash of your site address, so reports from one install can be grouped without knowing which site it is. If, and only if, you ask for a reply, your email address and your site address.

**What is never sent.** No posts, pages, media files, users, passwords or database content.

Reports are kept for 24 months, then deleted, screenshot included. You can ask for access, correction or deletion at any time.

Service provider: Double Youpï, https://doubleyoupi.com
Terms of use: https://doubleyoupi.com/terms
Privacy policy: https://doubleyoupi.com/privacy

== Screenshots ==

1. The post list, redrawn. The menu became a rail of seven sections, with a second bar for the sub-pages of the screen you are on.
2. The same screen in light. Your choice is remembered and applied before the first paint, so the old interface never flashes past.
3. Hover a row and its actions line up beside the title: the native ones and those your plugins add, each shown once.
4. Reorganise the navigation by dragging: move entries between sections, hide them, promote a sub-page to the top level.
5. Hovering a section of the rail shows its pages, so any screen is one click away.
6. Compose the dashboard: drag the widgets, name the layout, assign one per role.
7. Every notice from WordPress and your plugins, collected in one place instead of stacking above the page.
8. The editor follows suit, custom fields included: your accent, your contrast, native components only.
9. Your plugins get the same treatment. WooCommerce here, with every native and third-party row action kept.
10. One accent colour and your logo. The text contrast against your colour is computed for you, so it stays readable.
11. Your logo and name on the login screen, in the same design as the admin.
12. The media library comes included: folders and collections on the left, a filter by file type, the redrawn grid on the right.
13. Click a file and its panel opens beside the grid, with the preview, the folder, the collections and the fields you edit.
14. Find the files nothing uses. Posts, pages, featured images and custom fields are checked first, and deleting sends files to the trash.
15. Coming from FileBird or another folder plugin? Preview its folders, then import them in one click. The source plugin is never modified.

== Changelog ==

= 1.3.4 =
* New: with a wide logo of your own, the collapsed menu shows your site icon instead (Settings > General > Site Icon), or your site's initial if there is none. The two cross-fade as the menu opens or closes. A squarer logo shows in both.
* Fix: while you drag the menu's edge, or while it opens or closes, labels keep their lines and fade out at the edge, instead of breaking onto two or three lines at every step.
* Fix: in the command palette (Ctrl/Cmd + K), the category of the chosen row ("View", "Edit"...) is readable on the accent colour.

= 1.3.3 =
* Fix: on ACF's screens (field groups, post types, options pages...), the entries of the menu's hover card no longer turn blue.
* Fix: ACF forms show which tab is open again: the active tab is underlined in the accent colour, on a tab bar that sits on a band. Many tabs wrap whole.
* Fix: ACF choices laid side by side (radio buttons, checkboxes) no longer touch each other in the redesigned editor.
* Fix: ACF tabs placed on the left are readable in the dark theme: their column no longer stays light grey, and the open tab gets an accent bar.
* Change: ACF fields set side by side show their help text under the input, so inputs on one row stay aligned. An empty repeater shows only its add button, an empty gallery takes 120px instead of 400px, and block repeaters get a clear line between rows.
* New: with Bricks, rich text fields (ACF WYSIWYG, the classic editor) write in the site's text font, detected from the Bricks theme style.
* New: two classes to lay out ACF fields, dy-half and dy-choice (see the FAQ).

= 1.3.2 =
* New: in the media library, a folder you move is shown where it landed (its parent opens, it lights up), with a message and an Undo button; a folder that holds subfolders lists them above the grid.
* Fix: in the media library, dropping a folder on "Show all media" no longer leaves the "Drop files to upload" window over the whole screen.
* Fix: in the media library, a move or a rename can no longer put two folders of the same name side by side; "Move to..." indents subfolders; deleting a folder keeps its subfolders in its place.
* Fix: in the dark theme, the mouse pointer over a text field is light, so it no longer vanishes on dark fields.
* Fix: on the dashboard, a screen with its own background or accent colour shows it from the first frame, instead of the general accent for a second.
* Change: sub-pages in the bar under the top bar and in the menu's hover card all carry the section dot. Plugin icons (white, grey or missing next to WordPress's own pages) are gone; icons stay on the menu's top level.

= 1.3.1 =
* Change: a more compact left menu on wide screens: lower rows, the icon closer to its label, slimmer side margins.
* Change: a wide logo of your own (twice as wide as tall or more) is centred in the open menu; a squarer one stays aligned with the icons.
* Fix: the left menu no longer scrolls sideways.
* Change: the login page is lighter. The small site label at the top left is gone, and with a logo of your own, the logo alone names the site (no site name under it).

= 1.3.0 =
* New: ready for WordPress 7.3. Its list tables scroll sideways inside their own frame: the redesigned lists stay outside it, and in the native view the header no longer covers the first row, the frame has no extra border and its edge fades follow the theme (no white bars in the dark theme).
* New: in the native menu tree, WordPress's new SVG icons (WordPress 7.2+) replace the old Dashicons where WordPress has one.
* Fix: elements WordPress hides stay hidden even when its stylesheets are moved into CSS layers, as the Gutenberg plugin is testing (a "Remove Site Icon" button showed with no icon).
* Fix: dialogs no longer get a focus ring around the whole frame when they open.
* Fix: a dark banner (Gutenberg's new dashboard) is no longer mistaken for a light block in the dark theme.
* Fix: on small screens with WordPress 7.2, the site and search icons of the top bar are no longer cut.

= 1.2.9 =
* Fix: in the light theme, the left menu icons showed almost white and items of the top bar got a dark block on hover, with WordPress's default colour scheme ("Default", the scheme of new accounts since WordPress 7). The colour scheme no longer affects the redesigned admin.
* Change: in the left menu, the label sits closer to its icon, and a label too long for one line wraps onto a second line instead of running under the section dot.
* Fix: with WordPress 7.2, the top bar icons no longer get extra space before their label.
* Fix: the sub-menu bar no longer disappears on plugin pages that link to their own sections from the content (the SEOPress dashboard and its "Settings" links on each card). It still steps aside when a plugin shows its own tabs.

The complete history is in changelog.txt, in the plugin folder, and on GitHub: https://github.com/double-youpi/refined-admin-dashboard

== Upgrade Notice ==

= 1.3.4 =
Your site icon in the collapsed menu when your logo is wide; smoother menu resizing.

= 1.3.3 =
Cleaner ACF forms: visible active tab, aligned fields, the site's font in rich text fields.

= 1.3.2 =
Media library folders are easier to find again after a move, with Undo.

= 1.3.1 =
A more compact left menu, a centred wide logo, and a lighter login page.

= 1.3.0 =
Ready for WordPress 7.3's scrolling list tables; WordPress's new menu icons in the native menu tree.

= 1.2.9 =
Light theme: readable menu icons and a clean top bar hover with WordPress's default colour scheme. The sub-menu bar stays on the SEOPress dashboard.
