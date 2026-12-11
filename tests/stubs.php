<?php
/**
 * Minimal WordPress / WooCommerce stand-ins for the tests: options, session and cart live in memory.
 */

define( 'ABSPATH', __DIR__ . '/' );

$GLOBALS['gw_options'] = [];
$GLOBALS['gw_actions'] = [];

function get_option( $name, $default = false ) { return array_key_exists( $name, $GLOBALS['gw_options'] ) ? $GLOBALS['gw_options'][ $name ] : $default; }
function __( $text, $domain = 'default' ) { return $text; }
function esc_html__( $text, $domain = 'default' ) { return htmlspecialchars( $text, ENT_QUOTES ); }
function wc_price( $amount ) { return '<span class="woocommerce-Price-amount amount"><bdi>' . number_format( (float) $amount, 2, ',', '.' ) . '&nbsp;<span class="woocommerce-Price-currencySymbol">&euro;</span></bdi></span>'; }
function wp_strip_all_tags( $text ) { return trim( strip_tags( $text ) ); }
function sanitize_textarea_field( $text ) { return trim( strip_tags( (string) $text ) ); }
function wp_unslash( $value ) { return is_array( $value ) ? array_map( 'wp_unslash', $value ) : ( is_string( $value ) ? stripslashes( $value ) : $value ); }
function did_action( $hook ) { return in_array( $hook, $GLOBALS['gw_actions'], true ) ? 1 : 0; }

class GW_Test_Session {
	public $data = [];
	public function get( $key, $default = null ) { return $this->data[ $key ] ?? $default; }
	public function set( $key, $value ) { $this->data[ $key ] = $value; }
}

class WC_Cart {
	public $contents = 0.0;
	public $tax      = 0.0;
	public $fees     = [];
	public function get_cart_contents_total() { return $this->contents; }
	public function get_cart_contents_tax() { return $this->tax; }
	public function add_fee( $name, $amount, $taxable = false ) { $this->fees[] = [ $name, $amount, $taxable ]; }
}

class WC_Order {
	public $meta = [];
	public function update_meta_data( $key, $value ) { $this->meta[ $key ] = $value; }
}

function WC() {
	static $wc = null;
	if ( null === $wc ) {
		$wc          = new stdClass();
		$wc->session = new GW_Test_Session();
		$wc->cart    = new WC_Cart();
	}
	return $wc;
}
