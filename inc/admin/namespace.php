<?php
/**
 * Address Book Admin
 *
 * @package AddressBook
 */

namespace AddressBook\Admin;
use AddressBook\CMB2;

/**
 * Removes the main CPT menu item for addresses.
 *
 * @since 0.2
 */
function remove_cpt_menu() {
	remove_menu_page( 'edit.php?post_type=ab_address' );
}

/**
 * Adds the admin menus.
 *
 * @since 0.2
 */
function add_menus() {
	add_menu_page( esc_html__( 'Address Book', 'address-book' ), esc_html__( 'Address Book', 'address-book' ), 'edit_posts', 'address-book', __NAMESPACE__ . '\\admin_page', 'dashicons-id', 6 );

	add_submenu_page( 'address-book', esc_html__( 'Add New Address', 'address-book' ), esc_html__( 'Add New Address', 'address-book' ), 'edit_posts', 'post-new.php?post_type=ab_address' );

	add_submenu_page( 'address-book', esc_html__( 'Families', 'address-book' ), esc_html__( 'Families', 'address-book' ), 'manage_categories', 'edit-tags.php?taxonomy=ab_family&post_type=ab_address' );

	add_submenu_page( 'address-book', esc_html__( 'Relationships', 'address-book' ), esc_html__( 'Relationships', 'address-book' ), 'manage_categories', 'edit-tags.php?taxonomy=relationship&post_type=ab_address' );
}

/**
 * Updates the taxonomy parent menu item.
 *
 * @since  0.2
 * @param  string $parent_file The old menu parent.
 * @return string              The updated menu parent.
 */
function taxonomy_parent( $parent_file ) {
	if ( in_array( get_current_screen()->taxonomy, [ 'relationship', 'ab_family' ] ) ) {
		$parent_file = 'address-book';
	}

	return $parent_file;
}

/**
 * The Address Book list page.
 *
 * @since 0.2.1
 */
function admin_page() {
	?>
	<div class="wrap address-book-list">
		<h1 class="wp-heading-inline"><?php echo get_admin_page_title(); // WPCS: XSS ok. ?></h1>
		<a href="post-new.php?post_type=ab_address" class="page-title-action"><?php esc_html_e( 'Add New Address', 'address-book' ); ?></a>
		<a href="#" class="page-title-action"><?php esc_html_e( 'Print', 'address-book' ); ?></a>
		<hr class="wp-header-end">

		<?php render_christmas_card_filter(); ?>

		<div id="address-book-card-status" class="screen-reader-text" aria-live="polite"></div>

		<table class="wp-list-table widefat fixed striped addresses">
			<thead>
				<tr>
					<th scope="col" id="name" class="manage-column column-name column-primary">
						<?php esc_html_e( 'Name', 'address-book' ); ?>
					</th>
					<th scope="col" id="address" class="manage-column column-address">
						<?php esc_html_e( 'Address', 'address-book' ); ?>
					</th>
					<th scope="col" id="email-address" class="manage-column column-email-address">
						<?php esc_html_e( 'Email Address', 'address-book' ); ?>
					</th>
					<th scope="col" id="phone" class="manage-column column-phone">
						<?php esc_html_e( 'Phone Number', 'address-book' ); ?>
					</th>
					<th scope="col" id="family" class="manage-column column-family">
						<?php esc_html_e( 'Family', 'address-book' ); ?>
					</th>
					<th scope="col" id="relationship" class="manage-column column-relationship">
						<?php esc_html_e( 'Relationship', 'address-book' ); ?>
					</th>
					<th scope="col" class="manage-column column-christmas-card">
						<?php esc_html_e( 'Christmas Card', 'address-book' ); ?>
					</th>
				</tr>
			</thead>
			<tbody id="the-list">
				<?php the_address_list(); ?>
			</tbody>
			<tfoot>
				<tr>
					<th scope="col" id="name" class="manage-column column-name column-primary">
						<?php esc_html_e( 'Name', 'address-book' ); ?>
					</th>
					<th scope="col" id="address" class="manage-column column-address">
						<?php esc_html_e( 'Address', 'address-book' ); ?>
					</th>
					<th scope="col" id="email-address" class="manage-column column-email-address">
						<?php esc_html_e( 'Email Address', 'address-book' ); ?>
					</th>
					<th scope="col" id="phone" class="manage-column column-phone">
						<?php esc_html_e( 'Phone Number', 'address-book' ); ?>
					</th>
					<th scope="col" id="family" class="manage-column column-family">
						<?php esc_html_e( 'Family', 'address-book' ); ?>
					</th>
					<th scope="col" id="relationship" class="manage-column column-relationship">
						<?php esc_html_e( 'Relationship', 'address-book' ); ?>
					</th>
					<th scope="col" class="manage-column column-christmas-card">
						<?php esc_html_e( 'Christmas Card', 'address-book' ); ?>
					</th>
				</tr>
			</tfoot>
		</table>
	</div>
	<?php
}

/**
 * Renders a single address in the table list.
 *
 * @since  0.2.1
 * @param  object $address WP_Post object.
 */
function render_address( $address ) {
	$address_meta = CMB2\get_address_meta( $address->ID );
	?>
	<tr id="address-<?php echo absint( $address->ID ); ?>">
		<td class="column-primary name column-name has-row-actions" data-colname="<?php esc_html_e( 'Name', 'address-book' ); ?>"">
			<a href="post.php?post=<?php echo absint( $address->ID ); ?>&action=edit"><strong><?php echo esc_attr( $address->post_title ); ?></strong></a>
			<div class="row-actions"><a href="post.php?post=<?php echo absint( $address->ID ); ?>&action=edit"><?php esc_html_e( 'Edit', 'address-book' ); ?></a></div>
		</td>
		<td class="address column-address">
			<?php echo wp_kses_post( wpautop( $address_meta['address'] ) ); ?>
		</td>
		<td class="email column-email">
			<a href="mailto:<?php echo esc_html( sanitize_email( $address_meta['email'] ) ); ?>"><?php echo esc_html( $address_meta['email'] ); ?></a>
		</td>
		<td class="phone column-phone">
			<?php echo esc_attr( $address_meta['phone'] ); ?>
		</td>
		<td class="family column-family">
			<?php echo get_the_term_list( $address->ID, 'ab_family', '', ', ' ); ?>
		</td>
		<td class="relationship column-relationship">
			<?php echo get_the_term_list( $address->ID, 'relationship', '', ', ' ); ?>
		</td>
		<td class="christmas-card column-christmas-card" data-colname="<?php esc_attr_e( 'Christmas Card', 'address-book' ); ?>">
			<?php render_christmas_card_toggle( $address ); ?>
		</td>
	</tr>
	<?php
}

/**
 * Renders the full address list.
 *
 * @since 0.2.1
 */
function the_address_list() {
	$filter = get_christmas_card_filter();

	foreach ( \AddressBook\get_addresses() as $address ) {
		if ( '' !== $filter ) {
			$on_list = \AddressBook\is_on_christmas_card_list( $address->ID );

			if ( ( 'on' === $filter && ! $on_list ) || ( 'off' === $filter && $on_list ) ) {
				continue;
			}
		}

		render_address( $address );
	}
}

/**
 * The Christmas card filter in the current request, if it's a valid one.
 *
 * Only reads the value to decide what to show, so it needs no nonce.
 *
 * @since  0.5.0
 * @return string 'on', 'off', or '' for no filter.
 */
function get_christmas_card_filter() {
	if ( ! isset( $_REQUEST['christmas_card'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return '';
	}

	$filter = sanitize_key( wp_unslash( $_REQUEST['christmas_card'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	return in_array( $filter, [ 'on', 'off' ], true ) ? $filter : '';
}

/**
 * Renders the Christmas card filter above the address list.
 *
 * @since 0.5.0
 */
function render_christmas_card_filter() {
	$filter  = get_christmas_card_filter();
	$options = [
		''    => __( 'All addresses', 'address-book' ),
		'on'  => __( 'On the Christmas card list', 'address-book' ),
		'off' => __( 'Off the Christmas card list', 'address-book' ),
	];
	?>
	<form method="get" class="address-book-filters">
		<input type="hidden" name="page" value="address-book" />
		<label for="address-book-christmas-card-filter" class="screen-reader-text"><?php esc_html_e( 'Filter by Christmas card status', 'address-book' ); ?></label>
		<select name="christmas_card" id="address-book-christmas-card-filter">
			<?php foreach ( $options as $value => $label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $filter, $value ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
		<?php submit_button( __( 'Filter', 'address-book' ), '', 'filter_action', false ); ?>
	</form>
	<?php
}

/**
 * Renders the red/green Christmas card toggle for one address.
 *
 * It's a small POST form so the change goes through admin-post.php with a
 * nonce and a capability check. Users who can't edit the address see the
 * status without the button.
 *
 * @since 0.5.0
 * @param WP_Post $address The address post object.
 */
function render_christmas_card_toggle( $address ) {
	$state = get_toggle_state( $address->ID );
	$class = $state['on'] ? 'address-book-card-status is-on' : 'address-book-card-status is-off';

	if ( ! current_user_can( 'edit_post', $address->ID ) || ! current_user_can( get_taxonomy( \AddressBook\CHRISTMAS_CARD_TAXONOMY )->cap->assign_terms ) ) {
		printf( '<span class="%s">%s</span>', esc_attr( $class ), esc_html( $state['label'] ) );
		return;
	}
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="address-book-card-toggle">
		<input type="hidden" name="action" value="ab_toggle_christmas_card" />
		<input type="hidden" name="post_id" value="<?php echo absint( $address->ID ); ?>" />
		<input type="hidden" name="status" value="<?php echo esc_attr( $state['next_status'] ); ?>" />
		<input type="hidden" name="christmas_card" value="<?php echo esc_attr( get_christmas_card_filter() ); ?>" />
		<?php wp_nonce_field( 'ab_toggle_christmas_card_' . $address->ID, '_ab_card_nonce', false ); ?>
		<button type="submit" class="<?php echo esc_attr( $class ); ?>" title="<?php echo esc_attr( $state['action_text'] ); ?>">
			<span class="address-book-card-label"><?php echo esc_html( $state['label'] ); ?></span>
			<span class="screen-reader-text"><?php echo esc_html( $state['action_text'] ); ?></span>
		</button>
	</form>
	<?php
}

/**
 * Validates a Christmas card toggle request.
 *
 * Checks, in order: the per-address nonce, that the ID is an address, that
 * the user can edit it and assign the term, and that the status is on or off.
 * The status is the one to set rather than "flip", so a double submit or a
 * stale page can't toggle an address the wrong way.
 *
 * @since  0.5.1
 * @return array|\WP_Error Array with 'post_id' and 'on' keys, or a WP_Error
 *                         whose data holds the HTTP status.
 */
function validate_toggle_request() {
	$post_id = isset( $_POST['post_id'] ) ? absint( wp_unslash( $_POST['post_id'] ) ) : 0;
	$nonce   = isset( $_POST['_ab_card_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['_ab_card_nonce'] ) ) : '';

	if ( ! wp_verify_nonce( $nonce, 'ab_toggle_christmas_card_' . $post_id ) ) {
		return new \WP_Error( 'ab_bad_nonce', __( 'This page has expired. Reload it and try again.', 'address-book' ), [ 'status' => 403 ] );
	}

	if ( ! $post_id || 'ab_address' !== get_post_type( $post_id ) ) {
		return new \WP_Error( 'ab_no_address', __( 'That address could not be found.', 'address-book' ), [ 'status' => 404 ] );
	}

	$taxonomy = get_taxonomy( \AddressBook\CHRISTMAS_CARD_TAXONOMY );

	if ( ! $taxonomy || ! current_user_can( 'edit_post', $post_id ) || ! current_user_can( $taxonomy->cap->assign_terms ) ) {
		return new \WP_Error( 'ab_forbidden', __( 'Sorry, you are not allowed to change this address.', 'address-book' ), [ 'status' => 403 ] );
	}

	$status = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : '';

	if ( ! in_array( $status, [ 'on', 'off' ], true ) ) {
		return new \WP_Error( 'ab_bad_status', __( 'Invalid Christmas card status.', 'address-book' ), [ 'status' => 400 ] );
	}

	return [
		'post_id' => $post_id,
		'on'      => 'on' === $status,
	];
}

/**
 * The state of an address's toggle, for the AJAX response and the page.
 *
 * @since  0.5.1
 * @param  int $post_id An address post ID.
 * @return array        The status, button label, next status to send and action text.
 */
function get_toggle_state( $post_id ) {
	$on_list = \AddressBook\is_on_christmas_card_list( $post_id );
	$title   = get_the_title( $post_id );

	return [
		'on'          => $on_list,
		'label'       => $on_list ? __( 'On list', 'address-book' ) : __( 'Off list', 'address-book' ),
		'next_status' => $on_list ? 'off' : 'on',
		'action_text' => $on_list
			// Translators: %s is the address name.
			? sprintf( __( 'Take %s off the Christmas card list', 'address-book' ), $title )
			// Translators: %s is the address name.
			: sprintf( __( 'Put %s on the Christmas card list', 'address-book' ), $title ),
	];
}

/**
 * Switches an address's Christmas card status in place, for the Address Book
 * page's script.
 *
 * Hooked to wp_ajax_ab_toggle_christmas_card only, so logged-out requests
 * never reach it.
 *
 * @since 0.5.1
 */
function ajax_toggle_christmas_card() {
	$request = validate_toggle_request();

	if ( is_wp_error( $request ) ) {
		wp_send_json_error( [ 'message' => $request->get_error_message() ], $request->get_error_data()['status'] );
	}

	if ( ! \AddressBook\set_christmas_card_status( $request['post_id'], $request['on'] ) && \AddressBook\is_on_christmas_card_list( $request['post_id'] ) !== $request['on'] ) {
		wp_send_json_error( [ 'message' => __( 'The Christmas card status could not be saved.', 'address-book' ) ], 500 );
	}

	wp_send_json_success( get_toggle_state( $request['post_id'] ) );
}

/**
 * Puts an address on or takes it off the Christmas card list, then goes back
 * to the Address Book page. Used when JavaScript is off.
 *
 * Hooked to admin_post_ab_toggle_christmas_card only, so logged-out requests
 * never reach it.
 *
 * @since 0.5.0
 */
function handle_toggle_christmas_card() {
	$request = validate_toggle_request();

	if ( is_wp_error( $request ) ) {
		wp_die(
			esc_html( $request->get_error_message() ),
			'',
			[
				'response'  => absint( $request->get_error_data()['status'] ),
				'back_link' => true,
			]
		);
	}

	\AddressBook\set_christmas_card_status( $request['post_id'], $request['on'] );

	wp_safe_redirect( address_book_page_path( get_christmas_card_filter() ) . '#address-' . $request['post_id'] );
	exit;
}

/**
 * The Address Book page as a path with no host, keeping the filter.
 *
 * WordPress only lets wp_safe_redirect() go to the home_url() host. On a site whose front
 * end is on another host than the admin, a full admin URL fails that check
 * and the redirect falls back to the dashboard. A path with no host always
 * passes and stays on the admin host.
 *
 * @since  0.5.1
 * @param  string $filter 'on', 'off' or '' for no filter.
 * @return string         The path and query of the Address Book page.
 */
function address_book_page_path( $filter = '' ) {
	$args = [ 'page' => 'address-book' ];

	if ( in_array( $filter, [ 'on', 'off' ], true ) ) {
		$args['christmas_card'] = $filter;
	}

	return add_query_arg( $args, wp_parse_url( admin_url( 'admin.php' ), PHP_URL_PATH ) );
}

/**
 * Adds the red/green styles for the Christmas card column on the Address Book page.
 *
 * @since 0.5.0
 * @param string $hook_suffix The current admin page.
 */
function enqueue_styles( $hook_suffix ) {
	if ( 'toplevel_page_address-book' !== $hook_suffix ) {
		return;
	}

	$css = '
		.address-book-filters { margin: 8px 0; }
		.address-book-card-toggle { margin: 0; }
		.address-book-card-status {
			display: inline-block;
			min-width: 5.5em;
			padding: 3px 10px;
			border: 0;
			border-radius: 999px;
			color: #fff;
			font-size: 12px;
			font-weight: 600;
			line-height: 1.6;
			text-align: center;
		}
		.address-book-card-status.is-on { background: #007017; }
		.address-book-card-status.is-off { background: #b32d2e; }
		button.address-book-card-status { cursor: pointer; }
		button.address-book-card-status:hover,
		button.address-book-card-status:focus { filter: brightness( 1.15 ); }
		button.address-book-card-status:focus { outline: 2px solid #2271b1; outline-offset: 2px; }
		button.address-book-card-status[aria-busy="true"] { opacity: 0.6; cursor: progress; }
		.address-book-list .column-christmas-card { width: 8em; }
	';

	wp_register_style( 'address-book-admin', false, [], '0.5.1' );
	wp_enqueue_style( 'address-book-admin' );
	wp_add_inline_style( 'address-book-admin', $css );

	wp_enqueue_script(
		'address-book-christmas-card',
		plugins_url( 'assets/js/christmas-card.js', dirname( __DIR__, 2 ) . '/plugin.php' ),
		[],
		'0.5.1',
		true
	);
	wp_localize_script(
		'address-book-christmas-card',
		'addressBookChristmasCard',
		[
			'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
			'errorMsg' => __( 'The Christmas card status could not be changed. Reload the page and try again.', 'address-book' ),
		]
	);
}
