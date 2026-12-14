# Besta WordPress Theme

A modern block-based WordPress theme built with Full Site Editing (FSE).

## Features

- Full Site Editing support
- Modern block-based architecture
- Customizable theme.json
- Responsive design
- Custom block patterns
- Clean and semantic HTML
- Accessibility-ready
- Translation-ready

## Requirements

- WordPress 6.5 or higher
- PHP 7.4 or higher

## Installation

1. Upload the theme folder to `/wp-content/themes/`
2. Activate the theme through the 'Themes' menu in WordPress
3. Navigate to Appearance > Editor to customize your site

## Customization

### Theme.json

The `theme.json` file controls:
- Color palette
- Typography settings
- Spacing scale
- Layout settings
- Block styles

### Templates

Edit HTML templates in the `templates/` directory:
- `index.html` - Main blog page
- `single.html` - Single post
- `page.html` - Single page
- `archive.html` - Archive pages
- `search.html` - Search results
- `404.html` - Error page
- `blank.html` - Blank template

### Template Parts

Edit template parts in the `parts/` directory:
- `header.html` - Site header
- `footer.html` - Site footer

### Block Patterns

Custom block patterns are located in the `patterns/` directory.

## Development

### File Structure

```
besta/
├── assets/
│   ├── css/
│   │   ├── custom.css
│   │   └── editor-style.css
│   └── js/
│       └── custom.js
├── parts/
│   ├── header.html
│   └── footer.html
├── patterns/
│   ├── hero.php
│   └── call-to-action.php
├── templates/
│   ├── index.html
│   ├── single.html
│   ├── page.html
│   ├── archive.html
│   ├── search.html
│   ├── 404.html
│   └── blank.html
├── functions.php
├── index.php
├── style.css
├── theme.json
└── README.md
```

## Support

For support and documentation, visit the WordPress codex:
https://developer.wordpress.org/themes/block-themes/

## License

This theme is licensed under the GPL v2 or later.

## Credits

Built with love using WordPress Full Site Editing.
