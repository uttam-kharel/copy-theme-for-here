# Shubham International Hospital — Website + CMS Design

**Date:** 2026-08-21 · **Stack:** Laravel 13, Livewire 4, Tailwind CSS v4, PostgreSQL

## Goal
A DB-driven hospital landing page (plus supporting public pages) fully controlled by an
admin CMS panel: section visibility/order/copy, collections CRUD, media library, blog,
contact inbox, global settings.

## Public site (Livewire full-page components)
| Route | Component | Notes |
|---|---|---|
| `/` | `Website\Home` | Renders visible sections from `page_sections` in order |
| `/doctors` | `Website\Doctors` | Grid + department filter |
| `/departments` | `Website\Departments` | Card grid |
| `/services` | `Website\Services` | Grouped by department |
| `/blog` | `Website\Blog\Index` | Published posts |
| `/blog/{slug}` | `Website\Blog\Show` | Single post |
| `/contact` | `Website\Contact` | Info + message form → `messages` |

Home sections (each a partial under `website/pages/partials/sections/`):
topbar+header, hero, stats, about, departments, services, doctors, testimonials,
cta strip, footer. Visibility/order/heading/subheading from `page_sections`;
heterogeneous payloads (stats values, about bullets) in its JSON `content` column.

## Admin panel (`/admin`, auth middleware)
Seeded login `admin@example.com` / `ADMIN_PASSWORD` env (default `password`).
Login via classic controller + FormRequest (`App\Http\Requests\AdminLoginRequest`).

| Route | Component |
|---|---|
| `/admin` | `Admin\Dashboard\Index` |
| `/admin/settings` | `Admin\Settings\Index` |
| `/admin/pages` | `Cms\PageBuilder` (+ `Cms\BlockEditor` child) |
| `/admin/departments[/create|/{id}/edit]` | `Admin\Departments\*` |
| `/admin/services/…` | `Admin\Services\*` |
| `/admin/doctors/…` | `Admin\Doctors\*` |
| `/admin/testimonials/…` | `Admin\Testimonials\*` |
| `/admin/posts/…` | `Admin\Posts\*` |
| `/admin/media` | `Admin\Media\Index` |
| `/admin/messages` | `Admin\Messages\Index` |

CRUD pages follow Index/Create/Edit with shared Livewire Form objects.
Reordering = up/down buttons (wire:sort unavailable in this build).
Images upload via `WithFileUploads` → `public` disk; every upload also registers a
`media_items` row; `Cms\MediaPicker` modal lets forms pick existing uploads.

## Data model
- `settings` — key/value (unique key), cached reads via `Setting::get()`.
- `page_sections` — key unique, name, heading, subheading, body?, content JSON?, is_visible, sort_order.
- `departments` — name, slug, tagline?, description?, icon, is_visible, sort_order.
- `services` — department_id?, title, description?, icon, is_visible, sort_order.
- `doctors` — department_id?, name, designation, qualification?, bio?, photo?, is_visible, sort_order.
- `testimonials` — patient_name, location?, rating 1–5, quote, is_visible, sort_order.
- `posts` — title, slug unique, excerpt?, body, cover_image?, status enum(draft/published), published_at?.
- `media_items` — name, path, disk, mime_type, size.
- `messages` — name, email, phone?, subject?, message, is_read.

## CSS architecture (Tailwind v4 engine + modular layers)
```
resources/css/
├── app.css                  # tailwindcss import, @source, ordered module imports
├── theme/tokens.css         # @theme brand tokens (colors/fonts/radii/shadows)
├── theme/light.css          # semantic surface/text vars (:root)
├── theme/dark.css           # overrides (.dark) + @custom-variant dark
├── base/reset.css base/base.css(+fonts) base/accessibility.css base/typography.css(existing)
├── layouts/website.css layouts/admin.css
├── components/forms.css tables.css overlays.css buttons.css badges.css cards.css alerts.css
├── admin/sidebar.css topbar.css dashboard.css
├── website/header.css footer.css sections/*.css (hero, stats, about, departments, services, doctors, testimonials, cta, contact, blog)
├── cms/editor.css preview.css blocks.css
└── utilities/animations.css
```
Component classes are light-BEM (`.btn--primary`) built with `@apply` + tokens;
Blade may also use utilities directly. Class-based dark mode with pre-paint inline
script (localStorage) to avoid FOUC; toggle in website header + admin topbar.

## Views
- `layouts/app.blade.php` (html shell) → extended by `layouts/website` & `layouts/admin`.
- `components/ui/*` anonymous components: button, input, textarea, select, toggle, badge, card, modal, alert, icon (inline SVG set), empty-state.
- `components/website/*`: header, navigation, footer. `components/admin/*`: sidebar, topbar.
- Website page views `website/pages/*`, section partials `website/pages/partials/sections/*`.

## Services / Actions / Enums
- `App\Services\MediaUploader` — validate/store image, create MediaItem, return path.
- `App\Actions\Models\ReorderRecords` — shift sort_order for up/down moves.
- `App\Enums\PostStatus` — Draft/Published.

## Testing & quality gates
Feature tests: home renders seeded sections/content; guest → redirected to login;
login authenticates; settings save persists; service CRUD via Livewire::test;
contact form stores message. Gates: `npm run lint:css`, prettier, pint,
`php artisan test`, `npm run build`.
