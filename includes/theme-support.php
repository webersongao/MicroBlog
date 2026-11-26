<?php
/* 主题适配层：只描述能力，不硬编码主题目录名 */

if (!defined('ABSPATH')) {
    exit;
}

function mbfun_theme_support($key = '')
{
    $defaults = array(
        'wrapper_outer'        => 'container',
        'wrapper_middle'       => 'row',
        'wrapper_inner'        => 'col-md-12',
        'shell_class'          => 'mb-page-theme-shell',
        'header_templates'     => array('header.php', 'template-parts/header.php'),
        'footer_templates'     => array('footer.php', 'template-parts/footer.php'),
        'weixin_icon_class'    => 'iconfont icon-weixin',
        'color_mode_attribute' => 'data-color-mode',
    );

    $support = apply_filters('microblog_theme_support', $defaults);

    if ('' === $key) {
        return $support;
    }

    return isset($support[$key]) ? $support[$key] : null;
}
