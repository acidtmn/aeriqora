=== Aeriqora ===
Theme URI: https://kodalexandrova.ru/products/aeriqora
Contributors: acidtmn
Author: Kirill Aleksandrov
Author URI: https://kodalexandrova.ru/
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.5.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A free WordPress block theme for creative studios, portfolios and journals, with editorial layouts, local fonts and flexible style presets.

== Description ==

Aeriqora gives a small studio, independent business or editorial team room to
show its work and publish its ideas. Start with a studio homepage, a portfolio
grid or a journal, then shape the layout in the WordPress Site Editor using
standard blocks and reusable patterns.

Choose from four colour palettes and four typography schemes. Manrope and Prata
are bundled and served from your own site. The entire theme is free under the
GPLv2 or later and works with WordPress's built-in editor.

Native article styling covers lists, quotations and captions, galleries, media
and text, tables, code, details and accordions, embeds, files and footnotes.
Threaded comments, replies, pagination and the comment form use the same
spacing and colours as the article, including with the Night Air palette.

Articles can also show an estimated reading time, a thin reading-progress line,
previous/next navigation cards, related articles and an author card. Each
element is an ordinary editable block or a theme setting, and every one can be
turned off. Archive pages offer arrow or numbered pagination, and printing an
article leaves just the article itself.

Categories and tags use the accent colour on archive cards and article pages.
The header search icon opens a compact search field. Search results and the
404 page also include editable Search blocks.

= Style presets =

Open Appearance → Editor → Styles to try Night Air, Sage, Porcelain and Clay
or the serif variation. The default Air palette pairs a warm paper background
with cobalt accents. Customisations made in the editor survive theme updates.

The Customizer also lets you pair any of four palettes with Manrope, Prata
headings, system sans or system serif. Leave a setting on Default to use your
Global Styles. An explicit choice takes priority for that setting.

= Section controls =

Every page section is built from ordinary Group, Columns and grid-layout Group
blocks. Select it on the canvas or in List View to rename, rearrange, duplicate
or remove it. The block's Styles tab offers Airy section, Compact section,
Surface card and Contrast section variations.

You can independently change a section's background, text and link colours,
padding, margins, content width, typography, borders, radius and shadow. Use the
full page patterns as a starting point, then make each section your own; there
is no lock-in to the demo layout or content.

= Theme settings =

Appearance → Customize → Aeriqora opens the native Customizer. The panel
covers:

* Header: sticky behaviour, compact height, bottom border, the optional search
  icon and the optional call-to-action button; edit the button text and link in
  the header part.
* Homepage sections: independently show or hide the hero, services, projects,
  process, testimonial, latest journal entries and call to action; display three
  or six latest posts.
* Single posts: featured image, categories, author, publication date, tags,
  previous/next navigation, comments and the comment form.
* Reading and discovery: navigation cards or minimal text links, related
  articles with three or six cards and an optional heading, the author card and
  its biography, estimated reading time and the reading-progress line.
* Blog, archives and search: a cards grid or editorial list, one to three grid
  columns, 3, 6, 9 or 12 posts per page, arrow or numbered pagination, and
  optional category labels, featured images, dates and excerpts.
* Footer: site branding, navigation, contact column, copyright and privacy bar,
  and compact spacing.
* Comments: card or minimal presentation, optional avatars and dates.
* Back to top: enable, button style, shape, size, screen position, scroll
  threshold and an accessible label.

The homepage visibility controls target the supplied Studio composition. Other
page content remains ordinary editable WordPress blocks. Layout choices use the
native theme.json and Query Loop pipelines; no separate layout engine is
installed.

Every panel label, description and choice is translation-ready. The included
Russian translation is selected automatically when WordPress uses Russian; there
is no separate language switch in the theme.

= Back to top =

Appearance → Customize → Aeriqora: Back to top. It is enabled by default and appears after
600 pixels of scrolling.

You can disable the button, choose filled, outline or minimal styling, select a
circle or rounded-square shape, use a 44, 52 or 60 pixel size, place it at the
bottom left or right, set the appearance threshold and edit its accessible
label. The circular indicator fills from 0 to 100% as the visitor scrolls.

Button colours follow Global Styles. The control supports keyboards and screen
readers, respects reduced-motion preferences, uses local JavaScript without
dependencies and is omitted from printed pages.

= Patterns =

Open the block inserter → Patterns → Aeriqora. Full pages are starting points:
replace the text, images and links with your own content. Aeriqora does not
import demo content or create pages on activation.

"Selected projects" adds a section heading, the "View all projects" link and
three cards. "Project cards" is the same grid without the heading, ready for a
portfolio or services page. Each card is an article with one heading link; CSS
stretches that link over the artwork, so the whole card is clickable while
keyboard and screen reader users meet a single destination. The arrow beside
the title is decorative and hidden from assistive technology. The homepage band
behind the cards extends past the text column, so the background never touches
the cards.

The article patterns "Related posts" and "Author card" are used by the single
post template and are hidden from the inserter. They are ordinary blocks, so you
can reuse or adjust them in any template.

The "Page introduction" pattern opens with the page's level-one heading. Assign
the "Page with introduction" page template to pages that start with it: that
template prints no separate page title, so the introduction remains the only
h1. The default page template keeps showing the title above the content.
Pattern links use the published pages available when you insert the pattern.
Create About, Projects and Contact pages first if you want matching buttons.
Without a destination, the project title remains plain text and its arrow
stays hidden. Add or change links directly in the editor.

= Fonts and languages =

Manrope and Prata are served locally in WOFF2 format; no font requests leave
your website. Aeriqora uses the aeriqora text domain, includes a translation
template and Russian translations, and uses logical CSS properties suitable
for RTL languages. WordPress translation tools and multilingual content plugins
can be used independently of the theme.

= Images =

Studio home, Studio about and the project cards use local WebP artwork.
Select an Image block and choose Replace to use your own work. Pages created
with older versions keep their original illustrations.

Journal cards with no featured image display a decorative illustration.
Set a featured image on the post to replace it, or turn off featured images
in the archive settings to hide both. The illustrations do not change your
posts, media library, feeds or social sharing images.

= Privacy =

Aeriqora does not collect data, set cookies, include analytics or contact
external services. The bundled fonts are served from your own domain, and no
third-party script or stylesheet is loaded.

WordPress shows comment avatars from Gravatar by default, so avatar requests
reach gravatar.com unless you turn them off. The theme does not add, change or
proxy those requests. To stop them, clear "Show Avatars" in Settings →
Discussion.

== Installation ==

1. From the WordPress admin area, go to Appearance → Themes and choose Add New.
2. Click Upload Theme and select the aeriqora.zip archive.
3. Click Activate. The bundled templates and patterns become available in the
   Site Editor and the block inserter.
4. Open Appearance → Customize → Aeriqora to adjust the header, sections,
   archives and comments, or Appearance → Editor → Styles to pick a colour and
   typography preset.

The theme creates no pages, posts, menus or settings on activation.

To reproduce the studio layout shown in the screenshot, create a page and
insert the Studio home pattern from the Aeriqora full-page patterns. Publish
it and choose it as your static homepage under Settings → Reading. Select a
separate empty page for posts if you want a journal. The default latest-posts
homepage shows your posts as soon as you activate the theme.

For the links in the screenshot, publish About, Projects and Contact pages
with the slugs about, projects and contact before inserting Studio home.
Add the pages to your navigation and enable the header action in the
Customizer. Without those pages, optional links are omitted. You can edit
the buttons and their destinations in the block editor.

== Frequently Asked Questions ==

= Does Aeriqora require a page builder? =

No. It is designed for the WordPress block editor and Site Editor.

= How do I change colors or fonts? =

Open Appearance → Editor → Styles, choose one of the bundled presets and then
adjust individual colors, font sizes and spacing in the same panel.

= Does it include a language or dark-mode switcher? =

No. The theme is translation-ready and compatible with multilingual plugins. The
Night Air preset is selected by the site administrator.

= Does the theme create demo pages? =

No. Insert a bundled page pattern instead. Demo import is not theme functionality.

= Can I use the theme on a client site? =

Yes. Aeriqora is licensed under the GNU GPL v2 or later, so it can be used on
unlimited sites.

== Changelog ==

= 2.5.1 =
* Corrected the WordPress.org contributor username.
* Improved small headings, table spacing and form controls in classic HTML
  content on narrow screens.

= 2.5.0 =
* Reserve space for the five bundled WebP images to reduce layout shifts.
* Reworked the studio, portfolio, journal, articles and archives with shared
  spacing, typography and colour settings for the editor and front end.
* Improved keyboard focus, small-screen navigation, search, comments and
  layouts for long titles, translated labels and missing content.
* Retained all existing illustration paths, settings and template names.

= 2.4.0 =
* Added a new set of local studio and portfolio images. Existing pages retain
  their original SVG artwork.
* Added six decorative illustrations for cards without featured images and
  a full-width layout for a single journal entry.
* Updated the header search label, small-screen navigation and 404 search form.
  The footer uses the site's own name and tagline.
* Show project arrows only on linked cards. Full-page patterns omit the
  contact section when no contact page is available.
* Separate previous and next arrows from the numbered archive setting.

= 2.3.2 =

* Render the journal template when the front page is set to show latest posts.
* Keep legacy image captions and preformatted text within the reading area.
* Show pattern links when their destination exists and use the configured posts page for the journal.
* Use "Porcelain and Clay" as the style title so its directory preview link opens the correct variation.

= 2.3.1 =
* Declared featured image support explicitly in the theme setup.
* Registered the four section styles through the WordPress block styles API,
  retaining their names, settings and support for existing blocks.

= 2.3.0 =
* Removed the "Aeriqora" page under Appearance; every option is in the Customizer.
* Placeholder links no longer point to "#": until a page exists, buttons lead to
  the home page, project cards show their title without a link and the footer
  contact link is hidden.
* Article cards without a featured image show a branded placeholder tile that
  repeats the studio illustration language instead of an empty frame.
* Keyboard focus rings on cards and post navigation now follow the keyboard
  only; mouse clicks no longer leave an outline behind.
* Mobile menu redesigned as a full-screen editorial overlay: numbered large links, top-right close control, staggered entrance and scroll lock.
* Removed an unused hidden progressbar element from the back-to-top button;
  progress is conveyed by the button's own visible ring.
* Removed the :focus-visible rules from theme.json, which WordPress 6.6 ignores;
  the focus ring is still defined in the theme stylesheet.
* Corrected font attribution and the comment avatar notice in readme.txt.
* Removed the social sharing panel and the local initials avatar renderer from
  the theme so both features stay outside the theme package.
* Switched the bundled Manrope and Prata fonts to WOFF2, reducing their size by
  roughly two thirds.
* Preloading now follows the font that the active typography preset actually
  uses.
* Removed the redundant HTML5 theme support declaration; block themes receive
  it from WordPress core.
* Updated the theme header, tags and readme.txt for the WordPress.org theme
  directory.
* Added FAQ, pricing and team patterns and a wide page template.

= 2.2.0 =
* Added a search icon to the header with a compact panel built from the native
Details and Search blocks; it works without JavaScript, focuses the field on
open and closes on Escape or outside click.
* Added a "Search icon in the header" setting and rebuilt the search results
template with featured images, category labels and the archive grid.
* Categories and tags now share one pill treatment on archive cards, in the
article header and in the tag cloud; a "Category labels on cards" setting
controls the cards.
* The 404 and no-results states keep a single search form and gained a
"Browse the journal" button.
* Category and tag labels got readable Latin slugs in the demo installer.
* The theme now exposes 57 controls.

= 2.1.0 =
* Added an estimated reading time, a reading-progress line, previous/next
navigation cards or minimal links, related articles and an author card to
articles.
* Related articles prefer the current category, then the current tags, then
the latest articles, never repeat the current article, and the whole section
disappears when nothing matches.
* Added numbered archive pagination as an alternative to arrow links.
* Added print styles for articles: no header, footer, navigation or comments.
* Added the "Reading and discovery" settings section; the theme now exposes 54
controls.
* Added the "Related posts" and "Author card" article patterns.
* The project cards now sit on a full-bleed tinted band with breathing room
around the grid.
* Fixed the spacing between a project card image, its heading and its metadata.

= 2.0.0 =
* Redrew the Nord, Forma and Kile artwork as full-bleed illustrations in one
consistent visual system.
* Project cards now have a rounded media frame with a clipped hover zoom, a
decorative arrow affordance, a steadier title and metadata rhythm, and a
palette-aware focus ring.
* Added the "Page with introduction" page template; the introduction pattern
now supplies the page's only level-one heading instead of repeating the
template title.
* Added cross-document view transitions, animated details disclosure,
prefers-contrast and forced-colors support, and a stable scrollbar gutter,
each with a graceful fallback.
* Refined hover, focus and selection states across cards, buttons, navigation
and form fields.
* Updated the documentation for the new template, cards and browser features.

= 1.2.0 =
* Rebuilt the project cards as semantic articles in an adaptive grid, with one
link per card and tidy spacing inside page content.
* Added the reusable "Project cards" pattern; the bundled projects page no
longer repeats its section heading.
* Archive and homepage query controls now override the Site Editor templates
only when a value is explicitly saved.
* Appearance → Aeriqora opens a navigable index of the native settings screens
instead of redirecting.
* The block editor now follows the active palette, so cards, eyebrows and
borders match the front end.
* Stronger form field borders, a visible focus ring in contrast sections and a
scroll offset for sticky headers.
* Preloaded local fonts, loading priorities for the hero and project artwork,
and feed links in the document head.
* Fixed the process step numbers wrapping on medium screens and the eyebrow
alignment inside constrained layouts.
* Updated the Russian translation and the documentation for the new screens.

= 1.1.0 =
* Added a complete native Customizer panel with 44 theme controls.
* Added direct palette and typography controls with a Global Styles
inheritance mode.
* Added design widths, header, homepage, single-post, archive, footer and
comment settings.
* Preserved all seven back-to-top controls within the unified panel.
* Added shortcuts to Global Styles, block editing and Discussion settings.
* Completed the Russian translation of the settings interface.
* Expanded the settings documentation; defaults preserve the original
appearance.

= 1.0.0 =
* Initial release.
* Native block templates and reusable page patterns.
* Local Manrope and Prata fonts.
* Color, typography and spacing presets.

== Copyright ==

Aeriqora WordPress Theme, Copyright 2026 Kirill Aleksandrov.
Aeriqora is distributed under the terms of the GNU GPL v2 or later.

This program is free software: you can redistribute it and/or modify it under
the terms of the GNU General Public License as published by the Free Software
Foundation, either version 2 of the License, or (at your option) any later
version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY
WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A
PARTICULAR PURPOSE. See the GNU General Public License for more details.

== Resources ==

* Manrope — Copyright 2018 The Manrope Project Authors (https://github.com/googlefonts/manrope), SIL Open Font License 1.1. License: assets/fonts/manrope-OFL.txt.
* Prata — Copyright 2011 The Prata Project Authors (https://github.com/cyrealtype/Prata), SIL Open Font License 1.1. License: assets/fonts/prata-OFL.txt.
* assets/images/studio-hero.webp, about-studio.webp, project-nord.webp,
  project-forma.webp and project-kile.webp — created for Aeriqora with
  OpenAI ImageGen (https://openai.com/policies/terms-of-use/), 2026.
  Published by Kirill Aleksandrov under GPLv2 or later.
* assets/images/cover-arch.svg, cover-orbit.svg, cover-hills.svg,
  cover-folds.svg, cover-tide.svg and cover-stairs.svg — original Aeriqora
  illustrations, Kirill Aleksandrov, 2026, GPLv2 or later.
* assets/images/studio-hero.svg, project-nord.svg, project-forma.svg,
  project-kile.svg and about-studio.svg — original Aeriqora artwork for
  earlier patterns, Kirill Aleksandrov, 2026, GPLv2 or later.
* screenshot.png — screenshot of the Studio home pattern using the bundled
  artwork and fonts, Kirill Aleksandrov, 2026, GPLv2 or later.
* No remote scripts, images, fonts, frameworks or third-party JavaScript
libraries are bundled.
