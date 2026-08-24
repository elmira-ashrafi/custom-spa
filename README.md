# Custom SPA for WordPress

A lightweight WordPress plugin that turns normal front-end navigation into an **SPA-style (single-page-application) experience** — without a JS framework, a build step, or touching your theme's templates. Regular WordPress page requests still render exactly as they always have; only AJAX/fragment requests get intercepted and converted into structured JSON, so a front-end script can swap in new content without a full page reload.

---

## ✨ Key Features

- **Transparent fragment interception** — detects AJAX requests (`X-Requested-With: XMLHttpRequest`) at `template_redirect` and captures the page's rendered HTML output before it's sent to the browser.
- **Structured JSON responses** — instead of returning full HTML on a fragment request, the plugin extracts and returns just what's needed to update the page: the document title, the `#spa-content` region, and any `<style>`/`<link rel="stylesheet">`/`<script>` tags introduced by that specific page — using DOMDocument/XPath rather than regex, so it's resilient to markup differences.
- **Automatic asset deduplication** — tracks which scripts/styles are "persistent" (admin bar, core SPA assets) versus page-specific, and tags dynamically-injected `<script>` tags with `data-spa-managed` so the front-end can safely add/remove them between navigations without duplicating or losing anything.
- **Clean page titles** — strips the site-name suffix WordPress normally appends (e.g. "Page Title – Site Name") so fragment responses return just the meaningful part of the title.
- **Custom nav menu location** — registers a dedicated `spa-menu` theme location for building SPA-aware navigation.
- **Standard WordPress plugin lifecycle** — proper activation/deactivation hooks that flush rewrite rules, so it plays nicely with permalinks and other plugins.

---

## 🔄 How It Works

```
Browser navigation (AJAX)
        │
        ▼
template_redirect hook
        │
   Is this a fragment
   request (XHR)?
        │
   ┌────┴────┐
   No         Yes
   │           │
   ▼           ▼
Normal      Output buffering captures
WordPress   the full rendered HTML
page load        │
                  ▼
          DOM_Helper extracts:
          • #spa-content markup
          • style/script tags
          • document title
                  │
                  ▼
          Returned as JSON
          (title, content, body_class,
           style_tags, script_tags, status)
                  │
                  ▼
          Front-end JS swaps content
          into the page — no reload
```

---

## 📋 Requirements

- WordPress 5.x+
- PHP 7.4+ (uses `DOMDocument`/`DOMXPath`, both built into PHP)
- A front-end script (in your theme or a companion plugin) that requests pages with `X-Requested-With: XMLHttpRequest` and consumes the returned JSON to update the DOM — this plugin handles the **server side** of the SPA behavior only.

---

## ⚙️ Installation

1. Copy the plugin folder into `wp-content/plugins/` and activate it from the WordPress admin panel.
2. Add a `<div id="spa-content">...</div>` wrapper around the main content region in your theme's templates — this is the region the plugin extracts and swaps on navigation.
3. Assign the `spa-menu` theme location to your navigation menu under **Appearance → Menus**.
4. Wire up your front-end navigation to issue AJAX requests with the `X-Requested-With: XMLHttpRequest` header and handle the JSON response (title, content, style/script tags) to update the page in place.

---

## Author

**Elmira Ashrafi** — [github.com/elmira-ashrafi](https://github.com/elmira-ashrafi)
