# AGENTS.md

Guidance for AI coding agents (Claude Code, OpenAI Codex, Gemini CLI) working in this repository. `CLAUDE.md` and `GEMINI.md` import this file, so edit it here only.

## What this repo is

A minimal custom WordPress theme using plain-PHP view partials. The repo root is the theme folder: clone it to `wp-content/themes/agentic-wp/` inside a WordPress install.

WordPress core and plugins (ACF Pro) live outside this repo. Don't edit core or plugin files; work happens in the theme.

## Environment

- Runs inside any local WordPress install. Substitute your own local site URL wherever a URL is needed.
- Set `WP_ENVIRONMENT_TYPE` to `development` in `wp-config.php` locally; templates key off it for dev-only behavior.
- Configuration lives in WordPress constants in `wp-config.php`. There is no `.env` file.

## Commands

```bash
# WP-CLI from the WordPress install root
wp plugin list
wp rewrite flush        # after touching CPT/taxonomy rewrite rules
wp cache flush
```

```bash
# Compile SCSS (dart-sass)
cd assets/scss
sass --style=compressed --no-source-map theme.scss ../dist/theme.css
```

There is no npm/webpack/vite and no build tool config. The `sass` command above is the whole build; run it once per entry file you changed. dart-sass warns about the legacy `@import` in `theme.scss`; the warnings are noise, not failures.

Asset mappings:
- `assets/scss/{theme,admin,editor}.scss` → `assets/dist/{theme,admin,editor}.css` (compiled CSS is committed)
- `assets/js/theme.js` is enqueued as is, with no build step
- Partials (`_hero`, `_layout`, `_post-list`, `_site-header`, `_site-footer`, `_typography`) are imported by `theme.scss`; do not link them into HTML.

The theme has no PHP dependencies — `composer.json` exists for metadata only, and there is nothing to `composer install`. Templating is plain PHP; no build or compile step touches `views/`.

No test suite, linter config, or CI in this repo. Smoke-test changes with `php -l` plus `curl -sk` against your local site URL.

## Architecture

### PHP template → view partial

Every WordPress template file is a thin controller. It calls `get_header()`, runs the loop / builds a plain-array context, hands it to `AgenticWP\render_view()`, then `get_footer()`.

```php
namespace AgenticWP;
get_header();
the_post();
render_view('single', ['key' => $value]);
get_footer();
```

`render_view()` (`lib/helpers.php`) resolves the name to `views/<name>.php`, merges `view_globals()` with the passed context, `extract()`s it into local scope, and includes `views/layout.php` — which pulls in `views/header.php`, the view (via `$view_file`), and `views/footer.php`. No template engine, no compile step, no cache.

`view_globals()` supplies to every view: `site_name`, `site_description`, `site_url`, `theme_dir`, `theme_url`, `primary_nav`, `title`, `thumbnail`, `content` (already through `the_content` filters), `date`, and `acf` (all `get_fields()` when ACF is active).

Consequence: **prefer adding a key to `view_globals()` over threading data through every template** — but data that needs per-post shaping (see `index.php` building a `$_posts` array, `search.php` a `$results` array) belongs in the PHP controller, not in the view.

Views are output only: escape with `esc_html()` / `esc_url()` / `esc_attr()`, use the alternative syntax (`<?php if (...) : ?>` … `<?php endif; ?>`), and keep queries and data massaging in the controller. `$content` and `$thumbnail` are pre-filtered HTML — echo them raw.

The view name is passed without the `.php` extension (appended if missing). Note `front-page.php` renders `front_page.php` — underscore, not hyphen — and view files share names with root template files, so be explicit about `views/index.php` vs the theme-root `index.php`.

`header.php` / `footer.php` at the theme root only emit the `<html><head>`/`</body>` shell plus `wp_head()` / `wp_footer()`; the visible header/footer markup lives in `views/`.

### Templates and views

| Root controller | View | Notes |
| --- | --- | --- |
| `index.php` | `views/index.php` | Blog list; uses `post_summaries()` |
| `archive.php` | `views/archive.php` | Categories, authors, dates, CPT archives |
| `archive-news.php` | `views/news_press.php` | `/news-press/` — News + Press combined |
| `search.php` | `views/search.php` | |
| `single.php` | `views/single.php` | Posts and every CPT without its own template |
| `page.php` | `views/page.php` | |
| `front-page.php` | `views/front_page.php` | |
| `template-flexible.php` | `views/flexible.php` | Page template "Flexible Sections" |
| `404.php` | `views/404.php` | Animated SVG scene; do **not** call `the_post()` here — the 404 query has no posts and `next_post()` warns |

Shared markup lives in `views/partials/` (`post-list.php`, `pagination.php`), included directly with `include __DIR__ . '/partials/...'`.

Reusable data shaping lives in `lib/helpers.php`: `post_summary()` / `post_summaries()` flatten the loop into arrays for views, `pagination_links($total, $current)` returns markup strings (pass `$total` only for secondary queries), `link_parts()` normalizes ACF link fields.

### Flexible content page building

`template-flexible.php` renders an ACF flexible content field, one partial per layout:

- Field group: `config/group_page_sections.json` (ACF local JSON — see `acf.class.php`), field name `sections`, located on `page_template == template-flexible.php`.
- `AgenticWP\render_sections('sections')` loops the rows and includes `views/sections/{layout}.php`, passing `$section` (row values via `get_row(true)`), `$layout`, and `$index`.
- Layouts: `hero`, `richtext`, `media_text`, `cards`, `stats`, `cta`. **Adding a layout means two edits** — a layout in the JSON group and a matching `views/sections/{name}.php`. A layout with no partial renders nothing; no error.
- The template passes `main_class => 'main--flush'` so sections control their own padding. Section styles live in `assets/scss/_sections.scss`.
- Demo content: the "Flexible Sections Demo" page (`/flexible-demo/`) has one row of every layout.

### lib/ loading order

`functions.php` requires, in order: `admin.php`, `helpers.php`, `hooks.php`, `extras.php`, `enqueue.class.php`, `acf.class.php`, `resources.class.php`, `team.class.php`. New files must be added there.

- `hooks.php` + `extras.php` — theme supports, nav menu registration (`header`, `footer`), and a large "remove WordPress cruft" surface: comments system, customizer, site editor, emoji, XML-RPC, block library CSS, various `wp_head` outputs. **These two files overlap heavily** (both dequeue block styles, both disable emoji, both filter `wp_img_tag_add_auto_sizes`); check both before adding or debugging a removal.
- `admin.php` — admin-only cleanup (tags taxonomy removed, dashboard widgets, admin list ordering by `modified`) plus the "Sane Defaults" dashboard widget, which writes discussion/media/permalink/timezone options via `admin_post_update_sane_defaults`.
- `enqueue.class.php` — `Kevinlearynet_Enqueue`. Cache-busts with `filemtime()`. Prints an ES module `<script type="importmap">` from `assets/dist/importmap.json` at `wp_head` priority 0.
- `acf.class.php` — points ACF local JSON at `<theme>/config` (both load and save). ACF field groups are meant to live there as JSON, committed to git.
- CPT classes — `resources.class.php`, `team.class.php`, `news.class.php`, `press.class.php`. All follow the same pattern: a `Kevinlearynet_*` class that hooks `init`, instantiated at the bottom of the file. **Run `wp rewrite flush` after changing any of them.**
  - Resources nests permalinks as `/resources/{resource_type}/{slug}/` by registering the rewrite slug as `resources/%resource_type%` and swapping the tag in `post_type_link`. The `resource_type` taxonomy must stay `'hierarchical' => false` *in its rewrite args* (the taxonomy itself is hierarchical) or its greedy rule swallows post slugs and 404s every single.
  - News and Press share one archive at `/news-press/`: `news` registers `has_archive => 'news-press'`, `press` has no archive, and `archive-news.php` calls `Kevinlearynet_News::archive_query()` — a secondary query for both types. Don't move this into `pre_get_posts`: swapping `post_type` on the main query empties the queried object and WordPress falls off `archive-news.php` onto `archive.php`.
  - News items carry an ACF `external_url` (`config/group_news_source.json`). When set, `Kevinlearynet_News::redirect_external()` 302s the single URL to it and the archive links straight out with `target="_blank"`. `Kevinlearynet_News::external_url($id)` is the accessor.

Namespacing is inconsistent by design of its history: `helpers.php` is `namespace AgenticWP` (as are all root template files, so `render_view()` resolves unqualified), `hooks.php` uses `__NAMESPACE__` in `add_action` while being in the global namespace, and the class files are globally namespaced with a `Kevinlearynet_` prefix. Follow whichever convention the file you're editing already uses.

### Known gaps

- `enqueue.class.php` enqueues `/assets/dist/admin.js`, which nothing builds, so admin JS never loads. Point it at `/assets/js/admin.js` when touching that code.

## Conventions

- PHP: 2-space indent, single quotes, short array syntax, docblock above each function/method.
- SCSS/markup: BEM (`post-list__item`, `site-header__nav-link`).
- Commit messages: no AI attribution trailers.
