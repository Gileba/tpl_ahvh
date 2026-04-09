# Minimal Joomla 6 Template - Reference Guide

This document serves as a reference for the minimal, clean approach used in this Joomla 6 template. Use this as a starting point for future templates.

## Philosophy

This template follows a **minimal, performance-first approach**:

- ✅ **SCSS-based styling** - All styles managed in SCSS, compiled to CSS (no build tools required with Nova editor)
- ✅ **Fluid layout by default** - 100% width, customize in SCSS if needed
- ✅ **Minimal JavaScript** - Only mobile menu toggle, nothing else
- ✅ **Web Asset Manager** - All assets managed via `joomla.asset.json`
- ✅ **No hardcoded content** - Everything managed via modules or SCSS
- ✅ **Clean separation** - Styling in SCSS/CSS, structure in PHP, content via modules

## Key Technical Decisions

### 1. No Template Parameters for Styling
**Colors, fonts, spacing** → Defined in SCSS, not template parameters
- Easier to maintain
- Better version control
- More flexible for developers
- Edit `src/scss/main.scss` to customize

### 2. Template Parameters: Minimal
Only essential parameters:
- `logoFile` - Upload site logo
- `logoAlt` - Logo alt text for accessibility

That's it! Keep it simple.

### 3. Fluid Layout (No Max-Width)
- No container width parameter
- No `max-width` by default (was redundant)
- Add `max-width` in SCSS if needed for a specific project

### 4. Module Positions: Essential Only
**7 positions total:**
- `navigation` - Inside header (between logo and mobile toggle)
- `sidebar-left` - Left sidebar
- `sidebar-right` - Right sidebar
- `main-top` - Above main content (for hero sections, page headers)
- `main-bottom` - Below main content
- `footer` - Footer area
- `debug` - System debug

**Removed positions:**
- ❌ `topbar` - Not needed
- ❌ `header` - Use `main-top` instead
- ❌ `banner` - Use `main-top` instead
- ❌ `breadcrumbs` - Add via module if needed
- ❌ `footer-top` - Not needed
- ❌ `footer-bottom` - Not needed

### 5. Header Structure
Logo (left) → Navigation (center, flex-grow) → Mobile Toggle (right)

Navigation is **inside the header**, not separate. Clean and efficient.

### 6. No Viewport Meta Tag
Joomla 4+ sets this automatically via `<jdoc:include type="metas" />`

### 7. No Skip-to-Content Link
Removed for simplicity. Add back if accessibility requirements demand it.

### 8. SCSS Workflow (with Nova Editor)
1. Edit `.scss` files in `src/scss/`
2. Nova auto-compiles to `src/css/`
3. Joomla loads the compiled CSS

**Files:**
- `main.scss` → `main.css` (base styles, variables, components)
- `custom.scss` → `custom.css` (your customizations)
- `error.scss` → `error.css` (error page specific styles)

### 9. Asset Management
All assets defined in `joomla.asset.json`:
- Dependencies managed automatically
- Proper load order
- Deduplication

**No manual registration** in PHP files, just:
```php
$wa->useStyle('template.[template_name].main.css')
   ->useStyle('template.[template_name].custom.css')
   ->useScript('template.[template_name].mobile-menu.js');
```

### 10. Error Pages Match Main Template
Error pages use the **same header and footer** as main pages:
- Full navigation
- Mobile menu functionality
- Footer modules
- Consistent user experience

### 11. No FontAwesome by Default
Icons removed for performance. If needed:
```php
$wa->useStyle('fontawesome'); // Uses Joomla's built-in version
```

## File Structure

```
src/
├── scss/                       # SCSS source files (edit these!)
│   ├── main.scss              # Main stylesheet
│   ├── custom.scss            # Your customizations
│   └── error.scss             # Error page styles
├── css/                        # Compiled CSS (auto-generated)
│   ├── main.css
│   ├── custom.css
│   └── error.css
├── js/
│   ├── mobile-menu.js         # Mobile menu toggle
│   └── .gitkeep
├── language/
│   ├── en-GB/
│   │   ├── tpl_[template_name].ini
│   │   └── tpl_[template_name].sys.ini
│   └── nl-NL/
│       ├── tpl_[template_name].ini
│       └── tpl_[template_name].sys.ini
├── images/
├── fonts/
├── html/                       # Component/module overrides
├── index.php                   # Main template
├── error.php                   # Error page template
├── joomla.asset.json          # Web Asset Manager config
├── templateDetails.xml        # Template manifest
├── template_preview.png
└── template_thumbnail.png
```

## Starting a New Template

### 1. Copy This Template
Use this as your base. It's minimal and clean.

### 2. Customize SCSS Variables
Edit `src/scss/main.scss` (lines 13-89):
```scss
:root {
    /* Colors */
    --color-primary: #007bff;
    --color-secondary: #6c757d;
    --color-accent: #28a745;
    
    /* Typography */
    --font-family: system-ui, sans-serif;
    
    /* Spacing */
    --spacing-md: 1rem;
    
    /* etc. */
}
```

### 3. Add Your Styling
Use `src/scss/custom.scss` for project-specific styles.

### 4. Add Module Positions (If Needed)
Only add if truly necessary. Keep it minimal.

### 5. Update Metadata
- `templateDetails.xml` - Name, version, author, etc.
- Language files - Update template name and descriptions
- `README.md` - Update project details

## CSS Variables Available

The template provides these CSS variables (in `main.scss`):

### Colors
- `--color-primary`, `--color-secondary`, `--color-accent`
- `--color-success`, `--color-info`, `--color-warning`, `--color-danger`
- `--color-light`, `--color-dark`
- `--color-white`, `--color-black`
- `--color-gray-100` through `--color-gray-900`

### Typography
- `--font-family`
- `--font-size-base`, `--font-size-sm`, `--font-size-lg`
- `--h1-size` through `--h6-size`
- `--line-height-base`
- `--font-weight-normal`, `--font-weight-medium`, `--font-weight-semibold`, `--font-weight-bold`

### Spacing
- `--spacing-xs`, `--spacing-sm`, `--spacing-md`, `--spacing-lg`, `--spacing-xl`, `--spacing-2xl`, `--spacing-3xl`

### Layout
- `--container-padding`

### Borders
- `--border-radius`, `--border-radius-sm`, `--border-radius-lg`
- `--border-width`
- `--border-color`

### Shadows
- `--shadow-sm`, `--shadow`, `--shadow-md`, `--shadow-lg`, `--shadow-xl`

### Transitions
- `--transition-fast`, `--transition-base`, `--transition-slow`

## Common Components Included

The template includes basic styling for:
- Headers (h1-h6)
- Links
- Buttons (`.btn`, `.btn-primary`, `.btn-secondary`)
- Alerts/Messages (`.alert`, `.alert-success`, `.alert-info`, `.alert-warning`, `.alert-error`)
- Cards (`.card`)
- Sidebars (`.sidebar`, `.sidebar-left`, `.sidebar-right`)
- Mobile menu toggle with hamburger animation

## Mobile Menu JavaScript

Minimal JavaScript for mobile menu toggle:
- Opens/closes navigation on mobile
- Hamburger → X animation
- Close on outside click
- Close on Escape key
- Accessible (aria-expanded)

Located in: `src/js/mobile-menu.js`

## Best Practices

1. **Edit SCSS, not CSS** - CSS files are compiled, always edit SCSS sources
2. **Use CSS variables** - Leverage the existing variables for consistency
3. **Keep it minimal** - Only add what you need
4. **Use modules** - Content should come from modules, not hardcoded
5. **Test error pages** - They use the same header/footer, ensure they work
6. **Mobile-first** - Test on mobile devices

## Quick Customization Checklist

When starting a new template based on this:

- [ ] Update `templateDetails.xml` (name, version, author, description)
- [ ] Update language files (template name, descriptions)
- [ ] Customize colors in `main.scss` `:root` section
- [ ] Set font family if different from system fonts
- [ ] Add logo images (preview and thumbnail)
- [ ] Update `README.md`
- [ ] Update copyright in language files
- [ ] Test on mobile and desktop
- [ ] Test error pages (404, 403, 500)

## Copyright & License

This template approach:
- Copyright © 2025 Gileba
- License: GNU GPL v2 or later
- Created: October 14, 2025

---

**Remember:** This template is intentionally minimal. Add complexity only when needed, not preemptively.

