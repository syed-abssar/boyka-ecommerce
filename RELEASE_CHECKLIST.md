# Release Checklist — Boyka v1.0.0

Use this checklist to verify the repository is ready for public GitHub release.

## Pre-Release

- [x] All secrets removed from source code
- [x] Database credentials moved to `.env` / environment variables
- [x] Real PII (phone numbers, emails, addresses) replaced with placeholders
- [x] `.env` file added to `.gitignore`
- [x] `.env.example` created for reference
- [x] No API keys or tokens in source
- [x] No database dumps in repository
- [x] No backup files (*.bak, *.orig)
- [x] No IDE/editor configuration (.vscode, .idea)
- [x] No OS files (.DS_Store, Thumbs.db)

## Code Quality

- [x] Test/debug files removed (6 files deleted)
- [x] Dead code removed (product-details2.php)
- [x] Demo template artifacts removed (error404.html)
- [x] HTTrack scraping comments removed from all files
- [x] SQL injection vulnerabilities patched
- [x] Missing session_start() calls fixed
- [x] Undefined variable bugs fixed
- [x] Inline documentation improved
- [x] Database schema provided

## Repository Setup

- [x] `README.md` completed with all sections
- [x] `LICENSE` file added (MIT)
- [x] `.gitignore` verified for tech stack
- [x] `CHANGELOG.md` initialized
- [x] `CONTRIBUTING.md` created
- [x] `CODE_OF_CONDUCT.md` created
- [x] `SECURITY.md` created
- [x] Issue templates created (bug, feature, question)
- [x] Pull request template created
- [x] `FUNDING.yml` added

## GitHub Configuration

- [ ] Repository description finalized
- [ ] Repository topics added
- [ ] GitHub Pages / website configured (if applicable)
- [ ] Branch protection rules set
- [ ] Default branch named `main`

## Before Publishing

- [ ] Add actual screenshots to `assets/images/screenshots/`
- [ ] Update README screenshot paths with real images
- [ ] Verify all internal links work (no 404s)
- [ ] Test installation from scratch (clean clone)
- [ ] Test database migration with schema.sql
- [ ] Test admin login and CRUD operations
- [ ] Test checkout flow end-to-end
- [ ] Verify PHP 8.x compatibility
- [ ] Verify MySQL 8.0 compatibility
- [ ] Create first Git tag (`v1.0.0`)
- [ ] Run `git status` — confirm no unintended files
- [ ] Run a final test of the entire application

## Post-Release

- [ ] Tag the release: `git tag -a v1.0.0 -m "Initial public release"`
- [ ] Push tag: `git push origin v1.0.0`
- [ ] Create GitHub Release with release notes
- [ ] Publish to appropriate channels
- [ ] Monitor issues and feedback

## Security (Post-Release)

- [ ] Add CSRF protection to all forms
- [ ] Add rate limiting to login endpoint
- [ ] Add `.htaccess` rules to protect sensitive directories
- [ ] Consider moving `config.php` outside web root
- [ ] Enable HTTPS on production deployment
- [ ] Set secure session cookie parameters

---

## Verification Commands

```bash
# Check for any remaining secrets
git grep -n "password\|secret\|api_key\|token" -- '*.php' '*.js' '*.html' '*.json'

# Check for remaining HTTrack comments
git grep -n "Mirrored from\|HTTrack"

# List all files to ensure nothing unwanted is included
git ls-files

# Check for unresolved variables
grep -rn '\$id\b' --include="*.php" | grep -v "p\[.id" | grep -v "product_id"

# Verify .gitignore is working
git status
```

---

**Ready for release when all items above are verified.**
