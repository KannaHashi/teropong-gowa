# Arsitektur Website Teropong Gowa

## 1. Overview
Website berita "Teropong Gowa" adalah platform berita online yang fokus pada berita-berita di wilayah Kabupaten Gowa dan Indonesia. Website ini dibangun menggunakan Laravel 12 dengan Tailwind CSS 4.

## 2. Tech Stack
- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Livewire 3 + Tailwind CSS 4
- **Database**: MySQL
- **Asset Bundler**: Vite
- **Authentication**: Laravel Breeze with Livewire
- **File Storage**: Laravel Storage (local/S3)
- **JavaScript**: Alpine.js (included with Livewire)

## 3. Database Schema

### Tables

#### users
- id (bigint, PK)
- name (string)
- email (string, unique)
- email_verified_at (timestamp, nullable)
- password (string)
- role (enum: 'admin', 'editor', 'author')
- avatar (string, nullable)
- bio (text, nullable)
- timestamps

#### categories
- id (bigint, PK)
- name (string)
- slug (string, unique)
- description (text, nullable)
- color (string, nullable) - untuk badge warna
- icon (string, nullable)
- order (integer, default: 0)
- is_active (boolean, default: true)
- timestamps

#### articles
- id (bigint, PK)
- user_id (bigint, FK -> users)
- category_id (bigint, FK -> categories)
- title (string)
- slug (string, unique)
- excerpt (text)
- content (longtext)
- featured_image (string, nullable)
- image_caption (string, nullable)
- status (enum: 'draft', 'published', 'archived')
- is_featured (boolean, default: false) - untuk berita utama
- is_breaking (boolean, default: false) - untuk breaking news
- views_count (integer, default: 0)
- published_at (timestamp, nullable)
- timestamps
- soft_deletes

#### tags
- id (bigint, PK)
- name (string)
- slug (string, unique)
- timestamps

#### article_tag (pivot table)
- article_id (bigint, FK -> articles)
- tag_id (bigint, FK -> tags)

#### comments
- id (bigint, PK)
- article_id (bigint, FK -> articles)
- user_id (bigint, FK -> users, nullable) - jika login
- name (string) - jika guest
- email (string) - jika guest
- content (text)
- is_approved (boolean, default: false)
- parent_id (bigint, FK -> comments, nullable) - untuk reply
- timestamps
- soft_deletes

#### article_views (untuk tracking trending)
- id (bigint, PK)
- article_id (bigint, FK -> articles)
- ip_address (string)
- user_agent (text)
- viewed_at (timestamp)

## 4. Relationships

### User Model
- hasMany(Article) - seorang user bisa punya banyak artikel
- hasMany(Comment) - seorang user bisa punya banyak komentar

### Category Model
- hasMany(Article) - satu kategori punya banyak artikel

### Article Model
- belongsTo(User) - artikel dimiliki oleh satu user
- belongsTo(Category) - artikel masuk ke satu kategori
- belongsToMany(Tag) - artikel bisa punya banyak tags
- hasMany(Comment) - artikel bisa punya banyak komentar
- hasMany(ArticleView) - untuk tracking views

### Tag Model
- belongsToMany(Article) - tag bisa dipakai banyak artikel

### Comment Model
- belongsTo(Article) - komentar untuk satu artikel
- belongsTo(User, nullable) - komentar bisa dari user atau guest
- belongsTo(Comment, 'parent_id') - untuk reply komentar
- hasMany(Comment, 'parent_id') - komentar bisa punya banyak replies

## 5. Route Structure

### Public Routes
```
GET  /                          -> Homepage (berita terbaru & trending)
GET  /artikel/{slug}            -> Detail artikel
GET  /kategori/{slug}           -> Artikel per kategori
GET  /tag/{slug}                -> Artikel per tag
GET  /cari                      -> Pencarian artikel
GET  /tentang                   -> Tentang kami
GET  /kontak                    -> Kontak
POST /artikel/{slug}/komentar   -> Submit komentar
```

### Admin Routes (prefix: /admin, middleware: auth)
```
GET  /admin/dashboard           -> Dashboard admin
GET  /admin/artikel             -> List artikel
GET  /admin/artikel/create      -> Form buat artikel
POST /admin/artikel             -> Store artikel
GET  /admin/artikel/{id}/edit   -> Form edit artikel
PUT  /admin/artikel/{id}        -> Update artikel
DELETE /admin/artikel/{id}      -> Delete artikel

GET  /admin/kategori            -> List kategori
POST /admin/kategori            -> Store kategori
PUT  /admin/kategori/{id}       -> Update kategori
DELETE /admin/kategori/{id}     -> Delete kategori

GET  /admin/tag                 -> List tag
POST /admin/tag                 -> Store tag
DELETE /admin/tag/{id}          -> Delete tag

GET  /admin/komentar            -> List komentar (pending approval)
PUT  /admin/komentar/{id}/approve -> Approve komentar
DELETE /admin/komentar/{id}     -> Delete komentar

GET  /admin/profil              -> Edit profil admin
PUT  /admin/profil              -> Update profil
```

## 6. Feature Specifications

### 6.1 Homepage
- Hero section dengan breaking news (jika ada)
- Grid berita utama (featured articles)
- List berita terbaru dengan pagination
- Sidebar: berita trending (berdasarkan views), kategori populer
- Search bar di header

### 6.2 Detail Artikel
- Judul, featured image, kategori badge, tanggal publish, author
- Konten artikel dengan formatting (rich text)
- Tags artikel
- Share buttons (Facebook, Twitter, WhatsApp)
- View counter
- Related articles (berdasarkan kategori/tags)
- Sistem komentar dengan approval
- Breadcrumb navigation

### 6.3 Admin Panel
- Dashboard dengan statistik:
  - Total artikel (published, draft)
  - Total views hari ini
  - Komentar pending approval
  - Artikel trending minggu ini
- CRUD artikel dengan:
  - Rich text editor (TinyMCE/CKEditor)
  - Image upload dengan preview
  - SEO fields (meta description, keywords)
  - Publish scheduling
  - Status management (draft/published/archived)
- CRUD kategori dengan color picker
- Tag management dengan autocomplete
- Komentar moderation
- User profile management

### 6.4 Pencarian
- Search by: judul, konten, kategori, tag
- Filter by: kategori, tanggal, popularitas
- Hasil dengan highlight keyword

### 6.5 Responsive Design
- Mobile-first approach
- Hamburger menu untuk mobile
- Touch-friendly buttons
- Optimized images untuk mobile

## 7. Design System (Tailwind CSS)

### Color Palette (Tema Gowa - Merah Putih)
```css
Primary (Merah): #DC2626 (red-600)
Secondary (Merah Gelap): #991B1B (red-800)
Accent (Putih): #FFFFFF
Background: #F9FAFB (gray-50)
Text Primary: #111827 (gray-900)
Text Secondary: #6B7280 (gray-500)
Border: #E5E7EB (gray-200)
```

### Typography
- Heading: Font weight 700-800
- Body: Font weight 400
- Caption: Font weight 300

### Components
- Cards dengan shadow dan hover effect
- Buttons dengan rounded corners
- Badges untuk kategori dengan warna custom
- Alert boxes untuk notifications
- Modal untuk confirmations

## 8. Security Considerations

- CSRF protection (Laravel default)
- XSS protection (Blade escaping)
- SQL injection protection (Eloquent ORM)
- File upload validation (type, size)
- Rate limiting untuk komentar
- Admin authentication dengan middleware
- Input sanitization untuk rich text editor

## 9. Performance Optimization

- Database indexing (slug, published_at, views_count)
- Eager loading untuk relationships
- Image optimization (resize, compress)
- Caching untuk homepage dan artikel populer
- Lazy loading untuk images
- Pagination untuk list artikel
- CDN untuk static assets (production)

## 10. SEO Optimization

- Meta tags (title, description, keywords)
- Open Graph tags untuk social sharing
- Structured data (JSON-LD) untuk artikel
- Sitemap.xml generation
- Robots.txt configuration
- Friendly URLs (slug-based)
- Alt text untuk images

## 11. Deployment Checklist

- [ ] Environment configuration (.env)
- [ ] Database migration
- [ ] Storage link (php artisan storage:link)
- [ ] Asset compilation (npm run build)
- [ ] Cache optimization (config, route, view)
- [ ] Queue worker setup (untuk notifications)
- [ ] Backup strategy
- [ ] SSL certificate
- [ ] Domain configuration
- [ ] Analytics integration (Google Analytics)

## 12. Future Enhancements (Phase 2)

- Newsletter subscription
- Push notifications
- Multi-language support (Bahasa Indonesia & Bahasa Makassar)
- Video articles
- Podcast integration
- User registration untuk komentar
- Social login (Google, Facebook)
- Advanced analytics dashboard
- API untuk mobile app
- Advertisement management system
