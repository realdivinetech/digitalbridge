# DigitalBridge WordPress

A premium WordPress theme and companion plugin for educational publishing and digital literacy platforms. DigitalBridge transforms traditional education through modern digital skills, innovative publishing, and collaborative knowledge sharing.

## Overview

DigitalBridge is a complete WordPress ecosystem consisting of:

- **Theme** (`digitalbridge/`) - Full-featured front-end with custom sections, animations, dark mode, and responsive design
- **Plugin** (`digitalbridge-core/`) - Custom post types, taxonomies, shortcodes, REST API, admin settings, and React-to-WordPress content importer
- **Child Theme** (`digitalbridge-child/`) - Starter child theme for safe customizations

## Requirements

- WordPress 6.4+
- PHP 7.4+
- MySQL 5.7+ or MariaDB 10.3+

## Installation

### Option A: Manual Upload

1. Upload the `digitalbridge/` folder to `wp-content/themes/`
2. Upload the `digitalbridge-core/` folder to `wp-content/plugins/`
3. Upload the `digitalbridge-child/` folder to `wp-content/themes/` (optional)
4. Activate the **DigitalBridge Core** plugin first
5. Activate the **DigitalBridge** theme (or child theme)
6. Navigate to **DigitalBridge > Settings** to configure

### Option B: WP-CLI

```bash
cd wp-content
ln -s /path/to/digitalbridge themes/digitalbridge
ln -s /path/to/digitalbridge-core plugins/digitalbridge-core

wp plugin activate digitalbridge-core
wp theme activate digitalbridge
```

### Option C: WordPress Playground

1. Open [playground.wordpress.net](https://playground.wordpress.net/)
2. Upload the theme via **Appearance > Themes > Add New > Upload**
3. Upload the plugin via **Plugins > Add New > Upload**
4. Activate plugin, then theme

## Content Import

The plugin includes a React-to-WordPress import engine that populates your site from a manifest file:

1. Go to **DigitalBridge > Import Content**
2. Review the manifest overview (pages, CPTs, media, menus)
3. Click **Start Import**
4. Monitor step-by-step progress in real time

The import is **idempotent** - running it again will update existing content without duplication.

## Features

### Theme
- **15 Section Templates** - Hero, Ecosystem, About, Services, Testimonials, Stats, Process, FAQ, Contact, Newsletter, and more
- **5 Page Templates** - Front Page, About, Services, Resources, Insights, Contact
- **Dark Mode** - Toggle with localStorage persistence
- **Scroll Animations** - Fade, slide, and scale animations with configurable triggers
- **Customizer Integration** - 29+ sections, 100+ controls for colors, typography, layout, and content
- **Elementor Compatible** - Works alongside Elementor page builder
- **Gutenberg Compatible** - Full block editor support with custom patterns

### Plugin
- **12 Custom Post Types** - Books, Services, Testimonials, Team Members, Case Studies, Process Steps, Features, Stats, FAQs, Offices, Roadmap Items, Resources
- **8 Taxonomies** - Categories, tags, and custom taxonomies for content organization
- **18 Shortcodes** - Render any section via shortcode in Gutenberg or classic editor
- **5 REST API Endpoints** - Services, testimonials, resource search, contact form, newsletter
- **Admin Settings** - Presets, import/export, system status, theme options
- **AJAX Handlers** - Contact form and newsletter signup with nonce verification

## Customizer

Navigate to **Appearance > Customize** to configure:

| Section | Controls |
|---------|----------|
| Colors | Primary, secondary, dark, light, gray, white, dark mode variants |
| Fonts | Heading, body, and mono font selection |
| Typography | H1-H6 size, weight, line height, body settings, letter spacing |
| Layout | Container width, section padding, border radius variants |
| Header | Sticky, transparent, background color, logo |
| Footer | Background, text color, columns, description, copyright |
| Hero | Badge, headings, description, CTAs, HUD text, orbital stats |
| About, Services, Testimonials, Stats, Process, FAQ, Contact, Newsletter | Section-specific text and styling |
| Social Links | Instagram, Twitter, LinkedIn, Facebook |
| Animations | Enable/disable, speed, threshold, default animation type |

## Shortcode Reference

```
[digitalbridge_hero]
[digitalbridge_about]
[digitalbridge_services]
[digitalbridge_stats]
[digitalbridge_testimonials]
[digitalbridge_contact]
[digitalbridge_process]
[digitalbridge_why_choose_us]
[digitalbridge_blog_preview]
[digitalbridge_books]
[digitalbridge_partnership]
[digitalbridge_ecosystem]
[digitalbridge_case_studies]
[digitalbridge_resources_cta]
[digitalbridge_faq]
[digitalbridge_offices]
[digitalbridge_newsletter]
[digitalbridge_page_header caption="X" title="Y" subtitle="Z"]
```

## REST API

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/wp-json/digitalbridge/v1/services` | GET | List all services |
| `/wp-json/digitalbridge/v1/testimonials` | GET | List all testimonials |
| `/wp-json/digitalbridge/v1/resources/search?q=` | GET | Search resources |
| `/wp-json/digitalbridge/v1/contact` | POST | Submit contact form |
| `/wp-json/digitalbridge/v1/newsletter` | POST | Subscribe to newsletter |

POST endpoints require a valid WordPress nonce via `X-WP-Nonce` header or `_wpnonce` parameter.

## File Structure

```
wordpress/
├── digitalbridge/                    # Theme
│   ├── functions.php                 # Core theme functions
│   ├── style.css                     # Theme stylesheet
│   ├── theme.json                    # Block editor config
│   ├── front-page.php                # Homepage template
│   ├── page-about.php                # About page template
│   ├── page-services.php             # Services page template
│   ├── page-resources.php            # Resources page template
│   ├── page-insights.php             # Insights page template
│   ├── page-contact.php              # Contact page template
│   ├── header.php / footer.php
│   ├── inc/
│   │   ├── customizer.php            # Customizer sections & controls
│   │   ├── elementor-compatibility.php
│   │   ├── block-patterns.php
│   │   ├── template-functions.php
│   │   └── template-tags.php
│   ├── template-parts/
│   │   ├── sections/                 # 15 section templates
│   │   └── global/
│   └── assets/
│       ├── css/style.css
│       └── js/                       # 10 component JS files
│
├── digitalbridge-core/               # Plugin
│   ├── digitalbridge-core.php        # Main plugin file
│   ├── includes/
│   │   ├── class-post-types.php      # 12 CPTs
│   │   ├── class-taxonomies.php      # 8 taxonomies
│   │   ├── class-shortcodes.php      # 18 shortcodes
│   │   ├── class-ajax-handlers.php   # Contact + newsletter AJAX
│   │   ├── class-rest-api.php        # 5 REST endpoints
│   │   ├── class-settings-page.php   # Admin settings pages
│   │   ├── class-meta-boxes.php      # CPT meta boxes
│   │   └── importer/                 # React-to-WordPress importer
│   │       ├── class-import-logger.php
│   │       ├── class-media-importer.php
│   │       ├── class-style-mapper.php
│   │       ├── class-page-generator.php
│   │       ├── class-cpt-importer.php
│   │       ├── class-sample-content-importer.php
│   │       ├── class-nav-menu-importer.php
│   │       └── class-content-importer.php
│   └── assets/
│       ├── css/import-admin.css
│       └── js/import-admin.js
│
└── digitalbridge-child/              # Child theme
    ├── style.css
    └── functions.php
```

## Known Limitations

- Unsplash image URLs are placeholders; replace with Media Library images for production
- Contact form uses `wp_mail()`; configure SMTP for reliable delivery
- Newsletter stores submissions in WordPress options; integrate Mailchimp/ConvertKit for scale
- Resource search is AJAX-based; consider server-side pagination for large libraries

## Post-Deployment Checklist

- [ ] Replace placeholder images with actual Media Library uploads
- [ ] Configure SMTP plugin for contact form emails
- [ ] Set up newsletter integration (Mailchimp/ConvertKit)
- [ ] Generate translation files: `wp i18n make-pot . languages/digitalbridge.pot`
- [ ] Configure caching plugin
- [ ] Set up CDN for static assets
- [ ] Run Lighthouse audit (target: Performance >= 80)

## Support

- **Website**: https://digitalbridge.pub
- **License**: GPL v2 or later
- **Author**: DigitalBridge Team
