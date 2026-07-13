# Contributing to Boyka

First off, thank you for considering contributing to Boyka. It's people like you that make Boyka such a great tool.

## Code of Conduct

This project and everyone participating in it is governed by our [Code of Conduct](CODE_OF_CONDUCT.md). By participating, you are expected to uphold this code.

## How Can I Contribute?

### Reporting Bugs

Before creating bug reports, please check the issue tracker to avoid duplicates. When you create a bug report, include as many details as possible:

- **Use a clear and descriptive title**
- **Describe the exact steps to reproduce the bug**
- **Provide specific examples** (e.g., PHP error messages, SQL queries)
- **Describe the behavior you observed vs what you expected**
- **Include screenshots if possible**
- **Environment details** (PHP version, MySQL version, web server)

### Suggesting Enhancements

Enhancement suggestions are tracked as GitHub issues. When creating one:

- **Use a clear and descriptive title**
- **Provide a step-by-step description of the suggested enhancement**
- **Explain why this enhancement would be useful**
- **List any alternative solutions you've considered**

### Pull Requests

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Pull Request Guidelines

- Follow the existing code style (PSR-12 for PHP, standard JS conventions)
- Update the README.md with details of changes if needed
- Update the CHANGELOG.md with your changes
- The PR should work on PHP 8.0+
- Keep your changes as focused as possible
- Include comments explaining complex logic
- Update or add documentation as needed

### Development Setup

```bash
# Clone your fork
git clone https://github.com/your-username/boyka.git
cd boyka

# Copy environment config
cp .env.example .env

# Edit .env with your database credentials
# Import database schema
mysql -u root -p boyka < database/schema.sql

# Start development server
php -S localhost:8000
```

### Security Issues

Please do not report security vulnerabilities through public GitHub issues. Instead, refer to our [SECURITY.md](SECURITY.md) for responsible disclosure procedures.

## Style Guides

### PHP Code

- Use `declare(strict_types=1)` for new files
- Use prepared statements for all database queries
- Escape all output with `htmlspecialchars()`
- Follow PSR-12 coding standards where practical

### JavaScript Code

- Use `const` and `let` instead of `var`
- Use semantic variable names
- Comment complex logic
- Use jQuery for DOM manipulation (project convention)

### CSS

- Prefer classes over inline styles
- Use consistent spacing and indentation
- Follow Bootstrap 4 conventions

## Issue and Pull Request Labels

| Label | Description |
|-------|-------------|
| `bug` | Something isn't working |
| `enhancement` | New feature or request |
| `documentation` | Improvements to documentation |
| `good-first-issue` | Good for newcomers |
| `help-wanted` | Extra attention needed |
| `security` | Security-related issue |

Thank you for contributing!
