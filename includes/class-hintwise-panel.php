<?php
/**
 * In-context help: the help button + drawer on every admin screen, and Help tabs.
 *
 * @package Hintwise
 */

defined( 'ABSPATH' ) || exit;

/**
 * Help panel.
 */
class Hintwise_Panel {

	/**
	 * Most guides embedded in one screen's drawer.
	 */
	const MAX_DOCS = 12;

	/**
	 * Guides for the current screen (request cache).
	 *
	 * @var WP_Post[]|null
	 */
	private static $docs = null;

	/**
	 * Register hooks.
	 */
	public static function init() {
		add_action( 'current_screen', array( __CLASS__, 'help_tabs' ), 20 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'admin_footer', array( __CLASS__, 'render' ) );
		add_action( 'wp_ajax_hintwise_search', array( __CLASS__, 'ajax_search' ) );
	}

	/**
	 * Guides pinned to the current screen.
	 *
	 * @return WP_Post[]
	 */
	public static function docs() {
		if ( null === self::$docs ) {
			self::$docs = array_slice( Hintwise_Docs::for_screens( Hintwise_Screens::keys() ), 0, self::MAX_DOCS );
		}
		return self::$docs;
	}

	/**
	 * Forget the cache (tests / screen changes).
	 */
	public static function reset() {
		self::$docs = null;
	}

	/**
	 * Whether the help button should appear on this screen.
	 *
	 * @return bool
	 */
	public static function enabled() {
		$screen = get_current_screen();
		if ( ! $screen || ! is_user_logged_in() || ! Hintwise_Settings::get()['help_button'] ) {
			return false;
		}
		// Not on the Site Guide itself, the guide editor, or Freemius screens.
		if ( 'toplevel_page_hintwise' === $screen->id || Hintwise_Docs::TYPE === $screen->post_type || false !== strpos( $screen->id, 'hintwise-account' ) || false !== strpos( $screen->id, 'hintwise-pricing' ) ) {
			return false;
		}
		$show = self::docs() || Hintwise_Docs::readable(
			array(
				'numberposts' => 1,
				'post_status' => 'publish',
			)
		);
		/**
		 * Filters whether the Hintwise help button is shown on the current screen.
		 *
		 * @param bool      $show   Show it.
		 * @param WP_Screen $screen Screen.
		 */
		return (bool) apply_filters( 'hintwise_show_help_button', (bool) $show, $screen );
	}

	/**
	 * Add pinned guides to the classic "Help" tab.
	 *
	 * @param WP_Screen $screen Screen.
	 */
	public static function help_tabs( $screen ) {
		if ( ! Hintwise_Settings::get()['help_tabs'] || ! is_user_logged_in() ) {
			return;
		}
		$docs = Hintwise_Docs::for_screens( Hintwise_Screens::keys( $screen ) );
		foreach ( array_slice( $docs, 0, 6 ) as $d ) {
			$screen->add_help_tab(
				array(
					'id'       => 'hintwise-' . $d->ID,
					'title'    => $d->post_title,
					'content'  => '<div class="hintwise-content">' . Hintwise_Handbook::render_content( $d ) . '</div><p><a href="' . esc_url( Hintwise_Docs::url( $d->ID ) ) . '">' . esc_html__( 'Open in the Site Guide', 'cedar-hintwise' ) . '</a></p>',
					'priority' => 5,
				)
			);
		}
		if ( $docs && ! $screen->get_help_sidebar() ) {
			$screen->set_help_sidebar( '<p><strong>' . esc_html( Hintwise_Settings::get()['menu_label'] ) . '</strong></p><p><a href="' . esc_url( admin_url( 'admin.php?page=hintwise' ) ) . '">' . esc_html__( 'All guides', 'cedar-hintwise' ) . '</a></p>' );
		}
	}

	/**
	 * Button assets.
	 */
	public static function assets() {
		if ( ! self::enabled() ) {
			return;
		}
		wp_enqueue_style( 'hintwise-panel', HINTWISE_URL . 'assets/css/panel.css', array(), HINTWISE_VERSION );
		wp_enqueue_script( 'hintwise-panel', HINTWISE_URL . 'assets/js/panel.js', array(), HINTWISE_VERSION, true );
		wp_localize_script(
			'hintwise-panel',
			'hintwisePanel',
			array(
				'ajax'  => admin_url( 'admin-ajax.php' ),
				'nonce' => wp_create_nonce( 'hintwise_search' ),
				'i18n'  => array(
					'noResults' => __( 'No guides found.', 'cedar-hintwise' ),
					'searching' => __( 'Searching…', 'cedar-hintwise' ),
					'back'      => __( 'Back', 'cedar-hintwise' ),
				),
			)
		);
	}

	/**
	 * Print the button and drawer.
	 */
	public static function render() {
		if ( ! self::enabled() ) {
			return;
		}
		$s    = Hintwise_Settings::get();
		$docs = self::docs();
		$side = 'left' === $s['help_position'] ? 'left' : 'right';
		?>
		<div class="hintwise-help hintwise-help--<?php echo esc_attr( $side ); ?>" id="hintwise-help" style="--hintwise-accent: <?php echo esc_attr( Hintwise_Handbook::accent() ); ?>">
			<button type="button" class="hintwise-help__button" aria-expanded="false" aria-controls="hintwise-drawer" title="<?php echo esc_attr( $s['menu_label'] ); ?>">
				<span aria-hidden="true">?</span>
				<span class="screen-reader-text"><?php echo esc_html( $s['menu_label'] ); ?></span>
				<?php if ( $docs ) : ?>
					<span class="hintwise-help__count"><?php echo (int) count( $docs ); ?></span>
				<?php endif; ?>
			</button>
			<div class="hintwise-drawer" id="hintwise-drawer" role="dialog" aria-modal="false" aria-labelledby="hintwise-drawer-title" hidden>
				<div class="hintwise-drawer__head">
					<h2 id="hintwise-drawer-title"><?php echo esc_html( $s['menu_label'] ); ?></h2>
					<button type="button" class="hintwise-drawer__close" aria-label="<?php esc_attr_e( 'Close', 'cedar-hintwise' ); ?>">×</button>
				</div>
				<div class="hintwise-drawer__search">
					<label for="hintwise-drawer-search" class="screen-reader-text"><?php esc_html_e( 'Search the guides', 'cedar-hintwise' ); ?></label>
					<input type="search" id="hintwise-drawer-search" placeholder="<?php esc_attr_e( 'Search the guides…', 'cedar-hintwise' ); ?>" autocomplete="off">
				</div>
				<div class="hintwise-drawer__body">
					<div class="hintwise-drawer__list" data-view="list">
						<?php if ( $docs ) : ?>
							<h3><?php esc_html_e( 'Help for this screen', 'cedar-hintwise' ); ?></h3>
							<ul>
								<?php foreach ( $docs as $d ) : ?>
									<li><button type="button" class="hintwise-drawer__open" data-doc="<?php echo (int) $d->ID; ?>"><?php echo esc_html( $d->post_title ); ?></button></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php
						/**
						 * Fires in the help drawer list view (Pro lists tours for the screen).
						 */
						do_action( 'hintwise_drawer_list' );
						?>
						<div class="hintwise-drawer__results" hidden></div>
						<p><a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=hintwise' ) ); ?>"><?php esc_html_e( 'Open the full Site Guide', 'cedar-hintwise' ); ?></a></p>
						<?php Hintwise_Handbook::render_contact( 'hintwise-contact--drawer' ); ?>
					</div>
					<?php foreach ( $docs as $d ) : ?>
						<div class="hintwise-drawer__doc" data-doc="<?php echo (int) $d->ID; ?>" hidden>
							<button type="button" class="hintwise-drawer__back">‹ <?php esc_html_e( 'Back', 'cedar-hintwise' ); ?></button>
							<h3><?php echo esc_html( $d->post_title ); ?></h3>
							<div class="hintwise-content"><?php echo Hintwise_Handbook::render_content( $d ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses() in render_content(). ?></div>
							<p><a href="<?php echo esc_url( Hintwise_Docs::url( $d->ID ) ); ?>"><?php esc_html_e( 'Open in the Site Guide', 'cedar-hintwise' ); ?></a></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Search guides from the drawer.
	 */
	public static function ajax_search() {
		check_ajax_referer( 'hintwise_search', 'nonce' );
		$q = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
		wp_send_json_success( self::search( $q ) );
	}

	/**
	 * Search readable, published guides.
	 *
	 * @param string $q     Query.
	 * @param int    $limit Max results.
	 * @return array[] { id, title, url, excerpt }.
	 */
	public static function search( $q, $limit = 8 ) {
		$q = trim( $q );
		if ( Hintwise_Text::len( $q ) < 2 ) {
			return array();
		}
		$terms = array_filter( preg_split( '/\s+/', Hintwise_Text::lower( $q ) ) );
		$hits  = array();
		foreach ( Hintwise_Docs::readable( array( 'post_status' => 'publish' ) ) as $d ) {
			$title = Hintwise_Text::lower( $d->post_title );
			$text  = Hintwise_Text::lower( Hintwise_Docs::plain( $d ) );
			$score = 0;
			foreach ( $terms as $t ) {
				$in_title = false !== Hintwise_Text::pos( $title, $t );
				$in_text  = false !== Hintwise_Text::pos( $text, $t );
				if ( ! $in_title && ! $in_text ) {
					continue 2;
				}
				$score += ( $in_title ? 5 : 0 ) + ( $in_text ? 1 : 0 );
			}
			$plain  = Hintwise_Docs::plain( $d );
			$at     = max( 0, (int) Hintwise_Text::pos( Hintwise_Text::lower( $plain ), $terms[ array_key_first( $terms ) ] ) - 40 );
			$hits[] = array(
				'score'   => $score,
				'id'      => $d->ID,
				'title'   => $d->post_title,
				'url'     => Hintwise_Docs::url( $d->ID ),
				'excerpt' => ( $at > 0 ? '…' : '' ) . Hintwise_Text::sub( $plain, $at, 140 ) . '…',
			);
		}
		usort(
			$hits,
			function ( $a, $b ) {
				return $b['score'] <=> $a['score'];
			}
		);
		return array_map(
			function ( $h ) {
				unset( $h['score'] );
				return $h;
			},
			array_slice( $hits, 0, $limit )
		);
	}
}
