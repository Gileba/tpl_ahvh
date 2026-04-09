# Contributing to [Template Name] Template

Thank you for your interest in contributing to this Joomla template!

## How to Contribute

### Reporting Issues

If you find a bug or have a feature request:

1. Check if the issue already exists in the issue tracker
2. If not, create a new issue with:
   - Clear, descriptive title
   - Detailed description of the problem or feature
   - Steps to reproduce (for bugs)
   - Expected vs actual behavior
   - Screenshots if applicable
   - Your environment (Joomla version, PHP version, browser, etc.)

### Submitting Changes

1. **Fork the Repository**
   - Create your own fork of the project

2. **Create a Branch**
   ```bash
   git checkout -b feature/your-feature-name
   ```
   or
   ```bash
   git checkout -b fix/your-bug-fix
   ```

3. **Make Your Changes**
   - Write clean, well-commented code
   - Follow the existing code style
   - Test your changes thoroughly

4. **Commit Your Changes**
   ```bash
   git commit -m "Add feature: description of your feature"
   ```
   or
   ```bash
   git commit -m "Fix: description of the bug fix"
   ```

5. **Push to Your Fork**
   ```bash
   git push origin feature/your-feature-name
   ```

6. **Submit a Pull Request**
   - Provide a clear description of your changes
   - Reference any related issues

## Code Style Guidelines

### PHP

- Follow [Joomla Coding Standards](https://developer.joomla.org/coding-standards.html)
- Use meaningful variable and function names
- Add PHPDoc comments for functions and classes
- Use proper indentation (4 spaces, no tabs)

### CSS

- Use CSS custom properties for colors and common values
- Follow BEM methodology for class naming where appropriate
- Mobile-first approach for responsive design
- Comment sections clearly
- Group related properties together

### JavaScript

- Use ES6+ features where appropriate
- Use meaningful variable and function names
- Add comments for complex logic
- Use strict mode (`'use strict';`)
- Follow consistent indentation (4 spaces)

## Testing

Before submitting a pull request:

1. Test on multiple browsers (Chrome, Firefox, Safari, Edge)
2. Test responsive behavior on mobile devices
3. Verify no console errors
4. Check for accessibility issues
5. Clear cache and verify changes work on a fresh install

## Documentation

When adding new features:

- Update README.md if necessary
- Update CHANGELOG.md with your changes
- Add inline code comments for complex logic
- Update language files if adding new strings

## Language Translations

To add a new language:

1. Create a new folder in `language/` (e.g., `fr-FR` for French)
2. Copy the English files from `language/en-GB/`
3. Translate all strings
4. Test thoroughly
5. Submit a pull request

## Questions?

If you have questions about contributing:
- Email: [your-email@example.com]
- Website: [your-website-url]

## Code of Conduct

Please be respectful and constructive in all interactions. We're all here to make this template better!

## License

By contributing, you agree that your contributions will be licensed under the GNU General Public License v2 or later.

