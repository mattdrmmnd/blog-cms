# Changelog

All notable changes to the site are listed here, newest first. The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and versions follow [Semantic Versioning](https://semver.org/): fixes bump the patch, new features bump the minor.

## [Unreleased]

## [0.3.1] - 2026-12-21

### Changed
- The admin login box is centered vertically on tall screens

## [0.3.0] - 2026-12-17

### Added
- A Preview button in the post editor, which opens the post in a new tab as it will look on the site, without saving it

### Changed
- The home page's Visit Me box is as wide as the bio on phones and tablets too, and its heading matches the other section headings
- The GitHub Activity heading is centered on desktop
- The share button on post pages is just the icon, without the "Share:" label

## [0.2.6] - 2026-12-14

### Changed
- The home page's Visit Me links sit below the bio, at the same width

## [0.2.5] - 2026-12-12

### Changed
- The home page's Skills section is one list, grouped by area

## [0.2.4] - 2026-12-08

### Changed
- More space between the header and the content on post pages and the post lists

## [0.2.3] - 2026-12-07

### Changed
- Post text is as wide as the featured image on desktop

## [0.2.2] - 2026-12-07

### Fixed
- The featured image on post pages is centered again

## [0.2.1] - 2026-12-07

### Changed
- Post list excerpts are shorter: at most 3 lines on desktop and 6 on phones
- The share button on post pages highlights on hover, works with the keyboard, and sits on the right, where it's easier to reach on phones
- Wider layout on desktop

## [0.2.0] - 2026-12-06

### Added
- Posts are written in Markdown: headings, bold and italic text, links, lists, quotes and code. Typed HTML shows as text.

### Changed
- The version number in the footer links to the changelog
- The More link on the post list sits on the right

## [0.1.2] - 2026-12-01

### Added
- Shared post links show a preview card on X and other sites, with the post's title, excerpt and featured image
- The footer shows the site's current version
- GitHub Actions (CI/CD) in the home page's Skills list

### Changed
- New favicon and a smaller, faster-loading bio image
- Wider layout on large vertical monitors
- Reading list: smaller link icons, book links open safely in a new tab, and the date lines up with the title
- Copy and formatting updates on the home page and reading list

### Removed
- Unused images

## [0.1.1] - 2026-11-29

### Added
- Releases are built and deployed automatically by GitHub Actions when a version tag is pushed

### Changed
- The public header keeps the logo and login controls on one row on phones, and the Logout button no longer shifts between the public and admin pages
- The login page header matches the admin header
- Home page layout reworked: Recent Posts moved up under GitHub Activity, cleaner text sizes and job titles on phones
- The pin icon in Recent Posts sits outside the text, so every title lines up
- Letter spacing on post titles and dates

## [0.1.0] - 2026-11-28

First public release at [matt-the.dev](https://matt-the.dev/). Earlier development history is in the git log.

### Added
- Public site: home page with Recent Posts and one pinned post, post list, single post pages with featured images and "More posts", and a reading list page
- Admin CMS for blog posts: drafts, publishing, editing, unpublishing, featured image upload, replace and remove, trash, restore and permanent delete
- Login with "Keep me logged in" and inactivity timeouts

### Security
- CSRF tokens on every form that saves data, and prepared statements for every query
- Passwords hashed with `password_hash()`, hardened session cookies, and login attempt limiting
- Uploaded images are checked by their real file type and size and saved under random names

[Unreleased]: https://github.com/mattdrmmnd/blog-cms/compare/v0.3.1...HEAD
[0.3.1]: https://github.com/mattdrmmnd/blog-cms/compare/v0.3.0...v0.3.1
[0.3.0]: https://github.com/mattdrmmnd/blog-cms/compare/v0.2.6...v0.3.0
[0.2.6]: https://github.com/mattdrmmnd/blog-cms/compare/v0.2.5...v0.2.6
[0.2.5]: https://github.com/mattdrmmnd/blog-cms/compare/v0.2.4...v0.2.5
[0.2.4]: https://github.com/mattdrmmnd/blog-cms/compare/v0.2.3...v0.2.4
[0.2.3]: https://github.com/mattdrmmnd/blog-cms/compare/v0.2.2...v0.2.3
[0.2.2]: https://github.com/mattdrmmnd/blog-cms/compare/v0.2.1...v0.2.2
[0.2.1]: https://github.com/mattdrmmnd/blog-cms/compare/v0.2.0...v0.2.1
[0.2.0]: https://github.com/mattdrmmnd/blog-cms/compare/v0.1.2...v0.2.0
[0.1.2]: https://github.com/mattdrmmnd/blog-cms/compare/v0.1.1...v0.1.2
[0.1.1]: https://github.com/mattdrmmnd/blog-cms/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/mattdrmmnd/blog-cms/releases/tag/v0.1.0
