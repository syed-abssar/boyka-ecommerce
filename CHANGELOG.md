# Changelog

## [1.0.0] - 2025-07-14

### Added
- Initial public release of Boyka ecommerce platform
- Product catalog with categories: Men Jackets, Women Jackets, Bags, Gloves
- Product detail pages with image gallery, size/color/fabric selection
- Shopping cart with localStorage persistence and server-side sync
- Checkout flow with billing details, order summary, and payment method selection
- User authentication (login/register) with bcrypt password hashing
- Order history with detailed order view
- Admin dashboard for product CRUD operations
- Admin image upload with preview and management
- Custom jacket order form with measurement conversion (inches/cm)
- Product filtering by size and color
- Product sorting (name, price, relevance)
- Grid and list view modes
- Mobile-responsive design (Bootstrap 4)
- Security: prepared statements for database queries, XSS protection via htmlspecialchars
- Environment-based configuration via `.env` file
