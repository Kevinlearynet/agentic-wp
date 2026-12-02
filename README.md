# Agentic WP

**Agentic Custom WordPress Theme**

A bare bones, minimal custom WordPress theme with strong basic patterns that AI coding CLIs like Claude Code can work with easily and without errors.

## Why

AI coding agents do their best work in codebases that are small, predictable, and explicit. Agentic WP removes the things that trip them up (template engines, build pipelines, hidden magic) and replaces them with a handful of patterns that repeat everywhere.

- **Plain PHP views.** No template engine, no compile step, no cache.
- **Thin controllers.** Every WordPress template file builds an array of data and hands it to one view.
- **One pattern per job.** Custom post types, flexible content sections, and forms each follow a single repeatable shape.
- **No PHP dependencies.** Nothing to `composer install`.
- **No npm, webpack, or vite.** SCSS compiles with a single `sass` command.
- **ACF field groups as JSON**, committed to git in `config/`.

## Agent instruction files

The repo ships its own instructions for the major AI coding CLIs. All three share one source of truth.

| File | Read by | Contents |
| --- | --- | --- |
| `AGENTS.md` | OpenAI Codex (and other tools that follow the AGENTS.md convention) | The full guide: architecture, commands, conventions, known gotchas |
| `CLAUDE.md` | Claude Code | Imports `AGENTS.md` |
| `GEMINI.md` | Gemini CLI | Imports `AGENTS.md` |

Edit `AGENTS.md` only. The other two pick up the change automatically.

## Getting started

1. Clone into `wp-content/themes/agentic-wp/` inside a WordPress install.
2. Install and activate [Advanced Custom Fields Pro](https://www.advancedcustomfields.com/pro/). Field groups load from the theme's `config/` folder.
3. Activate the theme and flush rewrite rules:

```bash
wp theme activate agentic-wp
wp rewrite flush
```

4. Open the project in your AI coding CLI of choice and start asking for changes.

## How it works

```php
namespace AgenticWP;
get_header();
the_post();
render_view('single', ['key' => $value]);
get_footer();
```

A root template (`single.php`) is the controller. `render_view()` resolves `views/single.php`, merges shared globals (`title`, `content`, `thumbnail`, `acf`, and more) with the data passed in, and renders it inside `views/layout.php`.

```
agentic-wp/
├── *.php            Controllers (WordPress template hierarchy)
├── views/           Output-only PHP views
│   ├── partials/    Shared markup
│   └── sections/    One partial per flexible content layout
├── lib/             Helpers, hooks, custom post types, forms
├── config/          ACF field groups as JSON
└── assets/          SCSS and JS source, compiled to assets/dist/
```

See `AGENTS.md` for the full architecture notes.

## Building assets

There is no build tool. Compile SCSS with [dart-sass](https://sass-lang.com/dart-sass/):

```bash
cd assets/scss
sass --style=compressed --no-source-map theme.scss ../dist/theme.css
```

## License

MIT
