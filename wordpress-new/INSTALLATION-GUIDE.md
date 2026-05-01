# DigitalBridge WordPress - Installation & Setup Guide

## Overview
Three components to install in order:
1. **Parent Theme** (`digitalbridge`) - presentation layer
2. **Child Theme** (`digitalbridge-child`) - safe override layer (activate this)
3. **Core Plugin** (`digitalbridge-core`) - all business logic, CPTs, shortcodes, REST API

---

## Step 1: Install the Parent Theme

1. Open your WordPress installation directory
2. Navigate to `wp-content/themes/`
3. Copy the entire `digitalbridge` folder from `wordpress/digitalbridge/` into `wp-content/themes/digitalbridge/`
4. Verify the folder structure:
```
wp-content/themes/digitalbridge/
├── style.css          (theme metadata header)
├── functions.php
├── header.php
├── footer.php
├── front-page.php
├── page-*.php
├── theme.json
├── index.php
├── 404.php
├── archive.php
├── search.php
├── sidebar.php
├── single.php
├── home.php
├── page.php
├── assets/
│   ├── css/style.css
│   └── js/
│       ├── main.js
│       ├── animations.js
│       ├── navbar.js
│       ├── theme-toggle.js
│       ├── stats-counter.js
│       ├── testimonials.js
│       ├── contact-form.js
│       ├── resource-search.js
│       ├── faq.js
│       └── scroll.js
├── template-parts/
│   ├── header/navbar.php
│   ├── footer/footer.php
│   ├── global/page-header.php
│   └── sections/ (18 section templates)
└── inc/
    ├── customizer.php
    ├── template-functions.php
    └── template-tags.php
```

---

## Step 2: Install the Child Theme

1. Copy the entire `digitalbridge-child` folder from `wordpress/digitalbridge-child/` into `wp-content/themes/digitalbridge-child/`
2. Verify:
```
wp-content/themes/digitalbridge-child/
├── style.css          (Template: digitalbridge)
└── functions.php      (enqueue parent stylesheet)
```

---

## Step 3: Install the Core Plugin

1. Navigate to `wp-content/plugins/`
2. Copy the entire `digitalbridge-core` folder from `wordpress/digitalbridge-core/` into `wp-content/plugins/digitalbridge-core/`
3. Verify:
```
wp-content/plugins/digitalbridge-core/
├── digitalbridge-core.php    (plugin bootstrap)
├── uninstall.php             (cleanup on deletion)
├── assets/css/admin.css      (admin panel styles)
└── includes/
    ├── class-post-types.php    (12 CPTs)
    ├── class-taxonomies.php    (8 taxonomies)
    ├── class-shortcodes.php    (18 shortcodes)
    ├── class-meta-boxes.php    (CPT custom fields)
    ├── class-ajax-handlers.php (contact/newsletter AJAX)
    ├── class-rest-api.php      (REST endpoints)
    └── class-settings-page.php (admin settings UI)
```

---

## Step 4: Activate

1. Log in to WP Admin (`/wp-admin/`)
2. Go to **Appearance > Themes**
3. Activate **DigitalBridge Child** (NOT the parent theme)
4. Go to **Plugins**
5. Activate **DigitalBridge Core**
6. Verify no PHP errors or warnings appear

---

## Step 5: Configure Permalinks

1. Go to **Settings > Permalinks**
2. Select **Post name** (`/sample-post/`)
3. Click **Save Changes** (this flushes rewrite rules for CPTs)

---

## Step 6: Create Pages

Create these pages in **Pages > Add New**:

| Page Title | Slug | Template | Purpose |
|---|---|---|---|
| Home | `home` | (none - use front-page.php) | Landing page |
| About | `about` | About Page | Company info |
| Services | `services` | Services Page | Solutions offered |
| Resources | `resources` | Resources Page | Downloads/library |
| Insights | `insights` | Insights Page | Blog/articles |
| Contact | `contact` | Contact Page | Contact form |

---

## Step 7: Set Static Front Page

1. Go to **Settings > Reading**
2. Set "Your homepage displays" to **A static page**
3. Select **Home** as the homepage
4. Select **Insights** as the posts page
5. Click **Save Changes**

---

## Step 8: Configure Navigation

1. Go to **Appearance > Menus**
2. Create a new menu called "Primary"
3. Add pages: Home, About, Services, Resources, Insights, Contact
4. Check **Primary Menu** as display location
5. Save menu

---

## Step 9: Customize

1. Go to **Appearance > Customize**
2. Configure **Site Identity** (logo, site title, tagline)
3. Configure **DigitalBridge** sections:
   - Hero: headline, subtitle, CTA button text
   - About: description text
   - Contact: email, phone, address, social links
   - Newsletter: heading, description
4. Publish changes

---

## Step 10: Populate Content

1. Go to **DigitalBridge > Settings** to configure API keys and email
2. Populate each CPT with sample data:
   - **Books** (db_book): Add title, excerpt, featured image
   - **Services** (db_service): Add title, description, icon class
   - **Testimonials** (db_testimonial): Add title (name), content (quote), author role
   - **Team Members** (db_team_member): Add name, role meta, photo
   - **Stats** (db_stat): Add title (number), description (label)
   - **FAQs** (db_faq): Add title (question), answer meta
   - **Resources** (db_resource): Add title, excerpt, type/category/filesize meta
   - **Offices** (db_office): Add name, region/address/email meta
   - **Roadmap Items** (db_roadmap_item): Add title, year meta, description
   - **Case Studies** (db_case_study): Add title, content, client meta
   - **Process Steps** (db_process_step): Add title, description, step number
   - **Features** (db_feature): Add title, description, icon class

---

## Step 11: Using Shortcodes

Shortcodes can be used in any page/post editor:

```
[digitalbridge_hero]
[digitalbridge_about]
[digitalbridge_services]
[digitalbridge_stats]
[digitalbridge_testimonials]
[digitalbridge_contact]
[digitalbridge_process]
[digitalbridge_why_choose_us]
[digitalbridge_blog_preview count="3"]
[digitalbridge_books]
[digitalbridge_partnership]
[digitalbridge_ecosystem]
[digitalbridge_case_studies]
[digitalbridge_resources_cta]
[digitalbridge_faq]
[digitalbridge_offices]
[digitalbridge_newsletter]
[digitalbridge_page_header caption="Tag" title="Main Heading" subtitle="Description text"]
```

---

## Step 12: REST API

Available at `/wp-json/digitalbridge/v1/`:

- `GET /services` - List all services
- `GET /testimonials` - List all testimonials
- `GET /resources/search?q=keyword` - Search resources
- `POST /contact` - Submit contact form (requires nonce: `dbcore_contact`)
- `POST /newsletter` - Subscribe to newsletter (requires nonce: `dbcore_newsletter`)

---

## Troubleshooting

### "Theme not found" error
- Verify the parent theme folder is named exactly `digitalbridge`
- Verify the child theme folder is named exactly `digitalbridge-child`
- Check `style.css` in child theme has `Template: digitalbridge`

### CPTs not appearing in admin
- Ensure DigitalBridge Core plugin is activated
- Flush rewrite rules: Settings > Permalinks > Save Changes

### Styles not loading
- Verify `assets/css/style.css` exists in parent theme
- Check browser console for 404 errors on CSS/JS files
- Verify file permissions (644 for files, 755 for directories)

### Contact form not submitting
- Check browser console for JavaScript errors
- Verify nonce is present in form data
- Check WP AJAX endpoint responds at `/wp-admin/admin-ajax.php`

### Dark mode not persisting
- Check browser localStorage is enabled
- Verify `.dark` class is toggled on `<html>` element

### Animations not working
- Verify IntersectionObserver is supported (modern browsers)
- Check browser console for JS errors
- Ensure `.animate-on-scroll` class is present on elements

---

## File Count Summary

| Component | Files | Description |
|---|---|---|
| Parent Theme | 52 | Templates, CSS, JS, template parts, inc |
| Child Theme | 2 | style.css, functions.php |
| Core Plugin | 10 | PHP classes, admin CSS, bootstrap, uninstall |
| **Total** | **64** | Complete WordPress ecosystem |
