# Phase 6: Integration & Testing Checklist

## Pre-Installation
- [ ] Verify WordPress version >= 6.4
- [ ] Verify PHP version >= 7.4
- [ ] Confirm a clean WordPress installation is available (local or staging)
- [ ] Ensure no conflicting themes or plugins are active

## Installation Steps

### 1. Install Parent Theme (`digitalbridge`)
- [ ] Copy `wordpress/digitalbridge/` to `wp-content/themes/digitalbridge/`
- [ ] Verify all files transferred (count: 53 files)
- [ ] Confirm `style.css` header is intact with Theme Name: DigitalBridge
- [ ] Confirm `theme.json` is present in theme root

### 2. Install Child Theme (`digitalbridge-child`)
- [ ] Copy `wordpress/digitalbridge-child/` to `wp-content/themes/digitalbridge-child/`
- [ ] Verify `style.css` Template: digitalbridge matches parent directory name
- [ ] Verify `functions.php` correctly enqueues parent stylesheet

### 3. Install Core Plugin (`digitalbridge-core`)
- [ ] Copy `wordpress/digitalbridge-core/` to `wp-content/plugins/digitalbridge-core/`
- [ ] Activate plugin via WP Admin > Plugins
- [ ] Verify activation succeeds without PHP errors
- [ ] Verify "DigitalBridge" menu appears in admin sidebar

## Post-Installation Verification

### Theme Activation
- [ ] Activate child theme (Appearance > Themes)
- [ ] Verify front page renders without fatal errors
- [ ] Verify header/navbar displays correctly
- [ ] Verify footer displays correctly
- [ ] Verify dark mode toggle works and persists via localStorage
- [ ] Verify Google Fonts (Inter, Space Grotesk, JetBrains Mono) load

### Customizer (Appearance > Customize)
- [ ] Verify all DigitalBridge sections appear in Customizer
- [ ] Test changing site identity (logo, site title)
- [ ] Test changing colors (primary, background, text)
- [ ] Test changing typography settings
- [ ] Test changing contact section settings
- [ ] Test changing social media links
- [ ] Verify changes reflect on front end

### Custom Post Types (verify in WP Admin)
- [ ] `db_book` - Books menu appears, can add/edit/delete
- [ ] `db_service` - Services menu appears, can add/edit/delete
- [ ] `db_testimonial` - Testimonials menu appears, can add/edit/delete
- [ ] `db_team_member` - Team Members menu appears, can add/edit/delete
- [ ] `db_case_study` - Case Studies menu appears, can add/edit/delete
- [ ] `db_process_step` - Process Steps menu appears, can add/edit/delete
- [ ] `db_feature` - Features menu appears, can add/edit/delete
- [ ] `db_stat` - Stats menu appears, can add/edit/delete
- [ ] `db_faq` - FAQs menu appears, can add/edit/delete
- [ ] `db_office` - Offices menu appears, can add/edit/delete
- [ ] `db_roadmap_item` - Roadmap Items menu appears, can add/edit/delete
- [ ] `db_resource` - Resources menu appears, can add/edit/delete

### Taxonomies (verify in WP Admin)
- [ ] `db_book_category` - hierarchical, assigned to Books
- [ ] `db_service_category` - hierarchical, assigned to Services
- [ ] `db_testimonial_category` - hierarchical, assigned to Testimonials
- [ ] `db_case_study_category` - hierarchical, assigned to Case Studies
- [ ] `db_resource_category` - hierarchical, assigned to Resources
- [ ] `db_resource_type` - hierarchical, assigned to Resources
- [ ] `db_faq_category` - hierarchical, assigned to FAQs
- [ ] `db_team_role` - hierarchical, assigned to Team Members

### Shortcodes (test in Gutenberg editor or shortcode block)
- [ ] `[digitalbridge_hero]` renders hero section
- [ ] `[digitalbridge_about]` renders about section
- [ ] `[digitalbridge_services]` renders services section
- [ ] `[digitalbridge_stats]` renders stats section
- [ ] `[digitalbridge_testimonials]` renders testimonials section
- [ ] `[digitalbridge_contact]` renders contact section
- [ ] `[digitalbridge_process]` renders process section
- [ ] `[digitalbridge_why_choose_us]` renders why-choose-us section
- [ ] `[digitalbridge_blog_preview]` renders blog preview (latest 3 posts)
- [ ] `[digitalbridge_books]` renders featured books section
- [ ] `[digitalbridge_partnership]` renders partnership section
- [ ] `[digitalbridge_ecosystem]` renders ecosystem section
- [ ] `[digitalbridge_case_studies]` renders case studies section
- [ ] `[digitalbridge_resources_cta]` renders resources CTA section
- [ ] `[digitalbridge_faq]` renders FAQ accordion from CPT data
- [ ] `[digitalbridge_offices]` renders office cards from CPT data
- [ ] `[digitalbridge_newsletter]` renders newsletter section
- [ ] `[digitalbridge_page_header caption="X" title="Y" subtitle="Z"]` renders page header

### Page Templates (create pages and assign templates)
- [ ] Create "Home" page, assign "Front Page" template, set as static front page
- [ ] Create "About" page, assign "About Page" template, verify at `/about/`
- [ ] Create "Services" page, assign "Services Page" template, verify at `/services/`
- [ ] Create "Resources" page, assign "Resources Page" template, verify at `/resources/`
- [ ] Create "Insights" page, assign "Insights Page" template, verify at `/insights/`
- [ ] Create "Contact" page, assign "Contact Page" template, verify at `/contact/`

### Navigation
- [ ] Create Primary Menu (Appearance > Menus) with links to all pages
- [ ] Assign to "Primary Menu" location
- [ ] Verify menu displays in header on all pages
- [ ] Verify mobile hamburger menu opens/closes correctly
- [ ] Verify scroll-to-section links work from homepage nav

### Interactive Features
- [ ] **Scroll Animations**: Scroll down page, verify `.animate-on-scroll` elements fade in
- [ ] **Stats Counter**: Verify numbers count up when scrolled into view
- [ ] **Testimonials Carousel**: Verify auto-rotation and manual navigation work
- [ ] **FAQ Accordion**: Click FAQ items, verify expand/collapse behavior
- [ ] **Contact Form**: Submit form, verify AJAX submission with success/error message
- [ ] **Newsletter Form**: Submit form, verify AJAX submission with success/error message
- [ ] **Resource Search**: Type in search input, verify AJAX results display
- [ ] **Dark Mode Toggle**: Click toggle, verify theme switches and persists on reload

### Admin Settings Page
- [ ] Navigate to DigitalBridge > Settings
- [ ] Verify settings page renders correctly
- [ ] Verify Gemini API Key field is present
- [ ] Verify Default Contact Email field is present
- [ ] Save settings, verify persistence
- [ ] Navigate to DigitalBridge > System Status
- [ ] Verify system status table displays correct data

### REST API Endpoints
- [ ] `GET /wp-json/digitalbridge/v1/services` returns services data
- [ ] `GET /wp-json/digitalbridge/v1/testimonials` returns testimonials data
- [ ] `GET /wp-json/digitalbridge/v1/resources/search?q=test` returns search results
- [ ] `POST /wp-json/digitalbridge/v1/contact` accepts form submission (with nonce)
- [ ] `POST /wp-json/digitalbridge/v1/newsletter` accepts newsletter signup (with nonce)

### Responsive Testing
- [ ] Desktop (1920px+): All layouts render correctly
- [ ] Laptop (1366px): Grid layouts adapt properly
- [ ] Tablet (768px): Responsive breakpoints trigger, navigation collapses
- [ ] Mobile (375px): Single-column layouts, touch targets are adequate
- [ ] Verify all images scale responsively
- [ ] Verify typography remains readable at all sizes

### Cross-Browser Testing
- [ ] Chrome (latest)
- [ ] Firefox (latest)
- [ ] Safari (latest)
- [ ] Edge (latest)

### Performance
- [ ] Run Lighthouse audit on homepage
- [ ] Verify Performance score >= 80
- [ ] Verify no render-blocking resources from theme
- [ ] Verify images use appropriate sizes (srcset)
- [ ] Verify JS is loaded in footer (deferred)

### Security
- [ ] Verify all output is escaped (`esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`)
- [ ] Verify all input is sanitized (`sanitize_text_field`, `sanitize_email`, etc.)
- [ ] Verify AJAX endpoints check `check_ajax_referer` / `check_admin_referer`
- [ ] Verify REST endpoints use proper permission callbacks
- [ ] Verify nonce verification on all form submissions
- [ ] Verify no direct file access (all files check `defined('ABSPATH')`)

### Internationalization
- [ ] Verify all user-facing strings use `__()` or `_e()` with correct text domain
- [ ] Generate POT file: `wp i18n make-pot . languages/digitalbridge.pot`
- [ ] Verify text domain is consistent: `digitalbridge` (theme), `digitalbridge-core` (plugin)

### Deactivation / Uninstall
- [ ] Deactivate plugin, verify no fatal errors on front end
- [ ] Reactivate plugin, verify CPTs return
- [ ] Delete plugin, verify `uninstall.php` runs (optionally check DB cleanup)
- [ ] Switch to default theme, verify no orphaned errors

## Content Population

### Sample Data Workflow
1. Create 5-10 blog posts (for blog preview section)
2. Create 3-4 Books (CPT) with featured images
3. Create 3-4 Services (CPT) with descriptions
4. Create 6-8 Testimonials (CPT)
5. Create 4-6 Team Members (CPT) with photos
6. Create 3-4 Case Studies (CPT)
7. Create 3 Process Steps (CPT)
8. Create 4-6 Stats (CPT)
9. Create 5-8 FAQs (CPT)
10. Create 2-3 Offices (CPT)
11. Create 3-4 Roadmap Items (CPT)
12. Create 4-6 Resources (CPT) with file metadata

### Customizer Configuration
1. Set site identity (logo, tagline)
2. Set contact email, phone, address
3. Set social media URLs
4. Set hero section text (heading, subtitle, CTA labels)
5. Set about section content
6. Configure color palette if customizing beyond defaults

## Known Limitations
- Unsplash image URLs are placeholders; replace with actual media library images
- Contact form sends to admin email by default; configure SMTP for production
- Newsletter form stores submissions in WP options; integrate with Mailchimp/ConvertKit for scale
- Gemini API integration is scaffolded but requires valid API key to function
- Search functionality is client-side AJAX; consider server-side pagination for large resource libraries

## Sign-Off
- [ ] All checklist items passed
- [ ] Site reviewed by stakeholder
- [ ] Performance benchmarks met
- [ ] Security audit passed
- [ ] Ready for production deployment
