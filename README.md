# BlogHub - Multi-user Blog CMS (PHP + MySQL)

A multi-user blogging platform built with **plain PHP 7.4+ and MySQL**. Anyone can register to become an author, write posts (drafts or published), upload a featured image, manage their own comments, and edit their profile. Admin users get extra powers: managing every post, categories, and users.

Frontend uses **Bootstrap 5** plus vanilla JavaScript (AJAX) for the comment form.

---

## Features

### Public site
- Paginated home page with the latest published posts.
- Single post view with author meta, reading time, featured image, and approved comments.
- Comment submission via AJAX (no page reload). Comments enter a moderation queue.
- Browse by category and by author.
- Site-wide post search.

### Authentication
- Self-service registration (becomes an author by default).
- Login / logout with sessions and `session_regenerate_id()` on login.

### Author dashboard
- Overview with stats (published, drafts, pending comments).
- My posts list with status tabs (all / published / drafts).
- Create / edit posts: title, category, excerpt, content, featured image, draft or published.
- Comment moderation for comments on the author's own posts (approve / spam / delete).
- Profile editor: name, bio, avatar upload, password change.

### Admin extras
- See and edit **all** posts.
- Manage categories (create, rename, delete).
- Manage users (promote / demote admin, activate / deactivate).
- Moderate comments across the whole site.

### Cross-cutting
- PDO with prepared statements everywhere.
- Password hashing (`password_hash` / `password_verify`).
- CSRF tokens on every state-changing form.
- Output escaping via the `e()` helper.
- Secure file upload with MIME-type whitelist.
- Foreign keys with `ON DELETE CASCADE` / `SET NULL` to keep the DB consistent.

---

## Tech stack

| Layer    | Choice                                 |
|----------|----------------------------------------|
| Language | PHP 7.4 or newer                       |
| Database | MySQL 5.7+ / MariaDB 10.3+             |
| UI       | Bootstrap 5 (CDN) + custom CSS         |
| Scripts  | Vanilla JavaScript (`fetch` + JSON)    |

No Composer dependencies, no framework. Classes are loaded by a small `spl_autoload_register` call.

---

## Folder structure

```
bloghub/
  index.php             Paginated home (post listing)
  post.php              Single post + comments
  category.php          Posts by category
  author.php            Posts by author
  login.php
  register.php
  logout.php
  config/database.php   DB credentials and site constants
  classes/
    Database.php        Singleton PDO
    Auth.php            Login / logout / role checks
    User.php            User model (CRUD + role flags)
    Post.php            Post model (paginated queries, CRUD)
    Category.php
    Comment.php
  includes/
    init.php            session + autoloader + helpers
    functions.php       e(), csrf, slug, upload, etc.
    header.php
    footer.php
  ajax/
    submit_comment.php  JSON endpoint for AJAX comments
  dashboard/
    index.php           Author overview
    posts.php           My posts
    post-form.php       Create / edit a post
    comments.php        Moderate comments on own posts
    profile.php         Edit own profile
    all-posts.php       (admin) all posts in the system
    categories.php      (admin) manage categories
    users.php           (admin) manage users
    _layout_top.php     Dashboard chrome
    _layout_bottom.php
  assets/
    css/style.css
    js/blog.js
  uploads/              User-uploaded images
  sql/schema.sql        Tables + seed categories
```

---

## Setup with XAMPP

1. **Install XAMPP** from https://www.apachefriends.org/ and start **Apache** and **MySQL**.

2. **Copy this project** into `htdocs`:
   - Windows: `C:\xampp\htdocs\bloghub`
   - macOS:   `/Applications/XAMPP/htdocs/bloghub`
   - Linux:   `/opt/lampp/htdocs/bloghub`

3. **Create the database**: open http://localhost/phpmyadmin, click **New**, name it `bloghub`, create it.

4. **Import the schema**: open the new database in phpMyAdmin, click **Import**, choose `sql/schema.sql`, click **Go**. (Or from the shell: `mysql -u root bloghub < sql/schema.sql`.)

5. **Verify the config** in `config/database.php`. Defaults assume XAMPP's stock MySQL (user `root`, empty password, database `bloghub`).

6. **Make `uploads/` writable** (Linux / macOS):
   ```bash
   chmod 775 uploads
   ```

7. **Create the first admin** - one of two ways:
   - **Quickest:** sign up at http://localhost/bloghub/register.php, then promote yourself with SQL:
     ```sql
     UPDATE users SET is_admin = 1 WHERE email = 'you@example.com';
     ```
   - Or insert a hashed password directly. Generate one in PHP: `echo password_hash('your-password', PASSWORD_DEFAULT);`

8. **Open the site:** http://localhost/bloghub/

---

## PHP concepts demonstrated (interview cheat sheet)

| Concept                            | Where to find it                                                  |
|------------------------------------|-------------------------------------------------------------------|
| OOP classes, static factories      | `classes/Post.php` `fromRow()`, `classes/User.php`                |
| Autoloading                        | `includes/init.php` `spl_autoload_register`                       |
| PDO prepared statements            | every method in `classes/*.php`                                   |
| JOIN queries                       | `Post::paginatePublished()`, `Comment::visibleTo()`               |
| Subquery in SELECT                 | `Post::paginatePublished()` (comment count)                       |
| Sessions + `session_regenerate_id` | `Auth::attempt()`, `Auth::logout()`                               |
| Password hashing                   | `User::create()`, `Auth::attempt()`                               |
| Role-based access control          | `Auth::require()`, `Auth::requireAdmin()`, ownership checks       |
| Form validation                    | `register.php`, `dashboard/post-form.php`                         |
| File upload with MIME whitelist    | `includes/functions.php` `handle_image_upload()`                  |
| CSRF protection                    | `csrf_token()`, `csrf_field()`, `csrf_verify()`                   |
| XSS protection                     | `e()` helper, used everywhere a string reaches HTML               |
| Pagination                         | `Post::paginatePublished()` + `index.php` pager UI                 |
| AJAX with `fetch`                  | `assets/js/blog.js` + `ajax/submit_comment.php`                   |
| Slug uniqueness                    | `make_unique_slug()` in `includes/functions.php`                  |
| Foreign keys & cascading deletes   | `sql/schema.sql`                                                  |

---

## What I would build next (talking points)

- WYSIWYG editor (TinyMCE / Quill) for richer post content.
- Email notifications when a comment is posted on your post.
- "Like" / clap counts with AJAX.
- RSS feed.
- Tags in addition to a single category.
- Migrate to Laravel as an exercise to compare patterns.

---

## Notes

- The codebase is deliberately framework-free. The same patterns map to Laravel / CodeIgniter and make the framework leap easier.
- Comments are moderated by default (`pending` -> `approved`). The owning author and admins can approve them from the dashboard.
