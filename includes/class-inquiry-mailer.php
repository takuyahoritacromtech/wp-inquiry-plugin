<?php
/**
 * Email notifications for new submissions.
 */

defined('ABSPATH') || exit;

class Inquiry_Mailer
{
    /**
     * Send a notification email to the site admin when a new inquiry arrives.
     *
     * @param int   $id    Submission ID.
     * @param array $data  Sanitized form data.
     */
    public static function notify_admin(int $id, array $data): void
    {
        $admin_email = get_option('admin_email');
        $site_name   = get_bloginfo('name');

        $subject = sprintf(
            /* translators: 1: site name, 2: inquiry subject */
            __('[%1$s] New inquiry: %2$s', 'wp-inquiry-plugin'),
            $site_name,
            $data['subject'] ?: __('(no subject)', 'wp-inquiry-plugin')
        );

        $body = sprintf(
            "You have received a new inquiry (#%d).\n\n" .
            "Name:    %s\n" .
            "Email:   %s\n" .
            "Subject: %s\n\n" .
            "Message:\n%s\n\n" .
            "---\n" .
            "View in admin: %s",
            $id,
            $data['name'],
            $data['email'],
            $data['subject'] ?: '—',
            $data['message'],
            admin_url('admin.php?page=wp-inquiry')
        );

        wp_mail($admin_email, $subject, $body);
    }
}
