# Installation Guide

## [Template Name] Joomla 6 Template

### Prerequisites

Before installing, ensure you have:
- Joomla 6.x installed and running
- PHP 8.1 or higher
- Administrator access to your Joomla installation

### Installation Steps

#### Option 1: Install via Joomla Administrator (Recommended)

1. **Prepare the Template Package**
   - Download the pre-built `tpl_[template_name].zip` file
   - Or build it yourself using `./build.sh` from the repository root
   - Ensure the ZIP contains all template files from the `src/` directory

2. **Access Joomla Administrator**
   - Navigate to your Joomla admin panel (e.g., `https://yourdomain.com/administrator`)
   - Log in with your administrator credentials

3. **Install the Template**
   - Go to **System → Install → Extensions**
   - Click the **Upload Package File** tab
   - Click **Browse** and select the `tpl_[template_name].zip` file
   - Click **Upload & Install**
   - Wait for the confirmation message

4. **Set as Default Template**
   - Navigate to **System → Site Templates**
   - Find **[template_name]** in the list
   - Click on the template name
   - Click the **Default** button (yellow star icon)

#### Option 2: Manual Installation via FTP

1. **Upload Template Files**
   - Connect to your server via FTP/SFTP
   - Navigate to `/templates/` directory
   - Create a new folder named `tpl_[template_name]`
   - Upload all files from the repository's `src/` directory into `/templates/tpl_[template_name]/`
   - Ensure all files and folders are transferred correctly

2. **Discover and Install**
   - Log in to Joomla administrator
   - Go to **System → Discover**
   - Click the **Discover** button
   - Find **[template_name]** in the list
   - Select it and click **Install**

3. **Set as Default**
   - Go to **System → Site Templates**
   - Find **[template_name]** and click on it
   - Click the **Default** button

### Post-Installation Configuration

#### 1. Configure Template Parameters

- Go to **System → Site Templates → [template_name]**
- Click **Options** or the template name to edit parameters
- Configure:
  - Logo settings
  - Color scheme
  - Layout options
  - Typography
  - Footer text

#### 2. Assign Modules to Positions

- Go to **Content → Site Modules**
- For each module, select appropriate positions:
  - Main menu → `navigation`
  - Search → `header`
  - Login → `header` or `sidebar-right`
  - Footer modules → `footer`
  - etc.

#### 3. Create Preview Images (Optional)

For better template management:
- Create `template_preview.png` (300x225px)
- Create `template_thumbnail.png` (200x150px)
- Upload to `/templates/tpl_[template_name]/` directory
- (Replace the .placeholder files in the `src/` directory if building from source)

### Verification

1. **Check Frontend**
   - Visit your site's homepage
   - Verify the template is loading correctly
   - Check responsive behavior on mobile devices

2. **Test Module Positions**
   - Enable **Preview Module Positions**:
     - Add `?tp=1` to your site URL (e.g., `https://yourdomain.com/?tp=1`)
   - Verify all module positions are displaying correctly

3. **Review Console for Errors**
   - Open browser developer tools (F12)
   - Check console for JavaScript errors
   - Check network tab for missing resources

### Troubleshooting

#### Template Not Appearing After Installation

**Problem**: Template doesn't show up in the templates list

**Solutions**:
- Clear Joomla cache: **System → Clear Cache**
- Use Discover feature: **System → Discover → Discover**
- Check file permissions (folders: 755, files: 644)
- Verify `templateDetails.xml` is present and valid

#### Styling Issues

**Problem**: CSS not loading or styles broken

**Solutions**:
- Clear browser cache (Ctrl/Cmd + Shift + R)
- Clear Joomla cache: **System → Clear Cache**
- Check if CSS files are accessible (check file permissions)
- Verify web server is serving CSS files correctly

#### Module Positions Not Working

**Problem**: Modules not appearing in assigned positions

**Solutions**:
- Verify position names match `templateDetails.xml`
- Check if modules are published
- Ensure modules are assigned to the correct menu items
- Use `?tp=1` to preview available positions

#### JavaScript Not Working

**Problem**: Mobile menu or other JS features not functioning

**Solutions**:
- Check browser console for JavaScript errors
- Ensure jQuery conflicts are resolved
- Clear browser cache
- Verify `main.js` is loading correctly

### Uninstallation

If you need to remove the template:

1. **Set Another Template as Default**
   - You cannot uninstall the active template
   - Go to **System → Site Templates**
   - Set a different template as default

2. **Uninstall the Template**
   - Go to **System → Manage → Extensions**
   - Find **[template_name]** in the list
   - Select it and click **Uninstall**

**Note**: Uninstalling will delete all template files. Backup any customizations first!

### Getting Help

If you encounter issues:
- Email: [your-email@example.com]
- Website: [your-website-url]
- Check the main README.md for additional information

### Next Steps

After installation:
1. Configure template parameters
2. Customize colors and branding
3. Assign modules to appropriate positions
4. Test on multiple devices and browsers
5. Customize CSS in `css/custom.css` as needed
6. Add your logo and branding elements

