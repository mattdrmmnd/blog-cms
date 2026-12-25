# Blog CMS Application

A custom blogging platform with a public frontend and an admin CMS for managing posts. I'm building it to learn how the whole web stack fits together.

Built with help from Claude Code, which I used for explanations, planning and code review. I wrote the PHP myself.

&nbsp;

<img src="public/images/mtd_social_preview.jpg" alt="Home page preview" width="700">

&nbsp;

**Live at [matt-the.dev](https://matt-the.dev/).** What changed in each release is in the [changelog](CHANGELOG.md).

### Stack
- **Frontend:** Vite, Tailwind CSS v4, TypeScript
- **Backend:** PHP 8.5 (PDO), MySQL, Composer
- **Deploys:** GitHub Actions (build, then rsync over SSH)
- **Design:** Figma

### Features
- **Public site:** home page with Recent Posts and one pinned post, post list, single post pages with featured images, a share button and "More posts", and a reading list page
- **Social cards:** a shared post link shows its title, excerpt and featured image on X and other sites
- **Post editor:** one form for new and existing posts, with drafts, publish, update and unpublish, and a session keep-alive while typing
- **Preview:** a button in the post editor opens the post in a new tab as it will look on the site, without saving it; the preview and the public page share the same markup
- **Markdown:** post bodies are written in Markdown and converted with `league/commonmark` in safe mode, so typed HTML shows as text and `javascript:` links are removed; excerpts and meta descriptions are plain text
- **Featured images:** upload, replace or remove, with type and size checks and random file names; old files are deleted when they're no longer used
- **Post management:** trash, restore and permanent delete, and pinning a post to the top of Recent Posts
- **Login:** protected admin pages, "Keep me logged in" and inactivity timeouts
- **Security:** prepared statements for every query, CSRF tokens on every form that saves data, passwords hashed with `password_hash()`, hardened session cookies and login attempt limiting
- **Deploys:** pushing a version tag builds the site with GitHub Actions and copies it to the server over SSH with rsync; the footer shows the released version

### Planned
In this order:
1. **v0.4.0:** reading posts (database table, admin form, public page)
2. **v0.5.0:** a light theme with a toggle, on the public pages first and then in the admin

Pagination on the post list comes once there are more than about 10 posts.

After v0.5.0 come user management, access requests and site settings, released as they're finished on the way to v1.0.0. Also planned:
- Categories and comments tables
- JSON endpoints for features that don't reload the page (e.g. draft autosave)

### Running locally
1. Install [XAMPP](https://www.apachefriends.org/) and put the project in `htdocs/blog-cms`, so it's served at http://localhost/blog-cms/.
2. Run `npm install`, then `npm run build`. The `build/` folder isn't committed, so the pages have no CSS or JS until you build. While working, `npm run watch` rebuilds on every save.
3. Install [Composer](https://getcomposer.org/) and run `composer install`. The `vendor/` folder isn't committed either, and the post pages need it for Markdown.
4. In phpMyAdmin, create a database named `dynamicblog`, select it, and import `database_schema.sql` from the Import tab. That creates the `users`, `login_attempts` and `blog_posts` tables, with no data.
5. Copy `includes/dbh.inc.example.php` to `includes/dbh.inc.php` and fill in your database credentials. That file is gitignored.
6. Add an admin user by hand, with a password hash made by `password_hash()`. There's no signup page.

&nbsp;

### Screenshots - Client Side

<img src="public/images/frontend_home.jpg" alt="Home page of the blog frontend" width="700">

&nbsp;

<img src="public/images/frontend_post_previews_writing.jpg" alt="Post list page of the blog frontend" width="700">

&nbsp;

<img src="public/images/frontend_post_writing.jpg" alt="Post page of the blog frontend" width="700">

&nbsp;

<img src="public/images/frontend_preview_reading.jpg" alt="What I'm Reading preview page of the blog frontend" 
width="700">

&nbsp;

***

### Screenshots - Admin

<img src="public/images/admin_home.jpg" alt="Admin login page of the blog admin" width="700">

&nbsp;

<img src="public/images/admin_posts_blog.jpg" alt="Admin blog posts list" width="700">

&nbsp;

<img src="public/images/admin_posts_blog_form.jpg" alt="Admin blog post form new" width="700">

&nbsp;

<img src="public/images/admin_posts_blog_edit.jpg" alt="Admin blog post form edit" width="700">

