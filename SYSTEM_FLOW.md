# System Flow Diagram - Teropong Gowa

## 1. User Flow Diagram

```mermaid
flowchart TD
    Start[Pengunjung Membuka Website] --> Homepage[Homepage]
    Homepage --> ViewArticle[Lihat Detail Artikel]
    Homepage --> SearchArticle[Cari Artikel]
    Homepage --> CategoryPage[Lihat Kategori]
    
    ViewArticle --> ReadArticle[Baca Artikel]
    ReadArticle --> LeaveComment[Tulis Komentar]
    ReadArticle --> ShareArticle[Share ke Social Media]
    ReadArticle --> ViewRelated[Lihat Artikel Terkait]
    
    SearchArticle --> SearchResults[Hasil Pencarian]
    SearchResults --> ViewArticle
    
    CategoryPage --> CategoryArticles[List Artikel per Kategori]
    CategoryArticles --> ViewArticle
    
    LeaveComment --> CommentPending[Komentar Menunggu Approval]
    
    ViewRelated --> ViewArticle
```

## 2. Admin Flow Diagram

```mermaid
flowchart TD
    AdminStart[Admin Login] --> Dashboard[Dashboard Admin]
    
    Dashboard --> ManageArticles[Kelola Artikel]
    Dashboard --> ManageCategories[Kelola Kategori]
    Dashboard --> ManageComments[Moderasi Komentar]
    Dashboard --> ManageTags[Kelola Tag]
    Dashboard --> ViewStats[Lihat Statistik]
    
    ManageArticles --> CreateArticle[Buat Artikel Baru]
    ManageArticles --> EditArticle[Edit Artikel]
    ManageArticles --> DeleteArticle[Hapus Artikel]
    
    CreateArticle --> UploadImage[Upload Gambar]
    CreateArticle --> AddContent[Tulis Konten]
    CreateArticle --> SelectCategory[Pilih Kategori]
    CreateArticle --> AddTags[Tambah Tags]
    CreateArticle --> SetStatus[Set Status: Draft/Published]
    CreateArticle --> SaveArticle[Simpan Artikel]
    
    EditArticle --> UpdateContent[Update Konten]
    UpdateContent --> SaveArticle
    
    ManageComments --> ApproveComment[Approve Komentar]
    ManageComments --> RejectComment[Reject/Delete Komentar]
    
    ManageCategories --> CreateCategory[Buat Kategori]
    ManageCategories --> EditCategory[Edit Kategori]
    ManageCategories --> DeleteCategory[Hapus Kategori]
    
    ManageTags --> CreateTag[Buat Tag]
    ManageTags --> DeleteTag[Hapus Tag]
```

## 3. Article Publishing Flow

```mermaid
flowchart LR
    Draft[Draft Article] --> Review[Review Content]
    Review --> AddMedia[Add Images/Media]
    AddMedia --> SetMeta[Set SEO Meta]
    SetMeta --> Schedule[Schedule/Publish]
    Schedule --> Published[Published Article]
    Published --> Indexed[Indexed by Search]
    Published --> Visible[Visible to Public]
    Visible --> Trending[Track Views for Trending]
```

## 4. Comment Moderation Flow

```mermaid
flowchart TD
    UserComment[User Submit Comment] --> Pending[Status: Pending]
    Pending --> AdminReview[Admin Review]
    AdminReview --> Approve{Approve?}
    Approve -->|Yes| Published[Comment Published]
    Approve -->|No| Rejected[Comment Rejected]
    Published --> Visible[Visible on Article]
    Rejected --> Deleted[Comment Deleted]
```

## 5. Database Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ ARTICLES : creates
    USERS ||--o{ COMMENTS : writes
    CATEGORIES ||--o{ ARTICLES : contains
    ARTICLES ||--o{ COMMENTS : has
    ARTICLES }o--o{ TAGS : tagged_with
    ARTICLES ||--o{ ARTICLE_VIEWS : tracked_by
    COMMENTS ||--o{ COMMENTS : replies_to
    
    USERS {
        bigint id PK
        string name
        string email
        string password
        enum role
        string avatar
        text bio
    }
    
    CATEGORIES {
        bigint id PK
        string name
        string slug
        text description
        string color
        integer order
        boolean is_active
    }
    
    ARTICLES {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        string title
        string slug
        text excerpt
        longtext content
        string featured_image
        enum status
        boolean is_featured
        boolean is_breaking
        integer views_count
        timestamp published_at
    }
    
    TAGS {
        bigint id PK
        string name
        string slug
    }
    
    COMMENTS {
        bigint id PK
        bigint article_id FK
        bigint user_id FK
        string name
        string email
        text content
        boolean is_approved
        bigint parent_id FK
    }
    
    ARTICLE_VIEWS {
        bigint id PK
        bigint article_id FK
        string ip_address
        timestamp viewed_at
    }
```

## 6. Homepage Layout Structure

```
┌─────────────────────────────────────────────────────────┐
│                    HEADER / NAVBAR                       │
│  [Logo] [Beranda] [Kategori] [Tentang] [Kontak] [Search]│
└─────────────────────────────────────────────────────────┘
┌─────────────────────────────────────────────────────────┐
│              BREAKING NEWS BANNER (if any)               │
└─────────────────────────────────────────────────────────┘
┌──────────────────────────────────┬──────────────────────┐
│                                  │                      │
│   FEATURED ARTICLE (Large)       │   SIDEBAR            │
│   [Image]                        │   ┌────────────────┐ │
│   [Title]                        │   │ Berita Trending│ │
│   [Excerpt]                      │   │ 1. Article...  │ │
│                                  │   │ 2. Article...  │ │
├──────────────────────────────────┤   │ 3. Article...  │ │
│  LATEST ARTICLES GRID            │   └────────────────┘ │
│  ┌────────┐ ┌────────┐ ┌────────┐│   ┌────────────────┐ │
│  │Article1│ │Article2│ │Article3││   │   Kategori     │ │
│  │[Image] │ │[Image] │ │[Image] ││   │ • Politik      │ │
│  │[Title] │ │[Title] │ │[Title] ││   │ • Ekonomi      │ │
│  └────────┘ └────────┘ └────────┘│   │ • Budaya       │ │
│  ┌────────┐ ┌────────┐ ┌────────┐│   │ • Olahraga     │ │
│  │Article4│ │Article5│ │Article6││   └────────────────┘ │
│  └────────┘ └────────┘ └────────┘│                      │
│                                  │                      │
│  [Load More / Pagination]        │                      │
└──────────────────────────────────┴──────────────────────┘
┌─────────────────────────────────────────────────────────┐
│                         FOOTER                           │
│  [About] [Contact] [Privacy] [Social Media Links]       │
└─────────────────────────────────────────────────────────┘
```

## 7. Admin Dashboard Layout

```
┌─────────────────────────────────────────────────────────┐
│  ADMIN HEADER                                    [Logout]│
└─────────────────────────────────────────────────────────┘
┌──────────┬──────────────────────────────────────────────┐
│          │                                              │
│ SIDEBAR  │  DASHBOARD CONTENT                           │
│          │  ┌──────────┐ ┌──────────┐ ┌──────────┐     │
│ • Dashboard│  │ Total    │ │ Views    │ │ Pending  │     │
│ • Artikel  │  │ Articles │ │ Today    │ │ Comments │     │
│ • Kategori │  │   150    │ │  1,234   │ │    12    │     │
│ • Tag      │  └──────────┘ └──────────┘ └──────────┘     │
│ • Komentar │                                              │
│ • Profil   │  RECENT ARTICLES                            │
│            │  ┌─────────────────────────────────────┐    │
│            │  │ Title 1          | Published | Edit │    │
│            │  │ Title 2          | Draft     | Edit │    │
│            │  │ Title 3          | Published | Edit │    │
│            │  └─────────────────────────────────────┘    │
│            │                                              │
│            │  TRENDING THIS WEEK                         │
│            │  1. Article Title (1,234 views)             │
│            │  2. Article Title (987 views)               │
│            │  3. Article Title (765 views)               │
└──────────┴──────────────────────────────────────────────┘
```

## 8. Article Detail Page Layout

```
┌─────────────────────────────────────────────────────────┐
│                    HEADER / NAVBAR                       │
└─────────────────────────────────────────────────────────┘
┌──────────────────────────────────┬──────────────────────┐
│  BREADCRUMB                      │                      │
│  Home > Kategori > Article Title │                      │
│                                  │                      │
│  [CATEGORY BADGE]                │   SIDEBAR            │
│  ARTICLE TITLE                   │   ┌────────────────┐ │
│  By Author | Date | Views        │   │ Related        │ │
│                                  │   │ Articles       │ │
│  [FEATURED IMAGE]                │   │ 1. Article...  │ │
│  [Image Caption]                 │   │ 2. Article...  │ │
│                                  │   │ 3. Article...  │ │
│  ARTICLE CONTENT                 │   └────────────────┘ │
│  Lorem ipsum dolor sit amet...   │   ┌────────────────┐ │
│  [Rich text with formatting]     │   │ Share Article  │ │
│                                  │   │ [FB] [TW] [WA] │ │
│  TAGS: #tag1 #tag2 #tag3         │   └────────────────┘ │
│                                  │                      │
│  [SHARE BUTTONS]                 │                      │
│                                  │                      │
│  ─────────────────────────────   │                      │
│  COMMENTS SECTION                │                      │
│  ┌────────────────────────────┐  │                      │
│  │ User Name                  │  │                      │
│  │ Comment text...            │  │                      │
│  │ [Reply]                    │  │                      │
│  └────────────────────────────┘  │                      │
│                                  │                      │
│  [LEAVE A COMMENT FORM]          │                      │
│  Name: [________]                │                      │
│  Email: [________]               │                      │
│  Comment: [____________]         │                      │
│  [Submit Comment]                │                      │
└──────────────────────────────────┴──────────────────────┘
```

## 9. Technology Integration Flow

```mermaid
flowchart LR
    Browser[Browser] --> Vite[Vite Dev Server]
    Vite --> Tailwind[Tailwind CSS]
    Tailwind --> Blade[Blade Templates]
    
    Browser --> Laravel[Laravel Backend]
    Laravel --> Eloquent[Eloquent ORM]
    Eloquent --> Database[(SQLite/MySQL)]
    
    Laravel --> Storage[File Storage]
    Storage --> Images[Article Images]
    
    Laravel --> Cache[Cache Layer]
    Cache --> Redis[(Redis - Optional)]
```

## 10. Deployment Architecture

```mermaid
flowchart TD
    User[End Users] --> CDN[CDN - Static Assets]
    User --> LoadBalancer[Load Balancer]
    LoadBalancer --> WebServer1[Web Server 1]
    LoadBalancer --> WebServer2[Web Server 2]
    
    WebServer1 --> AppServer[Laravel Application]
    WebServer2 --> AppServer
    
    AppServer --> Database[(MySQL Database)]
    AppServer --> FileStorage[File Storage S3]
    AppServer --> CacheServer[(Redis Cache)]
    AppServer --> QueueWorker[Queue Worker]
    
    QueueWorker --> EmailService[Email Service]
    QueueWorker --> NotificationService[Notification Service]
