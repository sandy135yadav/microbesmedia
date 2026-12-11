# Microbes Media WordPress theme

A lean custom theme built from the approved static rebuild (same HTML, CSS and JS), for a
**fresh WordPress install with a new database**. No page builder: every page, product, data
sheet, certificate, post, testimonial, menu and contact detail is edited in plain admin screens.
All custom fields are defined in PHP (`microbesmedia/inc/fields.php`) with Secure Custom Fields.

```
wordpress/
  microbesmedia/                 the theme (upload to wp-content/themes/)
    assets/                      styles.css and main.js from the static site, self-hosted fonts, logos
    inc/                         post types, fields, Site Settings, menus, form handler, SEO, import
    page-templates/              About, Products, Documents, Contact, Support services
    template-parts/              header, appointment band, page header, form, cards, product table
    import/                      content for the one-time import (JSON, page text, photos)
  mu-plugins/
    microbesmedia-hardening.php  security rules (upload to wp-content/mu-plugins/)
```

## Install on a fresh WordPress (staging or subdomain first)

1. Create a new database and install WordPress 6.5+ (PHP 8.1+) on the staging address.
   In Settings > Reading tick "Discourage search engines" while it is on staging.
2. Install these plugins from Plugins > Add New (all free, all set to auto-update):
   - **Secure Custom Fields** (required)
   - **Two Factor** (turn it on for every admin under Users > Profile)
   - **WPS Hide Login** (set a private login address under Settings > WPS Hide Login)
   - **LiteSpeed Cache** (the host runs LiteSpeed)
   - **FluentSMTP** (connect the mailbox that sends enquiry emails)
3. Upload `microbesmedia/` to `wp-content/themes/` and activate it (Appearance > Themes).
4. Upload `mu-plugins/microbesmedia-hardening.php` to `wp-content/mu-plugins/`.
5. Run the import once: `wp microbesmedia import`, or **Tools > Microbes Media import > Run import**.
   It creates the pages, 48 products, formats, category, 3 posts, testimonials, menus and Site Settings,
   copies the photos into the media library and downloads every data sheet PDF and the brochure from
   microbesmedia.com into the same `/wp-content/uploads/YYYY/MM/` paths, so old PDF links keep working.
   Running it again updates the same items (no copies) but overwrites admin edits, so run it before editing.
6. Add to `wp-config.php`: `define( 'DISALLOW_FILE_EDIT', true );` and fresh salts.
7. Check Site Settings > Forms (inbox for enquiries) and send a test enquiry.

## Going live (only with Sandy's go-ahead)
Full backup of the old site (files + database), then point the domain to the new install (or swap
folders), update the site address in Settings > General, untick "Discourage search engines",
purge the LiteSpeed cache and resubmit `/wp-sitemap.xml` in Google Search Console.

## Where things are edited
| What | Admin screen |
|---|---|
| Logo, brochure, phones, email, address, hours, footer, appointment band, enquiry inbox | Site Settings |
| Menus (header, footer Quick Links, footer Other Pages) | Appearance > Menus |
| Home slider, cards and sections | Pages > Home |
| About, Products intro, Documents, Contact, Support services | Pages > (page) |
| Products (code, pack, format, description, data sheet PDF) | Products |
| Product table groups and their order | Products > Product formats |
| Certificates of Analysis (searchable on Documents) | Certificates |
| Blog posts | Posts |
| Testimonials (home page) | Testimonials |
| Form submissions | Enquiries |

## URLs kept from the old site
`/`, `/about-us/`, `/products/`, `/documents/`, `/contact-us/`, `/support-services/`,
`/product/<slug>/` (48), `/productcat/all-products/`, `/<post-slug>/` (3 posts), and the PDFs under
`/wp-content/uploads/`. `/home-2/`, `/sample-page/`, empty product categories and the old certificate
entry forward with a 301 (`mm_redirects()` in `inc/seo.php`). `/privacy-policy/` and `/terms/` are new.

## Development
Changing a field: edit `inc/fields.php` (the field editor is hidden in the admin on purpose).
Changing the look: `assets/css/styles.css` (same file as the static site).
