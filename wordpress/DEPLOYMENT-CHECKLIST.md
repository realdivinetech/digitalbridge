# DigitalBridge WordPress - Deployment Checklist

## Pre-Deployment

### 1. Code Quality Verification
- [x] All Customizer IDs match template `get_theme_mod()` calls (`digitalbridge_*` prefix)
- [x] PHP syntax validated (no missing commas, proper ternary operators)
- [x] All output properly escaped (`esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`)
- [x] All input properly sanitized (`sanitize_text_field`, `sanitize_email`, `sanitize_textarea_field`)
- [x] No hardcoded URLs (all use `home_url()`, `DIGITALBRIDGE_URI`, etc.)
- [x] All text strings use `__()` or `_e()` with correct text domain
- [x] Nonce verification on all form submissions and AJAX endpoints
- [x] Permission checks on all admin operations

### 2. Theme Files (digitalbridge/)
- [x] functions.php - v2.0.0 with Google Fonts, Dynamic CSS, Elementor support
- [x] style.css - Theme header metadata
- [x] theme.json - Full configuration
- [x] Customizer (inc/customizer.php) - 29 sections, 100+ controls
- [x] Dynamic CSS generator - Maps all customizer settings to CSS variables
- [x] Elementor compatibility (inc/elementor-compatibility.php)
- [x] Block patterns (inc/block-patterns.php) - 8+ patterns
- [x] Template functions (inc/template-functions.php)
- [x] Template tags (inc/template-tags.php)
- [x] 15 section templates in template-parts/sections/
- [x] 5 page templates (about, services, resources, insights, contact)
- [x] assets/css/style.css - 1,650+ lines
- [x] assets/js/ - 10 JS files (main, animations, scroll, faq, contact-form, etc.)

### 3. Plugin Files (digitalbridge-core/)
- [x] digitalbridge-core.php - Main plugin file
- [x] class-post-types.php - 12 CPTs registered
- [x] class-taxonomies.php - 8 taxonomies registered
- [x] class-shortcodes.php - 18 shortcodes registered
- [x] class-meta-boxes.php - Image uploaders for all CPTs
- [x] class-settings-page.php - Presets, Import/Export, Reset, Theme Options, System Status
- [x] class-rest-api.php - 5 REST endpoints
- [x] class-ajax-handlers.php - Contact form & newsletter AJAX
- [x] uninstall.php - Clean uninstall routine

### 4. Child Theme (digitalbridge-child/)
- [x] style.css - Proper child theme header
- [x] functions.php - Parent stylesheet enqueued

### 5. Documentation
- [x] INSTALLATION-GUIDE.md
- [x] PHASE6-INTEGRATION-TESTING.md
- [ ] README.md - Replace with WordPress-specific instructions (currently has AI Studio content)

## WordPress Playground Testing

### Installation
1. Upload theme: `digitalbridge/` folder
2. Upload plugin: `digitalbridge-core/` folder
3. Upload child theme: `digitalbridge-child/` folder
4. Activate plugin first, then child theme

### Customizer Verification (Appearance > Customize)
- [ ] All 29 sections appear without errors
- [ ] Colors section: Change primary color → verify frontend updates
- [ ] Typography section: Change H1 size → verify H1 updates
- [ ] Fonts section: Change heading font → verify font loads
- [ ] Hero section: Change badge text → verify hero updates
- [ ] About section: Change heading → verify about updates
- [ ] Contact section: Change email/phone → verify contact updates
- [ ] Social section: Change URLs → verify social links update
- [ ] Animations section: Toggle off → verify animations disabled
- [ ] All changes persist after Publish

### Frontend Verification
- [ ] Homepage renders without PHP errors
- [ ] All 15 sections display in correct order
- [ ] Dark mode toggle works and persists (localStorage)
- [ ] Scroll animations trigger on `.animate-on-scroll` elements
- [ ] Stats counter animates when scrolled into view
- [ ] Testimonials carousel auto-rotates and manual navigation works
- [ ] FAQ accordion expand/collapse works
- [ ] Contact form submits via AJAX with success/error messages
- [ ] Newsletter form submits via AJAX
- [ ] Mobile hamburger menu opens/closes correctly
- [ ] Navigation smooth-scrolls to sections

### Page Templates
- [ ] Create "Home" page → assign "Front Page" template → set as static front page
- [ ] Create "About" page → assign "About Page" template → verify at `/about/`
- [ ] Create "Services" page → assign "Services Page" template → verify at `/services/`
- [ ] Create "Resources" page → assign "Resources Page" template → verify at `/resources/`
- [ ] Create "Insights" page → assign "Insights Page" template → verify at `/insights/`
- [ ] Create "Contact" page → assign "Contact Page" template → verify at `/contact/`

### CPT Verification (WP Admin)
- [ ] Books menu appears → add/edit/delete works
- [ ] Services menu appears → add/edit/delete works
- [ ] Testimonials menu appears → add/edit/delete works
- [ ] Team Members menu appears → add/edit/delete works
- [ ] Case Studies menu appears → add/edit/delete works
- [ ] Process Steps menu appears → add/edit/delete works
- [ ] Features menu appears → add/edit/delete works
- [ ] Stats menu appears → add/edit/delete works
- [ ] FAQs menu appears → add/edit/delete works
- [ ] Offices menu appears → add/edit/delete works
- [ ] Roadmap Items menu appears → add/edit/delete works
- [ ] Resources menu appears → add/edit/delete works

### Shortcodes (test in Gutenberg)
- [ ] `[digitalbridge_hero]` renders hero section
- [ ] `[digitalbridge_about]` renders about section
- [ ] `[digitalbridge_services]` renders services section
- [ ] `[digitalbridge_stats]` renders stats section
- [ ] `[digitalbridge_testimonials]` renders testimonials section
- [ ] `[digitalbridge_contact]` renders contact section
- [ ] `[digitalbridge_process]` renders process section
- [ ] `[digitalbridge_why_choose_us]` renders why-choose-us section
- [ ] `[digitalbridge_blog_preview]` renders blog preview
- [ ] `[digitalbridge_books]` renders featured books section
- [ ] `[digitalbridge_partnership]` renders partnership section
- [ ] `[digitalbridge_ecosystem]` renders ecosystem section
- [ ] `[digitalbridge_case_studies]` renders case studies section
- [ ] `[digitalbridge_resources_cta]` renders resources CTA section
- [ ] `[digitalbridge_faq]` renders FAQ accordion
- [ ] `[digitalbridge_offices]` renders office cards
- [ ] `[digitalbridge_newsletter]` renders newsletter section
- [ ] `[digitalbridge_page_header caption="X" title="Y" subtitle="Z"]` renders page header

### REST API Endpoints
- [ ] `GET /wp-json/digitalbridge/v1/services` returns services
- [ ] `GET /wp-json/digitalbridge/v1/testimonials` returns testimonials
- [ ] `GET /wp-json/digitalbridge/v1/resources/search?q=test` returns results
- [ ] `POST /wp-json/digitalbridge/v1/contact` accepts form submission
- [ ] `POST /wp-json/digitalbridge/v1/newsletter` accepts signup

### Admin Settings Page
- [ ] DigitalBridge menu appears in admin sidebar
- [ ] Settings page renders correctly
- [ ] Gemini API Key field present
- [ ] Default Contact Email field present
- [ ] Save settings → verify persistence
- [ ] Theme Options page → verify all options
- [ ] Presets page → verify 6 presets display
- [ ] Apply a preset → verify colors/fonts change
- [ ] Import/Export page → verify export downloads JSON
- [ ] System Status page → verify correct data

### Responsive Testing
- [ ] Desktop (1920px+) - all layouts correct
- [ ] Laptop (1366px) - grids adapt properly
- [ ] Tablet (768px) - responsive breakpoints trigger
- [ ] Mobile (375px) - single-column, touch targets adequate
- [ ] All images scale responsively
- [ ] Typography readable at all sizes

### Performance
- [ ] Google Fonts load correctly (no 404s)
- [ ] No render-blocking resources from theme
- [ ] JS loaded in footer
- [ ] CSS properly minified/enqueued

### Security
- [ ] No direct file access (all files check `defined('ABSPATH')`)
- [ ] REST endpoints have permission callbacks
- [ ] AJAX endpoints verify nonces
- [ ] All user input sanitized
- [ ] All output escaped

## Known Limitations (Documented)
- Unsplash image URLs are placeholders; replace with Media Library images
- Contact form uses `wp_mail()`; configure SMTP for production
- Newsletter stores submissions in WP options; integrate Mailchimp/ConvertKit for scale
- Gemini API integration requires valid API key
- Resource search is client-side AJAX; consider server-side pagination for large libraries

## Post-Deployment
- [ ] Generate POT file: `wp i18n make-pot . languages/digitalbridge.pot`
- [ ] Set up SMTP for contact form emails
- [ ] Replace placeholder images with actual Media Library uploads
- [ ] Configure newsletter integration (Mailchimp/ConvertKit)
- [ ] Set up Google Analytics / tracking
- [ ] Configure caching plugin
- [ ] Set up CDN for static assets
- [ ] Run Lighthouse audit → verify Performance >= 80

## Sign-Off
- [ ] All checklist items passed
- [ ] Site reviewed by stakeholder
- [ ] Performance benchmarks met
- [ ] Security audit passed
- [ ] Ready for production deployment
