# [Template Name] Joomla 6 Template

Modern, responsive Joomla 6 template.

## Features

- ✅ **Joomla 6 Compatible** - Built with latest Joomla standards
- 🎨 **Customizable Colors** - Easy color scheme customization via template parameters
- 📱 **Fully Responsive** - Mobile-first design approach
- ♿ **Accessible** - WCAG compliant with semantic HTML5
- ⚡ **Performance Optimized** - No JavaScript by default, minimal dependencies
- 🌐 **Multi-language Ready** - Includes English and Dutch translations
- 🎯 **SEO Friendly** - Clean, semantic markup
- 🔧 **Easy to Customize** - Well-organized CSS using modern custom properties

## Installation

### Method 1: Via Joomla Administrator

1. Download the template as a ZIP file
2. Log in to your Joomla administrator panel
3. Navigate to **System → Install → Extensions**
4. Click **Browse** and select the template ZIP file
5. Click **Upload & Install**
6. Navigate to **System → Site Templates**
7. Select **[template_name]** and click **Default** to activate

### Method 2: Manual Installation

1. Extract the template files
2. Upload the `tpl_[template_name]` folder to `/templates/` directory
3. Log in to Joomla administrator
4. Navigate to **System → Discover**
5. Click **Discover** button
6. Select the template and click **Install**
7. Set as default template

## Configuration

### Template Parameters

Access template parameters via **System → Site Templates → [template_name] → Options**

#### Logo Settings
- **Logo Image**: Upload your site logo
- **Logo Alt Text**: Alternative text for accessibility

#### Layout, Colors & Typography
The template uses a **fluid layout** by default. All styling is defined in the SCSS/CSS files. Edit `src/scss/main.scss` to customize:
- Container width (default: 100% fluid)
- Color scheme (primary, secondary, accent colors)
- Font families
- Spacing, borders, shadows, and more

## Module Positions

The template includes the following module positions:

### Header Area
- `navigation` - Main navigation menu (inside header, between logo and mobile toggle)

### Content Area
- `sidebar-left` - Left sidebar (250px)
- `sidebar-right` - Right sidebar (250px)
- `main-top` - Above main content (useful for hero sections, page headers, etc.)
- `main-bottom` - Below main content

### Footer Area
- `footer` - Main footer area

### System
- `debug` - Debug information (only visible when debug is enabled)

## Repository Structure

```
tpl_[template_name]/
├── src/                  # Template source files
│   ├── scss/
│   │   ├── main.scss         # Main stylesheet (source)
│   │   ├── custom.scss       # Custom user styles (source)
│   │   └── error.scss        # Error page specific styles (source)
│   ├── css/
│   │   ├── main.css          # Compiled from SCSS (base styles)
│   │   ├── custom.css        # Compiled from SCSS (depends on main.css)
│   │   └── error.css         # Compiled from SCSS (depends on main.css)
│   ├── js/                   # Folder for custom JavaScript
│   ├── language/
│   │   ├── en-GB/
│   │   │   ├── tpl_[template_name].ini
│   │   │   └── tpl_[template_name].sys.ini
│   │   └── nl-NL/
│   │       ├── tpl_[template_name].ini
│   │       └── tpl_[template_name].sys.ini
│   ├── images/               # Template images
│   ├── fonts/                # Custom fonts
│   ├── html/                 # Component overrides
│   ├── index.php             # Main template file
│   ├── error.php             # Error page template
│   ├── joomla.asset.json     # Web Asset Manager configuration
│   ├── templateDetails.xml   # Template manifest
│   ├── template_preview.png  # Preview image (300x225px)
│   └── template_thumbnail.png # Thumbnail (200x150px)
├── .gitignore            # Git ignore rules
├── README.md             # This file
├── INSTALLATION.md       # Installation guide
├── CONTRIBUTING.md       # Contribution guidelines
├── CHANGELOG.md          # Version history
├── LICENSE.txt           # License file
└── build.sh              # Build script for creating distribution package
```

## Customization

### SCSS/CSS Customization

The template uses **SCSS as the source** for all stylesheets. The SCSS files are in `src/scss/` and compile to `src/css/`.

**⚠️ Important:** Always edit the `.scss` files, not the `.css` files. The CSS files are automatically generated.

#### Recommended Workflow with Nova Editor

Nova editor has built-in SCSS compilation support:
1. Edit files in `src/scss/` (main.scss, custom.scss, error.scss)
2. Nova automatically compiles SCSS to CSS in the `src/css/` folder
3. Joomla loads the compiled CSS files

#### Custom Styles

Add your custom styles to `src/scss/custom.scss` - this file won't be overwritten during template updates.

The template uses CSS custom properties (variables) for easy theming (defined in `scss/main.scss`):

```css
:root {
    --color-primary: #007bff;
    --color-secondary: #6c757d;
    --color-accent: #28a745;
    --container-width: 1200px;
    --font-family: system-ui, sans-serif;
    /* ... and many more */
}
```

#### Without Nova Editor

If you're not using Nova:
- You can use any SCSS compiler (e.g., Dart Sass, VS Code extensions)
- Or edit the CSS files directly (but be aware they may be overwritten if SCSS is recompiled)

#### CSS File Structure

The template uses a modular CSS approach:
- **main.css** - Base styles with CSS variables, typography, layout, and common components
- **custom.css** - Your custom styles (depends on main.css for CSS variables)
- **error.css** - Error page specific styles (depends on main.css for CSS variables)

Dependencies are managed in `joomla.asset.json`, ensuring files load in the correct order.

### Component Overrides

Place your Joomla component overrides in the `src/html/` folder:

```
src/html/
├── com_content/
├── com_contact/
├── mod_menu/
└── ...
```

### JavaScript

The template includes **minimal JavaScript** for essential functionality:
- **Mobile menu toggle** - Handles the hamburger menu on mobile devices

The JavaScript is modular and loaded via the Web Asset Manager. Additional custom JavaScript can be added:
1. Place your `.js` files in the `src/js/` folder
2. Register them in `joomla.asset.json`
3. Load them in `index.php` using `$wa->useScript('your-asset-name')`

### Icons

The template does not load any icon library by default. If you need icons:
- **FontAwesome**: Use Joomla's built-in FontAwesome by adding `$wa->useStyle('fontawesome');` in `index.php`
- **Custom icons**: Add your own icon library through `joomla.asset.json` and load it as needed

### Web Asset Manager

The template uses Joomla's Web Asset Manager with a `joomla.asset.json` file for clean asset management. All CSS and JavaScript files are defined in this file with proper dependencies and attributes. This approach:
- Centralizes asset definitions
- Enables automatic version handling
- Manages dependencies correctly
- Improves code maintainability

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- iOS Safari (latest)
- Chrome Mobile (latest)

## Development

### Prerequisites
- Joomla 6.x
- PHP 8.1 or higher
- Modern web browser

### Building from Source

This template uses SCSS that compiles to CSS. With Nova editor, the SCSS compilation happens automatically. No additional build tools required.

### Creating a Distribution Package

Use the provided build script:

```bash
./build.sh
```

Or manually create a ZIP from the src directory:

```bash
cd src && zip -r ../tpl_[template_name].zip * -x "*.git*" "*.DS_Store" && cd ..
```

## Support

For issues, questions, or contributions:
- Email: [your-email@example.com]
- Website: [your-website-url]

## License

GNU General Public License version 2 or later.
See LICENSE.txt for details.

## Reference Documentation

See [TEMPLATE_REFERENCE.md](TEMPLATE_REFERENCE.md) for a comprehensive guide on using this template as a starting point for new projects. This document captures the minimal, performance-first philosophy and all key technical decisions.

## Credits

**Modern Joomla 6 Template**
Copyright © 2025 Gileba. All rights reserved.

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for version history.
