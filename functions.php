<?php
/**
 * Agentic WP
 *
 * This file only loads lib/. It is the index of everything the theme does:
 * a new lib file must be added here, in the group it belongs to.
 */

// Core
require_once 'lib/helpers.php';       // AgenticWP\ view helpers: render_view(), post_summary(), render_sections()
require_once 'lib/hooks.php';         // Theme supports, nav menus, content filters
require_once 'lib/cleanup.php';       // Every removal of WordPress cruft
require_once 'lib/admin.php';         // Admin-only behavior and the Sane Defaults widget
require_once 'lib/enqueue.class.php'; // CSS and JS
require_once 'lib/acf.class.php';     // ACF local JSON in config/

// Content types
require_once 'lib/resources.class.php';
require_once 'lib/team.class.php';
require_once 'lib/news.class.php';
require_once 'lib/press.class.php';

// Features
require_once 'lib/forms.class.php';
