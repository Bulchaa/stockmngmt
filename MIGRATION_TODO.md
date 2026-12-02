# ERP Qubeteck - Migration & Implementation TODO List

**Version:** 2.0.0  
**Date:** 2026-12-02  
**Migration File:** `migrations/001_complete_erp_upgrade.sql`

---

## 📋 Pre-Migration Checklist

### Before Running Migration
- [ ] **Backup current database** - `mysqldump -u root -p stock > backup_$(date +%F).sql`
- [ ] **Commit current code to Git** - `git add -A && git commit -m "Pre-migration backup"`
- [ ] **Tag release** - `git tag v1.0-pre-migration`
- [ ] **Verify PHP version** - PHP 7.4+ required for JSON columns
- [ ] **Verify MySQL version** - MySQL 5.7+ or MariaDB 10.2+ for JSON support
- [ ] **Test migration on staging** - Run on copy of production data first

### Migration Execution
- [ ] Run migration: `mysql -u root -p stock < migrations/001_complete_erp_upgrade.sql`
- [ ] Verify all tables created: `SHOW TABLES;`
- [ ] Verify views created: `SHOW FULL TABLES WHERE Table_type = 'VIEW';`
- [ ] Verify triggers/functions: `SHOW TRIGGERS; SHOW FUNCTION STATUS;`
- [ ] Check foreign keys: `SELECT * FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_TYPE = 'FOREIGN KEY';`
- [ ] Verify seed data inserted: `SELECT * FROM product_types; SELECT * FROM accounts LIMIT 5;`

---

## 🏗️ Phase 1: Foundation & Credit Sales (Week 1-2)

### Database ✅ (Done via migration)
- [x] `customer_credits` table
- [x] `credit_payments` table
- [x] `product_types`, `product_attributes`, `product_attribute_values`
- [x] `product_bundle_items`, `order_item_attributes`
- [x] `accounts`, `journal_entries`, `journal_lines`
- [x] `stock_movements`, `stock_alerts`
- [x] `notification_templates`, `notification_logs`, `scheduled_notifications`
- [x] `system_settings`, `audit_logs`, `report_definitions`
- [x] Views: `v_customer_credit_summary`, `v_product_performance`, `v_daily_sales`, `v_inventory_valuation`, `v_credit_aging`
- [x] Triggers for auto-credit creation, stock movements, audit logs
- [x] Stored procedures for journal posting, credit status, stock alerts
- [x] **Removed SMS columns from `company` table** (`sms_enabled`, `sms_token`, `sms_shortcode`)
- [x] **Added SMS backend settings to `system_settings`** (`sms_provider`, `sms_enabled`, `sms_geezsms_token`, `sms_geezsms_shortcode`, `sms_geezsms_api_url`, `sms_default_sender`)

### Models (New)
- [ ] `application/models/Model_customer_credits.php` - Credit CRUD, payments, aging
- [ ] `application/models/Model_product_types.php` - Product types & attributes
- [ ] `application/models/Model_stock_movements.php` - Stock audit trail
- [ ] `application/models/Model_notifications.php` - SMS/email notifications
- [ ] `application/models/Model_gl_posting.php` - General ledger posting engine
- [ ] `application/models/Model_reports.php` - Enhanced reporting methods

### Models (Update Existing)
- [ ] `Model_orders.php` - Add credit creation, transaction wrapping, GL posting
- [ ] `Model_products.php` - Add product types, attributes, bundles, price calculation
- [ ] `Model_customers.php` - Add credit summary, transaction history, statements
- [ ] `Model_company.php` - Add notification settings

### Libraries (New)
- [ ] `application/libraries/GL_Posting.php` - Double-entry posting engine
- [ ] `application/libraries/Notifications.php` - SMS/email notification handler
- [ ] `application/libraries/POS_Helper.php` - POS utilities (barcode, receipt, payments)

### Libraries (Update) - SMS Backend Migration
- [ ] `application/libraries/Geezsms.php` - **Refactor to read config from ENV/system_settings only**
  - Remove dynamic `config->set_item()` calls from controllers
  - Read token/shortcode from `getenv('GEEZSMS_TOKEN')` or `system_settings`
  - Remove SMS fields from Company configuration UI
  - Update `send_test_sms` endpoint to use backend config only

### Controllers (New)
- [ ] `application/controllers/Credits.php` - Credit list, view, payment, aging report
- [ ] `application/controllers/Reports.php` - Enhanced reports (sales, inventory, financial)
- [ ] `application/controllers/API.php` - API base for mobile/PWA

### Controllers (Update)
- [ ] `Orders.php` - Credit creation on partial payment, attribute handling
- [ ] `Products.php` - Product type selector, dynamic attributes, bundles
- [ ] `Customers.php` - Credit tab, transaction history, statements
- [ ] `Dashboard.php` - Credit KPIs, stock alerts, overdue counts
- [ ] `Configuration.php` - **Remove SMS handling from company update**
  - Remove `sms_enabled`, `sms_token`, `sms_shortcode` from validation/update
  - Update `send_test_sms` to use backend config only

### Views (New)
- [ ] `application/views/credits/index.php` - Credit list with DataTables
- [ ] `application/views/credits/view.php` - Credit detail + payment history
- [ ] `application/views/credits/payment.php` - Record payment form
- [ ] `application/views/credits/aging.php` - Aging report with buckets
- [ ] `application/views/products/create.php` - Dynamic attributes UI
- [ ] `application/views/products/edit.php` - Dynamic attributes UI
- [ ] `application/views/products/bundles.php` - Bundle builder
- [ ] `application/views/products/stock_alerts.php` - Stock alerts dashboard
- [ ] `application/views/reports/sales_performance.php` - Sales charts
- [ ] `application/views/reports/inventory_valuation.php` - Inventory report
- [ ] `application/views/reports/financial_statements.php` - P&L, BS, TB
- [ ] `application/views/customers/view.php` - Enhanced with credits tab

### Views (Update)
- [ ] `application/views/orders/create.php` - Partial payment → credit creation
- [ ] `application/views/orders/edit.php` - Attribute selections per line
- [ ] `application/views/dashboard.php` - Add credit KPIs, stock alerts
- [ ] `application/views/configuration/partials/company.php` - **Remove SMS Settings section**
  - Remove Enable SMS dropdown, API Token, Shortcode ID fields
  - Remove "Send Test SMS" button and test fields
  - Keep only Company Information fields

---

## 🏗️ Phase 2: Product Types & Attributes (Week 3)

### Core Features
- [ ] Product Type management (CRUD in admin)
- [ ] Attribute management per type (select, text, number, etc.)
- [ ] Attribute value management with price adjustments
- [ ] Dynamic attribute rendering in product create/edit
- [ ] Real-time price calculation via AJAX
- [ ] Attribute selections stored in `orders_item.attribute_selections`
- [ ] Order item attributes table for reporting

### Bundle Management
- [ ] Bundle product type (`is_bundle = 1`)
- [ ] Bundle builder UI (drag-drop or table)
- [ ] Bundle pricing (sum of components or fixed)
- [ ] Bundle explosion on order (create component lines)
- [ ] Inventory deduction for bundle components

---

## 🏗️ Phase 3: General Ledger & Accounting (Week 4)

### Chart of Accounts
- [ ] Account CRUD with hierarchy (parent/child)
- [ ] Account types: asset, liability, equity, revenue, expense
- [ ] Control accounts (no direct posting)
- [ ] Opening balances per fiscal year

### Journal Engine
- [ ] `GL_Posting` library with `post()` method
- [ ] Validation: balanced entries, valid accounts, posted status
- [ ] Auto-posting rules:
  - POS Sale: DR Cash/AR, CR Revenue, CR VAT, CR Service, DR COGS, CR Inventory
  - Credit Created: DR AR, CR Revenue
  - Credit Payment: DR Cash/Bank, CR AR
  - Stock Sale: DR COGS, CR Inventory
  - Purchase: DR Inventory/Expense, CR Cash/AP
- [ ] Journal entry list with filters
- [ ] Drill-down from TB to journal lines

### Financial Reports
- [ ] Trial Balance (with date range)
- [ ] Profit & Loss (with comparative periods)
- [ ] Balance Sheet
- [ ] General Ledger (account detail)
- [ ] Cash Flow Statement (indirect method)

---

## 🏗️ Phase 4: Inventory & Stock Management (Week 5)

### Stock Movements
- [ ] Automatic movement on sale, return, adjustment
- [ ] Manual stock adjustment UI
- [ ] Inter-store transfers
- [ ] FIFO cost layers (batch_no tracking)
- [ ] Moving average cost calculation
- [ ] Stock valuation report (FIFO / Weighted Avg)

### Stock Alerts
- [ ] Low stock detection (cron + trigger)
- [ ] Alert dashboard with acknowledge/resolve
- [ ] SMS/Email notifications to configured users
- [ ] Reorder suggestion report

### Inventory Reports
- [ ] Stock on hand by store
- [ ] Stock valuation
- [ ] Slow moving / dead stock
- [ ] Reorder list

---

## 🏗️ Phase 5: Credit Management & Collections (Week 6)

### Credit Operations
- [ ] Credit dashboard (total outstanding, overdue, aging)
- [ ] Customer statement generation
- [ ] Payment allocation (oldest first)
- [ ] Partial payments
- [ ] Credit write-off with approval
- [ ] Credit limit enforcement on new orders

### Collections
- [ ] Aging report (Current, 1-30, 31-60, 61-90, 90+)
- [ ] Automated SMS reminders (3 days before due)
- [ ] Automated overdue notices (1, 7, 14, 30 days overdue)
- [ ] Promise-to-pay tracking
- [ ] Collection calls log

### Customer Portal (Future)
- [ ] Customer self-service: view credits, make payments
- [ ] Payment link generation (Telebirr/Chapa)

---

## 🏗️ Phase 6: POS Enhancement (Week 7)

### POS Interface
- [ ] Full-screen touch-optimized layout
- [ ] Barcode scanner support (QuaggaJS / HTML5 Barcode API)
- [ ] Quick product search (type-ahead)
- [ ] Customer lookup (phone/name)
- [ ] Attribute selection modal for configurable products
- [ ] Bundle selection with component preview
- [ ] Multiple payment methods (Cash, Card, Telebirr, Bank, Mixed)
- [ ] Change calculation
- [ ] Receipt printing (ESC/POS thermal 80mm)
- [ ] Offline mode (service worker + IndexedDB)

### POS Features
- [ ] Hold/recall orders
- [ ] Discount by line or total (with permission)
- [ ] Refund/return processing
- [ ] Shift open/close with cash count
- [ ] X/Z reports

---

## 🏗️ Phase 7: Mobile-First UI & UX (Week 8)

### Tabler Integration
- [ ] Replace AdminLTE with Tabler (Bootstrap 5)
- [ ] Responsive sidebar (drawer on mobile)
- [ ] Bottom navigation on mobile
- [ ] Touch-friendly tables (horizontal scroll, card view)
- [ ] PWA manifest + service worker
- [ ] Offline caching for POS

### UX Improvements
- [ ] Tooltips on all form fields
- [ ] Guided tours for key workflows (Intro.js)
- [ ] Keyboard shortcuts
- [ ] Dark mode toggle
- [ ] RTL support for Amharic/Oromo
- [ ] Loading states / skeleton screens

### Accessibility
- [ ] ARIA labels
- [ ] Focus management
- [ ] Color contrast compliance
- [ ] Screen reader testing

---

## 🏗️ Phase 8: Reporting & Analytics (Week 9-10)

### Dashboard Widgets
- [ ] KPI cards (revenue, orders, credits, stock alerts)
- [ ] Sales trend chart (Chart.js - last 30 days)
- [ ] Payment method breakdown (doughnut)
- [ ] Top products (bar chart)
- [ ] Credit aging summary
- [ ] Low stock alerts

### Role-Based Dashboards
- [ ] **Admin**: Full overview + system health
- [ ] **Manager**: Sales, credits, inventory, team performance
- [ ] **Cashier**: POS, today's sales, credits due
- [ ] **Accountant**: GL, TB, P&L, BS, AR/AP aging
- [ ] **Store Keeper**: Stock alerts, transfers, adjustments

### Report Builder
- [ ] Saved report definitions
- [ ] Parameterized reports (date range, customer, product, etc.)
- [ ] Chart configuration per report
- [ ] Scheduled email reports (cron)
- [ ] Export: CSV, Excel, PDF

---

## 🏗️ Phase 9: Notifications & Automation (Week 11)

### SMS/Email Engine
- [ ] Template system with variables
- [ ] GeeSMS integration (existing)
- [ ] SMTP email integration
- [ ] Queue system (scheduled_notifications table)
- [ ] Retry logic with exponential backoff
- [ ] Delivery tracking

### Automated Workflows
- [ ] Daily credit reminders (cron 8 AM)
- [ ] Daily overdue notices (cron 9 AM)
- [ ] Hourly stock alert checks
- [ ] Daily sales summary email (cron 6 PM)
- [ ] Weekly aging report to management
- [ ] Monthly financial statements

---

## 🏗️ Phase 10: Testing & Deployment (Week 12)

### Testing
- [ ] Unit tests for GL posting, credit calculations
- [ ] Integration tests: order → credit → payment → GL
- [ ] POS flow testing (barcode, payments, receipt)
- [ ] Mobile responsiveness testing
- [ ] Load testing (concurrent POS users)
- [ ] Security audit (SQL injection, XSS, auth)

### Data Migration
- [ ] Migrate existing `paid_status=0` orders to credits
- [ ] Set opening account balances
- [ ] Import product types for existing products
- [ ] Set reorder points for inventory items

### Deployment
- [ ] Production server setup (PHP 8.1+, MySQL 8, Nginx)
- [ ] SSL certificate
- [ ] Cron jobs configuration
- [ ] Log rotation
- [ ] Backup strategy (daily DB, weekly files)
- [ ] Monitoring (uptime, disk, errors)

### Training & Documentation
- [ ] User manual (PDF + video)
- [ ] Admin guide
- [ ] POS quick reference card
- [ ] Accounting integration guide
- [ ] API documentation

---

## 🔧 Technical Debt & Refactoring (Ongoing)

### Code Quality
- [ ] Enable Composer autoloading (PSR-4)
- [ ] Add PHPStan static analysis
- [ ] Add CodeSniffer (PSR-12)
- [ ] Extract service classes from controllers
- [ ] Repository pattern for models
- [ ] Dependency injection container

### Database
- [ ] Add missing foreign keys (after data cleanup)
- [ ] Partition large tables (audit_logs, stock_movements)
- [ ] Read replicas for reporting
- [ ] Archive old orders (>2 years)

### Performance
- [ ] Redis for session/cache
- [ ] Query optimization (EXPLAIN ANALYZE)
- [ ] Materialized views for heavy reports
- [ ] CDN for assets

---

## 📦 Git Workflow

### Branch Strategy
```
main (production)
  └── develop (staging)
       ├── feature/credit-sales
       ├── feature/product-attributes
       ├── feature/gl-accounting
       ├── feature/pos-enhancement
       └── feature/mobile-ui
```

### Commit Convention
```
feat: add credit sales module
fix: correct stock deduction on return
refactor: extract GL posting to library
docs: update API documentation
test: add unit tests for credit aging
chore: update composer dependencies
```

### Release Checklist
- [ ] All tests pass
- [ ] Migration tested on staging
- [ ] Database backup verified
- [ ] Changelog updated
- [ ] Version tag created
- [ ] Deployment script ready
- [ ] Rollback plan documented

---

## 🚀 Quick Wins (Do First - This Week)

| # | Task | Effort | Impact |
|---|------|--------|--------|
| 1 | Run migration on staging | 30 min | Unblocks all features |
| 2 | Add `credit_id` to order create | 2 hrs | Enables credit tracking |
| 3 | Create `Credits` controller + list view | 4 hrs | Core credit management |
| 4 | Add payment recording to credit | 3 hrs | Closes credit loop |
| 5 | Enable Tabler CSS via CDN | 1 hr | Instant mobile UI |
| 6 | Add credit KPIs to dashboard | 2 hrs | Visibility |
| 7 | Configure cron for reminders | 1 hr | Automation |
| 8 | Add product type field to products | 2 hrs | Foundation for attributes |
| 9 | **Move SMS config to backend** | 2 hrs | **Security: remove secrets from UI/DB** |
| 10 | Update Geezsms library for ENV config | 1 hr | No more DB-stored tokens |
| 11 | Remove SMS fields from Configuration UI | 1 hr | Clean UI, secure credentials |

---

## 📝 Notes & Decisions

### Key Architectural Decisions
1. **No interest on credits** - Per requirements, credit sales are interest-free
2. **Control accounts in GL** - AR (1100), Inventory (1200), AP (2000), COGS (5000) are control accounts
3. **FIFO via batch_no** - Stock movements track batch for FIFO valuation
4. **JSON for flexibility** - Product attributes, bundle config, order item attributes use JSON
5. **Triggers for automation** - Credit creation, stock movements, audit logs via DB triggers
6. **Tabler via CDN** - No build step, works with CI3, mobile-first

### Assumptions
- PHP 7.4+ with `json` extension
- MySQL 5.7+ / MariaDB 10.2+ for JSON support
- GeeSMS for SMS (existing integration)
- Thermal receipt printer (ESC/POS)
- Barcode scanner acts as keyboard input

### Risks & Mitigations
| Risk | Likelihood | Impact | Mitigation |
|------|------------|--------|------------|
| Migration fails on production data | Medium | High | Test on copy first; backup; run in transaction |
| GL posting bugs | Medium | High | Comprehensive unit tests; double-entry validation |
| POS offline sync conflicts | Low | Medium | Last-write-wins with timestamp; manual resolution |
| Performance on large datasets | Medium | Medium | Indexes added; pagination; materialized views |

---

## ✅ Definition of Done per Phase

A phase is complete when:
- [ ] All TODO items checked
- [ ] Code reviewed (self or peer)
- [ ] Tested on staging with production-like data
- [ ] No critical bugs
- [ ] Documentation updated
- [ ] Merged to `develop` branch

---

## 📞 Support Contacts

| Role | Name | Contact |
|------|------|---------|
| Technical Lead | - | - |
| Database Admin | - | - |
| Business Owner | - | - |
| End User Trainer | - | - |

---

*Last Updated: 2026-12-02*  
*Next Review: After Phase 1 completion*