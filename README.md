# The Aulab Post

Laravel news portal implementing the user stories from "The Aulab Post" brief. It features Fortify-based authentication, writer/revisor/admin roles, moderated article publishing with categories & tags, TNTSearch-powered search, and a complete “Lavora con noi” workflow.

## Feature Highlights
- **Authentication & Roles** – Laravel Fortify login/registration, navbar awareness, boolean flags for Admin, Writer, Revisor, dedicated middleware + dashboards.
- **Article Management** – Full CRUD for writers with category/tag assignment, image upload to `storage/app/public`, slugged URLs, automatic reading-time, Scout indexing, and owner-only edits that reset moderation.
- **Review Flow** – Revisor dashboard with accept/reject (optional reason), reviewer tracking, and automatic status badges on writer dashboards.
- **Content Discovery** – Home highlights, `/articles` filters by category/author, category/author detail pages, Scout + TNTSearch search fallbacking to SQL when indexing isn’t available.
- **Categories & Tags** – Admin CRUD panels for categories and tags, plus pivot sync on articles.
- **Work With Us** – Authenticated users submit requests (name/email/role/message/CV). Admins review and promote users directly from the dashboard.

## Tech Stack
- Laravel 12.x with PHP 8.2+
- MySQL, Eloquent factories & seeders
- Laravel Fortify, Scout + teamtnt/laravel-scout-tntsearch-driver
- Bootstrap 5 via Vite (`resources/css/style.css`, `resources/js/script.js`)
- PHPUnit for feature coverage

## Getting Started
1. **Install dependencies**
   ```bash
   composer install
   npm install
   ```
2. **Configure environment**
   - Copy `.env.example` to `.env` and set DB / mail credentials.
   - Ensure `SCOUT_DRIVER=tntsearch` (already set) and create the storage directories referenced.
3. **Database & assets**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   npm run build   # or `npm run dev` during development
   ```
4. **Run the app**
   ```bash
   php artisan serve
   npm run dev     # optional, for Vite HMR
   ```

### Default Accounts
| Role    | Email                        | Password |
|---------|------------------------------|----------|
| Admin   | `admin@theaulabpost.test`    | `password` |
| Writer  | `writer@theaulabpost.test`   | `password` |
| Revisor | `revisor@theaulabpost.test`  | `password` |

Use the writer account to create/edit articles, the revisor to moderate, and the admin to manage categories/tags/work requests.

## Testing
```bash
php artisan test
```
The suite covers writer article creation/authorization and the revisor approval flow.

## Notes
- Uploaded images are stored on the `public` disk (`storage/app/public/articles`). Remember to run `php artisan storage:link` in fresh environments.
- Scout/TNTSearch indexing happens on-demand; run `php artisan scout:import "App\\Models\\Post"` after seeding for full-text capabilities.
