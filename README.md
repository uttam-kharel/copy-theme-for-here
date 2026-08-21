# 🏥 Shubham International Hospital — Website & CMS

A fully dynamic, admin-managed hospital website built with **Laravel 11**, **Livewire 3**, and **Tailwind CSS v4**. Every piece of content — from navigation and hero sections to doctor profiles and blog posts — is editable from the admin panel with zero code changes.

---

## ✨ Features

### Public Website
- **Homepage** with 9 DB-driven sections (hero, stats, about, departments, services, doctors, testimonials, CTA, contact)
- **Department detail pages** with services and affiliated doctors
- **Doctor profile pages** with education, experience, OPD schedule, achievements, languages, and related doctors
- **Doctor directory** with department filtering and pagination
- **Blog** with article listing and full post pages
- **Contact page** with dynamic form and settings-driven info cards
- **Dynamic navigation** with dropdown menus (header + footer, configurable per item)
- **Sticky header** with scroll shadow effect
- **Dark mode** toggle (persisted via localStorage)
- **Responsive design** — mobile-first with hamburger drawer, adaptive grids

### Admin CMS
- **Dashboard** with stats cards, recent messages, and quick actions
- **Page Builder** — reorder, show/hide, and edit content for every homepage section
- **Block Editor** — edit stats items, CTA buttons, highlights, images per section
- **CRUD for:** Departments, Services, Doctors, Testimonials, Blog Posts
- **Navigation Manager** — full CRUD with icon picker, position (header/footer/both), parent/child hierarchy
- **Media Library** — upload and manage images
- **Messages Inbox** — view contact form submissions
- **Settings** — site branding, contact info, social links, footer text, page headings, form labels

### Dynamic Content (All Admin-Manageable)
| Area | What's Editable |
|------|----------------|
| Header | CTA button text, phone, email, hours, navigation items |
| Hero | Badge, heading, subtitle, CTAs, highlights, float cards, image |
| Stats | All values and labels |
| About | Heading, body, bullets, badge, CTA button, image |
| Departments | Name, slug, tagline, description, icon, "View All" button |
| Services | Title, description, icon, department, "View All" button |
| Doctors | Name, designation, qualification, education, experience, OPD, achievements, languages, bio, photo |
| Testimonials | Patient name, location, quote, rating (1–5) |
| CTA Strip | Heading, body, button label + URL |
| Contact | Heading, subtitle, cards (icon, label, value, link), form labels |
| Footer | About text, copyright (with `:year`), social links, navigation links |
| Contact Page | Page eyebrow, title, subtitle, form button, success message |
| Navigation | Label, icon, position, parent item, route/URL, visibility, order |

---

## 🛠 Tech Stack

| Layer | Technology |
|-------|-----------|
| **Backend** | Laravel 11, PHP 8.3+ |
| **Frontend** | Livewire 3, Alpine.js |
| **CSS** | Tailwind CSS v4 (CSS-first config), custom modular architecture |
| **Build** | Vite 6 |
| **Database** | SQLite (dev), MySQL/PostgreSQL (prod) |
| **Auth** | Laravel Breeze (session-based) |
| **Testing** | Pest (29 tests, 73 assertions) |
| **Code Quality** | Laravel Pint, Stylelint |

---

## 📁 Project Structure

```
├── app/
│   ├── Actions/Models/ReorderRecords.php    # Reorder action for drag-and-drop
│   ├── Enums/PostStatus.php                 # Blog post status enum
│   ├── Http/Controllers/Admin/              # Auth controllers
│   ├── Livewire/
│   │   ├── Admin/                           # Admin CMS components
│   │   │   ├── Dashboard/Index.php
│   │   │   ├── Departments/                 # CRUD: Index, Create, Edit, Form
│   │   │   ├── Services/                    # CRUD
│   │   │   ├── Doctors/                     # CRUD
│   │   │   ├── Testimonials/                # CRUD
│   │   │   ├── Posts/                       # CRUD
│   │   │   ├── Navigations/                 # CRUD (new)
│   │   │   ├── Media/Index.php
│   │   │   ├── Messages/Index.php
│   │   │   ├── Settings/Index.php
│   │   │   └── Concerns/InteractsWithRecords.php
│   │   ├── Cms/                             # Page Builder + Block Editor
│   │   │   ├── PageBuilder.php
│   │   │   ├── BlockEditor.php
│   │   │   └── MediaPicker.php
│   │   └── Website/                         # Public-facing pages
│   │       ├── Home.php
│   │       ├── Departments.php
│   │       ├── DepartmentShow.php
│   │       ├── Services.php
│   │       ├── Doctors.php
│   │       ├── DoctorShow.php
│   │       ├── Contact.php
│   │       └── Blog/{Index,Show}.php
│   ├── Models/                              # Eloquent models
│   └── Services/MediaUploader.php           # Image upload service
├── database/
│   ├── factories/                           # 4 model factories
│   ├── migrations/                          # 11 migrations
│   └── seeders/DatabaseSeeder.php           # Rich demo data
├── resources/
│   ├── css/                                 # Modular CSS (35+ files)
│   │   ├── app.css                          # Tailwind v4 entry
│   │   ├── base/                            # Reset, typography
│   │   ├── components/                      # Buttons, cards, forms, badges
│   │   ├── admin/                           # Admin layout, sidebar, tables
│   │   ├── website/                         # Header, footer, all sections
│   │   └── utilities/                       # Helpers
│   └── views/
│       ├── components/
│       │   ├── admin/                       # Sidebar navigation
│       │   ├── layouts/                     # App shell (moved from layouts/)
│       │   ├── ui/                          # Icon, badge, alert, etc.
│       │   └── website/                     # Header, footer, navigation
│       └── livewire/
│           ├── admin/                       # Admin CRUD views
│           ├── cms/                         # Page builder views
│           └── website/                     # Public page views
├── tests/Feature/                           # 6 test files, 29 tests
└── routes/web.php                           # 18 routes (public + admin)
```

---

## 🚀 Getting Started

### Prerequisites
- PHP 8.3+
- Composer
- Node.js 18+
- npm

### Installation

```bash
# Clone the repository
git clone https://github.com/uttam-kharel/copy-theme-for-here.git
cd copy-theme-for-here

# Install PHP dependencies
composer install

# Install JS dependencies
npm install

# Create environment file
cp .env.example .env
php artisan key:generate

# Run migrations and seed demo data
php artisan migrate:fresh --seed

# Create storage symlink
php artisan storage:link

# Build frontend assets
npm run build

# Start the dev server
php artisan serve
```

### Admin Access

- **URL:** `http://localhost:8000/admin`
- **Email:** `admin@example.com`
- **Password:** `password` (or `ADMIN_PASSWORD` env var)

---

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run with coverage
php artisan test --coverage

# Run specific test file
php artisan test tests/Feature/LandingPageTest.php
```

### Quality Gates

```bash
# PHP code style
./vendor/bin/pint --test

# CSS linting
npm run lint:css

# Build assets
npm run build
```

---

## 📊 Database

### Migrations (11)
| Table | Purpose |
|-------|---------|
| `users` | Admin users |
| `settings` | Key-value site settings |
| `departments` | Hospital departments |
| `services` | Medical services |
| `doctors` | Doctor profiles (12 fields) |
| `testimonials` | Patient testimonials |
| `posts` | Blog posts |
| `messages` | Contact form submissions |
| `page_sections` | Homepage section config |
| `navigations` | Header/footer nav items (with hierarchy) |
| `media` | Uploaded media files |

### Seeders (9)
Rich demo data including 6 departments, 10 services, 6 doctors with full profiles, 4 testimonials, 3 blog posts, 14 navigation items, and all site settings.

---

## 🎨 CSS Architecture

Modular CSS with Tailwind CSS v4 tokens:

```
resources/css/
├── app.css                    # @import "tailwindcss" + @theme
├── base/reset.css             # Box-sizing, smooth scroll
├── base/typography.css        # Font stack, prose styles
├── components/buttons.css     # btn, btn--primary, btn--ghost, etc.
├── components/cards.css       # card, card--interactive
├── components/forms.css       # input, select, textarea, checkbox
├── components/badges.css      # badge variants
├── components/alerts.css      # Alert component
├── admin/layout.css           # Admin shell
├── admin/sidebar.css          # Sidebar navigation
├── admin/tables.css           # Data tables
├── website/header.css         # Sticky header, nav, dropdowns, mobile drawer
├── website/footer.css         # Footer grid, links, socials
├── website/hero.css           # Hero section
├── website/sections/*.css     # Each homepage section
└── utilities/                 # Custom utilities
```

Dark mode uses `@custom-variant dark (&:where(.dark, .dark *))` with OKLCH color tokens.

---

## 🔧 Configuration

### Environment Variables

```env
APP_NAME="Shubham International Hospital"
APP_URL=http://localhost:8000
APP_ENV=local
APP_DEBUG=true

DB_CONNECTION=sqlite
# DB_DATABASE=/absolute/path/to/database.sqlite

ADMIN_PASSWORD=password
```

### Key Settings (Admin → Settings)

All settings are stored in the `settings` table and editable from the admin panel:

- `site.name`, `site.tagline`, `site.description`
- `header.cta_label`
- `contact.phone`, `contact.emergency`, `contact.email`, `contact.address`, `contact.hours`
- `contact.page_eyebrow`, `contact.page_title`, `contact.page_subtitle`
- `contact.form_button`, `contact.form_success`
- `social.facebook`, `social.instagram`, `social.twitter`, `social.youtube`
- `footer.about`, `footer.copyright`
- `images.hero`, `images.about`

---

## 📝 API / Routes

### Public Routes
| Method | URI | Name |
|--------|-----|------|
| GET | `/` | `home` |
| GET | `/departments` | `departments` |
| GET | `/departments/{slug}` | `departments.show` |
| GET | `/services` | `services` |
| GET | `/doctors` | `doctors` |
| GET | `/doctors/{id}` | `doctors.show` |
| GET | `/blog` | `blog.index` |
| GET | `/blog/{slug}` | `blog.show` |
| GET | `/contact` | `contact` |
| POST | `/contact` | (Livewire) |

### Admin Routes (auth required)
| URI | Component |
|-----|-----------|
| `/admin` | Dashboard |
| `/admin/pages` | Page Builder |
| `/admin/settings` | Settings |
| `/admin/departments[/create/{id}/edit]` | Departments CRUD |
| `/admin/services[/create/{id}/edit]` | Services CRUD |
| `/admin/doctors[/create/{id}/edit]` | Doctors CRUD |
| `/admin/testimonials[/create/{id}/edit]` | Testimonials CRUD |
| `/admin/posts[/create/{id}/edit]` | Blog Posts CRUD |
| `/admin/navigations[/create/{id}/edit]` | Navigation CRUD |
| `/admin/media` | Media Library |
| `/admin/messages` | Messages Inbox |

---

## 🧩 Adding New Features

### Add a new admin-manageable setting
1. Add the key to `Settings::$keys` array
2. Add validation rule in `Settings::rules()`
3. Add input field in `settings/index.blade.php`
4. Use in views: `\App\Models\Setting::get('your.key', 'default')`

### Add a new navigation icon
1. Add SVG path to `resources/views/components/ui/icon.blade.php` `$paths` array
2. Add icon name to the `$availableIcons` array in `navigations/form.blade.php`

### Add a new homepage section
1. Create migration for any new table (if needed)
2. Create Livewire component in `app/Livewire/Website/`
3. Create Blade view in `resources/views/livewire/website/partials/sections/`
4. Add section key to `PageSectionSeeder`
5. Add route in `routes/web.php`

---

## 📄 License

This project is proprietary software for Shubham International Hospital.

---

> Built with ❤️ using Laravel, Livewire, and Tailwind CSS
