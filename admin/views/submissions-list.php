<?php defined('ABSPATH') || exit; ?>

<div class="wrap">
    <h1><?php esc_html_e('Inquiry Submissions', 'wp-inquiry-plugin'); ?></h1>

    <?php /* Status filter tabs */ ?>
    <ul class="subsubsub">
        <?php
        $statuses = ['all' => __('All', 'wp-inquiry-plugin'), 'new' => __('New', 'wp-inquiry-plugin'),
                     'read' => __('Read', 'wp-inquiry-plugin'), 'replied' => __('Replied', 'wp-inquiry-plugin')];
        foreach ($statuses as $key => $label) {
            $active = $status === $key ? 'current' : '';
            $url    = add_query_arg(['status' => $key, 'paged' => 1]);
            echo '<li><a href="' . esc_url( $url ) . '" class="' . esc_attr( $active ) . '">' . esc_html( $label ) . '</a></li>';
            if ($key !== 'replied') echo '<li> | </li>';
        }
        ?>
    </ul>

    <?php if (empty($rows)) : ?>
        <p><?php esc_html_e('No submissions found.', 'wp-inquiry-plugin'); ?></p>
    <?php else : ?>

    <table class="wp-list-table widefat fixed striped">
        <thead>
            <tr>
                <th><?php esc_html_e('ID', 'wp-inquiry-plugin'); ?></th>
                <th><?php esc_html_e('Name', 'wp-inquiry-plugin'); ?></th>
                <th><?php esc_html_e('Email', 'wp-inquiry-plugin'); ?></th>
                <th><?php esc_html_e('Subject', 'wp-inquiry-plugin'); ?></th>
                <th><?php esc_html_e('Message', 'wp-inquiry-plugin'); ?></th>
                <th><?php esc_html_e('Status', 'wp-inquiry-plugin'); ?></th>
                <th><?php esc_html_e('Date', 'wp-inquiry-plugin'); ?></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $row) : ?>
            <tr>
                <td><?php echo esc_html($row->id); ?></td>
                <td><?php echo esc_html($row->name); ?></td>
                <td><a href="mailto:<?php echo esc_attr($row->email); ?>"><?php echo esc_html($row->email); ?></a></td>
                <td><?php echo esc_html($row->subject ?: '—'); ?></td>
                <td><?php echo esc_html(wp_trim_words($row->message, 15)); ?></td>
                <td>
                    <select class="inquiry-status-select" data-id="<?php echo esc_attr($row->id); ?>">
                        <?php foreach (['new', 'read', 'replied'] as $s) : ?>
                            <option value="<?php echo esc_attr($s); ?>" <?php selected($row->status, $s); ?>>
                                <?php echo esc_html(ucfirst($s)); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td><?php echo esc_html(wp_date(get_option('date_format'), strtotime($row->created_at))); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <?php /* Pagination */ ?>
    <?php
    $total_pages = (int) ceil($total / $per_page);
    if ($total_pages > 1) {
        echo paginate_links([
            'base'      => add_query_arg('paged', '%#%'),
            'format'    => '',
            'current'   => $page,
            'total'     => $total_pages,
        ]);
    }
    ?>

    <?php endif; ?>
</div>

<script>
(function ($) {
    var nonce = '<?php echo esc_js(wp_create_nonce('inquiry_admin_nonce')); ?>';
    $(document).on('change', '.inquiry-status-select', function () {
        var $sel = $(this);
        $.post(ajaxurl, {
            action: 'inquiry_update_status',
            nonce:  nonce,
            id:     $sel.data('id'),
            status: $sel.val(),
        });
    });
}(jQuery));
</script>
