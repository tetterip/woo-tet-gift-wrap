<?php
/**
 * Zero-dependency tests: php tests/run.php
 */

require __DIR__ . '/stubs.php';
foreach ( [ 'settings', 'checkout', 'store-api' ] as $gw_file ) {
	require __DIR__ . '/../includes/class-gift-wrap-' . $gw_file . '.php';
}

$pass = 0;
$fail = 0;

function check( string $label, $expected, $actual ) {
	global $pass, $fail;
	if ( $expected === $actual ) {
		$pass++;
		echo "  ✓ {$label}\n";
	} else {
		$fail++;
		echo "  ✗ {$label}: expected " . var_export( $expected, true ) . ', got ' . var_export( $actual, true ) . "\n";
	}
}

/** Fresh state: options, cart total (incl. tax) and an empty session. */
function setup( array $options = [], float $contents = 20.0, float $tax = 0.0 ): WC_Cart {
	$GLOBALS['gw_options'] = $options;
	$GLOBALS['gw_actions'] = [];
	WC()->session->data    = [];
	WC()->cart             = new WC_Cart();
	WC()->cart->contents   = $contents;
	WC()->cart->tax        = $tax;
	$_POST                 = [];
	return WC()->cart;
}

function fees( WC_Cart $cart ): array {
	$cart->fees = [];
	Tet_Gift_Wrap_Checkout::add_fee( $cart );
	return $cart->fees;
}

echo "Settings\n";
setup();
check( 'enabled by default', true, Tet_Gift_Wrap_Settings::is_enabled() );
check( 'price default 3.00', 3.0, Tet_Gift_Wrap_Settings::get_price() );
check( 'free above off by default', 0.0, Tet_Gift_Wrap_Settings::get_free_above() );
check( 'negative free above is off', 0.0, ( function () { setup( [ 'tet_gift_wrap_free_above' => '-5' ] ); return Tet_Gift_Wrap_Settings::get_free_above(); } )() );
setup( [ 'tet_gift_wrap_label' => '   ', 'tet_gift_wrap_note_label' => '' ] );
check( 'cleared label uses the default', 'Add gift wrapping to my order', Tet_Gift_Wrap_Settings::get_label() );
check( 'cleared note label uses the default', 'Gift note (optional)', Tet_Gift_Wrap_Settings::get_note_label() );
check( 'saved label', 'Συσκευασία δώρου', ( function () { setup( [ 'tet_gift_wrap_label' => ' Συσκευασία δώρου ' ] ); return Tet_Gift_Wrap_Settings::get_label(); } )() );
setup( [ 'tet_gift_wrap_position_classic' => 'nowhere', 'tet_gift_wrap_position_blocks' => 'woocommerce_after_order_notes' ] );
check( 'unknown classic position falls back', 'before_payment', Tet_Gift_Wrap_Settings::get_position_classic() );
check( 'unknown block position falls back', 'order_summary', Tet_Gift_Wrap_Settings::get_position_blocks() );
setup( [ 'tet_gift_wrap_position_classic' => 'before_submit', 'tet_gift_wrap_position_blocks' => 'after_order_notes' ] );
check( 'classic position', 'before_submit', Tet_Gift_Wrap_Settings::get_position_classic() );
check( 'block position', 'after_order_notes', Tet_Gift_Wrap_Settings::get_position_blocks() );

echo "\nPrice\n";
$free50 = [ 'tet_gift_wrap_price' => '3', 'tet_gift_wrap_free_above' => '50' ];
check( 'below free-above: full price', 3.0, Tet_Gift_Wrap_Checkout::current_price( setup( $free50, 40.0, 9.0 ) ) );
check( 'free above counts tax (40 + 10 = 50)', 0.0, Tet_Gift_Wrap_Checkout::current_price( setup( $free50, 40.0, 10.0 ) ) );
check( 'no threshold: always the price', 3.0, Tet_Gift_Wrap_Checkout::current_price( setup( [ 'tet_gift_wrap_price' => '3' ], 1000.0 ) ) );
check( 'label: price, free from', "3,00\u{a0}€, free from 50,00\u{a0}€", ( function () use ( $free50 ) { setup( $free50, 20.0 ); return Tet_Gift_Wrap_Checkout::price_label( false ); } )() );
check( 'label: Free above the threshold', 'Free', ( function () use ( $free50 ) { setup( $free50, 60.0 ); return Tet_Gift_Wrap_Checkout::price_label( false ); } )() );
check( 'label: price only', "3,00\u{a0}€", ( function () { setup( [ 'tet_gift_wrap_price' => '3' ] ); return Tet_Gift_Wrap_Checkout::price_label( false ); } )() );
check( 'label: nothing when gift wrap costs 0', '', ( function () { setup( [ 'tet_gift_wrap_price' => '0' ] ); return Tet_Gift_Wrap_Checkout::price_label( false ); } )() );
check( 'label: HTML keeps wc_price markup', 1, ( function () { setup( [ 'tet_gift_wrap_price' => '3' ] ); return preg_match( '/^<span class="woocommerce-Price-amount/', Tet_Gift_Wrap_Checkout::price_label( true ) ); } )() );
check( 'fragment: price span in brackets', 1, ( function () { setup( [ 'tet_gift_wrap_price' => '3' ] ); $f = Tet_Gift_Wrap_Checkout::price_fragment( [] ); return preg_match( '/^<span class="tet-gift-wrap-price">\(<span/', $f['.tet-gift-wrap-price'] ); } )() );
check( 'fragment: none when disabled', [], ( function () { setup( [ 'tet_gift_wrap_enabled' => 'no' ] ); return Tet_Gift_Wrap_Checkout::price_fragment( [] ); } )() );

echo "\nFee\n";
$cart = setup();
check( 'unchecked: no fee', [], fees( $cart ) );
WC()->session->set( 'tet_gift_wrap', true );
check( 'checked: fee, not taxable', [ [ 'Gift Wrap', 3.0, false ] ], fees( $cart ) );
$cart = setup( $free50, 60.0 );
WC()->session->set( 'tet_gift_wrap', true );
check( 'checked above free-above: no fee line', [], fees( $cart ) );
$cart = setup( [ 'tet_gift_wrap_enabled' => 'no' ] );
WC()->session->set( 'tet_gift_wrap', true );
check( 'disabled: no fee', [], fees( $cart ) );
$cart = setup();
WC()->session->set( 'tet_gift_wrap', true );
$GLOBALS['gw_actions'] = [ 'woocommerce_before_checkout_process' ];
check( 'classic submit, box unticked (not posted): no fee', [], fees( $cart ) );
check( '… and the session follows the form', false, WC()->session->get( 'tet_gift_wrap' ) );
$_POST = [ 'tet_gift_wrap' => '1', 'tet_gift_wrap_note' => 'Χρόνια πολλά \\"Μαρία\\"' ];
check( 'classic submit, box ticked: fee', 1, count( fees( $cart ) ) );
check( '… note unslashed', 'Χρόνια πολλά "Μαρία"', WC()->session->get( 'tet_gift_wrap_note' ) );

echo "\nCheckout refresh (post_data)\n";
setup();
Tet_Gift_Wrap_Checkout::capture_from_review( 'billing_first_name=Maria&tet_gift_wrap=1&tet_gift_wrap_note=' . rawurlencode( 'Για σένα <b>!</b>' ) );
check( 'ticked', true, WC()->session->get( 'tet_gift_wrap' ) );
check( 'note sanitized', 'Για σένα !', WC()->session->get( 'tet_gift_wrap_note' ) );
Tet_Gift_Wrap_Checkout::capture_from_review( 'billing_first_name=Maria&tet_gift_wrap_note=left+over' );
check( 'unticked', false, WC()->session->get( 'tet_gift_wrap' ) );
check( 'note cleared when unticked', '', WC()->session->get( 'tet_gift_wrap_note' ) );
Tet_Gift_Wrap_Checkout::capture_from_review( [ 'not a string' ] );
check( 'non-string post_data ignored', false, WC()->session->get( 'tet_gift_wrap' ) );

echo "\nNote length\n";
check( 'cut to 200 characters (multibyte)', 200, mb_strlen( Tet_Gift_Wrap_Checkout::clean_note( str_repeat( 'α', 500 ) ) ) );
check( 'short note unchanged', 'Χρόνια πολλά', Tet_Gift_Wrap_Checkout::clean_note( 'Χρόνια πολλά' ) );
check( 'array is empty', '', Tet_Gift_Wrap_Checkout::clean_note( [ 'x' ] ) );

echo "\nBlock checkout (Store API)\n";
setup();
Tet_Gift_Wrap_Store_Api::update_session( [ 'gift_wrap' => true, 'gift_wrap_note' => str_repeat( 'x', 300 ) ] );
check( 'ticked from the component', true, WC()->session->get( 'tet_gift_wrap' ) );
check( 'forged long note is cut', 200, strlen( WC()->session->get( 'tet_gift_wrap_note' ) ) );
Tet_Gift_Wrap_Store_Api::update_session( [ 'gift_wrap' => false, 'gift_wrap_note' => 'x' ] );
check( 'unticked clears the note', '', WC()->session->get( 'tet_gift_wrap_note' ) );
setup( $free50, 60.0 );
check( 'cart data', [ 'gift_wrap' => false, 'gift_wrap_note' => '', 'price_label' => 'Free' ], Tet_Gift_Wrap_Store_Api::cart_data() );
setup();
WC()->session->set( 'tet_gift_wrap', true );
WC()->session->set( 'tet_gift_wrap_note', 'Hi' );
$order = new WC_Order();
Tet_Gift_Wrap_Store_Api::save_meta( $order );
check( 'order meta', [ '_tet_gift_wrap' => 'yes', '_tet_gift_wrap_note' => 'Hi' ], $order->meta );
check( 'session cleared after the order', [ false, '' ], [ WC()->session->get( 'tet_gift_wrap' ), WC()->session->get( 'tet_gift_wrap_note' ) ] );
setup( [ 'tet_gift_wrap_note_enabled' => 'no' ] );
WC()->session->set( 'tet_gift_wrap', true );
WC()->session->set( 'tet_gift_wrap_note', 'Hi' );
$order = new WC_Order();
Tet_Gift_Wrap_Store_Api::save_meta( $order );
check( 'note off: no note meta', [ '_tet_gift_wrap' => 'yes' ], $order->meta );

echo "\nClassic order\n";
setup();
$_POST = [ 'tet_gift_wrap' => '1', 'tet_gift_wrap_note' => str_repeat( 'β', 250 ) ];
$order = new WC_Order();
Tet_Gift_Wrap_Checkout::save_meta( $order, [] );
check( 'classic order meta', 'yes', $order->meta['_tet_gift_wrap'] );
check( 'classic note cut to 200', 200, mb_strlen( $order->meta['_tet_gift_wrap_note'] ) );
$_POST = [];
$order = new WC_Order();
Tet_Gift_Wrap_Checkout::save_meta( $order, [] );
check( 'unticked order', [ '_tet_gift_wrap' => 'no' ], $order->meta );

echo "\n{$pass} passed, {$fail} failed\n";
exit( $fail > 0 ? 1 : 0 );
