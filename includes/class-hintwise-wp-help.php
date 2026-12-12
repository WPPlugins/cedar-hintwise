<?php
/**
 * Switching from WP Help: copy its help documents into Hintwise guides.
 *
 * WP Help keeps its documents as posts of the type "wp-help" (sections are parent documents,
 * order is menu_order) and its settings in the option "cws_wp_help". Nothing of WP Help is
 * changed: its documents stay where they are, so the import can be repeated and WP Help can be
 * switched off whenever the guides look right.
 *
 * @package Hintwise
 */

defined( 'ABSPATH' ) || exit;

/**
 * WP Help import.
 */
class Hintwise_WP_Help {

	const TYPE      = 'wp-help';
	const OPTION    = 'cws_wp_help';
	const META_FROM = '_hintwise_wp_help';

	/**
	 * WP Help documents on this site (whether or not WP Help is active).
	 *
	 * @param string $fields Pass 'ids' for IDs only.
	 * @return WP_Post[]|int[]
	 */
	public static function documents( $fields = '' ) {
		return get_posts(
			array(
				'post_type'   => self::TYPE,
				'post_status' => array( 'publish', 'draft', 'pending', 'private' ),
				'numberposts' => -1,
				'orderby'     => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),
				'fields'      => $fields,
			)
		);
	}

	/**
	 * Documents copied before: WP Help document ID => guide ID (any status, the trash included,
	 * so a guide that was deleted on purpose is not brought back).
	 *
	 * @return array
	 */
	public static function imported() {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT pm.post_id AS id, pm.meta_value AS src FROM {$wpdb->postmeta} pm INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = %s AND p.post_type = %s",
				self::META_FROM,
				Hintwise_Docs::TYPE
			)
		);
		$out = array();
		foreach ( $rows as $r ) {
			$out[ (int) $r->src ] = (int) $r->id;
		}
		return $out;
	}

	/**
	 * What an import would do now.
	 *
	 * @return array { total: int, imported: int, new: int }
	 */
	public static function status() {
		$ids  = self::documents( 'ids' );
		$done = $ids ? self::imported() : array();
		$new  = count( array_diff( array_map( 'intval', $ids ), array_keys( $done ) ) );
		return array(
			'total'    => count( $ids ),
			'imported' => count( $ids ) - $new,
			'new'      => $new,
		);
	}

	/**
	 * The menu name people saw for WP Help.
	 *
	 * @return string
	 */
	public static function menu_label() {
		$opts = get_option( self::OPTION );
		$name = is_array( $opts ) && ! empty( $opts['h2'] ) ? (string) $opts['h2'] : __( 'Publishing Help', 'cedar-hintwise' );
		return trim( sanitize_text_field( $name ) );
	}

	/**
	 * Copy WP Help documents into guides: title, content, status, order and sections. Links
	 * between documents are pointed at the new guides. Documents copied before are skipped.
	 *
	 * @param array $args {
	 *     @type bool $dry_run    Count only.
	 *     @type bool $menu_label Also use WP Help's menu name for the Site Guide menu.
	 * }
	 * @return array { created: int, skipped: int }
	 */
	public static function import( $args = array() ) {
		$result = array(
			'created' => 0,
			'skipped' => 0,
		);
		$map    = self::imported();
		$new    = array();
		foreach ( self::documents() as $d ) {
			if ( isset( $map[ $d->ID ] ) ) {
				++$result['skipped'];
				continue;
			}
			++$result['created'];
			if ( ! empty( $args['dry_run'] ) ) {
				continue;
			}
			$id = wp_insert_post(
				wp_slash(
					array(
						'post_type'    => Hintwise_Docs::TYPE,
						'post_title'   => $d->post_title,
						'post_content' => $d->post_content,
						'post_status'  => $d->post_status,
						'post_author'  => (int) $d->post_author,
						'menu_order'   => (int) $d->menu_order,
					)
				)
			);
			if ( ! $id || is_wp_error( $id ) ) {
				--$result['created'];
				continue;
			}
			update_post_meta( $id, self::META_FROM, $d->ID );
			$map[ $d->ID ] = (int) $id;
			$new[ $d->ID ] = $d;
		}

		// Second pass, now that every document has a guide: sections and links between documents.
		foreach ( $new as $src => $d ) {
			$change = array();
			if ( $d->post_parent && isset( $map[ $d->post_parent ] ) ) {
				$change['post_parent'] = $map[ $d->post_parent ];
			}
			$content = self::relink( $d->post_content, $map );
			if ( $content !== $d->post_content ) {
				$change['post_content'] = $content;
			}
			if ( $change ) {
				$change['ID'] = $map[ $src ];
				wp_update_post( wp_slash( $change ) );
			}
		}

		if ( ! empty( $args['menu_label'] ) && empty( $args['dry_run'] ) ) {
			$label = self::menu_label();
			if ( '' !== $label ) {
				Hintwise_Settings::save( array( 'menu_label' => $label ) );
			}
		}
		return $result;
	}

	/**
	 * Point links to WP Help documents (admin.php?page=wp-help-documents&document=12) at the matching
	 * guides, and links to the WP Help page itself at the Site Guide.
	 *
	 * @param string $content Post content.
	 * @param array  $map     WP Help document ID => guide ID.
	 * @return string
	 */
	public static function relink( $content, $map ) {
		if ( false === strpos( (string) $content, 'wp-help-documents' ) ) {
			return (string) $content;
		}
		return (string) preg_replace_callback(
			'#(["\'])([^"\'<>\s]*[?&;]page=wp-help-documents[^"\'<>\s]*)\1#',
			function ( $m ) use ( $map ) {
				$url = html_entity_decode( $m[2], ENT_QUOTES );
				if ( preg_match( '/[?&]document=(\d+)/', $url, $doc ) ) {
					if ( ! isset( $map[ (int) $doc[1] ] ) ) {
						return $m[0];
					}
					$to = Hintwise_Docs::url( $map[ (int) $doc[1] ] );
				} else {
					$to = admin_url( 'admin.php?page=hintwise' );
				}
				return $m[1] . esc_url( $to ) . $m[1];
			},
			(string) $content
		);
	}

	/**
	 * The import box. The Starter library shows it while there is something to import; Settings
	 * (compact) also shows when everything is in. Prints nothing without WP Help documents.
	 *
	 * @param bool $compact Settings version.
	 */
	public static function render_box( $compact = false ) {
		// The result is shown here rather than as an admin notice: Freemius hides all notices while
		// its opt-in is pending, and this keeps the answer where the button was.
		$done = isset( $_GET['hintwise_wp_help'] ) ? absint( wp_unslash( $_GET['hintwise_wp_help'] ) ) : -1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
		if ( $done >= 0 ) {
			self::render_result( $done );
			return;
		}
		$st = self::status();
		if ( ! $st['total'] || ( ! $compact && ! $st['new'] ) ) {
			return;
		}
		$label = self::menu_label();
		$same  = Hintwise_Settings::get()['menu_label'] === $label;
		?>
		<div class="hintwise-wp-help<?php echo $compact ? ' is-compact' : ''; ?>">
			<h2><?php esc_html_e( 'Switching from WP Help?', 'cedar-hintwise' ); ?></h2>
			<?php if ( $st['new'] ) : ?>
				<p>
					<?php
					if ( $st['imported'] ) {
						/* translators: 1: number of WP Help documents not imported yet, 2: number imported before */
						echo esc_html( sprintf( _n( 'There is %1$d new WP Help document since your last import (%2$d were imported before).', 'There are %1$d new WP Help documents since your last import (%2$d were imported before).', $st['new'], 'cedar-hintwise' ), $st['new'], $st['imported'] ) );
					} else {
						/* translators: %d: number of WP Help documents */
						echo esc_html( sprintf( _n( 'This site has %d WP Help document. Copy it into your handbook in one click.', 'This site has %d WP Help documents. Copy them into your handbook in one click, with their order, sections and links.', $st['new'], 'cedar-hintwise' ), $st['new'] ) );
					}
					?>
				</p>
				<?php if ( ! $compact ) : ?>
					<p class="hintwise-muted"><?php esc_html_e( 'WP Help is not changed, so you can compare both and switch it off when you are ready. Drafts stay drafts, and everyone who could read WP Help can read the guides.', 'cedar-hintwise' ); ?></p>
				<?php endif; ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="hintwise_wp_help">
					<?php wp_nonce_field( 'hintwise_wp_help' ); ?>
					<?php if ( ! $same ) : ?>
						<p><label><input type="checkbox" name="menu_label" value="1" checked>
						<?php
						/* translators: %s: menu name used by WP Help, e.g. "Publishing Help" */
						echo esc_html( sprintf( __( 'Keep the menu name your team knows: “%s”', 'cedar-hintwise' ), $label ) );
						?>
						</label></p>
					<?php endif; ?>
					<?php
					/* translators: %d: number of WP Help documents */
					submit_button( sprintf( _n( 'Import %d document', 'Import %d documents', $st['new'], 'cedar-hintwise' ), $st['new'] ), 'primary', 'submit', false );
					?>
				</form>
			<?php else : ?>
				<p class="hintwise-muted">
					<?php
					/* translators: %d: number of WP Help documents */
					echo esc_html( sprintf( _n( 'Your %d WP Help document is in your handbook. You can deactivate WP Help on the Plugins screen.', 'All %d WP Help documents are in your handbook. You can deactivate WP Help on the Plugins screen.', $st['total'], 'cedar-hintwise' ), $st['total'] ) );
					?>
				</p>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * The box after an import.
	 *
	 * @param int $created Guides created.
	 */
	private static function render_result( $created ) {
		$label = Hintwise_Settings::get()['menu_label'];
		?>
		<div class="hintwise-wp-help is-done" role="status">
			<?php if ( $created ) : ?>
				<h2>
					<?php
					/* translators: %d: number of WP Help documents */
					echo esc_html( sprintf( _n( 'Done: %d WP Help document is now in your handbook.', 'Done: %d WP Help documents are now in your handbook.', $created, 'cedar-hintwise' ), $created ) );
					?>
				</h2>
				<p class="hintwise-muted"><?php esc_html_e( 'WP Help was not changed. When the guides look right, deactivate it on the Plugins screen.', 'cedar-hintwise' ); ?></p>
				<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=hintwise' ) ); ?>">
					<?php
					/* translators: %s: Site Guide menu name */
					echo esc_html( sprintf( __( 'Open %s', 'cedar-hintwise' ), $label ) );
					?>
				</a></p>
			<?php else : ?>
				<p><?php esc_html_e( 'There was nothing new to import from WP Help.', 'cedar-hintwise' ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Run the import from the box, then go back to the screen it was on.
	 */
	public static function handle() {
		if ( ! Hintwise_Settings::can_manage() ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'cedar-hintwise' ), 403 );
		}
		check_admin_referer( 'hintwise_wp_help' );
		$r    = self::import( array( 'menu_label' => ! empty( $_POST['menu_label'] ) ) );
		$back = wp_get_referer();
		if ( ! $back || false === strpos( $back, 'page=hintwise' ) ) {
			$back = admin_url( 'admin.php?page=hintwise-library' );
		}
		wp_safe_redirect( add_query_arg( 'hintwise_wp_help', (int) $r['created'], remove_query_arg( array( 'hintwise_wp_help', 'hintwise_msg' ), $back ) ) );
		exit;
	}
}
