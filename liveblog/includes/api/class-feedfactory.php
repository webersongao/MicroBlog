<?php

namespace MicroLiveblogs\API;

if (! defined('ABSPATH')) {
	exit;
}

class FeedFactory {

	public static function make( $liveblog_id ) {
		$liveblog = mbfun_get_live_liveblog( $liveblog_id );

		$entries = self::get_entries( $liveblog_id );

		$feed = array(
			'id'          => $liveblog->ID,
			'title'       => $liveblog->post_title,
			'url'         => get_permalink( $liveblog->ID ),
			'last_update' => $entries[0]->datetime ?? get_post_modified_time( 'Y-m-d H:i:s', false, $liveblog ),
			'updates'     => $entries,
		);

		return apply_filters( 'mlb_api_feed', $feed, $liveblog, $liveblog->ID );
	}

	public static function get_entries( $liveblog_id ) {

		$order = mlb_display_revert_sort() ? 'ASC' : 'DESC';
		$args = array(
			'post_type'  => mbfun_live_post_type(),
			'showposts'  => -1,
			'orderby'  => 'date',
			'order'  => $order,
			'meta_key'   => MICROBLOG_META_LIVE_POST,
			'meta_value' => $liveblog_id,
		);

		return array_map(
			function( $post ) {
				return LiveEntry::fromPost( $post );
			},
			get_posts( apply_filters( 'mlb_api_get_entries_args', $args, $liveblog_id ) )
		);
	}
}
