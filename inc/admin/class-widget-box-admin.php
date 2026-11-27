<?php
/**
 * The admin functionality of the plugin
 *
 * @link       https://theme4press.com/widget-box/
 * @since      1.0.0
 * @package    Widget Box Lite
 * @author     Theme4Press
 */

if ( ! class_exists( 'Widget_Box_Lite_Admin' ) ) {
	class Widget_Box_Lite_Admin {

		/**
		 * @since    1.0.0
		 */
		private $plugin_name;

		/**
		 * @since    1.0.0
		 */
		private $version;

		/**
		 * @since    1.0.0
		 */
		public function __construct( $plugin_name, $version ) {

			$this->plugin_name = $plugin_name;
			$this->version     = $version;

			add_action( 'load-plugins.php', array( $this, 'admin_notice' ) );
			add_action( 'wp_loaded', array( $this, 'hide_notice' ) );

			add_action( 'admin_init', array( $this, 'hide_no_theme4press_theme_notice' ) );
			if ( get_option( 'widget_box_lite_no_theme4press_theme_notice', 1 ) ) {
				add_action( 'admin_notices', array( $this, 'no_theme4press_theme_notice' ) );
			}
		}

		/**
		 * Dismiss the "designed only for Theme4Press themes" notice.
		 *
		 * @since    1.1.0
		 */
		public function hide_no_theme4press_theme_notice() {
			if ( ! isset( $_GET['hide-notice'] ) || $_GET['hide-notice'] !== 'widget_box_lite_no_theme4press_theme_notice' ) {
				return;
			}

			if ( ! current_user_can( 'manage_options' ) || ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'widget_box_lite_hide_theme_notice' ) ) {
				return;
			}

			update_option( 'widget_box_lite_no_theme4press_theme_notice', 0 );
			remove_action( 'admin_notices', array( $this, 'no_theme4press_theme_notice' ) );
		}

		/**
		 * @since    1.0.0
		 */
		public function admin_notice() {
			if ( ! get_option( 'widget_box_lite_activation_notice' ) ) {
				add_action( 'admin_notices', array( $this, 'activation_notice' ) );
				update_option( 'widget_box_lite_activation_notice', 0 );
			} elseif ( get_option( 'widget_box_lite_activation_notice' ) == '1' ) {
				// Don't show any notice
			}
		}

		/**
		 * @since    1.0.0
		 */
		public static function hide_notice() {
			if ( isset( $_GET['widget-box-hide-notice'] ) && $_GET['widget-box-hide-notice'] == 'activation_notice' ) {
				if ( ! isset( $_GET['_widget_box_lite_notice'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_widget_box_lite_notice'] ) ), 'widget_box_lite_hide_notice' ) ) {
					wp_die( __( 'Action failed. Please refresh the page and retry.', 'widget-box-lite' ) );
				}

				if ( ! current_user_can( 'manage_options' ) ) {
					wp_die( __( 'Cheatin&#8217; huh?', 'widget-box-lite' ) );
				}

				update_option( 'widget_box_lite_activation_notice', 1 );
			}
		}

		/**
		 * @since    1.0.0
		 */
		public static function is_theme4press_theme() {
			return self::is_free_theme() || self::is_premium_theme();
		}

		/**
		 * @since    1.0.0
		 */
		public function activation_notice() {
			if ( ! Widget_Box_Lite_Admin::is_theme4press_theme() ) {
				return;
			}

			wp_enqueue_style( 'widget-box-notice', plugin_dir_url( __FILE__ ) . 'css/notice.css' ); ?>

            <div class="notice widget-box-notice is-dismissible">
                <p>
                    <img src="<?php echo plugin_dir_url( __FILE__ ) ?>images/logo.png"/><?php echo sprintf( esc_html__( 'Thank you for installing %1$sWidget Box Lite%2$s plugin by Theme4Press. To start creating new widgets please visit the widgets page', 'widget-box-lite' ), '<strong>', '</strong>' ); ?>
                    <a class="button"
                       href="<?php echo esc_url( admin_url( 'widgets.php' ) ); ?>"><?php esc_html_e( 'Let\'s Get Started', 'widget-box-lite' ); ?></a>
                    <a href="<?php echo esc_url( wp_nonce_url( remove_query_arg( array( 'activated' ), add_query_arg( 'widget-box-hide-notice', 'activation_notice' ) ), 'widget_box_lite_hide_notice', '_widget_box_lite_notice' ) ); ?>"><?php esc_html_e( 'Dismiss', 'widget-box-lite' ); ?></a>
                </p>
            </div>
			<?php
		}

		/**
		 * @since    1.0.0
		 */
		public function no_theme4press_theme_notice() {
			if ( Widget_Box_Lite_Admin::is_theme4press_theme() ) {
				return;
			}

			wp_enqueue_style( 'widget-box-notice', plugin_dir_url( __FILE__ ) . 'css/notice.css' ); ?>

            <div class="notice widget-box-notice is-dismissible">
                <p><?php echo Widget_Box_Lite_Admin::is_theme4press_theme_message(); ?><a
                            href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'hide-notice', 'widget_box_lite_no_theme4press_theme_notice' ), 'widget_box_lite_hide_theme_notice' ) ); ?>"><?php esc_html_e( 'Dismiss', 'widget-box-lite' ); ?></a>
                </p>
            </div>
			<?php
		}

		/**
		 * @since    1.0.0
		 */
		public static function is_theme4press_theme_message() {
			$message = '';
			if ( ! Widget_Box_Lite_Admin::is_theme4press_theme() ) {
				$message = "<span><img src='" . plugin_dir_url( __FILE__ ) . "images/logo.png' />" . sprintf( esc_html__( 'The %1$sWidget Box Lite%2$s plugin is designed only for %3$sTheme4Press%4$s themes', 'widget-box-lite' ), '<strong>', '</strong>', '<strong>', '</strong>' ) . "</span><a class='button button-primary' target='_blank' href='" . get_admin_url() . "theme-install.php?search=theme4press" . "'>" . esc_html__( 'Install theme', 'widget-box-lite' ) . "</a>";
			}

			return $message;
		}

		/**
		 * @since    1.0.0
		 */
		public static function is_free_theme() {
			$widget_box_lite_my_theme = wp_get_theme();
			if ( $widget_box_lite_my_theme->get( 'Name' ) == 'evolve' || $widget_box_lite_my_theme->get( 'Name' ) == 'evolve Child' ) {
				return true;
			}

			return self::parent_theme_is( 'evolve', 'evolve' );
		}

		/**
		 * @since    1.0.0
		 */
		public static function is_premium_theme() {
			$widget_box_lite_my_theme = wp_get_theme();
			if ( $widget_box_lite_my_theme->get( 'Name' ) == 'evolve Plus' || $widget_box_lite_my_theme->get( 'Name' ) == 'evolve Plus Child' ) {
				return true;
			}

			return self::parent_theme_is( 'evolve Plus', 'evolve-plus' );
		}

		/**
		 * Whether the active theme is the named Theme4Press theme or any child theme of it,
		 * whatever the child theme is called.
		 *
		 * @since    1.1.0
		 */
		private static function parent_theme_is( $name, $folder ) {
			$template = get_template();

			if ( $template === $folder ) {
				return true;
			}

			$parent = wp_get_theme( $template );

			return $parent->exists() && $parent->get( 'Name' ) === $name;
		}

		/**
		 * @since    1.0.0
		 */
		public static function upgrade() {
			$message = "<div class='alert' role='alert'>" . sprintf( esc_html__( 'Need more options? Check out the premium version of %s', 'widget-box-lite' ), '<a target="_blank" href="' . esc_url( 'https://theme4press.com/widget-box/' ) . '">Widget Box</a>' ) . "</div>";

			return $message;
		}

		/**
		 * The X logo (the network formerly called Twitter), with the same classes as the theme's own icons.
		 *
		 * @since    1.1.0
		 */
		public static function x_icon( $class = 'icon icon-twitter', $style = '' ) {
			return '<svg class="' . esc_attr( $class ) . '"' . ( $style ? ' style="' . esc_attr( $style ) . '"' : '' ) . ' aria-hidden="true" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"/></svg>';
		}

		/**
		 * Give a widget's settings every key the widget reads. A missing key is added as null, which is exactly
		 * what reading it gave before, so nothing changes in what the widget shows; PHP 8 just no longer reports
		 * a warning for each one.
		 *
		 * @since    1.1.0
		 *
		 * @param array $instance The settings.
		 * @param array $keys     Plain keys.
		 * @param array $row_keys Key prefixes of numbered rows ('link-' for link-0, link-1, ...).
		 * @param int   $rows     How many rows there are.
		 */
		public static function with_keys( $instance, $keys, $row_keys = array(), $rows = 0 ) {
			$instance = is_array( $instance ) ? $instance : array();

			for ( $i = 0; $i < $rows; $i ++ ) {
				foreach ( $row_keys as $key ) {
					$keys[] = $key . $i;
				}
			}

			foreach ( $keys as $key ) {
				if ( ! array_key_exists( $key, $instance ) ) {
					$instance[ $key ] = null;
				}
			}

			return $instance;
		}

		/**
		 * Make a widget setting safe to print inside a style rule (a colour, a size, a number).
		 * Colours such as #a1b2c3 or rgba(0, 0, 0, .5) and sizes such as 1.2rem or 50% pass through unchanged;
		 * anything that could close the rule or the style tag is removed.
		 *
		 * @since    1.1.0
		 */
		public static function css_value( $value ) {
			return is_scalar( $value ) ? preg_replace( '/[^a-zA-Z0-9#%.,() _+!-]/', '', (string) $value ) : '';
		}

		/**
		 * @since    1.0.0
		 */
		public static function get_svg( $icon = null ) {

			if ( empty( $icon ) ) {
				return;
			}

			$svg = '<svg class="widget-box-icon-' . esc_attr( $icon ) . '" aria-hidden="true" role="img">';
			$svg .= ' <use xlink:href="' . plugin_dir_url( __FILE__ ) . ( '/images/icons.svg#widget-box-icon-' ) . esc_html( $icon ) . '"></use> ';
			$svg .= '</svg>';

			return $svg;
		}

		/**
		 * @since    1.0.0
		 */
		public function enqueue_styles( $hook ) {
			if ( 'widgets.php' !== $hook ) {
				return;
			}

			wp_enqueue_style( 'widget-box-lite', plugin_dir_url( __FILE__ ) . 'css/admin.css' );
			wp_enqueue_style( 'wp-color-picker' );
		}

		/**
		 * @since    1.0.0
		 */
		public function enqueue_scripts( $hook ) {
			if ( 'widgets.php' !== $hook ) {
				return;
			}

			wp_enqueue_media();
			wp_enqueue_script( 'widget-box-lite', plugin_dir_url( __FILE__ ) . 'js/admin.js', array( 'jquery' ), '', true );
			wp_enqueue_script( 'wp-color-picker' );

			$local_variables = array(
				'plugin_url'           => plugin_dir_url( __FILE__ ),
				'website_url'          => get_site_url(),
				'admin_url'            => admin_url(),
				'plugin_home_url'      => esc_url( 'https://theme4press.com/' ),
				'is_premium_version'   => Widget_Box_Lite_Admin::is_premium_theme(),
				'is_free_version'      => Widget_Box_Lite_Admin::is_free_theme(),
				'is_theme4press_theme' => Widget_Box_Lite_Admin::is_theme4press_theme()
			);

			wp_localize_script( 'widget-box-lite', 'widget_box_lite_js_local_vars', $local_variables );
		}
	}
}