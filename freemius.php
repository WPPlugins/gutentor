<?php
if ( ! function_exists( 'gutentor_fs' ) ) {
	// Create a helper function for easy SDK access.
	function gutentor_fs() {
		global $gutentor_fs;

		if ( ! isset( $gutentor_fs ) ) {
			// Include Freemius SDK.
			require_once dirname(__FILE__) . '/freemius/start.php';

			$gutentor_fs = fs_dynamic_init( array(
				'id'                  => '4439',
				'slug'                => 'gutentor',
				'type'                => 'plugin',
				'public_key'          => 'pk_beca06a73ff32d35cedb8fab511a3',
				'is_premium'          => false,
				'has_addons'          => true,
				'has_paid_plans'      => false,
				'menu'                => array(
					'slug'           => 'gutentor',
					'first-path'     => 'admin.php?page=gutentor',
					'account'        => false,
					'contact'        => false,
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