<?php
/**
 * Front-end form: shortcode rendering and AJAX submission handler.
 *
 * Usage: add [inquiry_form] to any page or post.
 */

defined('ABSPATH') || exit;

class Inquiry_Form
{
    public function register(): void
    {
        add_shortcode('inquiry_form', [$this, 'render_shortcode']);
        add_action('wp_enqueue_scripts',     [$this, 'enqueue_assets']);
        add_action('wp_ajax_inquiry_submit',        [$this, 'handle_ajax']);
        add_action('wp_ajax_nopriv_inquiry_submit', [$this, 'handle_ajax']);
    }

    public static function deactivate(): void
    {
        // Flush rewrite rules if needed in future versions.
    }

    // ---------- Assets ----------

    public function enqueue_assets(): void
    {
        if (! $this->page_has_shortcode()) {
            return; // Load only on pages that use the shortcode.
        }

        wp_enqueue_style(
            'wp-inquiry-form',
            WP_INQUIRY_URL . 'public/css/inquiry-form.css',
            [],
            WP_INQUIRY_VERSION
        );

        wp_enqueue_script(
            'wp-inquiry-form',
            WP_INQUIRY_URL . 'public/js/inquiry-form.js',
            ['jquery'],
            WP_INQUIRY_VERSION,
            true
        );

        // Pass AJAX URL and nonce to JS (never expose sensitive data here).
        wp_localize_script('wp-inquiry-form', 'wpInquiry', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('inquiry_submit'),
        ]);
    }

    private function page_has_shortcode(): bool
    {
        global $post;
        return is_a($post, 'WP_Post')
            && has_shortcode($post->post_content, 'inquiry_form');
    }

    // ---------- Shortcode ----------

    public function render_shortcode(array $atts): string
    {
        $atts = shortcode_atts([
            'title'       => __('Contact Us', 'wp-inquiry-plugin'),
            'show_subject' => 'yes',
        ], $atts, 'inquiry_form');

        ob_start();
        include WP_INQUIRY_DIR . 'public/views/form.php';
        return ob_get_clean();
    }

    // ---------- AJAX handler ----------

    public function handle_ajax(): void
    {
        // 1. Verify nonce (CSRF protection).
        if (! check_ajax_referer('inquiry_submit', 'nonce', false)) {
            wp_send_json_error(['message' => __('Security check failed.', 'wp-inquiry-plugin')], 403);
        }

        // 2. Validate & sanitize inputs.
        $errors = [];

        $name    = sanitize_text_field(wp_unslash($_POST['name']    ?? ''));
        $email   = sanitize_email(wp_unslash($_POST['email']        ?? ''));
        $subject = sanitize_text_field(wp_unslash($_POST['subject'] ?? ''));
        $message = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));

        if (empty($name)) {
            $errors['name'] = __('Name is required.', 'wp-inquiry-plugin');
        }
        if (! is_email($email)) {
            $errors['email'] = __('A valid email address is required.', 'wp-inquiry-plugin');
        }
        if (empty($message)) {
            $errors['message'] = __('Message is required.', 'wp-inquiry-plugin');
        }

        if (! empty($errors)) {
            wp_send_json_error(['errors' => $errors], 422);
        }

        // 3. Save to DB.
        $id = Inquiry_DB::insert(compact('name', 'email', 'subject', 'message'));

        if (! $id) {
            wp_send_json_error(['message' => __('Could not save your message. Please try again.', 'wp-inquiry-plugin')], 500);
        }

        // 4. Send notification email to admin.
        Inquiry_Mailer::notify_admin($id, compact('name', 'email', 'subject', 'message'));

        wp_send_json_success([
            'message' => __('Thank you! Your message has been received.', 'wp-inquiry-plugin'),
        ]);
    }
}
