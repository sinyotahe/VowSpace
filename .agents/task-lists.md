# Task List — VowSpace

## 🟢 Completed (Frontend MVP)

- [x] Install Breeze Blade + Alpine.js
- [x] Layout System (app, sidebar, navigation, components)
- [x] Halaman Dashboard (stat cards + undangan terbaru + quick actions)
- [x] Invitation Builder (index, create, edit, 12 sections)
- [x] Template System (grid, filter kategori)
- [x] Guest Management (index, create, edit, import CSV)
- [x] Gallery Page (upload + grid + delete)
- [x] RSVP View (stats + table)
- [x] Analytics Page (daily chart + device + traffic)
- [x] Subscription / Pricing Page (3 plans + current plan)
- [x] Wish Management (list + approve + delete)
- [x] JavaScript / Alpine.js Components (builder, countdown, music, import)

## 🟢 Completed (Backend & Database)

### Database Migrations & Models
- [x] Migration + Model `templates` (8 templates seeded)
- [x] Migration + Model `invitations` (soft deletes, slug, full columns)
- [x] Migration + Model `guests` (group, category, notes)
- [x] Migration + Model `rsvps` (guest_count, food_preference, responded_at)
- [x] Migration + Model `wishes` (emoji, is_approved)
- [x] Migration + Model `galleries` (type, path, sort_order)
- [x] Migration + Model `subscriptions` (plan, status, expires_at)
- [x] Migration + Model `payments` (amount, method, status, proof_image)
- [x] Migration + Model `checkins` (guest_name, phone, checked_in_at)
- [x] Migration + Model `page_visits` (visitor_ip, device_type, referrer)
- [x] Migration + Model `invitation_sections` (section_key, is_enabled, content JSON)

### Controller Logic
- [x] CRUD lengkap InvitationController (index, create, store, edit, update, destroy, publish, preview)
- [x] CRUD lengkap GuestController (index, create, store, edit, update, destroy, import CSV)
- [x] CRUD lengkap GalleryController (index, store multiple upload, destroy)
- [x] CRUD lengkap RsvpController (index, updateStatus)
- [x] CRUD lengkap WishController (index, store, approve, destroy)
- [x] CRUD lengkap AnalyticsController (daily visits, device stats, traffic sources)
- [x] Logic SubscriptionController (plans, update plan)
- [x] CheckinController (admin index, public check-in form + store)

### Relationships
- [x] User hasMany Invitations, hasOne Subscription, hasMany Payments
- [x] Invitation belongsTo User/Template, hasMany Guests/Rsvps/Wishes/Galleries/Sections/PageVisits/Checkins
- [x] Guest belongsTo Invitation, hasOne Rsvp
- [x] Rsvp belongsTo Invitation, belongsTo Guest
- [x] Wish/Gallery/PageVisit/InvitationSection/Checkin belongsTo Invitation
- [x] Subscription belongsTo User, hasMany Payments
- [x] Payment belongsTo User, belongsTo Subscription

### Routes
- [x] All routes nested under `/invitations/{invitation}` untuk: guests, galleries, rsvps, wishes, analytics, checkins
- [x] Named routes consistent (guests.index, galleries.index, dll)
- [x] Auth middleware on all protected routes
- [x] Public check-in route (`/invitation/{slug}/check-in`)
- [x] Invoice/payment history route (`/payments`)

## 🟢 Completed — File Upload & Media (Phase C)

- [x] Install Spatie Media Library
- [x] Upload foto cover undangan (Alpine AJAX, preview, remove)
- [x] Upload foto profil pasangan (groom + bride, Alpine AJAX, preview, remove)
- [x] Upload galeri foto (multiple, drag-drop, Alpine preview grid)
- [x] Upload gambar QRIS (Alpine AJAX, preview, remove)
- [x] Upload video (Alpine AJAX, preview with `<video>` player, remove)
- [x] Image compression & optimization (Spatie conversions: thumb 300x300, optimized 1200px)
- [x] Cloud storage (S3/MinIO) — config & env vars ready

## 🟢 Completed — Guest-Facing Features

- [x] Public invitation page (`/invitation/{slug}`) — full 12-section layout, theme color, responsive
- [x] RSVP form publik (konfirmasi kehadiran + honeypot anti-spam)
- [x] Wishes / Guestbook publik (form + approved list + honeypot anti-spam)
- [x] Countdown timer live (Alpine.js component, 4 box: hari/jam/menit/detik)
- [x] Music player floating button (Alpine.js, autoplay toggle)
- [x] Google Maps embed (iframe di event + location section, link ke Google Maps)
- [x] QRIS image upload & display (di gift section, via Spatie Media Library)
- [x] Copy nomor rekening (Clipboard API via Alpine.js @click)

## 🟢 Completed — Frontend Enhancements (Batch 2)

- [x] Toast notifications (Alpine.js auto-dismissing toasts) — replaces inline `@if(session())`
- [x] Form validation UI (error states: red borders, `@error` messages, `old()` value preservation) — RSVP, Wish, Guest forms
- [x] Lightbox gallery viewer (click to expand, prev/next nav, keyboard escape)
- [x] Live preview realtime di invitation builder (phone mockup iframe)
- [x] Premium template badges & access control (lock overlay for free users, backend validation)
- [x] Meta tags / Open Graph (OG, Twitter Card, Schema.org Event markup)
- [x] Responsive bottom navigation bar (mobile icon-only, desktop icon+label)

## 🟢 Completed — Additional Features

- [x] Invoice / Payment history page (`/payments`) — table with status badges, proof images
- [x] QR check-in system — public check-in form (`/invitation/{slug}/check-in`), admin index with stats
- [x] Alpine `toastManager` component — reusable global toast system

## 🟢 Completed — Premium Features (Phase 2)

- [x] Payment gateway Midtrans (MidtransController, Snap checkout, notification webhook, finish/unfinish/error)
- [x] Subscription billing & upgrade (checkout flow via Midtrans, auto-activation on settlement, plans page integration)
- [x] Advanced analytics (Chart.js bar chart, real-time polling 30s, RSVP breakdown stats)

## 🟢 Completed — Infrastructure

- [x] Rate limiting (RateLimiter public-forms: 5/min per IP, throttle middleware on RSVP/wishes/check-in)
- [x] Sitemap & SEO (SitemapController: sitemap.xml + robots.txt routes)
- [x] Email notifications (InvitationMail mailable + GuestInvitation notification + send button on guest list + email column on guests table)
- [x] Cache layer (Cache::remember() on template list, Redis config ready)
- [x] Queue system (database driver functional, Redis config in .env.example)
- [x] Custom domain support (domain_verified_at column, fillable/casts on Invitation model)

### ✅ Implemented — Multi-Tenant (Lightweight)
- [x] TenantScope global scope (filters by `user_id` on all models)
- [x] `BelongsToTenant` trait (applied to Invitation, Subscription, Payment)
- [x] `IdentifyTenant` middleware (resolves tenant from subdomain)
- [x] Migration: `subdomain` column on `users` table (unique, auto-generated on register)
- [x] Subdomain generation on registration (`generateUniqueSubdomain`)
- [x] Global middleware registered in `bootstrap/app.php`

### ✅ Implemented — Custom Domain
- [x] `ResolveCustomDomain` middleware (matches host → invitation)
- [x] `DomainVerificationController` (initiate, check TXT record, remove)
- [x] `VerifyDomainDns` job (queueable DNS verification)
- [x] `invitations:verify-domains` Artisan command
- [x] Domain verification via TXT record (token-based)
- [x] Subscription gating ready (domain changes only allowed on Premium+)
- [x] Nginx config template (`deploy/nginx-custom-domain.conf`)
- [x] Scheduler: `invitations:verify-domains` runs daily

## 🟢 Completed — Testing

- [x] Feature tests untuk auth (Breeze bawaan: 15 test — register, login, logout, password, email)
- [x] Feature tests untuk CRUD invitations (InvitationTest: 13 test — CRUD, auth, premium, public)
- [x] Feature tests untuk guest management (GuestTest: 9 test — CRUD, auth, CSV import, validation)
- [x] Feature tests untuk RSVP (RsvpTest: 6 test — admin, public, honeypot, validation)
- [x] Feature tests untuk Wish (WishTest: 7 test — admin approve, public, honeypot)
- [x] Feature tests untuk Gallery (GalleryTest: 5 test — view, upload, delete, auth, validation)
- [x] Feature tests untuk Checkin (CheckinTest: 5 test — admin, public, duplicate, 404, auth)
- [x] Feature tests untuk Analytics (AnalyticsTest: 4 test — view, breakdown, auth)
- [x] Feature tests untuk Subscription (SubscriptionTest: 5 test — plans, update, current, auth)
- [x] Unit tests untuk models (UserModelTest: 5 test — subdomain generation + collision; InvitationModelTest: 5 test — relationships, soft deletes, casts)
- [ ] Browser tests (Laravel Dusk / Playwright) — 🔴 Future

**Total: 88 test, 188 assertions ✅**

## 🔴 Future — Phase 3 (Post-MVP)

- [ ] AI love story generator
- [ ] AI wedding quotes
- [ ] AI color recommendations
- [x] Drag-and-drop builder (section reordering + enable/disable toggle)
- [x] Template marketplace (public browsing, filter, sort, pagination, guest-friendly)
- [x] Designer accounts (controllers, views, middleware, revenue share, sidebar, factories, self-register)
- [x] Revenue sharing (Implemented with designer dashboard and template management)
- [ ] Mobile app (Android/iOS)
