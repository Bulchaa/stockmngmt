# SOORA ERP — Printing & Related Jobs Management System

> **Project vision:** Rebuild SOORA as a modern, attractive, secure ERP for a printing and related-jobs company. The platform must connect customer orders, quotations, POS sales, printing-job production, inventory and materials, customer advances and credit balances, payments, delivery, and management reporting.

## 1. Project Overview

SOORA is not only a retail POS. It is an integrated business-management platform for a company that accepts printing and related-service jobs, sells ready-made products through POS, manages materials and stock, tracks production work across departments, and collects customer payments.

The new system must support two main types of business activity:

1. **Printing and service jobs:** A customer requests a job such as printing, design, copying, banners, business cards, books, forms, stickers, or other company-defined services. The company prepares a quotation, receives an advance payment where applicable, assigns work to departments, tracks production, and delivers the finished job.
2. **POS sales:** Staff sell available products or services directly at a sales counter, record payment, and issue a receipt.

The system must also support customers who pay only part of an order amount on the order date and pay the remaining balance later. This is **customer credit / accounts receivable arising from a sale**, not a separate cash-loan business. SOORA must not create a standalone cash-loan module unless the company later confirms that it offers actual cash loans.

The application should be responsive on desktop, tablet, and mobile browsers. Its interface should be modern and practical for busy departments: clear navigation, quick search, concise forms, operational work queues, readable tables, visual job statuses, dashboards, and print-friendly documents.

## 2. Main Business Objectives

- Manage the complete customer enquiry → quotation → order → advance payment → production → quality check → delivery → final payment workflow.
- Run counter POS sales independently of longer printing jobs while sharing products, customers, stock, payments, and reporting.
- Track each printing job through the departments and employees responsible for it.
- Calculate job prices from configurable service rates, dimensions, quantities, materials, finishing, and additional charges.
- Track raw materials and finished products, stock consumption, wastage, and replenishment.
- Accept full payments, advance payments, and later installment payments against customer orders.
- Track outstanding customer balances as receivables, not as a separate cash-loan portfolio.
- Support cash, bank transfer, mobile transfer, and Telebirr, subject to provider availability and verification.
- Print receipts, quotations, job cards, invoices, delivery notes, and reports.
- Provide reliable financial, sales, production, inventory, customer-balance, and management reports.
- Enforce department-specific and action-specific permissions.
- Preserve an auditable history of order, production, stock, and payment changes.

## 3. Business Structure and Department Workspaces

Each department should have a focused workspace showing the work assigned to that team. Departments share one central database and one order/job record; they must not create disconnected copies of the same customer or order.

Suggested departments and responsibilities:

| Department / workspace | Main responsibilities |
|---|---|
| Reception / Customer Service | Register customers, receive enquiries, capture job requirements, create quotations and orders |
| Sales | Prepare prices, confirm orders, manage customer communication and follow-ups |
| POS / Cashier | Process counter sales, receive payments, manage cash shifts and print receipts |
| Design | Receive design tasks, upload proofs, revise artwork, record customer approval |
| Pre-press | Prepare files, impose pages, check sizes, colours, resolution and print readiness |
| Printing / Production | Schedule and execute printing jobs, record machine/work progress and material usage |
| Finishing | Cutting, binding, lamination, folding, stitching, packaging and other finishing tasks |
| Quality Control | Inspect completed work, record defects/rework and approve jobs for delivery |
| Inventory / Store | Manage paper, ink, toner, plates, consumables, finished goods, stock movements and purchasing |
| Delivery | Prepare dispatches, record handover, recipient, date and delivery status |
| Finance / Accounts | Record receipts, reconcile payment methods, monitor receivables and produce financial reports |
| Management | View company-wide dashboards, approvals, profitability and operational reports |
| System Administration | Manage users, roles, settings, integrations, backups and audit logs |

Administrators should be able to configure department names, task types, workflow stages, and which departments participate in each job type.

### 3.1 Department work queues

Each department workspace should provide:

- Jobs waiting for the department.
- Jobs currently assigned or in progress.
- Jobs blocked or waiting for customer approval/materials.
- Jobs due today or overdue.
- Completed jobs awaiting the next department.
- Search by job number, customer, order number, priority, and due date.
- Assignment to a staff member or team.
- Start, pause, hold, complete, reject, and return-for-rework actions according to permissions.
- Internal notes and attachments.
- Timestamped history of status changes and responsible users.

A department should see the information needed for its work. Sensitive financial and customer data should only be visible to users with the appropriate permissions.

## 4. User Accounts, Roles, and Permissions

The legacy SOORA documentation describes user accounts and fine-grained permission groups. The rebuilt system should preserve that concept and expand it for department workflows.

Suggested roles include:

- **System Administrator:** full technical and configuration access.
- **Company Owner:** company-wide visibility and approvals.
- **General Manager:** daily operations and management reports.
- **Department Manager:** manage assigned department work and staff.
- **Reception / Sales Staff:** customers, quotations, and orders.
- **Designer / Pre-press Operator:** design and pre-press tasks.
- **Production Operator:** assigned production tasks and usage records.
- **Quality Controller:** quality inspection and rework decisions.
- **Cashier:** POS, receipts, and payment collection.
- **Accountant:** payments, receivables, reconciliation, and financial reports.
- **Storekeeper:** materials, stock, and stock movements.
- **Delivery Staff:** dispatch and delivery confirmation.
- **Read-only User:** view only permitted records.

Permissions should be granular and checked on the server for every operation. Examples:

- `orders.create`, `orders.view`, `orders.edit`, `orders.cancel`, `orders.approve`
- `quotations.create`, `quotations.approve`, `quotations.convert`
- `jobs.assign`, `jobs.start`, `jobs.complete`, `jobs.reopen`
- `design.upload`, `design.approve`
- `production.record`, `production.consume_materials`
- `quality.inspect`, `quality.approve`, `quality.reject`
- `inventory.view`, `inventory.adjust`, `inventory.issue`, `inventory.receive`
- `pos.sell`, `pos.refund`, `pos.close_shift`
- `payments.receive`, `payments.reverse`
- `receivables.view`, `receivables.follow_up`, `receivables.write_off`
- `reports.sales`, `reports.production`, `reports.finance`
- `users.manage`, `settings.manage`, `audit.view`

The system must support assigning users to one or more departments and limiting records by department, store, or location where required. Hiding a menu item in the browser is not authorization; every protected server action and API endpoint must verify permission.

## 5. Functional Modules

### 5.1 Main Dashboard

Provide role-aware dashboards. A cashier should not see the same dashboard as a production manager or owner.

Company dashboard examples:

- Today's POS sales.
- Today's printing/service orders.
- Total order value for the selected period.
- Payments received today, split by payment method.
- Advance payments received.
- Total outstanding customer receivables.
- Orders waiting for design, production, finishing, quality control, or delivery.
- Jobs due today and overdue jobs.
- Jobs completed and delivered.
- Low-stock and out-of-stock materials.
- Estimated job costs and gross profit where cost data is available.
- Sales and production trends.

Dashboard cards and charts must use real database records, allow date filters, and link to the underlying filtered records.

### 5.2 Customer Management

Maintain a single customer directory for individuals and organizations, but distinguish ordinary individual customers from institutional/company customers.

**Customer categories must include:**
- Individual / walk-in customer.
- Private company / business.
- Government office / public institution.
- Non-governmental organization (NGO) or other institution.
- School, university, or other organization.
- Other configurable organization types.

For organization customers, store the legal/registered organization name, office or branch, authorized contact person, department, phone/email, billing address, tax/business details where applicable, and the staff member responsible for the account. One organization may have multiple contacts and branches under one customer account.

**Important credit rule:** Customer credit / pay-later facilities are primarily for approved companies, government offices, and other approved institutional customers that regularly purchase printing services. They are not automatically available to every customer. Individual and walk-in customers should normally pay in full or provide the required advance. An administrator or authorized finance/management user may grant an exception only when company policy permits it, with a recorded reason and approval.

Customer information may include:

- Customer number/code.
- Customer category: individual, private company, government office, NGO, school/university, or another configurable institution type.
- Organization name and branch/office details for institutional customers.
- Credit eligibility: Not eligible, Pending approval, Approved, Suspended, or Closed.
- Person/contact name.
- Organization name.
- Contact person's position.
- Phone number(s), email and address.
- Tax/business details if required.
- Notes and preferred communication language.
- Credit status and approved credit limit, if the company uses limits.
- Active/inactive status.

Customer profile should show:

- Quotations and orders.
- Printing jobs and delivery history.
- POS purchase history.
- Payments and receipts.
- Outstanding balances and payment history.
- Customer statements.
- Internal notes and follow-up history.

Do not create duplicate customer records unnecessarily. Staff should be able to search by name, phone, organization, or customer code.

### 5.3 Quotations and Price Estimation

Staff should be able to prepare a quotation before confirming a job.

Quotation features:

- Unique quotation number and validity date.
- Customer and contact details.
- Job/service type.
- Item descriptions and specifications.
- Dimensions, units, quantity, pages, sides, colour mode, material, and finishing options as applicable.
- Estimated material and production requirements.
- Unit price, line total, discounts, service charges, tax, and grand total.
- Estimated completion date.
- Terms, notes, and attachments.
- Draft, sent, accepted, rejected, expired, and converted-to-order statuses.
- Printable quotation and PDF output.

Authorized staff should be able to convert an accepted quotation into an order without re-entering the information. Preserve the original quotation and record the conversion.

### 5.4 Printing Job and Order Management

A printing job is more detailed than a normal POS sale. It must capture the requirements needed to design, produce, inspect, and deliver the work.

An order may contain one or multiple job items. Each job item should support configurable fields such as:

- Job/service category and product/service.
- Description and customer instructions.
- Finished width and height, with unit of measure.
- Area calculation where applicable.
- Quantity / number of copies.
- Number of pages and printed sides, where applicable.
- Colour mode: full colour, black and white, or configurable options.
- Paper/material type, size, weight/GSM, and stock source.
- Printing method or machine, where applicable.
- Finishing operations such as cutting, folding, binding, lamination, stitching, or packaging.
- Artwork/design requirement and file attachments.
- Sample/proof approval status.
- Required completion date and priority.
- Unit price, additional charges, discount, tax, and line total.

The system must support configurable job templates. Different printing services require different fields; do not force every job to use the same fixed form.

Order-level information:

- Unique order/bill number.
- Customer and contact information.
- Created date and expected delivery date.
- Salesperson and responsible department.
- Job items and specifications.
- Subtotal, service charges, discounts, VAT/TOT, and net total.
- Advance received, total paid, and remaining balance.
- Order status and internal notes.
- Attachments, quotation reference, and approval history.

Order actions must be permission-controlled and changes to prices, quantities, discounts, or customer details must be logged.

### 5.5 Job Workflow and Production Tracking

Use configurable workflows, because a simple three-status order process is not sufficient for a printing company.

Suggested end-to-end stages:

1. Enquiry / requirements received.
2. Quotation prepared.
3. Waiting for customer confirmation.
4. Order confirmed.
5. Advance payment required / advance received (payment state is tracked separately from production status).
6. Design in progress.
7. Waiting for customer artwork/proof approval.
8. Pre-press preparation.
9. Waiting for materials or production slot, if applicable.
10. Printing / production in progress.
11. Finishing in progress.
12. Quality control.
13. Rework required, if rejected.
14. Ready for delivery / collection.
15. Partially delivered, if split delivery is allowed.
16. Delivered / completed.
17. Cancelled, where authorized.

Important design rule: **operational job status and financial payment status must be separate.** For example, a job can be “Printing in progress” while its payment state is “Advance paid — balance due”. A job should not be marked financially paid merely because production is complete.

Every transition should record:

- Previous and new status.
- User and department responsible.
- Date/time.
- Notes or reason.
- Attachments or proof where relevant.
- Next department or assigned user.

Support configurable approval gates, for example requiring an approved proof before printing or quality approval before delivery.

### 5.6 Design, Artwork, and File Management

Provide a design workspace for jobs that require artwork.

- Upload customer source files and design files.
- Keep versions rather than overwriting previous artwork.
- Attach previews/proofs to the job.
- Record designer, version, date and notes.
- Send a proof for customer approval.
- Record approved, rejected, or revision-requested status.
- Store customer approval date and approving contact.
- Restrict access to confidential files.
- Allow authorized staff to download production-ready files.

Use secure file storage. Store file metadata and access permissions in MySQL; store large file contents in protected object/file storage rather than as large database blobs unless there is a specific reason.

### 5.7 Production Planning and Job Costing

Production staff should be able to see the production instructions and record actual work.

Recommended capabilities:

- Assign tasks to a department, employee, machine, or work centre.
- Set planned start and completion times.
- Record actual start/end time and quantity completed.
- Record machine/work-centre usage where relevant.
- Record materials planned and actually consumed.
- Record damaged materials, spoilage, waste, and reprints.
- Record labour or service costs if the business tracks them.
- Record external/subcontracted work and costs.
- Compare estimated versus actual job cost.
- Calculate job gross profit from recorded revenue and cost components.

Suggested cost categories:

- Paper and other raw materials.
- Ink, toner, plates, and consumables.
- Direct labour.
- Machine or production cost.
- Finishing cost.
- Outsourced/subcontracted services.
- Packaging and delivery.
- Waste/rework cost.

Job costing should be configurable and transparent. Do not label a figure as profit if material, labour, or overhead costs are missing. Keep estimates separate from actual costs.

### 5.8 Inventory and Materials Management

Manage both ordinary sale products and printing production materials.

Inventory categories may include:

- Paper by type, size, GSM, and unit.
- Ink, toner, plates, and printing consumables.
- Binding, lamination, cutting, and finishing supplies.
- Packaging materials.
- Ready-made products for POS.
- Other company-defined stock items.

Features:

- Product/material catalogue, SKU, category, unit of measure, cost and selling price.
- Stores, warehouses, and stock locations.
- Goods receiving and supplier records.
- Stock issue to production jobs.
- Stock consumption and returns.
- Adjustments with reason and approval.
- Stock transfers between locations.
- Reorder/low-stock thresholds.
- Stock valuation using an agreed costing method.
- Stock movement ledger with user, date, quantity, reference and reason.
- Physical stock count and variance reporting.

When materials are issued to a job, link the stock movement to the job. When actual consumption differs from the estimate, record the variance. Avoid silently changing historical stock records.

### 5.9 POS (Point of Sale)

Provide a fast cashier interface for direct counter sales.

Features:

- Product/service search by name, SKU, category, or barcode if used.
- Cart with quantities, prices, line discounts, and permitted order discount.
- Customer selection or walk-in customer.
- Cash, bank transfer, mobile transfer, and Telebirr payment methods.
- Full payment and authorized split payment.
- Receipt printing.
- Hold/resume sale if required.
- Refund/void with reason and permission.
- Cashier shift opening and closing.
- Opening cash, cash sales, cash refunds, cash expected, and counted cash.
- Cash difference and shift report.
- Sales by cashier, date, product, and payment method.

POS sales should update inventory and financial records transactionally. A POS sale should not be forced through the multi-department printing workflow unless it is a custom job that requires production.

### 5.10 Customer Advances, Credit Sales, and Outstanding Balances

**This module handles money owed to the company for printing jobs, services, and POS purchases. It is not a cash-loan module.**

The business must support these common cases:

1. **Full payment at order time:** customer pays the full amount when placing the order.
2. **Advance payment:** customer pays a portion when placing the order; the remaining amount is due later.
3. **Credit sale / pay later:** an authorized order is confirmed with no payment or with a partial payment, and the remaining amount is recorded as receivable.
4. **Installment payments:** customer pays the outstanding balance in multiple later payments.
5. **Partial delivery and payment:** if allowed by company policy, record delivered quantities and the corresponding financial balance without losing the original order history.

For every order, display clearly:

- Order total.
- Advance amount required, if configured.
- Total payments received.
- Outstanding balance.
- Payment due date or agreed terms.
- Payment state: Unpaid, Partially Paid / Advance Paid, or Paid.
- Credit approval status, if approval is required.

Customer credit/receivables features:

- Maintain an approved institutional-customer register for companies, government offices, and other organizations allowed to buy on account.
- Credit eligibility must be configured per customer account; organization type alone does not automatically approve credit.
- Individual/walk-in customers are not eligible by default. Any exception requires an authorized approval and reason.
- Store approved credit limit, payment terms (for example, 15/30/60 days where agreed), contract/reference number, effective dates, and approving manager.
- Support organization billing contacts, purchase order/reference numbers, department/project references, and consolidated statements where required.

- Customer account statement showing charges, receipts, credit notes and current balance.
- Outstanding orders by customer.
- Receivables aging buckets (for example, not yet due, 1–30 days overdue, 31–60, 61–90, and over 90 days; configurable).
- Due-date reminders and follow-up notes.
- Optional customer credit limit.
- Optional credit approval by manager/finance.
- Block or warn on new credit orders when a limit is exceeded, according to company policy.
- Record who authorized credit terms and when.
- Allocate a later payment to one or more outstanding orders, with a clear allocation record.
- Print/email/SMS customer statements and payment receipts.
- Record write-offs or credit notes only with explicit permission and audit history.

Accounting rules:

- An advance is a payment received against a specific order; it reduces that order's outstanding balance.
- A later installment is another payment against the outstanding receivable.
- Do not count an advance payment as new sales revenue a second time when the remaining balance is paid.
- Do not allow a payment to be duplicated if a user retries an action or a provider sends the same callback again.
- Do not silently delete a payment. Use a reversal/refund workflow with a reason and audit record.
- Do not apply interest, loan fees, loan schedules, or cash disbursement features unless the company explicitly confirms those are real business requirements.
- Confirm the company's accounting policy for revenue recognition, tax timing, deposits, cancellations, and refunds with its accountant before finalizing reports.

### 5.11 Payments and Payment Accounts

Support:

- Cash.
- Bank transfer.
- Mobile transfer.
- Telebirr.
- Other configurable payment methods if needed.

Each payment record should include:

- Unique payment/receipt number.
- Customer and related order(s).
- Amount and currency.
- Payment date/time.
- Payment method and receiving account.
- Bank/Telebirr transaction reference where applicable.
- User who recorded the payment.
- Verification status.
- Notes and attachments where required.

Allow multiple payments per order. Support allocating one receipt across multiple orders only if the business's accounting policy permits it. Payment accounts should be configurable and sensitive account details restricted to authorized users.

### 5.12 Telebirr Transaction Verification

If the current official/available service supports it, verify transaction references on the server.

- Accept transaction reference/TT number.
- Check transaction status, amount, date and credited business account where the service exposes those fields.
- Compare the verified amount with the payment being recorded.
- Record verification attempt and result.
- Handle duplicates, pending status, timeouts and service failures.
- Never expose API credentials in browser code.
- Do not accept a screenshot alone as verified payment.

Confirm current provider API access, terms, authentication, response fields and any time restrictions before implementation.

### 5.13 SMS and Customer Notifications

Integrate GeeSMS or another provider behind a replaceable notification service.

Possible messages:

- Quotation ready.
- Order confirmation.
- Advance payment received.
- Payment balance reminder.
- Artwork/proof waiting for approval.
- Job status changed.
- Job ready for collection/delivery.
- Delivery confirmation.

Keep message templates configurable by language. Log recipient, message type, related order, timestamp, provider response and delivery status. SMS failures must not cancel a valid order or payment. Use a background queue and safe retry mechanism where possible.

### 5.14 Delivery and Collection

- Mark jobs ready for collection or dispatch only after required production and quality gates are complete.
- Support customer collection and company delivery.
- Record delivery note number, items/quantities delivered, recipient, phone, date/time, delivery staff and proof of handover where needed.
- Support partial delivery if the company allows it.
- Show whether payment is fully settled or a balance remains.
- Apply company policy on whether delivery is blocked when an order has an outstanding balance; allow authorized overrides with a reason.
- Keep delivery history and print delivery notes.

### 5.15 Receipts, Quotations, Job Cards, Invoices, and Printing

Generate print-ready documents with separate document numbering and templates for the modules that create a financial or operational transaction.

**Receipts are required wherever money is received or returned.** A receipt must be generated for POS payments, order advances/deposits, later installments, full/partial order payments, and other configured customer collections. Refunds/reversals must generate a refund or reversal voucher, not an ordinary payment receipt.

Generate print-ready documents:

- POS sales receipt (including split/tendered payments).
- Customer payment receipt for an order advance, deposit, installment, or balance settlement.
- Institutional/company account payment receipt with organization name, authorized contact, invoice/order references, and payment allocation details.
- Refund / payment reversal voucher.
- Cashier shift opening/closing and cash handover summary where required.
- Purchase payment voucher / supplier payment document if supplier payments are included in the finance scope.
-
- Quotation.
- Order confirmation.
- Production/job card.
- Material issue note.
- Quality inspection sheet.
- Delivery note.
- Customer statement.
- Invoice / sales document as required by company policy.

Every receipt and voucher should show the relevant company details, unique document number, date/time, customer or organization name, related POS sale/order/invoice, amount received or refunded, payment method, receiving account/cashier, transaction reference where applicable, amount allocated, remaining balance where relevant, and notes. Institutional receipts should include the organization and its billing/contact references. The system must support reprinting a copy while marking it as a duplicate/reprint; it must never create a second payment when a receipt is reprinted.

Each module should provide the appropriate printable output: POS receipt; order/advance/installment receipt; quotation; invoice; job card; material issue note; quality inspection sheet; delivery note; customer statement; refund voucher; and relevant finance/cashier summaries. Document templates, numbering prefixes, paper sizes, and required fields should be configurable.

Support 80 mm thermal receipts and A4 documents, configurable print layouts, browser printing and PDF export. Make sure local-language characters render correctly.

### 5.16 Reports and Analytics

Reports should be separated into functional areas, with access restricted by role.

**Sales and POS reports**
- Sales by day, week, month, year and custom date range.
- Sales by cashier, branch/store, product and category.
- POS transactions, voids, refunds and discounts.
- Payment method summary and cashier shift reconciliation.

**Printing and production reports**
- Jobs received, in progress, completed, delivered, cancelled and overdue.
- Jobs by department, job type, employee and machine/work centre.
- Production turnaround time.
- Department workload and bottlenecks.
- Rework, rejected jobs, waste and material consumption.
- Estimated versus actual job cost.
- Job revenue, recorded costs and gross profit where complete cost data exists.

**Customer and receivables reports**
- Customer balances and statements.
- Advance payments received.
- Unpaid and partially paid orders.
- Receivables aging.
- Due-date and overdue customer list.
- Credit sales by customer, salesperson and period.
- Credit approvals and limit exceptions.

**Inventory reports**
- Current stock by store/location.
- Stock movement and stock issue to jobs.
- Material consumption by job and period.
- Low-stock and out-of-stock items.
- Stock valuation and stock count variance.
- Purchasing and supplier history if purchasing is implemented.

**Financial and management reports**
- Cash, bank, mobile and Telebirr collections.
- Daily cash closing.
- Sales, receipts, refunds and outstanding balances.
- Revenue and expense reports if expense/accounting modules are included.
- Department performance.
- Company-wide KPI dashboard.

Provide date filters, searchable tables, drill-down to source transactions, and export to CSV/Excel/PDF where authorized. Report calculations must be reconciled with the underlying order, payment, stock and cost records.

### 5.17 Company Settings and Configuration

Administrator-only settings should include:

- Company name, logo, address, contact information and currency.
- Stores, warehouses, departments and work centres.
- Job categories, templates, workflow stages and priority levels.
- Price lists, service rates, units of measure and measurement rules.
- Discounts, VAT/TOT and service-charge settings.
- Payment methods and receiving accounts.
- Credit terms, due-date rules, optional credit limits and approval rules.
- Inventory thresholds and costing method.
- SMS provider and message templates.
- Printer type, paper width and document layout.
- Languages and translations.
- Numbering formats for quotations, orders, jobs, payments and delivery notes.

Historical orders must preserve the prices, tax/charge rates and terms applied at the time of confirmation. Changing a setting must not silently rewrite old financial documents.

### 5.18 Multi-language Support

The existing SOORA documentation identifies:

- English.
- Amharic.
- Afaan Oromo.
- Tigrigna.
- Somali.
- Harari.

Build internationalization into the application from the beginning. Use translation files, locale-aware date/number/currency formatting, and fonts that support each script. Have translations reviewed before presenting them as official.

### 5.19 Audit Trail and System Administration

Record sensitive actions such as:

- User and permission changes.
- Quotation approvals and price overrides.
- Order creation, edits, cancellation and reopening.
- Department assignment and job status changes.
- Customer proof approval.
- Material issue, stock adjustment and waste.
- POS voids, refunds and shift closing.
- Payment receipt, allocation, reversal and credit approval.
- Delivery confirmation and override.
- Changes to company settings.

Audit entries should record actor, action, entity, timestamp, and relevant before/after values where appropriate. Audit records must not be editable by ordinary users.

## 6. Recommended Technology Stack

The required stack for this rebuild is:

| Layer | Technology | Responsibility |
|---|---|---|
| Full-stack web framework | Next.js (App Router) | Pages, layouts, server rendering, route handlers and application structure |
| Language | TypeScript | Type-safe application code |
| UI styling | Tailwind CSS | Responsive design system and utility styling |
| UI components | shadcn/ui + Radix UI (recommended) | Accessible reusable forms, dialogs, menus, tables and controls |
| Database | MySQL 8.x | Relational business data |
| ORM and schema | Drizzle ORM | Typed database queries and schema definitions |
| Migrations | Drizzle Kit | Versioned schema migrations |
| Validation | Zod | Validate form, route and service inputs |
| Authentication | Auth.js or another maintained session solution | Secure login and session management |
| Charts | Recharts or Apache ECharts | Dashboards and operational reports |
| File storage | Protected local/object storage | Artwork, proofs, logos, attachments and exports |
| Background jobs | Queue/worker appropriate to hosting | SMS, reminders, exports and retryable tasks |
| Testing | Vitest, React Testing Library, Playwright | Unit, component and end-to-end tests |
| Deployment | Docker where supported; reverse proxy and managed MySQL | Repeatable production deployment |

### 6.1 Architecture approach — separate frontend and backend API

The system must have a **separate frontend and backend**, communicating through authenticated APIs. The frontend must not connect directly to MySQL and must not contain database credentials or perform database queries.

**Frontend**
- Next.js App Router, TypeScript, and Tailwind CSS.
- Responsible for the user interface only: pages, dashboards, forms, tables, charts, navigation, validation feedback, and print views.
- Sends requests to the backend through HTTPS REST APIs (or another explicitly documented API contract).
- Displays data returned by the backend and submits user actions to API endpoints.
- Does not connect directly to MySQL, import Drizzle database modules, or hold database credentials.
- Uses secure authentication/session handling and sends the required access token/session credentials with API requests.

**Backend API**
- Recommended: Node.js + TypeScript with NestJS (or Fastify if a lighter framework is preferred).
- Owns all business logic, authorization, validation, database access, transaction handling, integrations, and background jobs.
- Exposes versioned endpoints such as `/api/v1/customers`, `/api/v1/orders`, `/api/v1/pos/sales`, `/api/v1/payments`, `/api/v1/receivables`, `/api/v1/production`, `/api/v1/inventory`, `/api/v1/receipts`, and `/api/v1/reports`.
- Uses Drizzle ORM and Drizzle Kit to manage the MySQL schema and migrations.
- Validates every request on the server (Zod or NestJS validation).
- Calculates prices, taxes, balances, stock quantities, credit eligibility, and permissions on the backend; never trusts totals or status values sent by the browser.
- Runs database transactions for order confirmation, POS checkout, payment receipt/allocation, stock movement, refunds, and other multi-step operations.
- Generates document numbers and receipt numbers centrally to prevent duplicates.
- Provides the data for dashboards and reports.
- Handles SMS, Telebirr verification, file access, exports, scheduled reminders, and retryable background tasks.

**Database**
- MySQL 8.x is private to the backend network/environment.
- Only the backend service connects to MySQL using Drizzle ORM.
- Database credentials are stored only in backend environment variables/secrets.
- Use migrations, foreign keys, indexes, unique constraints, decimal financial columns, backups, and tested restore procedures.

**Suggested request flow**

`Browser → Next.js Frontend → HTTPS API → Backend business services → Drizzle ORM → MySQL`

The response returns through the API to the frontend. The frontend never bypasses the backend.

**Backend module boundaries**
- Authentication and authorization.
- Customers and institutional accounts.
- Quotations, orders, and printing jobs.
- POS and cashier shifts.
- Payments, receipts, refunds, and customer receivables.
- Production departments and job costing.
- Inventory, purchasing, and suppliers.
- Delivery and collection.
- Reports and dashboards.
- Notifications and external integrations.
- Company settings, document templates, and audit logs.

Start as a **modular monolith backend** with clearly separated modules. This keeps deployment and maintenance manageable while enforcing clean boundaries. The frontend and backend may be deployed independently.

Important implementation rules:
- Publish an OpenAPI/Swagger API specification from the backend. The frontend independently implements its API client and local TypeScript types based on that published API documentation; no shared contracts package is required.
- Version public API routes (for example `/api/v1`).
- Check authentication and granular permissions on every protected endpoint.
- Use MySQL transactions for financial and inventory operations.
- Use `DECIMAL` for money; never floating-point types for financial values.
- Store historical prices, taxes, discounts, and item descriptions as transaction snapshots.
- Use idempotency keys or unique provider references to prevent duplicate payment submissions.
- Use background processing for SMS and long-running tasks; failed notifications must not undo saved transactions.
- Keep development, testing/staging, and production configuration separate.

### 6.2 Suggested project structure

Keep the frontend and backend as **two fully separate applications/projects**. They may be stored in separate repositories and deployed independently. Do not create a shared API-contracts package, shared code package, or shared project dependency between them. The only integration point is the documented HTTP API exposed by the backend.

```text
soora-erp-frontend/                    # Independent frontend project/repository
├── src/
│   ├── app/
│   │   ├── (auth)/
│   │   └── (dashboard)/
│   │       ├── dashboard/
│   │       ├── customers/
│   │       ├── quotations/
│   │       ├── orders/
│   │       ├── jobs/
│   │       ├── departments/
│   │       ├── pos/
│   │       ├── inventory/
│   │       ├── receivables/
│   │       ├── payments/
│   │       ├── receipts/
│   │       ├── delivery/
│   │       └── reports/
│   ├── components/
│   ├── lib/
│   │   └── api-client/                 # HTTP calls to backend API
│   └── styles/
├── .env.example                        # Backend API base URL only
└── package.json

soora-erp-backend/                     # Independent backend project/repository
├── src/
│   ├── main.ts
│   ├── modules/
│   │   ├── auth/
│   │   ├── users/
│   │   ├── customers/
│   │   ├── quotations/
│   │   ├── orders/
│   │   ├── jobs/
│   │   ├── production/
│   │   ├── inventory/
│   │   ├── pos/
│   │   ├── payments/
│   │   ├── receipts/
│   │   ├── receivables/
│   │   ├── delivery/
│   │   ├── reports/
│   │   ├── notifications/
│   │   └── settings/
│   ├── database/
│   │   ├── schema/
│   │   ├── migrations/
│   │   └── database.module.ts
│   ├── common/
│   │   ├── guards/
│   │   ├── validation/
│   │   └── utilities/
│   └── config/
├── drizzle.config.ts
├── .env.example                        # Database and backend secrets
└── package.json
```

The frontend must call backend endpoints through its own HTTP API client. The frontend and backend have separate source code, package files, environment configuration, build pipelines, and deployments. Do not create or depend on a shared API-contracts package. Define and document the API request/response formats on the backend (for example with OpenAPI/Swagger); the frontend consumes the published API documentation and implements its own client-side types. The frontend must not import backend modules or database schemas. The backend owns Drizzle schema, migrations, database connection pooling, SQL queries, business rules, API authentication, authorization, and integration secrets.

## 7. Suggested MySQL / Drizzle Data Model

The following is a starting design. Confirm details and normalize the schema during implementation.

**Organization and access**
- `companies`
- `stores`
- `departments`
- `work_centers`
- `users`
- `roles`
- `permissions`
- `role_permissions`
- `user_roles`
- `user_departments`
- `audit_logs`

**Customers and selling**
- `customers` (including customer category and credit eligibility)
- `customer_contacts`
- `customer_branches`
- `customer_credit_profiles` (approved institutional credit terms, limits and status)
- `quotations`
- `quotation_items`
- `orders`
- `order_items`
- `order_status_history`
- `price_lists`
- `service_types`
- `job_templates`

**Job execution**
- `jobs`
- `job_tasks`
- `job_task_assignments`
- `job_status_history`
- `job_files`
- `artwork_versions`
- `customer_proof_approvals`
- `production_runs`
- `quality_checks`
- `rework_records`
- `deliveries`
- `delivery_items`

**Inventory and costing**
- `products`
- `materials`
- `categories`
- `units_of_measure`
- `warehouses`
- `stock_balances`
- `stock_movements`
- `material_issues`
- `material_issue_items`
- `suppliers`
- `purchases`
- `purchase_items`
- `job_cost_entries`
- `waste_records`

**POS and finance**
- `pos_shifts`
- `pos_sales`
- `pos_sale_items`
- `payments`
- `payment_allocations`
- `receipts` (immutable receipt/document records and numbering)
- `receipt_items` or receipt-payment links where needed
- `refund_vouchers`
- `document_sequences`
- `payment_accounts`
- `refunds`
- `customer_credit_terms`
- `customer_credit_approvals`
- `customer_ledger_entries`
- `receivable_followups`
- `credit_notes`

**System and integrations**
- `company_settings`
- `sms_messages`
- `telebirr_verification_attempts`
- `file_attachments`
- `number_sequences`

Use foreign keys, indexes, unique constraints, appropriate decimal precision, timestamps and safe deletion rules. Use `DECIMAL` for money and quantities requiring precision. Preserve order snapshots so later product-price changes do not alter historical sales.

### 7.1 Important financial data design

Keep these concepts distinct:

- **Order:** what the customer purchased and the agreed total.
- **Payment:** money actually received.
- **Payment allocation:** which order or orders a payment settles.
- **Receivable / customer balance:** the amount still owed to the company.
- **Credit approval / terms:** authorization to let the customer pay later.
- **Refund / reversal:** a controlled correction to a previous payment.

Do not store a single manually editable `paid_amount` as the only financial record. Calculate balances from confirmed order totals and payment allocations, with appropriate transaction-safe summaries for performance.

## 8. Core Business Workflows

### Workflow A — Printing job from enquiry to delivery

1. Reception registers or selects the customer.
2. Staff records job requirements and selects a configurable job template.
3. Sales prepares a quotation with specifications, price and expected completion date.
4. Customer accepts the quotation.
5. Authorized staff confirms the order and creates the job.
6. Cashier receives the required advance, if any, and issues a receipt.
7. Design prepares artwork and sends a proof if approval is required.
8. Customer approval is recorded.
9. Pre-press prepares production files.
10. Production receives the task and records materials and progress.
11. Finishing completes required finishing operations.
12. Quality control inspects the job and either approves it or returns it for rework.
13. Delivery/collection is prepared and recorded.
14. Finance/cashier receives the remaining payment according to agreed terms.
15. Job is marked delivered/completed, with payment state independently shown as paid or balance due where policy allows.

### Workflow B — Customer pays an advance and settles later

1. Staff creates or confirms the order for the agreed total.
2. System calculates the required advance according to company policy, if configured.
3. Cashier records the amount actually received and its method/reference.
4. System issues an advance-payment receipt.
5. The order displays total, paid amount and remaining balance.
6. The order may proceed through production according to the company's advance/credit approval rules.
7. When the customer pays again, cashier records another payment and allocates it to the outstanding order.
8. System updates the receivable balance and issues another receipt.
9. When allocations equal the amount due, payment status becomes Paid.
10. Customer statement and receivables reports reflect the updated balance.

### Workflow C — POS sale

1. Cashier opens a shift and records opening cash.
2. Cashier scans/searches items and adds quantities to the cart.
3. System calculates subtotal, discount, tax and total on the server.
4. Cashier selects walk-in or registered customer.
5. Cashier records full or authorized split payment.
6. System saves sale, payment, stock movements and receipt in one transaction.
7. Cashier prints the receipt.
8. At shift close, system compares expected and counted cash and records the difference.

### Workflow D — Material issue to a job

1. Production task identifies planned materials.
2. Authorized staff requests or issues materials against the job.
3. Storekeeper records quantities issued and the destination job/task.
4. System records stock movement and updates available balance.
5. Production records actual consumption, returns and waste.
6. Reports show planned versus actual material use and cost.

### Workflow E — Customer credit follow-up

1. Finance opens the receivables dashboard.
2. Staff filters unpaid/partially paid orders by customer, due date and aging.
3. Staff reviews order details and customer payment history.
4. Staff records a follow-up note or reminder.
5. Customer makes a payment.
6. Cashier records the receipt and allocates it to the relevant order(s).
7. Customer statement and aging report update.

## 9. Modern UI / UX Requirements

Build a polished, professional business application with a consistent visual language.

- Responsive sidebar with department-aware navigation.
- Global search for customers, quotations, orders, jobs, receipts and products.
- Role-aware dashboards and quick actions.
- Department work queues with clear status and due-date indicators.
- Job detail page with tabs: Overview, Specifications, Artwork, Tasks, Production, Materials, Quality, Payments, Delivery, Activity.
- Order/quotation forms with configurable job templates and dynamic fields.
- POS screen optimized for speed and keyboard/touch use.
- Customer account page with statement and outstanding balance.
- Searchable, sortable and paginated data tables.
- Charts for sales, collections, receivables, production and inventory.
- Clear badges for operational status and payment status separately.
- Confirmation dialogs for cancellation, refund, payment reversal and stock adjustment.
- Print-optimized receipts, quotations, job cards, statements and delivery notes.
- Helpful loading, empty, error and success states.
- Accessible controls, readable contrast and mobile-friendly layouts.

## 10. Security, Reliability, and Data Integrity

- Enforce HTTPS in production.
- Use secure password hashing and protected session cookies.
- Enforce authorization in server-side actions and route handlers.
- Validate all input with schemas such as Zod.
- Never trust client-provided price totals, tax amounts, payment states, permissions or stock quantities.
- Use parameterized/ORM database access.
- Protect against CSRF, XSS, SQL injection, brute-force login and unsafe file uploads.
- Use least-privilege MySQL accounts.
- Use database transactions for order confirmation, payments, payment allocation, POS checkout and stock movements.
- Prevent duplicate payment processing using unique references/idempotency.
- Preserve audit logs for sensitive financial and operational actions.
- Do not hard-delete financial transactions; use reversal/refund workflows.
- Back up MySQL and test restore procedures.
- Monitor application errors, background task failures and integration health.
- Separate development, staging and production secrets/data.

## 11. Development Roadmap

### Phase 1 — Discovery and foundation
- Confirm company departments, job types, approval rules, credit policy and reporting needs.
- Review existing SOORA screens and data for migration.
- Set up Next.js, TypeScript, Tailwind CSS, MySQL, Drizzle ORM and Drizzle Kit.
- Establish authentication, roles, permissions, company, stores and departments.
- Create design system and navigation.

### Phase 2 — Customers, quotations and order foundation
- Build customer directory and customer account profile.
- Build configurable service/job catalogue and quotation workflow.
- Convert accepted quotations to orders.
- Implement order numbering, pricing, tax/charge snapshots and audit history.

### Phase 3 — Customer advances and receivables
- Implement payment accounts and payment records.
- Implement advance payments, later installments, payment allocations and customer statements.
- Implement due dates, receivables aging, optional credit limits and approval workflow.
- Add receipts and payment reconciliation.

### Phase 4 — Printing jobs and department workflows
- Implement jobs, job templates, department work queues and assignments.
- Implement design files, artwork versions and customer proof approvals.
- Implement pre-press, production, finishing and quality-control workflows.
- Implement delivery and collection records.

### Phase 5 — Inventory, materials and job costing
- Implement products, materials, warehouses and stock movements.
- Implement material issue/return, consumption and waste.
- Add suppliers and purchasing if required.
- Implement estimated and actual job costing.

### Phase 6 — POS
- Implement cashier POS, cart, payments, receipts and refunds.
- Add cashier shifts, opening/closing cash and reconciliation.
- Integrate POS inventory and customer records.

### Phase 7 — Notifications and reports
- Integrate SMS and Telebirr verification after provider/API confirmation.
- Implement role-specific dashboards and sales, production, receivables, inventory and financial reports.
- Add export to CSV/Excel/PDF.

### Phase 8 — Testing, migration and launch
- Test permissions, pricing, tax calculations, payments, receivables and stock concurrency.
- Reconcile migrated customers, orders, payments and balances against the legacy system.
- Test printing on the actual receipt and office printers.
- Complete security review, backups, monitoring, user training and production deployment.

## 12. Acceptance Criteria

- Frontend and backend are separate applications/services and communicate only through documented, authenticated APIs.
- The frontend has no MySQL connection, database credentials, or direct Drizzle queries.
- Only the backend connects to MySQL and performs all database operations through Drizzle ORM.
- Customer records distinguish individuals from private companies, government offices, NGOs, schools, and other configurable organizations.
- Credit facilities are not enabled for every customer by default. Approved companies/government offices/institutions have explicit credit profiles and terms; individual exceptions require recorded authorization.
- Every payment collection workflow (POS, order advance/deposit, installment, and balance settlement) produces a uniquely numbered receipt.
- Reprinting a receipt does not create another payment; refunds and reversals produce separately numbered vouchers and audit records.
- Each relevant module can print its own required document, including POS receipts, payment receipts, quotations, invoices, job cards, material issue notes, delivery notes, customer statements, and refund vouchers.

The system is ready for production review when:

- Users can only access modules and actions allowed by their permissions and department assignments.
- Customers, quotations and orders can be created and searched.
- Printing jobs can move through configured department workflows with full history.
- Artwork versions and customer proof approvals are traceable.
- Production tasks record planned/actual work, materials, waste and quality outcomes.
- POS checkout records sale, payment, receipt and stock movements consistently.
- A customer can pay an advance and later installments against an order.
- Outstanding balances and customer statements reconcile with payments and allocations.
- The system does not treat customer credit as a separate cash loan.
- Refunds and payment reversals are permission-controlled and audited.
- Material issues, returns, adjustments and stock counts have traceable movements.
- Job costs and profit reports clearly distinguish estimates from actual recorded costs.
- Delivery records and receipts can be printed.
- SMS/Telebirr failures do not corrupt orders or payment records.
- Reports reconcile to underlying transactions.
- Database backups can be restored and critical workflows have automated tests.

## 13. Scope Decisions to Confirm Before Development

The README defines the intended direction, but these business rules must be confirmed with company management:

1. Which printing and related services are offered, and what specifications each job type needs.
2. Whether every job requires an advance, and whether the advance is a fixed amount, percentage, or configurable by job/customer.
3. Whether production can start before the advance is received, and who can approve exceptions.
4. Whether customers may collect/deliver jobs while a balance remains due.
5. Whether customer credit limits and manager approvals are required.
6. Whether one payment can be allocated across several orders.
7. Which VAT/TOT and service-charge rules apply, and how cancellations/refunds are handled.
8. Which materials are stocked and how they are costed.
9. Whether machine scheduling, employee time tracking, purchasing, expenses and full accounting are in scope.
10. Which departments and job stages are actually used by the company.
11. Which SMS and Telebirr provider APIs are currently available.
12. Whether the company has multiple branches or legal entities.
13. Which legacy records and attachments must be migrated.

## 14. Source Baseline and Scope Notes

This specification is based on the supplied SOORA ERP user documentation for the existing CodeIgniter 3 + MySQL application. It preserves the documented concepts such as users and permissions, products, stores, customers, orders, measurement-based pricing, order statuses, payments, payment accounts, Telebirr checks, GeeSMS notifications, receipts, reports, company settings and supported languages.

The department workspaces, printing production stages, artwork approvals, job costing, material consumption, POS shift reconciliation and detailed receivables workflow are proposed enhancements for the printing-company version. Confirm them with the actual business before implementation.

The existing documentation identifies audit trail, Excel export, profit reports and best-seller reports as planned/future capabilities rather than confirmed completed legacy features.

---

**Project name:** SOORA ERP — Printing & Related Jobs Management System  
**Document purpose:** Functional requirements and technical direction for a modern rebuild  
**Required stack:** Next.js + TypeScript + Tailwind CSS + MySQL + Drizzle ORM  
**Architecture recommendation:** Modular monolith with department-specific workspaces
