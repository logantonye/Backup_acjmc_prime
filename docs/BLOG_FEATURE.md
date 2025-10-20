# Blog Feature Documentation

## Overview
A complete blog feature has been added to the ACJMC application with admin management capabilities and public viewing.

## Features

### Admin Features (Admin Role Only)
- **Blog Management Dashboard**: Access via `/user/blog` or through the sidebar "Blog Management" link
- **Create Blog Posts**: Rich WYSIWYG editor powered by Tiptap
- **Edit Blog Posts**: Modify existing posts including content and images
- **Publish/Unpublish**: Toggle post visibility with one click
- **Delete Posts**: Remove unwanted blog posts
- **Image Management**: Upload multiple images per post (max 5MB each)
- **Search & Filter**: Find posts by title/content and filter by status (all/published/draft)

### Public Features
- **Blog Listing**: View all published posts at `/blog`
- **Individual Posts**: Read full posts at `/blog/{slug}`
- **Search**: Search published posts by title or content
- **Responsive Design**: Fully responsive on all devices
- **Image Galleries**: View all images associated with a post

## Technical Details

### Database Structure
**Table**: `blog_posts`
- `id` - Primary key
- `title` - Post title
- `slug` - SEO-friendly URL slug (auto-generated)
- `content` - HTML content from WYSIWYG editor
- `published` - Boolean for publish status
- `published_at` - Timestamp when post was published
- `user_id` - Foreign key to users table
- `created_at` / `updated_at` - Timestamps

### Relationships
- BlogPost belongs to User (author)
- BlogPost has many Files (images) via polymorphic relationship

### Routes
**Public Routes**:
- `GET /blog` - Blog listing
- `GET /blog/{slug}` - Individual post

**Admin Routes** (requires authentication):
- `GET /user/blog` - Blog management dashboard
- `GET /user/blog/create` - Create new post
- `GET /user/blog/edit/{id}` - Edit existing post

### Permissions
Only users with the `manage blog` permission can access admin features. This permission is assigned to the admin role by default.

### WYSIWYG Editor (Tiptap)
The Tiptap editor supports:
- Text formatting (bold, italic)
- Headings (H1, H2)
- Lists (bullet and numbered)
- Images (via URL)
- Links
- Rich text editing

## Usage

### Creating a Blog Post (Admin)
1. Log in as an admin user
2. Navigate to "Blog Management" in the sidebar
3. Click "New Post" button
4. Enter post title
5. Write content using the WYSIWYG editor
6. Optionally upload images
7. Check "Publish immediately" to make it visible to public
8. Click "Save Post"

### Editing a Blog Post (Admin)
1. Go to Blog Management dashboard
2. Click the edit icon (pencil) next to the post
3. Make your changes
4. Click "Update Post"

### Viewing Blog Posts (Public)
1. Navigate to the website
2. Click "Blog" in the navigation menu
3. Browse posts or use search
4. Click "Read More" to view full post

## Files Modified/Created

### Models
- `app/Models/BlogPost.php` - BlogPost model

### Migrations
- `database/migrations/2025_10_20_115203_create_blog_posts_table.php`

### Controllers (Livewire Components)
- `app/Livewire/App/Blog/BlogPosts.php` - Admin list
- `app/Livewire/App/Blog/Create.php` - Admin create
- `app/Livewire/App/Blog/Edit.php` - Admin edit
- `app/Livewire/Blog.php` - Public list
- `app/Livewire/BlogPost.php` - Public detail
- `app/Livewire/Components/TiptapEditor.php` - WYSIWYG component

### Views
- `resources/views/livewire/app/blog/blog-posts.blade.php`
- `resources/views/livewire/app/blog/create.blade.php`
- `resources/views/livewire/app/blog/edit.blade.php`
- `resources/views/livewire/blog.blade.php`
- `resources/views/livewire/blog-post.blade.php`
- `resources/views/livewire/components/tiptap-editor.blade.php`

### JavaScript
- `resources/js/tiptap-editor.js` - Tiptap editor initialization

### Configuration
- `database/seeders/json/roles.json` - Added "manage blog" permission to admin role
- `routes/web.php` - Added blog routes
- `resources/views/components/layouts/dist/navbar.blade.php` - Added blog link
- `resources/views/components/sidebar/navigation.blade.php` - Added blog management link

## NPM Packages Installed
- `@tiptap/core`
- `@tiptap/starter-kit`
- `@tiptap/extension-image`
- `@tiptap/extension-link`

## Next Steps
After deployment:
1. Run migrations: `php artisan migrate`
2. Reseed roles if needed: `php artisan db:seed --class=RoleSeeder`
3. Build assets: `npm run build`
4. Test blog creation and viewing
5. Ensure storage is properly configured for image uploads
