<?php
/**
 * Database layer — creates and queries the submissions table.
 */

defined('ABSPATH') || exit;

class Inquiry_DB
{
    public const TABLE = 'inquiry_submissions';

    /**
     * Create the custom table on plugin activation.
     * dbDelta() is safe to run multiple times (idempotent).
     */
    public static function create_table(): void
    {
        global $wpdb;

        $table      = $wpdb->prefix . self::TABLE;
        $charset    = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$table} (
            id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            name        VARCHAR(100)    NOT NULL,
            email       VARCHAR(200)    NOT NULL,
            subject     VARCHAR(200)    NOT NULL DEFAULT '',
            message     TEXT            NOT NULL,
            status      ENUM('new','read','replied') NOT NULL DEFAULT 'new',
            ip_address  VARCHAR(45)     NOT NULL DEFAULT '',
            created_at  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_status_created (status, created_at)
        ) {$charset};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);

        update_option('wp_inquiry_db_version', WP_INQUIRY_VERSION);
    }

    /**
     * Insert a new submission row.
     *
     * @param array $data  Sanitized form data.
     * @return int|false   Inserted row ID, or false on failure.
     */
    public static function insert(array $data): int|false
    {
        global $wpdb;

        $result = $wpdb->insert(
            $wpdb->prefix . self::TABLE,
            [
                'name'       => $data['name'],
                'email'      => $data['email'],
                'subject'    => $data['subject'] ?? '',
                'message'    => $data['message'],
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            ],
            ['%s', '%s', '%s', '%s', '%s']
        );

        return $result !== false ? $wpdb->insert_id : false;
    }

    /**
     * Retrieve paginated submissions for the admin list.
     *
     * @param int    $per_page
     * @param int    $offset
     * @param string $status    'all' | 'new' | 'read' | 'replied'
     * @return array{rows: array, total: int}
     */
    public static function get_submissions(int $per_page = 20, int $offset = 0, string $status = 'all'): array
    {
        global $wpdb;
        $table = $wpdb->prefix . self::TABLE; // Trusted: comes from wpdb->prefix + const.

        if ($status !== 'all') {
            // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
            $rows = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT * FROM `{$table}` WHERE status = %s ORDER BY created_at DESC LIMIT %d OFFSET %d",
                    $status,
                    $per_page,
                    $offset
                )
            );
            // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
            $total = (int) $wpdb->get_var(
                $wpdb->prepare( "SELECT COUNT(*) FROM `{$table}` WHERE status = %s", $status )
            );
        } else {
            // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
            $rows = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT * FROM `{$table}` ORDER BY created_at DESC LIMIT %d OFFSET %d",
                    $per_page,
                    $offset
                )
            );
            // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
            $total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM `{$table}`" );
        }

        return compact( 'rows', 'total' );
    }

    /**
     * Update the status of a submission.
     */
    public static function update_status(int $id, string $status): void
    {
        global $wpdb;

        $wpdb->update(
            $wpdb->prefix . self::TABLE,
            ['status' => $status],
            ['id'     => $id],
            ['%s'],
            ['%d']
        );
    }
}
