# WP Inquiry Form Plugin

A lightweight WordPress plugin that adds a **lead-capture inquiry form** to any page or post using a shortcode. Submissions are stored in the database and trigger an email notification to the admin.

## Features

- **One-line embed** — add `[inquiry_form]` to any page or post
- **AJAX submission** — no page reload, instant feedback to the visitor
- **CSRF protection** — WordPress nonce verification on every request
- **Input sanitization** — all data sanitized and validated server-side
- **Admin panel** — view, filter, and update submission status (New / Read / Replied)
- **Email notifications** — admin is emailed on every new inquiry
- **Custom DB table** — submissions stored in a dedicated table with indexing
- **No dependencies** — pure WordPress APIs, no external libraries

## Installation

1. Upload the `wp-inquiry-plugin` folder to `/wp-content/plugins/`
2. Activate the plugin in **Plugins → Installed Plugins**
3. Add `[inquiry_form]` to any page or post

The plugin creates a `wp_inquiry_submissions` table automatically on activation.

## Shortcode Options

```
[inquiry_form]
[inquiry_form title="Send Us a Message"]
[inquiry_form title="Get a Quote" show_subject="no"]
```

| Attribute      | Default       | Description                          |
|----------------|---------------|--------------------------------------|
| `title`        | `Contact Us`  | Heading displayed above the form     |
| `show_subject` | `yes`         | Show/hide the Subject field          |

## Admin Panel

Go to **Inquiries** in the WordPress admin sidebar to see all submissions.

- Filter by status: All / New / Read / Replied
- Change status directly from the list with a dropdown
- Click any email address to open a reply in your mail client

## Project Structure

```
wp-inquiry-plugin/
├── wp-inquiry-plugin.php          # Plugin bootstrap & hooks
├── includes/
│   ├── class-inquiry-db.php       # Database operations (create table, CRUD)
│   ├── class-inquiry-form.php     # Shortcode + AJAX submission handler
│   ├── class-inquiry-admin.php    # Admin menu + status update handler
│   └── class-inquiry-mailer.php   # Email notification to admin
├── public/
│   ├── views/form.php             # HTML form template
│   ├── css/inquiry-form.css       # Front-end styles
│   └── js/inquiry-form.js         # AJAX + error display
└── admin/
    └── views/submissions-list.php # Admin submissions table
```

## Security

- All AJAX requests verified with `wp_create_nonce` / `check_ajax_referer`
- All output escaped with `esc_html`, `esc_attr`, `esc_url`
- All DB queries use `$wpdb->prepare()` or typed `%s`/`%d` placeholders
- Capability check (`manage_options`) on every admin action

## Requirements

- WordPress 6.0+
- PHP 8.0+
- MySQL 5.7+

## License

GPL v2 or later
