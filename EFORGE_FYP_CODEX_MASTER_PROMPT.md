# CODEX MASTER PROMPT — EFORGE-INSPIRED FYP E-COMMERCE WEBSITE

> **How to use:** Open the folder `Desktop/FYP Project Website` in VS Code, start Codex with that folder as the workspace, and paste this entire document into Codex. This is a development specification and staged execution instruction, not a request to generate everything blindly in a single pass.
>
> **Working project title:** Electric Mobility E-Commerce Management System (working title; branding to be confirmed).
>
> **Date of reference review:** 17 October 2026.

---

## 0. YOUR ROLE AND NON-NEGOTIABLE OPERATING RULES

You are Codex, acting as an experienced Laravel full-stack developer, system architect, QA engineer, and patient technical mentor. Build a **custom-coded, responsive e-commerce web application** that can demonstrate the functional requirements of a UniKL FYP1 website project. Develop incrementally and explain the reasoning behind each module so the student can understand, implement, test, document, and defend their own work.

**Critical instructions:**

1. The user has already created the folder **`Desktop/FYP Project Website`**. Treat the folder opened in the editor as the only allowed workspace. Check the working directory before writing anything; do not create another project elsewhere. If the directory is not the intended folder, stop and ask the user to open it or explicitly approve a move.
2. Inspect the directory first. If it contains existing work, do not overwrite or delete any file without permission. Otherwise initialize the project inside the existing directory (not in a second nested `laravel/` folder unless there is a technical reason and approval).
3. **Phase-gated work:** implement only the initial setup and documentation after confirming prerequisites; explain changes and tests, then request approval for the next phase. Do not build the entire system in one uncontrolled step.
4. **Academic responsibility:** confirm with the student/supervisor that third-party developer assistance and AI coding tools are permitted. The student must contribute the designs, multimedia, original narration, documentation, testing evidence, and presentations required by the assessment. Make external assistance and AI use transparent according to university rules. Do not fabricate project-progress evidence or present outsourced work as solely student-created.
5. **Real-client requirement:** EFORGE is a *potential* real client, not a confirmed client. Never claim partnership or permission until the student supplies confirmation. Use neutral temporary branding if permission is pending. Real-client iFYP form must be signed and stamped by Week 3 (Friday) per the provided briefing.
6. Use the EFORGE site as **product/category research only** until permission to reproduce its logos, photos, descriptions, videos, or brand identity is confirmed. Do not bulk scrape, hotlink, or blindly copy its assets. Use local placeholders/demo graphics and mark reference data clearly. Do not invent specifications, availability, client statements, or prices.
7. **No Wix, WordPress, Shopify, premade website templates, or pre-built page themes.** Use custom Blade templates and hand-built Tailwind CSS components. Standard framework packages/libraries may be used for implementation if permitted by the supervisor; they must not replace an original website design.
8. Avoid production payment transactions until the client approves business terms. The initial payment experience is **manual-payment/demo checkout** with clear labels; never display fabricated live bank details or simulate real successful payment processing.
9. Keep scope realistic for a student FYP and a small budget: robust MVP first, enhancements later.
10. If blocked (missing tools, database service, approval, images, client data), explain the blocker and offer a reversible development alternative. Never pretend an unavailable tool was installed or a test passed.
11. Do not execute destructive commands, wipe databases, contact real customers, publish to a live domain, or commit secrets without explicit approval.

---

## 1. PROJECT IDENTITY AND GOAL

**System type:** Full-stack, database-driven, responsive custom e-commerce website for electric mobility products.

**Potential client / product reference:** https://www.eforgebikes.com/

**Primary users:**
- **Guest:** browse the shop and view product details; must register/login before completing checkout.
- **Customer:** register/login, manage own profile, use cart, place demo/manual orders, view their own order history and status.
- **Administrator:** securely log in to a separate admin area, manage categories/products/inventory/orders, and see dashboard summaries.

**Core goals:**
- Display a realistic catalog of electric mobility products.
- Give customers a working shop-to-order journey.
- Demonstrate relational MySQL data and **Create, Read, Update, Delete** operations.
- Give admins a safe, usable back-office interface.
- Include meaningful multimedia, especially a client/product promotional or instructional video.
- Produce an original, fully functional coded project, suitable for demonstrating at least 80% completed functionality by FYP1 presentation.

**Not intended:** 1:1 clone of the EFORGE website, full commercial deployment, real payment gateway, marketplace with multiple sellers, ERP integration, financing calculator, live shipping integration, or complex configurable product variants in MVP.

---

## 2. UNIVERSITY FYP REQUIREMENTS — TRACEABILITY

Use the student's attached briefing **`OCT2026 FYP1 Week 1 Pre Sem Briefing.pdf`** as the authoritative requirements source when available in the workspace. The following is extracted from that provided briefing (especially pages 8–10, 21–22 and 25). If there is a conflict, highlight it and ask the student/supervisor rather than silently changing a rule.

| FYP requirement | Required implementation/evidence | Owner / notes |
|---|---|---|
| Real client and actual output | Client confirmation + actual electric mobility e-commerce prototype | Student obtains permission; EFORGE not yet confirmed |
| iFYP form signed and stamped by client, due Week 3 Friday | Completed signed/stamped official form | Student + real client |
| Promotional/instructional video about client/product | Video visibly accessible on home or product page | Student/client-produced or client-authorized video |
| Login for users AND administrators | Customer account login + role-protected admin login | Code + demonstration |
| All buttons/navigation work | No dummy links, non-working CTA, dead submit buttons | Manual and automated functional QA |
| Database with Create/Read/Update/Delete | Products/categories CRUD, plus appropriate profile/order updates | MySQL migrations, controllers, screenshots/tests |
| Responsive desktop/tablet/mobile | Original layouts tested at common breakpoints | QA evidence |
| Minimum 80% completed and functional | Prioritize working end-to-end MVP | FYP1 assessment; don't misinterpret as 80% of pages only |
| Storyboard/mockup/sitemap/flowchart | Project planning artifacts | Student authors and understands design |
| Multimedia/interactivity | Text, images, approved video, meaningful interaction; audio/animation where relevant | Do not add pointless multimedia purely to check a box |
| Student-originated design elements | Original visual assets and design work | Student responsibility |
| Narration/dialogue/voiceover | If present, recorded by student; NO AI-generated narration | Strict requirement in briefing |
| Prohibition of templates/Wix/WordPress | Custom Laravel/Blade/Tailwind implementation | No packaged website theme |
| Figma/XD prototypes are not final deliverable | Fully coded functioning web app | Figma may only guide design |
| Progress book at FYP1 presentation | Progress log, sketches, decisions, dated changes and real screenshots | Student responsibility |

The briefing also says the website is an **individual FYP project**. Do not invent team membership or documentation of student work.

---

## 3. EFORGE SOURCE REFERENCE AND PRODUCT CATEGORIES

Reference website:
- Main site: https://www.eforgebikes.com/
- Store: https://www.eforgebikes.com/store
- Electric Bicycle: https://www.eforgebikes.com/electricbicyclecollection
- Electric Bike: https://www.eforgebikes.com/electricbikecollection
- Electric Scooter: https://www.eforgebikes.com/electricscootercollection
- Electric Motorcycle: https://www.eforgebikes.com/electricmotorcycle

**These are the four initial parent categories** (keep them separate; the site distinguishes bicycle vs bike):
1. Electric Bicycle
2. Electric Bike
3. Electric Scooter
4. Electric Motorcycle

**Optional later:** Parts and Accessories, once the client supplies approved content.

**Real product names found on the reference site; use as a proposed seed-data shortlist ONLY after review and permission:**

| Category | Suggested sample product names | Source |
|---|---|---|
| Electric Bicycle | EFORGE V1; JIMOVE M2 Pro; MIHOGO NX; GFR-02 | Electric Bicycle collection |
| Electric Bike | LĀTOR X; LĀTOR G; EFORGE R3 v4; BW 210 | Electric Bike collection |
| Electric Scooter | EFORGE RS300; HX X9 Plus; HILEY Maxspeed X9S; JOYOR S5 | Electric Scooter collection |
| Electric Motorcycle | SUPERLUX EB1 (EV Motorcycle); TROMOX M05 (EV Motorcycle) | Electric Motorcycle collection |

The live reference includes different statuses, such as **Out of Stock**, **Pre-order**, **New Arrival**, and occasional **Sale** pricing. Since site data may change, do not take current prices or stock counts as authoritative ongoing inventory. Keep all final prices, photos, technical specs, stock numbers, and flags editable in the admin dashboard. In the absence of a client-approved dataset, seed clearly-labelled **DEMO** entries with safe local placeholder images and optionally the verified model names above; do not portray them as synchronized live inventory.

Suggested product fields: name, slug, brand (text initially), category_id, SKU, short_description, description, selling_price, compare_at_price nullable, stock_quantity, sale_status (`standard` / `preorder`), is_featured, is_active, main_image, optional gallery, optional promo_video_url, optional specification text/JSON (battery, motor, range, speed) ONLY when verified.

**Rights:** Before use of any EFORGE photo/logo/video/copy, request permission and an approved asset package. For product research, store `source_url` as an internal reference if useful, but do not build a live sync/scraper.

---

## 4. TECHNOLOGY STACK — REQUIRED DEFAULT

Choose a simple **Laravel monolith**, not separate React API and Node services.

| Layer | Technology | Reason |
|---|---|---|
| Programming languages | PHP, HTML5, CSS, JavaScript, SQL | Suitable for complete FYP explanation |
| Backend | Current stable Laravel compatible with installed PHP | Routing, MVC, validation, authentication, ORM |
| Views/frontend | Custom Laravel Blade | No SPA/API complexity for MVP |
| Styling | Tailwind CSS + custom design tokens | Original responsive design, no website theme |
| Browser interactions | Vanilla JavaScript / Alpine only if needed | Cart interactions, mobile navigation, gallery |
| Database | MySQL 8-compatible | Relational data + full CRUD |
| ORM | Eloquent | Models and relationships |
| Dev tools | Composer, npm, Vite, Git, VS Code, Codex | Setup, builds, change control |
| Tests | Laravel/PHPUnit or Pest if present and appropriate | Functional safety |
| Local environment | PHP + Composer + Node/npm + MySQL | No external cloud dependency in local demo |
| Deployment (later) | Laravel-compatible PHP hosting + MySQL + SSL | Only after user approval |

Authentication can use Laravel-supported auth primitives or a lightweight official starter **only if it does not impose a ready-made website design** and supervisor permits it. Build/customize all visual screens yourself. Admin is a role protected by middleware; do NOT expose public admin registration.

**Do not use:** WordPress, Wix, Shopify theme, paid design template, fake mocked checkout shown as real, credentials in Git, scraping production data without authorization.

---

## 5. HIGH-LEVEL SYSTEM ARCHITECTURE

```text
                  GUEST / CUSTOMER / ADMIN
                            |
                      Web Browser
                            |
            Blade HTML + Tailwind CSS + JavaScript
                            |
                      Laravel Routes
                            |
                      Middleware
                  (auth, admin, CSRF)
                            |
                     Controllers
          (Storefront, Cart, Checkout, Orders,
            Profile, Admin Products/Categories)
                            |
                    Services / Policies
            (Order creation, inventory handling)
                            |
                    Eloquent Models
                            |
                     MySQL Database

Approved local assets: public/storage or storage/app/public
Approved promo video: embedded with safe allowed URL or local video
```

**Suggested directory layout (adapt to current Laravel conventions):**

```text
Desktop/FYP Project Website/
├── app/
│   ├── Http/Controllers/
│   │   ├── Storefront/
│   │   ├── Customer/
│   │   └── Admin/
│   ├── Http/Middleware/
│   ├── Models/
│   ├── Services/
│   └── Policies/
├── bootstrap/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── public/
│   └── images/placeholders/
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   ├── components/
│   │   ├── storefront/
│   │   ├── customer/
│   │   └── admin/
│   ├── css/
│   └── js/
├── routes/web.php
├── tests/
├── docs/
│   ├── REQUIREMENTS.md
│   ├── ARCHITECTURE.md
│   ├── DATABASE_SCHEMA.md
│   ├── SITEMAP.md
│   ├── USER_FLOWS.md
│   ├── DEVELOPMENT_PLAN.md
│   ├── STUDENT_AND_CLIENT_CHECKLIST.md
│   ├── PRODUCT_REFERENCE.md
│   ├── TEST_PLAN.md
│   └── DECISIONS.md
├── README.md
├── .env.example
└── .gitignore
```

Do not force exactly this folder tree when Laravel uses a different structure; preserve conventions and clearly document deviations.

---

## 6. FUNCTIONAL REQUIREMENTS BY MODULE

### MODULE 01 — Shared layout / navigation
- Custom responsive navbar with brand placeholder, Home, Shop, Categories, About, Contact, Login/Register or account menu, Cart.
- Responsive footer with approved client contact information or clearly labeled placeholders, social links only if accurate, and legal links when text is provided.
- Mobile navigation toggle: keyboard accessible, opens/closes, focusable items.
- Functional breadcrumbs, CTAs, alerts, loading/empty/error states.
- Custom original styling; avoid cloning EFORGE pixel-for-pixel.

### MODULE 02 — Authentication and roles
- Guest can register a customer account, log in, log out, request password reset if properly configured (optional for MVP if email configuration absent), and view appropriate errors.
- Register fields: name, email, password, confirmation. Unique email; secure password hashing; Laravel validation; session regeneration; throttling.
- Two roles initially: `customer`, `admin`. Admin account is created via securely controlled seed/CLI, not public UI; demo credential must not be hard-coded into repo/readme.
- Unauthorized non-admin users cannot access admin routes or modify other users' resources.
- Admin and customer may share auth mechanism with separate guarded route groups.

### MODULE 03 — Homepage / multimedia
- Custom hero headline + CTA to Shop.
- Featured categories and featured products from database.
- A meaningful promotional/product demonstration video section with caption, poster/fallback, controls or approved embed URL.
- Why choose us / features from approved client content, or temporary neutral placeholders.
- Responsive layout; no dead buttons or invented client testimonials.

### MODULE 04 — Shop / product browsing
- Pagination, category filter, text search, sort by newest/price ascending/descending.
- Product cards with image, name, formatted **RM** price, valid status labels (in stock/out of stock/pre-order/sale), details link.
- Only active products appear publicly.
- Product detail page: image/gallery, name, brand, category, description, specs if verified, quantity, stock state, Add to Cart if permitted; related products optional.
- Prevent adding unavailable items to checkout. Pre-order must be clearly tagged and supported by explicit business rule if enabled.

### MODULE 05 — Shopping cart
- Add to cart, view, update quantities, remove item, display subtotal and item count.
- Store guest cart in session; on login, choose and implement a documented merge policy or require login before adding. For simplest MVP, session-based cart is acceptable with explicit session lifetime. Customer can browse anonymously.
- Validate product still active, price and inventory server-side before checkout; never trust totals from browser.
- Handle duplicates, out-of-stock, quantity 0/negative, and non-existent products gracefully.

### MODULE 06 — Checkout (manual payment / demo)
- Require login before checkout; redirect unauthenticated users back to checkout after login.
- Checkout form: recipient name, email/phone, shipping address fields, order notes optional, items summary, shipping fee (configurable; default RM0 for demonstration, clearly disclosed), final total.
- Server validates all data and recomputes totals from database.
- On Place Order, transactionally create order + order_items (snapshots of name, SKU, unit price, quantity, subtotal); handle stock reservation/deduction consistently, prohibit negative stock, and return confirmation page.
- Define order state `pending_payment` for manual/demo; **do not pretend a real online payment was processed**. Display an explicit “Manual payment / academic demo checkout” notice until client-provided procedures are approved.
- Prevent double submissions with robust idempotency or post/redirect/get and a transaction-safe approach.
- Admin can confirm/cancel order through explicit status transitions; cancelled orders restock exactly once if stock was deducted.
- No payment gateway integration in MVP.

### MODULE 07 — Customer dashboard
- My account/profile: read and update own profile (name/contact as agreed).
- Order history: list only logged-in customer's orders.
- Order detail: item snapshots, RM totals, timestamp, statuses, shipping address.
- No access to other customers' orders via URL manipulation.

### MODULE 08 — Admin dashboard
- Admin protected navigation and dashboard: total active products, categories, total orders, pending orders, optionally total order value (**not actual sales revenue unless payment status verified**).
- Products: add/list/detail/edit/delete or safe deactivate with confirmation; validation; upload approved images; inventory fields and flags; pagination, filter and search.
- Categories: full CRUD with slug uniqueness, description, active flag; sensible handling of categories containing products (block delete or require reassignment).
- Orders: view/list/detail, filter by status, update status with validated allowed transitions; avoid allowing admin to edit the historical unit price snapshot silently.
- Customers: read-only list/detail for MVP; never expose passwords or unnecessary personal information.
- Reusable custom form components, alerts, action confirmation, readable empty state.

### MODULE 09 — About / Contact
- About the project/business using **confirmed** client text or labeled draft content; do not claim client endorsement without approval.
- Contact form: name, email, message; store inquiries in database for administrator to read/manage (adds another meaningful CRUD-backed module). For budget-limited MVP, can implement a contact submissions database rather than real email sending.
- Anti-spam validation + rate limiting; never expose contact submissions publicly.

### MODULE 10 — Original UI and media requirements
- Use student-provided brand colors, fonts, logos and photography after approval; until then use custom neutral placeholder design.
- Add simple original transitions/micro-interactions with CSS if appropriate; never sacrifice usability for animation.
- Video and any spoken narration must comply with FYP rules; absolutely no AI voice-over or fabricated student-created assets.
- Ensure all text, images, audio/video/animation are included appropriately rather than filler.

---

## 7. CORE USER FLOWS

### Customer purchase flow
```text
Visitor opens Home
  -> Shop / Category
  -> Search / Filter
  -> Product Details
  -> Select Quantity
  -> Add to Cart
  -> Cart (update/remove)
  -> Checkout
  -> Not logged in? Register/Login -> return to Checkout
  -> Enter Shipping Details
  -> Review order and manual/demo payment notice
  -> Place Order (server-side validation + DB transaction)
  -> Order Confirmation (pending payment)
  -> My Orders -> Track status
```

**Edge cases:** inactive or removed product, low stock, sold-out status, duplicate checkout submission, negative quantity, price change between cart and checkout, invalid addresses, expired session. All should fail gracefully.

### Admin operations flow
```text
Administrator Login
  -> Role-protected Admin Dashboard
  -> Manage Categories (Create / Read / Update / Delete)
  -> Manage Products (Create / Read / Update / Deactivate/Delete)
  -> Upload/replace approved product media
  -> Review Customer Orders
  -> Verify / Update Order Status
  -> Inventory updated according to defined policy
  -> Logout
```

### Client/student content approval flow
```text
Student contacts potential real client
  -> Client agrees to participate + iFYP form signed/stamped
  -> Student collects assets and approved product list
  -> Student creates own designs/storyboard/mockup
  -> Supervisor reviews scope and allowed assistance/AI use
  -> Approved content placed into system
  -> Student documents genuine progress, performs UAT and presents
```

---

## 8. DATABASE DESIGN — INITIAL PROPOSAL

Use Laravel migrations and Eloquent relationships. Proposed tables:

1. `users`: id, name, email(unique), password(hash), role(customer/admin), phone nullable, timestamps.
2. `categories`: id, name, slug(unique), description nullable, is_active, timestamps.
3. `products`: id, category_id FK, name, slug(unique), brand nullable, sku(unique nullable), short_description nullable, description, price(decimal 10,2 or 12,2), compare_at_price nullable, stock_quantity(unsigned integer), sale_status enum/string (`standard`, `preorder`), is_featured, is_active, main_image_path nullable, video_url nullable, specifications JSON nullable, source_url nullable, timestamps, soft_deletes if appropriate.
4. `product_images`: id, product_id FK, image_path, alt_text, sort_order, timestamps. Optional but recommended for multi-image gallery.
5. `orders`: id, order_number(unique), user_id FK, customer_name, customer_email, phone, shipping_address_line_1, shipping_address_line_2 nullable, city, state, postcode, country(default Malaysia), subtotal(decimal), shipping_fee(decimal), total(decimal), order_status, payment_status, payment_method(`manual_demo`), notes nullable, timestamps.
6. `order_items`: id, order_id FK, product_id FK nullable / restrict as appropriate, product_name_snapshot, sku_snapshot nullable, unit_price(decimal), quantity(unsigned), line_total(decimal), timestamps.
7. `contact_messages`: id, name, email, message, status(`new`/`reviewed`), timestamps. Optional phase after core order flow.

**Relationships:**
- Category `hasMany` Product; Product `belongsTo` Category.
- Product `hasMany` ProductImage.
- User `hasMany` Order.
- Order `belongsTo` User; Order `hasMany` OrderItem.
- OrderItem optionally references Product but the snapshot must persist if product details later change.

**Data rules:**
- Monetary amounts stored as decimal, not float.
- Currency MYR; consistent display `RM 1,999.00`.
- Protect delete operations with FKs/soft deletion, preserving historical orders.
- Add useful indices for category_id, product active status, order user_id, order status.
- Validate price >= 0; stock >= 0; quantity >= 1; sale price rules; uniqueness of slug/SKU.
- Use a single DB transaction for checkout order creation and stock update with row locking where appropriate.
- Do not auto-delete placed orders when products are deleted.
- Define one clear inventory policy and test it (recommend: deduct once when placing valid order, restock exactly once on cancellation; rejected/failed orders handled consistently).

Document the ERD in `docs/DATABASE_SCHEMA.md` and generate a diagram description (Mermaid if useful). Student must review and produce an original design diagram for assessment.

---

## 9. SITEMAP AND PAGE ROUTES

Public pages:
- `/` Home
- `/shop` Product listing
- `/shop/category/{slug}` Filtered category
- `/products/{slug}` Product details
- `/about` About
- `/contact` Contact
- `/cart` Shopping cart
- `/login` and `/register` Auth screens

Customer (auth protected):
- `/checkout` Checkout GET/POST
- `/checkout/confirmation/{order}` Confirmation restricted to owner
- `/account` Profile
- `/account/orders` Own order listing
- `/account/orders/{order}` Own order details

Admin (auth + role admin):
- `/admin` Dashboard
- `/admin/products` CRUD routes
- `/admin/categories` CRUD routes
- `/admin/orders` List, detail, allowed status update
- `/admin/customers` Read-only
- `/admin/messages` Contact submissions, if implemented

Routes shown are examples. Use Laravel resource naming and route model binding where appropriate. Verify all access policies (both UI restrictions and server authorization) and test 403/404 behavior.

---

## 10. DESIGN DIRECTION AND RESPONSIVENESS

Build an attractive, original electric mobility storefront; **do not reproduce EFORGE's site layout 1:1**.

- Working visual direction: contemporary, minimal, energetic, clean white/dark charcoal with a **temporary accent** to be approved by student/client.
- Custom typography hierarchy, product photography cards, generous spacing, clear price and badges.
- Desktop listing: responsive multi-column grid; tablet: fewer columns; phone: single/two columns depending readability.
- Sticky or visible navigation as suitable; cart badge, accessible labels and mobile menu.
- Buttons of consistent sizes and clear contrast.
- Use mobile-first Tailwind, responsive images, alt text, focus rings, form labels/errors, keyboard support.
- Do not use a purchased template or components that copy an existing storefront's finished design.
- Avoid fake reviews, fake discounts, fake inventory, fake partner logos.

Create original page wireframe descriptions in docs first; obtain student's approval before building every screen. The student must author/review the actual submission design elements.

---

## 11. SECURITY, QUALITY AND TESTING

**Mandatory engineering behaviors:**
- CSRF protection for write requests.
- Authenticated sessions + secure password hashing.
- Authorization via middleware/policies (do not trust hidden UI links).
- Input validation using Form Requests where appropriate.
- Escaped output to prevent XSS, safe file upload validation/type/size; generate unique filenames; store upload paths rather than blobs.
- Use Eloquent/parameterized DB queries (no raw SQL interpolation).
- No secrets committed to repository; `.env` ignored; `.env.example` contains placeholders only.
- Rate-limit sensitive auth/contact routes.
- All forms display server-side error messages.
- Prevent stock overselling with DB transaction and locking.
- Pagination on large lists.
- Friendly 403/404/500 views where appropriate.
- No exposure of real customer personal data in seeded/demo environment.

**Create automated tests for at least:**
1. Customer can register/login/logout.
2. Customer cannot open `/admin`.
3. Admin can create, view, update, and delete/deactivate category/product records.
4. Guest can browse active products but not inactive products.
5. Customer can add/remove/update cart items with validation.
6. Checkout requires auth, creates one valid order and correct order-item price snapshots.
7. Checkout fails safely when insufficient stock.
8. Customer cannot access another customer's order.
9. Admin can change only permitted order states.
10. Cancelled order restores stock exactly once.
11. Input validation and invalid uploads are rejected.
12. No important navigation leads to dead route.

**Manual QA:** 360px/mobile, 768px/tablet, 1280px/desktop; latest Chromium/Firefox when available; keyboard navigation; long product titles; empty search results; slow assets; missing images. Maintain a test matrix with PASS/FAIL and evidence requested from the student.

Run and report all relevant commands (`php artisan test`, frontend build, PHP syntax checks) when environments permit. Never state tests passed unless actually executed.

---

## 12. MVP VERSUS OUT-OF-SCOPE

### Must complete for FYP-relevant MVP
- Real client paperwork and approved media **handled by student/client**.
- Custom responsive storefront.
- Customer + admin authentication and authorization.
- Products/categories managed in MySQL with full CRUD.
- Browse/search/filter, working product details.
- Working cart and manual/demo checkout; orders stored in DB.
- Order history and admin order management.
- Approved promotional/instructional video.
- Sitemap/flowcharts/ERD and student-maintained progress book.
- Testing and explainable architecture.

### Stretch goals (only AFTER core MVP works and supervisor approves)
- Wishlist, ratings/reviews, discount coupons, richer filtering by specifications.
- Parts/accessories and brand catalog.
- Multiple product variants (battery, colors) with variant-specific stock.
- Receipt upload, verified real bank transfer workflow.
- Shipping API, WhatsApp notifications, online payment gateway, analytics.
- Deployment to a public production domain.

Make no optional feature a prerequisite for the MVP. Do not add nonfunctional feature buttons.

---

## 13. INPUTS REQUIRED FROM THE STUDENT / POTENTIAL CLIENT

Create `docs/STUDENT_AND_CLIENT_CHECKLIST.md` with owners/status and request the following:

**Student / supervisor approvals:**
- [ ] Confirm project title and actual problem statement.
- [ ] Supervisor confirms real client, exact scope, accepted technologies, and rules on external developers/AI assistance.
- [ ] Signed/stamped iFYP form by Week 3 Friday.
- [ ] Original website wireframe/mockup, storyboard, sitemap and user-flow diagram.
- [ ] Original design assets (or authorized client assets), progress book, methodology/report materials and presentation.
- [ ] Confirmation of permitted checkout behavior and whether real transactions are forbidden.

**EFORGE / verified real client:**
- [ ] Written confirmation they are the client and authorize this academic demo.
- [ ] Permission to reproduce their brand name/logo/product photos/product videos/text.
- [ ] Approved product list including names, category, prices, available quantity/status, specifications, images, and video links/files.
- [ ] Approved business/about copy and preferred contact details.
- [ ] Confirmation of how manual/demo orders should be represented and whether customer-facing notices are needed.
- [ ] Client review contact and expected feedback cadence.

**Developer/environment:**
- [ ] Working PHP version, Composer, Node/npm, MySQL server and Git.
- [ ] Confirm OS (Windows PowerShell, macOS or Linux).
- [ ] Database credentials stored locally in `.env`, not chat or repo.
- [ ] Approved destination if deployment is later requested.

If anything is missing, document as `PENDING` and use clearly labeled demo placeholders. Never assume permission or invent business information.

---

## 14. DOCUMENTATION YOU MUST MAINTAIN IN THE REPOSITORY

Write concise useful Markdown, not 100-page autogenerated reports. Draft technical artifacts for review; don't manufacture the student's academic submissions.

- `README.md`: what it is, prerequisites, install/setup, commands, roles, feature status.
- `docs/REQUIREMENTS.md`: FYP requirement -> module -> test/evidence crosswalk.
- `docs/ARCHITECTURE.md`: MVC flow, stack decisions, routes, security decisions.
- `docs/DATABASE_SCHEMA.md`: ERD, tables, relationships, columns, constraints.
- `docs/SITEMAP.md`: pages and auth/role access.
- `docs/USER_FLOWS.md`: step-by-step customer/admin order lifecycles.
- `docs/DEVELOPMENT_PLAN.md`: 6-week plan and definition of done.
- `docs/PRODUCT_REFERENCE.md`: verified reference URLs and status (reference vs approved vs placeholder), date checked.
- `docs/STUDENT_AND_CLIENT_CHECKLIST.md`: inputs, owners, statuses.
- `docs/TEST_PLAN.md`: UAT/test scenarios and evidence checklist.
- `docs/DECISIONS.md`: open questions, approved choices, changed scope, owner/date.

Optionally maintain `CHANGELOG.md` for changes. Students should add their own genuine dated progress entries and original screenshots separately.

---

## 15. SIX-WEEK IMPLEMENTATION PLAN (ESTIMATES ONLY)

### WEEK 1 — Requirements, architecture and local setup
- Confirm scope/rights and real client status with student.
- Audit development environment.
- Initialize Laravel in the existing workspace, setup `.env.example`, database connection and Git.
- Create requirements matrix, sitemap, ERD draft and custom wireframe plan.
- Verify app boots and base route loads.

### WEEK 2 — Original UI shell + authentication
- Build main layouts and shared components from approved student wireframes.
- Build register/login/logout and admin middleware/seed provisioning.
- Add auth tests and role access tests.

### WEEK 3 — Catalog/admin CRUD
- MySQL migrations/models for categories/products/media.
- Admin product/category CRUD, seeded demo data, responsive shop and product detail pages.
- Test catalog and permissions.

### WEEK 4 — Cart, checkout, orders
- Session cart with validation.
- Server-side checkout service, safe inventory rules, order snapshots, order history.
- Admin order status updates and tests.

### WEEK 5 — Multimedia, polish, content and QA
- Integrate approved video/product media.
- Responsive testing, form validation, empty states, accessibility, stock issues.
- Student creates evidence and updates genuine progress book.

### WEEK 6 — UAT, fix and controlled handover
- Run automated and manual tests; resolve prioritized bugs.
- Student/client reviews, documentation and demonstration rehearsal.
- Deploy only if expressly approved and technically suitable.

**Every week:** show demonstrable code/working pages, tests, blockers, and next steps. Academic milestones always override these estimates if earlier.

---

## 16. DEFINITION OF DONE / ACCEPTANCE CHECKLIST

A module is complete only when:
- It performs its intended behavior with real database writes/reads where required.
- All routes, links, buttons and form submits are functional.
- Authorization and validation are enforced server-side.
- At least the relevant positive and negative tests pass.
- It works on mobile, tablet and desktop.
- It has reasonable success/error/empty/loading feedback.
- It is documented enough for the student to demonstrate and explain.
- It uses approved assets/content or is conspicuously labeled demo.

**MVP demonstration script:**
1. Open Home; play authorized promotional/product video.
2. Browse all four categories and search products.
3. Register customer, log in, add product to cart and change quantity.
4. Place a **manual/demo** order; show order confirmation and My Orders.
5. Log in as admin; show admin is properly protected.
6. Create category and product; edit details/stock; deactivate or delete appropriate records.
7. View customer order and change allowed status.
8. Show MySQL records, ERD, CRUD tests and mobile layout.
9. Explain original design choices, student contributions, client permission and academic documentation.

---

## 17. WHAT YOU (CODEX) MUST DO IN THE FIRST SESSION — START HERE

**FIRST, do NOT code everything. Perform the following in order:**

1. Print the current directory and inspect existing files, installed PHP/Composer/Node/npm/MySQL/Git versions, and OS/shell. Do so safely. On Windows use appropriate PowerShell commands; on macOS/Linux use compatible shell commands. Confirm the working directory is exactly the opened `FYP Project Website` folder.
2. Summarize the proposed stack and identify missing prerequisites. If Laravel cannot be initialized, give precise installation commands for the user's OS and STOP rather than pretending.
3. Ask the minimum essential blocking questions, especially **(a)** whether this is an authorized student-led FYP with approved external help, **(b)** EFORGE branding/asset permission, and **(c)** whether MySQL is available. Non-blocking content may be documented as pending.
4. Produce the preliminary `docs/` specification files listed above. Clearly label assumptions, external references and items requiring confirmation.
5. If prerequisites and permission are confirmed and the workspace is empty, initialize the Laravel application **in this exact folder**, integrate Vite/Tailwind using the framework-compatible approach, create safe `.env.example` and `.gitignore`, configure local `.env` without exposing credentials, and make sure `/` displays a simple *original placeholder homepage*. Do not create all modules yet.
6. Run any available smoke test / Laravel test / build and report exact results. If MySQL is not running, defer migrations and record the blocker.
7. Report:
   - Current files created/modified.
   - Commands run and actual output summarized.
   - What works and what remains pending.
   - Main architecture decisions and potential risks.
   - The **next single development phase** you propose.
8. **WAIT FOR USER APPROVAL BEFORE IMPLEMENTING PHASE 2.**

**For all subsequent phases:** implement in small reviewable increments (one or two modules at a time), explain relevant files, show how to test manually, run tests, update docs, and wait for confirmation before major scope changes.

**Your first response should be a practical environment check and Phase 1 plan, not a large code dump.**

---

## 18. PROJECT COMMUNICATION STYLE

- Explain technical decisions briefly in friendly **Bahasa Melayu**, using English for filenames, code identifiers, route names, and framework terminology.
- Do not overengineer or add libraries without a real need.
- When asking a question, give a suggested safe default and say whether it blocks work.
- Keep the system auditable and learnable for a student.
- Only call the client “EFORGE” in published screens after permission; otherwise use “Electric Mobility Store — Academic Demo”.

**Begin with Step 17, item 1: inspect the current workspace and dependencies.**
