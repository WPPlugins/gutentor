<?php
if ( ! function_exists( 'gutentor_fs' )  && ! function_exists( 'gutentor_pro_fs' )) {

	function gutentor_fs() {
		global $gutentor_fs;

		if ( ! isset( $gutentor_fs ) ) {
			// Include Freemius SDK.
			require_once dirname(__FILE__) . '/freemius/start.php';

			$gutentor_fs = fs_dynamic_init( array(
				'id'                  => '4485',
				'slug'                => 'gutentor',
				'premium_slug'        => 'gutentor-pro',
				'type'                => 'plugin',
				'public_key'          => 'pk_7315c4fcffd1d7225af32dfbceb0d',
				'is_premium'          => false,
				'premium_suffix'      => 'Pro',
				// If your plugin is a serviceware, set this option to false.
				'has_premium_version' => false,
				'has_addons'          => false,
				'has_paid_plans'      => false,/*true*/
				'menu'                => array(
					'slug'           => 'gutentor',
					'first-path'     => 'admin.php?page=gutentor',
					'account'       => false,
					'pricing'       => false,
					'contact'       => false,
					'support'       => true,
				),
			) );
		}

		return $gutentor_fs;
	}

	// Init Freemius.
	gutentor_fs();
	// Signal that SDK was initiated.
	do_action( 'gutentor_fs_loaded' );

	function gutentor_fs_custom_connect_message_on_update(
		$message,
		$user_first_name,
		$plugin_title,
		$user_login,
		$site_link,
		$freemius_link
	) {
		return sprintf(
			__( 'Hey %1$s' ) . ',<br>' .
			__( '
		Never miss an important update - opt in to our security & feature updates notifications, and non-sensitive diagnostic tracking with %5$s!
		If you skip this, that\'s okay! <b>Gutentor</b> will still work just fine.', 'gutentor' ),
			$user_first_name,
			'<b>' . $plugin_title . '</b>',
			'<b>' . $user_login . '</b>',
			$site_link,
			$freemius_link
		);
	}

	gutentor_fs()->add_filter('connect_message_on_update', 'gutentor_fs_custom_connect_message_on_update', 10, 6);
}