<?php
/**
 * The Site Guide: the handbook reader in wp-admin.
 *
 * @package Hintwise
 */

defined( 'ABSPATH' ) || exit;

/**
 * Handbook reader.
 */
class Hintwise_Handbook {

	/**
	 * Register hooks.
	 */
	public static function init() {
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
	}

	/**
	 * Assets for the reader.
	 *
	 * @param string $hook Hook suffix.
	 */
	public static function assets( $hook ) {
		if ( 'toplevel_page_hintwise' !== $hook ) {
			return;
		}
		wp_enqueue_style( 'wp-block-library' );
		wp_enqueue_style( 'hintwise-admin' );
		wp_enqueue_script( 'hintwise-handbook', HINTWISE_URL . 'assets/js/handbook.js', array(), HINTWISE_VERSION, true );
		$index = array();
		foreach ( Hintwise_Docs::readable( array( 'post_status' => 'publish' ) ) as $d ) {
			$index[] = array(
				'id'    => $d->ID,
				'title' => $d->post_title,
				'text'  => Hintwise_Text::sub( Hintwise_Docs::plain( $d ), 0, 4000 ),
				'url'   => Hintwise_Docs::url( $d->ID ),
			);
		}
		wp_localize_script(
			'hintwise-handbook',
			'hintwiseBook',
			array(
				'index' => $index,
				'i18n'  => array(
					/* translators: %d: number of results */
					'results'   => __( '%d guides found', 'cedar-hintwise' ),
					'noResults' => __( 'No guides match your search. Try another word, or contact us.', 'cedar-hintwise' ),
				),
			)
		);
	}

	/**
	 * Current guide requested in the URL.
	 *
	 * @return WP_Post|null
	 */
	public static function current() {
		$id = isset( $_GET['doc'] ) ? absint( $_GET['doc'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! $id ) {
			return null;
		}
		$doc = get_post( $id );
		return $doc && Hintwise_Docs::can_read( $doc ) ? $doc : null;
	}

	/**
	 * Render the reader.
	 */
	public static function render() {
		$s    = Hintwise_Settings::get();
		$tree = Hintwise_Docs::tree();
		$doc  = self::current();
		$rid  = isset( $_GET['doc'] ) ? absint( $_GET['doc'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		?>
		<div class="wrap hintwise-book" style="--hintwise-accent: <?php echo esc_attr( self::accent() ); ?>">
			<header class="hintwise-book__head">
				<?php
				/**
				 * Fires at the start of the Site Guide header (Pro prints the logo here).
				 */
				do_action( 'hintwise_book_brand' );
				?>
				<div class="hintwise-book__titles">
					<h1><?php echo esc_html( $s['menu_label'] ); ?></h1>
					<?php if ( '' !== $s['welcome_text'] && ! $doc ) : ?>
						<p class="hintwise-book__welcome"><?php echo esc_html( $s['welcome_text'] ); ?></p>
					<?php endif; ?>
				</div>
				<div class="hintwise-book__search" role="search">
					<label for="hintwise-search" class="screen-reader-text"><?php esc_html_e( 'Search the guides', 'cedar-hintwise' ); ?></label>
					<input type="search" id="hintwise-search" placeholder="<?php esc_attr_e( 'Search the guides…', 'cedar-hintwise' ); ?>" autocomplete="off">
				</div>
			</header>

			<?php if ( ! $tree ) : ?>
				<?php self::render_empty(); ?>
			<?php else : ?>
				<div class="hintwise-book__grid">
					<nav class="hintwise-toc" aria-label="<?php esc_attr_e( 'Guides', 'cedar-hintwise' ); ?>">
						<a class="hintwise-toc__home<?php echo $doc ? '' : ' is-current'; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=hintwise' ) ); ?>"><?php esc_html_e( 'Start', 'cedar-hintwise' ); ?></a>
						<ul>
							<?php foreach ( $tree as $row ) : ?>
								<?php
								list( $d, $depth ) = $row;
								$cls               = 'hintwise-toc__item depth-' . min( 3, $depth );
								if ( $doc && $doc->ID === $d->ID ) {
									$cls .= ' is-current';
								}
								?>
								<li class="<?php echo esc_attr( $cls ); ?>">
									<a href="<?php echo esc_url( Hintwise_Docs::url( $d->ID ) ); ?>" <?php echo $doc && $doc->ID === $d->ID ? 'aria-current="page"' : ''; ?>><?php echo esc_html( self::title( $d ) ); ?></a>
									<?php
									/**
									 * Fires after a guide link in the table of contents (Pro marks read guides).
									 *
									 * @param WP_Post $d Guide.
									 */
									do_action( 'hintwise_toc_item', $d );
									?>
								</li>
							<?php endforeach; ?>
						</ul>
					</nav>
					<main class="hintwise-main" id="hintwise-main">
						<div class="hintwise-results" id="hintwise-results" hidden aria-live="polite"></div>
						<div class="hintwise-view" id="hintwise-view">
							<?php
							if ( $doc ) {
								self::render_doc( $doc, $tree );
							} elseif ( $rid ) {
								echo '<p>' . esc_html__( 'This guide does not exist or is not available to you.', 'cedar-hintwise' ) . '</p>';
							} else {
								self::render_home( $tree );
							}
							?>
						</div>
					</main>
				</div>
			<?php endif; ?>
			<?php self::render_credit(); ?>
		</div>
		<?php
	}

	/**
	 * Accent color (Pro branding can change it).
	 *
	 * @return string
	 */
	public static function accent() {
		/**
		 * Filters the Site Guide accent color.
		 *
		 * @param string $color Hex color.
		 */
		$c = sanitize_hex_color( (string) apply_filters( 'hintwise_accent_color', '#2f6b4f' ) );
		return $c ? $c : '#2f6b4f';
	}

	/**
	 * Guide title (with a fallback).
	 *
	 * @param WP_Post $d Guide.
	 * @return string
	 */
	public static function title( $d ) {
		$t = '' !== $d->post_title ? $d->post_title : __( '(untitled guide)', 'cedar-hintwise' );
		if ( 'publish' !== $d->post_status ) {
			$obj = get_post_status_object( $d->post_status );
			$t  .= ' — ' . ( $obj ? $obj->label : $d->post_status );
		}
		return $t;
	}

	/**
	 * Nothing written yet.
	 */
	private static function render_empty() {
		?>
		<div class="hintwise-empty">
			<?php if ( Hintwise_Settings::can_manage() ) : ?>
				<h2><?php esc_html_e( 'Your handbook is empty', 'cedar-hintwise' ); ?></h2>
				<p><?php esc_html_e( 'Add ready-made guides for editing pages, publishing posts, images, menus and more in one click, then adjust them to this site. Or write your own.', 'cedar-hintwise' ); ?></p>
				<p>
					<a class="button button-primary button-hero" href="<?php echo esc_url( admin_url( 'admin.php?page=hintwise-library' ) ); ?>"><?php esc_html_e( 'Add starter guides', 'cedar-hintwise' ); ?></a>
					<a class="button button-hero" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=' . Hintwise_Docs::TYPE ) ); ?>"><?php esc_html_e( 'Write a guide', 'cedar-hintwise' ); ?></a>
				</p>
			<?php else : ?>
				<p><?php esc_html_e( 'There are no guides here yet.', 'cedar-hintwise' ); ?></p>
				<?php self::render_contact(); ?>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Start page: sections with their guides.
	 *
	 * @param array $tree Tree rows.
	 */
	private static function render_home( $tree ) {
		/**
		 * Fires at the top of the Site Guide start page (Pro shows the reading checklist).
		 */
		do_action( 'hintwise_home_top' );
		$groups = array();
		$loose  = array();
		foreach ( $tree as $row ) {
			list( $d, $depth ) = $row;
			if ( 0 === $depth ) {
				$groups[ $d->ID ] = array(
					'doc'      => $d,
					'children' => array(),
				);
			} elseif ( 1 === $depth && isset( $groups[ $d->post_parent ] ) ) {
				$groups[ $d->post_parent ]['children'][] = $d;
			}
		}
		foreach ( $groups as $id => $g ) {
			if ( ! $g['children'] ) {
				$loose[] = $g['doc'];
				unset( $groups[ $id ] );
			}
		}
		?>
		<div class="hintwise-cards">
			<?php if ( $loose ) : ?>
				<section class="hintwise-card">
					<h2><?php esc_html_e( 'Guides', 'cedar-hintwise' ); ?></h2>
					<ul>
						<?php foreach ( $loose as $d ) : ?>
							<li><a href="<?php echo esc_url( Hintwise_Docs::url( $d->ID ) ); ?>"><?php echo esc_html( self::title( $d ) ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>
			<?php foreach ( $groups as $g ) : ?>
				<section class="hintwise-card">
					<h2><a href="<?php echo esc_url( Hintwise_Docs::url( $g['doc']->ID ) ); ?>"><?php echo esc_html( self::title( $g['doc'] ) ); ?></a></h2>
					<ul>
						<?php foreach ( $g['children'] as $d ) : ?>
							<li><a href="<?php echo esc_url( Hintwise_Docs::url( $d->ID ) ); ?>"><?php echo esc_html( self::title( $d ) ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endforeach; ?>
		</div>
		<?php
		self::render_contact();
	}

	/**
	 * One guide.
	 *
	 * @param WP_Post $doc  Guide.
	 * @param array   $tree Tree rows (for prev / next and child lists).
	 */
	private static function render_doc( $doc, $tree ) {
		$flat = array_map(
			function ( $r ) {
				return $r[0];
			},
			$tree
		);
		$pos  = 0;
		foreach ( $flat as $i => $d ) {
			if ( $d->ID === $doc->ID ) {
				$pos = $i;
			}
		}
		$prev     = $flat[ $pos - 1 ] ?? null;
		$next     = $flat[ $pos + 1 ] ?? null;
		$children = array_filter(
			$flat,
			function ( $d ) use ( $doc ) {
				return $d->post_parent === $doc->ID;
			}
		);
		$crumbs   = array();
		$p        = $doc->post_parent;
		while ( $p ) {
			$pp = get_post( $p );
			if ( ! $pp || ! Hintwise_Docs::can_read( $pp ) ) {
				break;
			}
			array_unshift( $crumbs, $pp );
			$p = $pp->post_parent;
		}
		?>
		<article class="hintwise-doc" data-doc="<?php echo (int) $doc->ID; ?>">
			<div class="hintwise-doc__bar">
				<?php if ( $crumbs ) : ?>
					<nav class="hintwise-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumbs', 'cedar-hintwise' ); ?>">
						<?php foreach ( $crumbs as $c ) : ?>
							<a href="<?php echo esc_url( Hintwise_Docs::url( $c->ID ) ); ?>"><?php echo esc_html( self::title( $c ) ); ?></a> <span aria-hidden="true">›</span>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>
				<div class="hintwise-doc__actions">
					<button type="button" class="button hintwise-print"><?php esc_html_e( 'Print', 'cedar-hintwise' ); ?></button>
					<?php if ( current_user_can( 'edit_post', $doc->ID ) ) : ?>
						<a class="button" href="<?php echo esc_url( get_edit_post_link( $doc->ID ) ); ?>"><?php esc_html_e( 'Edit guide', 'cedar-hintwise' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
			<h2 class="hintwise-doc__title"><?php echo esc_html( self::title( $doc ) ); ?></h2>
			<div class="hintwise-content">
				<?php echo self::render_content( $doc ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Post content rendered like the_content and passed through wp_kses_post(). ?>
			</div>
			<?php if ( $children ) : ?>
				<ul class="hintwise-children">
					<?php foreach ( $children as $c ) : ?>
						<li><a href="<?php echo esc_url( Hintwise_Docs::url( $c->ID ) ); ?>"><?php echo esc_html( self::title( $c ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php
			/**
			 * Fires under a guide in the Site Guide (Pro: mark as read, tours).
			 *
			 * @param WP_Post $doc Guide.
			 */
			do_action( 'hintwise_doc_footer', $doc );
			?>
			<nav class="hintwise-pager" aria-label="<?php esc_attr_e( 'More guides', 'cedar-hintwise' ); ?>">
				<?php if ( $prev ) : ?>
					<a class="hintwise-pager__prev" href="<?php echo esc_url( Hintwise_Docs::url( $prev->ID ) ); ?>"><span><?php esc_html_e( 'Previous', 'cedar-hintwise' ); ?></span><?php echo esc_html( self::title( $prev ) ); ?></a>
				<?php endif; ?>
				<?php if ( $next ) : ?>
					<a class="hintwise-pager__next" href="<?php echo esc_url( Hintwise_Docs::url( $next->ID ) ); ?>"><span><?php esc_html_e( 'Next', 'cedar-hintwise' ); ?></span><?php echo esc_html( self::title( $next ) ); ?></a>
				<?php endif; ?>
			</nav>
		</article>
		<?php
		self::render_contact();
	}

	/**
	 * A guide's content, safe for output.
	 *
	 * @param WP_Post $doc Guide.
	 * @return string
	 */
	public static function render_content( $doc ) {
		$html = Hintwise_Docs::render( $doc );
		return wp_kses( $html, self::allowed_html() );
	}

	/**
	 * Allowed HTML in guides: post HTML plus embeds and video.
	 *
	 * @return array
	 */
	public static function allowed_html() {
		$allowed           = wp_kses_allowed_html( 'post' );
		$allowed['iframe'] = array(
			'src'             => true,
			'width'           => true,
			'height'          => true,
			'title'           => true,
			'frameborder'     => true,
			'allow'           => true,
			'allowfullscreen' => true,
			'loading'         => true,
			'referrerpolicy'  => true,
			'class'           => true,
			'style'           => true,
		);
		$allowed['video']  = array(
			'src'      => true,
			'controls' => true,
			'poster'   => true,
			'width'    => true,
			'height'   => true,
			'class'    => true,
			'preload'  => true,
			'muted'    => true,
			'loop'     => true,
		);
		$allowed['source'] = array(
			'src'  => true,
			'type' => true,
		);
		return $allowed;
	}

	/**
	 * Contact card.
	 *
	 * @param string $class Extra class.
	 */
	public static function render_contact( $class = '' ) {
		$c = Hintwise_Settings::contact();
		if ( ! $c ) {
			if ( Hintwise_Settings::can_manage() ) {
				echo '<p class="hintwise-muted hintwise-contact-missing"><a href="' . esc_url( admin_url( 'admin.php?page=hintwise-settings' ) ) . '">' . esc_html__( 'Add your contact details', 'cedar-hintwise' ) . '</a> ' . esc_html__( 'so people know who to ask for help.', 'cedar-hintwise' ) . '</p>';
			}
			return;
		}
		?>
		<aside class="hintwise-contact <?php echo esc_attr( $class ); ?>">
			<h3><?php esc_html_e( 'Need a hand?', 'cedar-hintwise' ); ?></h3>
			<p>
				<?php if ( ! empty( $c['name'] ) ) : ?>
					<strong><?php echo esc_html( $c['name'] ); ?></strong><br>
				<?php endif; ?>
				<?php if ( ! empty( $c['email'] ) ) : ?>
					<a href="<?php echo esc_url( 'mailto:' . $c['email'] ); ?>"><?php echo esc_html( $c['email'] ); ?></a><br>
				<?php endif; ?>
				<?php if ( ! empty( $c['phone'] ) ) : ?>
					<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $c['phone'] ) ); ?>"><?php echo esc_html( $c['phone'] ); ?></a><br>
				<?php endif; ?>
				<?php if ( ! empty( $c['url'] ) ) : ?>
					<a href="<?php echo esc_url( $c['url'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Get support', 'cedar-hintwise' ); ?></a><br>
				<?php endif; ?>
				<?php if ( ! empty( $c['hours'] ) ) : ?>
					<span class="hintwise-muted"><?php echo esc_html( $c['hours'] ); ?></span>
				<?php endif; ?>
			</p>
		</aside>
		<?php
	}

	/**
	 * Small credit line (Pro can hide it).
	 */
	private static function render_credit() {
		/**
		 * Filters whether the "Handbook by Hintwise" line is shown in the Site Guide.
		 *
		 * @param bool $show Show it.
		 */
		if ( ! apply_filters( 'hintwise_show_credit', true ) ) {
			return;
		}
		echo '<p class="hintwise-credit">' . esc_html__( 'Handbook by Hintwise', 'cedar-hintwise' ) . '</p>';
	}
}
