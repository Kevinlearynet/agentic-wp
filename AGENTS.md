# AGENTS.md

Guidance for AI coding agents (Claude Code, OpenAI Codex, Gemini CLI). `CLAUDE.md` and `GEMINI.md` import this file, so edit it here only. Keep it short: it is loaded into every session.

## What this is

A minimal classic WordPress theme. Plain PHP views, no template engine, no PHP or npm dependencies. The repo root is the theme folder (`wp-content/themes/agentic-wp/`). Requires ACF Pro. Never edit WordPress core or plugins.

## Commands

```bash
bin/check                       # lint PHP + compile-check SCSS. Prints failures only, then OK or FAILED
bin/check https://site.test     # same, plus HTTP smoke test of key routes (add extra routes as args)
bin/build                       # compile SCSS to assets/dist (the whole build)
wp rewrite flush                # after changing any post type or taxonomy
```

Run `bin/check` after every change. Run `bin/build` after editing SCSS. There is no test suite, linter config, or CI.

## Working efficiently

- `functions.php` is the index of `lib/`. Read it first.
- Do not read or grep `assets/dist/` (minified build output) or `config/group_page_sections.json` in full (800+ lines; search it for the layout name).
- No caches and no compile step for PHP: edit, reload, done.
- Follow the recipe below for the task instead of exploring.

## Architecture

Every root template is a thin controller: query and shape data, then hand a plain array to one view.

```php
namespace AgenticWP;
get_header();
the_post();
render_view('single', ['key' => $value]);
get_footer();
```

`render_view($name, $context)` (`lib/helpers.php`) merges `view_globals()` with `$context`, extracts it into local variables, and includes `views/layout.php`, which wraps `views/<name>.php` in `views/header.php` and `views/footer.php`.

`view_globals()` gives every view: `site_name`, `site_description`, `site_url`, `theme_dir`, `theme_url`, `primary_nav`, `title`, `thumbnail`, `content`, `date`, `acf` (all `get_fields()`), `main_class`.

Rules:

- **Controllers** (root `*.php`) own queries and data shaping. **Views** (`views/`) only output.
- In views: escape with `esc_html()` / `esc_url()` / `esc_attr()` and use alternative syntax (`<?php if (...) : ?>`). `$content` and `$thumbnail` are pre-filtered HTML, echo them raw.
- Data every view needs goes in `view_globals()`. Per-template data goes in the controller.
- Root `header.php` / `footer.php` only emit the HTML shell plus `wp_head()` / `wp_footer()`. Visible header and footer markup is in `views/`.

| Controller | View | Notes |
| --- | --- | --- |
| `index.php` | `views/index.php` | Blog list |
| `archive.php` | `views/archive.php` | Categories, authors, dates, CPT archives |
| `archive-news.php` | `views/news_press.php` | `/news-press/`, News + Press combined |
| `search.php` | `views/search.php` | |
| `single.php` | `views/single.php` | Posts and every CPT without its own template |
| `page.php` | `views/page.php` | |
| `front-page.php` | `views/front_page.php` | Underscore, not hyphen |
| `template-flexible.php` | `views/flexible.php` | Page template "Flexible Sections" |
| `404.php` | `views/404.php` | Do not call `the_post()` here |

### lib/

| File | Owns |
| --- | --- |
| `helpers.php` | `namespace AgenticWP`: `render_view()`, `view_globals()`, `post_summary()`, `post_summaries()`, `pagination_links()`, `render_sections()`, `link_parts()` |
| `hooks.php` | Theme supports, nav menus (`header`, `footer`), content filters |
| `cleanup.php` | **Every** removal of WordPress behavior (head tags, emoji, comments, customizer, admin menus) |
| `admin.php` | Admin-only behavior and the "Sane Defaults" dashboard widget |
| `enqueue.class.php` | CSS and JS, one array row per asset |
| `acf.class.php` | ACF local JSON load and save path: `config/` |
| `resources.class.php`, `team.class.php`, `news.class.php`, `press.class.php` | One post type each |
| `forms.class.php`, `forms-list-table.class.php` | Front end forms, submissions table and admin screen |

Naming: `helpers.php` and root controllers use `namespace AgenticWP`. Other lib functions are global with an `agenticwp_` prefix or a descriptive name. Classes are global with a `Kevinlearynet_` prefix and are instantiated at the bottom of their file.

## Recipes

**Add a page template or view**

1. Create the root controller (copy `page.php`), build the context array, call `render_view('<name>', [...])`.
2. Create `views/<name>.php`. Shared markup goes in `views/partials/` and is included with `include __DIR__ . '/partials/<file>.php'`.

**Add a flexible content section** (two edits, both required)

1. Add a layout to `config/group_page_sections.json` (copy an existing layout object, give every `key` a new unique value).
2. Create `views/sections/<layout_name>.php` (copy `views/sections/stats.php`). It receives `$section` (row values), `$layout`, `$index`.
3. Style it in `assets/scss/_sections.scss`, then `bin/build`. A layout with no partial renders nothing and raises no error.

**Add a custom post type**

1. Copy `lib/team.class.php`, rename the class and post type.
2. Add a `require_once` under "Content types" in `functions.php`.
3. `wp rewrite flush`. Singles use `single.php` and archives use `archive.php` unless you add a dedicated controller.

**Add a form or change form fields**

Edit the array in `Kevinlearynet_Forms::forms()` (`lib/forms.class.php`). Field types: `text`, `email`, `tel`, `url`, `select`, `textarea`. Submissions are stored as JSON, so no schema change is needed. Render with `[agenticwp_form form="<slug>"]` or the "Form" section.

**Add CSS or JS**

- CSS: new partial `assets/scss/_<name>.scss`, add `@use "<name>";` to `theme.scss`, run `bin/build`. Class names are BEM (`post-list__item`).
- JS: edit `assets/js/theme.js` (loaded as is, no build). A new file needs one row in `lib/enqueue.class.php`.

**Remove a WordPress feature**

Add it to the matching section of `lib/cleanup.php`. Nowhere else.

**Add an ACF field group**

Create it in wp-admin. ACF saves it to `config/` as JSON. Commit the JSON.

## Gotchas

- **Resources permalinks** are `/resources/{resource_type}/{slug}/`. The `resource_type` taxonomy must keep `'hierarchical' => false` in its rewrite args (the taxonomy itself is hierarchical) or every resource single 404s.
- **News + Press archive**: `news` has `has_archive => 'news-press'`, `press` has no archive, and `archive-news.php` runs `Kevinlearynet_News::archive_query()` as a secondary query. Do not move this into `pre_get_posts`: WordPress then falls back to `archive.php`.
- **News external links**: when the ACF `external_url` field is set, the single URL 302s to it and the archive links out with `target="_blank"`. Use `Kevinlearynet_News::external_url($id)`.
- **Pagination**: pass `$total` and `$current` to `pagination_links()` only for secondary queries.
- **Styles print in the footer**: `cleanup.php` unhooks `wp_print_styles` from `wp_head` on purpose.
- **`primary_nav`** reads the menu named `primary` by name, not by the `header` location.

## Conventions

- PHP: 2-space indent, single quotes, short array syntax, docblock above each function and method.
- Configuration uses WordPress constants in `wp-config.php`. No `.env` file. Dev-only behavior keys off `WP_ENVIRONMENT_TYPE`.
- Commit messages: no AI attribution trailers.
- When you change a pattern, a file's responsibility, or a command, update this file in the same change.
