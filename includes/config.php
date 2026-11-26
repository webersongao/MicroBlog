<?php
/* 插件集中配置：DB 标识保持只读，非持久化项可经 filter 覆盖 */

if (!defined('ABSPATH')) {
    exit;
}

/* 已持久化标识：保持不变，避免数据迁移 */
define('MICROBLOG_POST_TYPE', 'micropost');
define('MICROBLOG_LIVE_POST_TYPE', 'microlive');
define('MICROBLOG_OPTION_MICROPOST', 'microblog_micropost_data');
define('MICROBLOG_OPTION_GENERAL', 'microblog_general_data');
define('MICROBLOG_OPTION_LIVEBLOG', 'microblog_liveblog_data');
define('MICROBLOG_OPTION_REWRITE', 'microblog_rewrite_signature');
define('MICROBLOG_OPTION_VERSION', 'microblog_plugin_version');
define('MICROBLOG_META_LIVE_POST', '_micro_live_post_id');
define('MICROBLOG_META_LIVE_ENABLE', '_micro_post_live_enable');
define('MICROBLOG_META_FOLLOWUP_TITLE', '_mlb_followup_title');
define('MICROBLOG_META_NEEDS_PARENT', '_micro_live_needs_parent');
define('MICROBLOG_DEFAULT_SLUG', 'microposts');
define('MICROBLOG_REST_BASE', 'microposts');
define('MICROBLOG_REST_NAMESPACE', 'microlives/v1');
define('MICROBLOG_PAGE_TEMPLATE_SLUG', 'microblog-list.php');

function mbfun_config($key, $default)
{
    return apply_filters('microblog_config', $default, $key);
}

function mbfun_post_type()
{
    return MICROBLOG_POST_TYPE;
}

function mbfun_live_post_type()
{
    return MICROBLOG_LIVE_POST_TYPE;
}

function mbfun_rest_namespace()
{
    return MICROBLOG_REST_NAMESPACE;
}

function mbfun_page_template_slug()
{
    return MICROBLOG_PAGE_TEMPLATE_SLUG;
}

function mbfun_language_pack_dir()
{
    return (string) mbfun_config('language_pack_dir', 'microblogs');
}

function mbfun_list_defaults()
{
    return array(
        'per_page'   => (int) mbfun_config('per_page_default', 5),
        'per_page_min' => (int) mbfun_config('per_page_min', 3),
        'per_page_max' => (int) mbfun_config('per_page_max', 20),
        'fallback_query_limit' => (int) mbfun_config('fallback_query_limit', 10),
        'share_excerpt_width'  => (int) mbfun_config('share_excerpt_width', 220),
        'share_excerpt_fallback' => (int) mbfun_config('share_excerpt_fallback', 110),
        'quickpub_min_length'  => (int) mbfun_config('quickpub_min_length', 10),
    );
}

function mbfun_share_service_url($service, $context = array())
{
    $defaults = array(
        'x'     => 'https://x.com/intent/post?text={text}',
        'weibo' => 'https://service.weibo.com/share/share.php?url={url}&title={title}',
    );

    $template = mbfun_config('share_url_' . $service, isset($defaults[$service]) ? $defaults[$service] : '');
    if ('' === $template) {
        return '';
    }

    foreach ((array) $context as $name => $value) {
        $template = str_replace('{' . $name . '}', rawurlencode((string) $value), $template);
    }

    return $template;
}

/* 按插件头信息查找已安装插件，避免写死外部插件目录名 */
function mbfun_find_plugin_basename($name, $text_domain)
{
    if (!function_exists('get_plugins')) {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }

    $needle_name   = sanitize_title((string) $name);
    $needle_domain = strtolower((string) $text_domain);

    foreach (get_plugins() as $file => $plugin) {
        $plugin_name   = sanitize_title((string) (isset($plugin['Name']) ? $plugin['Name'] : ''));
        $plugin_domain = strtolower((string) (isset($plugin['TextDomain']) ? $plugin['TextDomain'] : ''));

        if (($needle_name && $needle_name === $plugin_name) || ($needle_domain && $needle_domain === $plugin_domain)) {
            return $file;
        }
    }

    return '';
}
