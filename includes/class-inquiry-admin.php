<?php
/**
 * Admin panel — lists submissions, allows status updates.
 */

defined('ABSPATH') || exit;

class Inquiry_Admin
{
    public function register(): void
    {
        add_action('admin_menu',              [$this, 'add_menu']);
        add_action('admin_enqueue_scripts',   [$this, 'enqueue_assets']);
        add_action('wp_ajax_inquiry_update_status', [$this, 'handle_status_update']);
    }

    // ---------- Menu ----------

    public function add_menu(): void
    {
        $new_count = $this->count_new();
        $badge     = $new_count ? " <span class='awaiting-mod'>{$new_count}</span>" : '';

        add_menu_page(
            __('Inquiries', 'wp-inquiry-plugin'),
            __('Inquiries', 'wp-inquiry-plugin') . $badge,
            'manage_options',
            'wp-inquiry',
            [$this, 'render_list_page'],
            'dashicons-email-alt',
            30
        );
    }

    private function count_new(): int
    {
        global $wpdb;
        return (int) $wpdb->get_var(
            $wpdb->prepare(
                'SELECT COUNT(*) FROM ' . $wpdb->prefix . Inquiry_DB::TABLE . ' WHERE status = %s',
                'new'
            )
        );
    }

    // ---------- Assets ----------

    public function enqueue_assets(string $hook): void
    {
        if ($hook !== 'toplevel_page_wp-inquiry') {
            return;
        }

        wp_enqueue_style(
            'wp-inquiry-admin',
            WP_INQUIRY_URL . 'admin/css/admin.css',
            [],
            WP_INQUIRY_VERSION
        );
    }

    // ---------- Submissions list page ----------

    public function render_list_page(): void
    {
        if (! current_user_can('manage_options')) {
            wp_die(esc_html__('Permission denied.', 'wp-inquiry-plugin'));
        }

        $per_page = 20;
        $page     = max(1, (int) ($_GET['paged'] ?? 1));
        $status   = sanitize_text_field($_GET['status'] ?? 'all');
        $offset   = ($page - 1) * $per_page;

        ['rows' => $rows, 'total' => $total] = Inquiry_DB::get_submissions($per_page, $offset, $status);

        include WP_INQUIRY_DIR . 'admin/views/submissions-list.php';
    }

    // ---------- AJAX: status update ----------

    public function handle_status_update(): void
    {
        check_ajax_referer('inquiry_admin_nonce', 'nonce');

        if (! current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Permission denied.'], 403);
        }

        $id     = (int) ($_POST['id'] ?? 0);
        $status = sanitize_text_field($_POST['status'] ?? '');

        if (! $id || ! in_array($status, ['new', 'read', 'replied'], true)) {
            wp_send_json_error(['message' => 'Invalid input.'], 422);
        }

        Inquiry_DB::update_status($id, $status);
        wp_send_json_success(['message' => 'Status updated.']);
    }
}
