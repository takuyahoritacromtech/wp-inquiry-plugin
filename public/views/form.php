<?php defined('ABSPATH') || exit; ?>

<div class="wp-inquiry-wrap">
    <h2 class="wp-inquiry-title"><?php echo esc_html($atts['title']); ?></h2>

    <div class="wp-inquiry-notice" role="alert" aria-live="polite" style="display:none;"></div>

    <form id="wp-inquiry-form" class="wp-inquiry-form" novalidate>

        <div class="wp-inquiry-field">
            <label for="inquiry-name"><?php esc_html_e('Name', 'wp-inquiry-plugin'); ?> <span aria-hidden="true">*</span></label>
            <input type="text" id="inquiry-name" name="name" required autocomplete="name">
            <span class="wp-inquiry-error" data-field="name"></span>
        </div>

        <div class="wp-inquiry-field">
            <label for="inquiry-email"><?php esc_html_e('Email', 'wp-inquiry-plugin'); ?> <span aria-hidden="true">*</span></label>
            <input type="email" id="inquiry-email" name="email" required autocomplete="email">
            <span class="wp-inquiry-error" data-field="email"></span>
        </div>

        <?php if ($atts['show_subject'] !== 'no') : ?>
        <div class="wp-inquiry-field">
            <label for="inquiry-subject"><?php esc_html_e('Subject', 'wp-inquiry-plugin'); ?></label>
            <input type="text" id="inquiry-subject" name="subject" autocomplete="off">
        </div>
        <?php endif; ?>

        <div class="wp-inquiry-field">
            <label for="inquiry-message"><?php esc_html_e('Message', 'wp-inquiry-plugin'); ?> <span aria-hidden="true">*</span></label>
            <textarea id="inquiry-message" name="message" rows="6" required></textarea>
            <span class="wp-inquiry-error" data-field="message"></span>
        </div>

        <div class="wp-inquiry-field">
            <button type="submit" class="wp-inquiry-submit">
                <?php esc_html_e('Send Message', 'wp-inquiry-plugin'); ?>
            </button>
        </div>

    </form>
</div>
