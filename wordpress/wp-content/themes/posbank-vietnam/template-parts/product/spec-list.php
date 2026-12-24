<?php
/**
 * Product Specification <dl> list.
 *
 * @var array $args { @type array $specs }
 */

if (!defined('ABSPATH')) {
    exit;
}

$specs = $args['specs'] ?? [];
if (empty($specs)) {
    return;
}
?>
<dl>
    <?php foreach ($specs as $grp): ?>
        <dt><?php echo esc_html(pb_translate_spec_group($grp['group'] ?? '')); ?></dt>
        <dd>
            <ul>
                <?php foreach (($grp['rows'] ?? []) as $row): ?>
                    <li>
                        <div class="key"><?php echo esc_html(pb_translate_spec_key($row['key'] ?? '')); ?></div>
                        <div class="value"><?php echo nl2br(esc_html($row['value'] ?? '')); ?></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </dd>
    <?php endforeach; ?>
</dl>
