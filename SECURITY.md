# Security Policy

## Supported Versions

We currently support the latest stable release with security updates.

| Version | Supported |
|---------|-----------|
| 1.0.x   | ✅ |

## Reporting a Vulnerability

We take the security of Boyka seriously. If you believe you have found a
security vulnerability, please **do not** report it through a public GitHub
issue.

Instead, send a detailed report to: **contact@example.com**

### What to include:

- Type of vulnerability
- Full path to affected file(s)
- Step-by-step reproduction instructions
- Proof of concept if available
- Your recommended fix (if any)

### What to expect:

- **Acknowledgement** within 48 hours
- **Validation** within 5 business days
- **Fix timeline** shared within 10 business days
- **Public disclosure** after fix is released

We will keep you informed throughout the process and give credit for
responsible disclosure (unless you prefer to remain anonymous).

## Security Best Practices for Deployment

1. **Never commit `.env` files** to version control
2. **Use strong database credentials** — never use default `root` with no password
3. **Enable HTTPS** in production
4. **Set strong session cookie parameters** in `php.ini`:
   ```ini
   session.cookie_httponly = 1
   session.cookie_secure = 1
   session.use_strict_mode = 1
   ```
5. **Keep PHP and MySQL updated** with latest security patches
6. **Regularly audit** `admin/` access logs
7. **Use `.htaccess`** to protect sensitive directories:
   ```
   <Directory "admin/">
       Require all denied
   </Directory>
   ```

## Known Security Considerations

This project uses the following security measures:

- Prepared statements for all database queries (mitigates SQL injection)
- `htmlspecialchars()` for output escaping (mitigates XSS)
- `password_hash()` with bcrypt for credential storage
- Session-based authentication with `session_regenerate_id()` on login
- MIME type validation for image uploads
- `random_bytes()` for secure file naming
- Input validation on server-side checkout processing

### Immediate Recommendations

1. Move `config.php` outside the web root in production
2. Add CSRF tokens to all forms
3. Implement rate limiting on login endpoint
4. Add proper `.htaccess` rules to block directory listing
