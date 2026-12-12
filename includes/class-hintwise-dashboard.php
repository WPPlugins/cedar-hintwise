<?php
/**
 * Dashboard widget: welcome message, key guides and the support contact.
 *
 * @package Hintwise
 */

defined( 'ABSPATH' ) || exit;

/**
 * Dashboard widget.
 */
class Hintwise_Dashboard {

	/**
	 * Register hooks.
	 */
	public static function init() {
		add_action( 'wp_dashboard_setup', array( __CLASS__, 'setup' ) );
	}

	/**
	 * Add the widget at the top of the first column.
	 */
	public static function setup() {
		$s = Hintwise_Settings::get();
		if ( ! $s['dashboard_widget'] ) {
			return;
		}
		$title = '' !== $s['welcome_title'] ? $s['welcome_title'] : $s['menu_label'];
		wp_add_dashboard_widget( 'hintwise_dashboard', $title, array( __CLASS__, 'render' ), null, null, 'normal', 'high' );
		// Only the widget's own styles (every selector is inside .hintwise-dash), only while it is shown.
		wp_enqueue_style( 'hintwise-dashboard', HINTWISE_URL . 'assets/css/dashboard.css', array(), HINTWISE_VERSION );
	}

	/**
	 * Widget body.
	 */
	public static function render() {
		$s      = Hintwise_Settings::get();
		$pinned = Hintwise_Docs::for_screens( array( 'id:dashboard' ) );
		$ids    = wp_list_pluck( $pinned, 'ID' );
		$more   = array_filter(
			Hintwise_Docs::readable(
				array(
					'post_status' => 'publish',
					'numberposts' => 30,
				)
			),
			function ( $d ) use ( $ids ) {
				return $d->post_parent && ! in_array( $d->ID, $ids, true );
			}
		);
		$list   = array_slice( array_merge( $pinned, array_values( $more ) ), 0, 6 );
		?>
		<div class="hintwise-dash" style="--hintwise-accent: <?php echo esc_attr( Hintwise_Handbook::accent() ); ?>">
			<?php if ( '' !== $s['welcome_text'] ) : ?>
				<p><?php echo esc_html( $s['welcome_text'] ); ?></p>
			<?php endif; ?>
			<?php
			/**
			 * Fires in the Dashboard widget (Pro shows the required-reading checklist).
			 */
			do_action( 'hintwise_dashboard_widget' );
			?>
			<?php if ( $list ) : ?>
				<ul class="hintwise-dash__list">
					<?php foreach ( $list as $d ) : ?>
						<li><a href="<?php echo esc_url( Hintwise_Docs::url( $d->ID ) ); ?>"><?php echo esc_html( $d->post_title ); ?></a></li>
					<?php endforeach; ?>
				</ul>
				<p><a class="button button-primary hintwise-dash__button" href="<?php echo esc_url( admin_url( 'admin.php?page=hintwise' ) ); ?>">
					<?php
					/* translators: %s: handbook name, e.g. "Site Guide" */
					echo esc_html( sprintf( __( 'Open the %s', 'cedar-hintwise' ), $s['menu_label'] ) );
					?>
				</a></p>
			<?php elseif ( Hintwise_Settings::can_manage() ) : ?>
				<p><a class="button button-primary hintwise-dash__button" href="<?php echo esc_url( admin_url( 'admin.php?page=hintwise-library' ) ); ?>"><?php esc_html_e( 'Add starter guides', 'cedar-hintwise' ); ?></a></p>
			<?php endif; ?>
			<?php Hintwise_Handbook::render_contact( 'hintwise-contact--dash' ); ?>
		</div>
		<?php
	}
}
