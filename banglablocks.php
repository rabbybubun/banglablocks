<?php
/**
 * Plugin Name: BanglaBlocks – Bangla Templates & Offer Popups
 * Plugin URI: https://banglablocks.smrabby.com
 * Description: Bangla Gutenberg block patterns and offer popups built for Bangladeshi online shops — COD offers, WhatsApp ordering, Eid and seasonal sale templates. Lightweight, no page builder needed.
 * Version: 1.2.8
 * Author: Md. Rabby Islam
 * Author URI: https://smrabby.com
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: banglablocks
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BANGLABLOCKS_VERSION', '1.2.8' );
define( 'BANGLABLOCKS_DIR', plugin_dir_path( __FILE__ ) );
define( 'BANGLABLOCKS_URL', plugin_dir_url( __FILE__ ) );

/**
 * Register the BanglaBlocks pattern category and patterns.
 */
function banglablocks_register_patterns() {
	register_block_pattern_category(
		'banglablocks',
		array( 'label' => __( 'BanglaBlocks', 'banglablocks' ) )
	);

	$patterns = array(
		'eid-offer-hero'        => __( 'ঈদ অফার হিরো', 'banglablocks' ),
		'product-features'      => __( 'পণ্যের ফিচার গ্রিড', 'banglablocks' ),
		'cod-order-cta'         => __( 'COD অর্ডার CTA', 'banglablocks' ),
		'customer-reviews'      => __( 'কাস্টমার রিভিউ', 'banglablocks' ),
		'pricing-table'         => __( 'দাম / প্যাকেজ টেবিল', 'banglablocks' ),
		'delivery-info'         => __( 'ডেলিভারি তথ্য', 'banglablocks' ),
		'bkash-offer'           => __( 'বিকাশ পেমেন্ট অফার', 'banglablocks' ),
		'free-delivery-banner'  => __( 'ফ্রি ডেলিভারি ব্যানার', 'banglablocks' ),
		'new-collection-hero'   => __( 'নতুন কালেকশন হিরো', 'banglablocks' ),
		'whatsapp-contact'      => __( 'যোগাযোগ / WhatsApp সেকশন', 'banglablocks' ),
		'boishakh-hero'         => __( 'পহেলা বৈশাখ হিরো', 'banglablocks' ),
		'qurbani-offer'         => __( 'কোরবানি ঈদ অফার', 'banglablocks' ),
		'winter-sale'           => __( 'শীতকালীন সেল', 'banglablocks' ),
		'sale-1111'             => __( '১১.১১ মেগা সেল', 'banglablocks' ),
		'flash-sale'            => __( 'ফ্ল্যাশ সেল', 'banglablocks' ),
		'product-card'          => __( 'প্রোডাক্ট কার্ড', 'banglablocks' ),
		'faq-section'           => __( 'সাধারণ জিজ্ঞাসা (FAQ)', 'banglablocks' ),
		'guarantee'             => __( 'গ্যারান্টি সেকশন', 'banglablocks' ),
		'social-proof'          => __( 'সোশ্যাল প্রুফ কাউন্টার', 'banglablocks' ),
		'order-steps'           => __( 'অর্ডারের ধাপ', 'banglablocks' ),
	);

	foreach ( $patterns as $slug => $title ) {
		$file = BANGLABLOCKS_DIR . 'patterns/' . $slug . '.php';
		if ( ! file_exists( $file ) ) {
			continue;
		}
		ob_start();
		include $file;
		$content = ob_get_clean();
		register_block_pattern(
			'banglablocks/' . $slug,
			array(
				'title'      => $title,
				'categories' => array( 'banglablocks' ),
				'content'    => $content,
			)
		);
	}
}
add_action( 'init', 'banglablocks_register_patterns' );

/**
 * Default popup settings.
 */
function banglablocks_default_settings() {
	return array(
		'enabled'       => 0,
		'headline'      => __( 'ঈদ অফার! আজই অর্ডার করুন', 'banglablocks' ),
		'text'          => __( 'সারাদেশে ক্যাশ অন ডেলিভারি। অফার শেষ হওয়ার আগেই অর্ডার করুন!', 'banglablocks' ),
		'button_text'   => __( 'WhatsApp-এ অর্ডার করুন', 'banglablocks' ),
		'headline_en'   => '',
		'text_en'       => '',
		'button_text_en'=> '',
		'whatsapp'      => '',
		'delay'         => 5,
		'max_per_day'   => 1,
		'trigger'       => 'delay',
		'scroll_pct'    => 50,
		'rule_logic'    => 'or',
		'r_delay'       => 1,
		'r_scroll'      => 0,
		'r_exit'        => 0,
		'r_views'       => 0,
		'views_count'   => 2,
		'r_idle'        => 0,
		'idle_secs'     => 30,
		'r_click'       => 0,
		'click_selector'=> '',
		'device'        => 'all',
		'url_contains'  => '',
		'countdown_end' => '',
		'coupon'        => '',
		'show_on'       => 'all',
		'wa_float'      => 0,
		'design_layout' => 'center',
		'bg1'           => '#122e5e',
		'bg2'           => '#1d4ed8',
		'bg_gradient'   => 1,
		'text_color'    => '#ffffff',
		'btn_color'     => '#25d366',
		'btn_text_color'=> '#ffffff',
		'radius'        => 16,
		'icon'          => 'tag',
		'animation'     => 'zoom',
		'effect'        => 'none',
	);
}

function banglablocks_get_settings() {
	$saved = get_option( 'banglablocks_settings', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), banglablocks_default_settings() );
}

/**
 * Current front-end language slug ('bn', 'en', ...).
 * Works with Polylang and WPML; falls back to the site locale.
 */
function banglablocks_current_lang() {
	if ( function_exists( 'pll_current_language' ) ) {
		$lang = pll_current_language( 'slug' );
		if ( $lang ) {
			return strtolower( (string) $lang );
		}
	}
	$wpml = apply_filters( 'wpml_current_language', null ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML's own filter.
	if ( $wpml ) {
		return strtolower( (string) $wpml );
	}
	return strtolower( substr( (string) get_locale(), 0, 2 ) );
}

/**
 * Whether the visitor is browsing in English.
 */
function banglablocks_is_english() {
	return 0 === strpos( banglablocks_current_lang(), 'en' );
}

/**
 * Settings with per-language popup text applied.
 * English visitors see the *_en fields when filled; otherwise the main fields.
 */
function banglablocks_localized_settings() {
	$s = banglablocks_get_settings();
	if ( banglablocks_is_english() ) {
		foreach ( array( 'headline', 'text', 'button_text' ) as $key ) {
			if ( ! empty( $s[ $key . '_en' ] ) ) {
				$s[ $key ] = $s[ $key . '_en' ];
			}
		}
	}
	return $s;
}

/**
 * Front-end UI labels in the visitor's language.
 */
function banglablocks_ui_labels() {
	if ( banglablocks_is_english() ) {
		return array(
			'day'        => 'Days',
			'hour'       => 'Hours',
			'minute'     => 'Minutes',
			'second'     => 'Seconds',
			'ended'      => 'Offer ended!',
			'copy'       => 'Copy',
			'copied'     => 'Copied!',
			'wa_label'   => 'Message on WhatsApp',
			'demo_btn'   => 'Test the Popup',
			'close'      => 'Close',
			'bn_digits'  => false,
		);
	}
	return array(
		'day'        => 'দিন',
		'hour'       => 'ঘণ্টা',
		'minute'     => 'মিনিট',
		'second'     => 'সেকেন্ড',
		'ended'      => 'অফার শেষ!',
		'copy'       => 'কপি করুন',
		'copied'     => 'কপি হয়েছে!',
		'wa_label'   => 'WhatsApp-এ মেসেজ করুন',
		'demo_btn'   => 'পপআপ টেস্ট করুন',
		'close'      => 'বন্ধ করুন',
		'bn_digits'  => true,
	);
}

/**
 * Settings page.
 */
function banglablocks_add_settings_page() {
	add_options_page(
		__( 'BanglaBlocks Popup', 'banglablocks' ),
		__( 'BanglaBlocks', 'banglablocks' ),
		'manage_options',
		'banglablocks',
		'banglablocks_render_settings_page'
	);
}
add_action( 'admin_menu', 'banglablocks_add_settings_page' );
add_action( 'admin_enqueue_scripts', 'banglablocks_admin_assets' );

/**
 * Live-preview assets on the BanglaBlocks settings screen.
 */
function banglablocks_admin_assets( $hook ) {
	if ( 'settings_page_banglablocks' !== $hook ) {
		return;
	}
	wp_enqueue_style( 'banglablocks-popup', plugins_url( 'assets/popup.css', __FILE__ ), array(), BANGLABLOCKS_VERSION );
	wp_enqueue_style( 'banglablocks-admin', plugins_url( 'assets/admin.css', __FILE__ ), array(), BANGLABLOCKS_VERSION );
	wp_enqueue_script( 'banglablocks-admin', plugins_url( 'assets/admin.js', __FILE__ ), array(), BANGLABLOCKS_VERSION, true );
}

function banglablocks_register_settings() {
	register_setting(
		'banglablocks_group',
		'banglablocks_settings',
		array( 'sanitize_callback' => 'banglablocks_sanitize_settings' )
	);
}
add_action( 'admin_init', 'banglablocks_register_settings' );

function banglablocks_sanitize_settings( $input ) {
	$defaults = banglablocks_default_settings();
	$out      = array();
	$out['enabled']     = empty( $input['enabled'] ) ? 0 : 1;
	$out['headline']    = sanitize_text_field( $input['headline'] ?? $defaults['headline'] );
	$out['text']        = sanitize_textarea_field( $input['text'] ?? $defaults['text'] );
	$out['button_text'] = sanitize_text_field( $input['button_text'] ?? $defaults['button_text'] );
	$out['headline_en']    = sanitize_text_field( $input['headline_en'] ?? '' );
	$out['text_en']        = sanitize_textarea_field( $input['text_en'] ?? '' );
	$out['button_text_en'] = sanitize_text_field( $input['button_text_en'] ?? '' );
	$out['whatsapp']    = preg_replace( '/[^0-9]/', '', (string) ( $input['whatsapp'] ?? '' ) );
	$out['delay']       = max( 0, min( 120, absint( $input['delay'] ?? $defaults['delay'] ) ) );
	$out['max_per_day'] = max( 0, min( 50, absint( $input['max_per_day'] ?? $defaults['max_per_day'] ) ) );
	$out['trigger']       = in_array( $input['trigger'] ?? '', array( 'delay', 'scroll', 'exit' ), true ) ? $input['trigger'] : 'delay';
	$out['scroll_pct']    = max( 1, min( 100, absint( $input['scroll_pct'] ?? $defaults['scroll_pct'] ) ) );
	$out['rule_logic']    = in_array( $input['rule_logic'] ?? '', array( 'or', 'and' ), true ) ? $input['rule_logic'] : 'or';
	foreach ( array( 'r_delay', 'r_scroll', 'r_exit', 'r_views', 'r_idle', 'r_click' ) as $rk ) {
		$out[ $rk ] = empty( $input[ $rk ] ) ? 0 : 1;
	}
	if ( ! $out['r_delay'] && ! $out['r_scroll'] && ! $out['r_exit'] && ! $out['r_views'] && ! $out['r_idle'] && ! $out['r_click'] ) {
		$out['r_delay'] = 1;
	}
	$out['views_count']    = max( 1, min( 20, absint( $input['views_count'] ?? $defaults['views_count'] ) ) );
	$out['idle_secs']      = max( 5, min( 600, absint( $input['idle_secs'] ?? $defaults['idle_secs'] ) ) );
	$out['click_selector'] = sanitize_text_field( $input['click_selector'] ?? '' );
	$out['device']         = in_array( $input['device'] ?? '', array( 'all', 'mobile', 'desktop' ), true ) ? $input['device'] : 'all';
	$out['url_contains']   = sanitize_text_field( $input['url_contains'] ?? '' );
	$out['countdown_end'] = sanitize_text_field( $input['countdown_end'] ?? '' );
	$out['coupon']        = sanitize_text_field( $input['coupon'] ?? '' );
	$out['show_on']       = in_array( $input['show_on'] ?? '', array( 'all', 'home', 'shop' ), true ) ? $input['show_on'] : 'all';
	$out['wa_float']      = empty( $input['wa_float'] ) ? 0 : 1;
	$out['design_layout'] = in_array( $input['design_layout'] ?? '', array( 'center', 'bar', 'corner' ), true ) ? $input['design_layout'] : 'center';
	foreach ( array( 'bg1', 'bg2', 'text_color', 'btn_color', 'btn_text_color' ) as $ck ) {
		$hex = sanitize_hex_color( $input[ $ck ] ?? '' );
		$out[ $ck ] = $hex ? $hex : $defaults[ $ck ];
	}
	$out['bg_gradient'] = empty( $input['bg_gradient'] ) ? 0 : 1;
	$out['radius']      = max( 0, min( 40, absint( $input['radius'] ?? $defaults['radius'] ) ) );
	$out['icon']        = in_array( $input['icon'] ?? '', array( 'none', 'tag', 'gift', 'bolt', 'heart', 'star', 'percent' ), true ) ? $input['icon'] : 'tag';
	$out['animation']   = in_array( $input['animation'] ?? '', array( 'fade', 'zoom', 'slide' ), true ) ? $input['animation'] : 'zoom';
	$out['effect']      = in_array( $input['effect'] ?? '', array( 'none', 'confetti', 'stars', 'snow' ), true ) ? $input['effect'] : 'none';
	return $out;
}

function banglablocks_render_settings_page() {
	$s = banglablocks_get_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'BanglaBlocks — অফার পপআপ সেটিংস', 'banglablocks' ); ?></h1>
		<p><?php esc_html_e( 'টেমপ্লেট পাবেন এডিটরে: ব্লক যোগ করুন → Patterns → BanglaBlocks। নিচে পপআপ সেট করুন।', 'banglablocks' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'banglablocks_group' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'পপআপ চালু করুন', 'banglablocks' ); ?></th>
					<td><label><input type="checkbox" name="banglablocks_settings[enabled]" value="1" <?php checked( $s['enabled'], 1 ); ?>> <?php esc_html_e( 'সাইটে অফার পপআপ দেখান', 'banglablocks' ); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-headline"><?php esc_html_e( 'হেডলাইন', 'banglablocks' ); ?></label></th>
					<td><input id="bb-headline" class="regular-text" type="text" name="banglablocks_settings[headline]" value="<?php echo esc_attr( $s['headline'] ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-text"><?php esc_html_e( 'বিবরণ', 'banglablocks' ); ?></label></th>
					<td><textarea id="bb-text" class="large-text" rows="3" name="banglablocks_settings[text]"><?php echo esc_textarea( $s['text'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-button"><?php esc_html_e( 'বাটনের লেখা', 'banglablocks' ); ?></label></th>
					<td><input id="bb-button" class="regular-text" type="text" name="banglablocks_settings[button_text]" value="<?php echo esc_attr( $s['button_text'] ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-headline-en"><?php esc_html_e( 'Headline (English)', 'banglablocks' ); ?></label></th>
					<td><input id="bb-headline-en" class="regular-text" type="text" name="banglablocks_settings[headline_en]" value="<?php echo esc_attr( $s['headline_en'] ); ?>">
					<p class="description"><?php esc_html_e( 'ইংরেজি ভিজিটরদের জন্য পপআপের লেখা (Polylang/WPML সাইটে)। খালি রাখলে উপরের বাংলা লেখাই দেখাবে।', 'banglablocks' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-text-en"><?php esc_html_e( 'Text (English)', 'banglablocks' ); ?></label></th>
					<td><textarea id="bb-text-en" class="large-text" rows="3" name="banglablocks_settings[text_en]"><?php echo esc_textarea( $s['text_en'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-button-en"><?php esc_html_e( 'Button text (English)', 'banglablocks' ); ?></label></th>
					<td><input id="bb-button-en" class="regular-text" type="text" name="banglablocks_settings[button_text_en]" value="<?php echo esc_attr( $s['button_text_en'] ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-wa"><?php esc_html_e( 'WhatsApp নম্বর', 'banglablocks' ); ?></label></th>
					<td><input id="bb-wa" class="regular-text" type="text" name="banglablocks_settings[whatsapp]" value="<?php echo esc_attr( $s['whatsapp'] ); ?>" placeholder="8801XXXXXXXXX">
					<p class="description"><?php esc_html_e( 'দেশের কোডসহ নম্বর দিন (যেমন 8801306968286)। বাটনে ক্লিক করলে এই নম্বরে WhatsApp খুলবে।', 'banglablocks' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-delay"><?php esc_html_e( 'কত সেকেন্ড পরে দেখাবে', 'banglablocks' ); ?></label></th>
					<td><input id="bb-delay" class="small-text" type="number" min="0" max="120" name="banglablocks_settings[delay]" value="<?php echo esc_attr( $s['delay'] ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-max"><?php esc_html_e( 'দিনে কতবার দেখাবে', 'banglablocks' ); ?></label></th>
					<td><input id="bb-max" class="small-text" type="number" min="0" max="50" name="banglablocks_settings[max_per_day]" value="<?php echo esc_attr( $s['max_per_day'] ); ?>">
					<p class="description"><?php esc_html_e( 'একজন ভিজিটরকে দিনে সর্বোচ্চ কতবার পপআপ দেখাবেন। ১ = দিনে একবার, ০ = প্রতিবার (সীমা নেই)।', 'banglablocks' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'পপআপ ট্রিগার নিয়ম', 'banglablocks' ); ?></th>
					<td>
						<label><input type="checkbox" name="banglablocks_settings[r_delay]" value="1" <?php checked( $s['r_delay'], 1 ); ?>> <?php esc_html_e( 'সময় পরে', 'banglablocks' ); ?></label>
						(<?php esc_html_e( 'উপরের ডিলে', 'banglablocks' ); ?> <?php echo esc_html( $s['delay'] ); ?> <?php esc_html_e( 'সেকেন্ড', 'banglablocks' ); ?>)<br>
						<label><input type="checkbox" name="banglablocks_settings[r_scroll]" value="1" <?php checked( $s['r_scroll'], 1 ); ?>> <?php esc_html_e( 'স্ক্রল করলে', 'banglablocks' ); ?></label>
						<input class="small-text" type="number" min="1" max="100" name="banglablocks_settings[scroll_pct]" value="<?php echo esc_attr( $s['scroll_pct'] ); ?>"> %<br>
						<label><input type="checkbox" name="banglablocks_settings[r_exit]" value="1" <?php checked( $s['r_exit'], 1 ); ?>> <?php esc_html_e( 'পেজ ছাড়তে গেলে (Exit Intent)', 'banglablocks' ); ?></label><br>
						<label><input type="checkbox" name="banglablocks_settings[r_views]" value="1" <?php checked( $s['r_views'], 1 ); ?>> <?php esc_html_e( 'কয়েকটি পেজ দেখার পর', 'banglablocks' ); ?></label>
						<input class="small-text" type="number" min="1" max="20" name="banglablocks_settings[views_count]" value="<?php echo esc_attr( $s['views_count'] ); ?>"> <?php esc_html_e( 'পেজ', 'banglablocks' ); ?><br>
						<label><input type="checkbox" name="banglablocks_settings[r_idle]" value="1" <?php checked( $s['r_idle'], 1 ); ?>> <?php esc_html_e( 'নিষ্ক্রিয় থাকলে', 'banglablocks' ); ?></label>
						<input class="small-text" type="number" min="5" max="600" name="banglablocks_settings[idle_secs]" value="<?php echo esc_attr( $s['idle_secs'] ); ?>"> <?php esc_html_e( 'সেকেন্ড', 'banglablocks' ); ?><br>
						<label><input type="checkbox" name="banglablocks_settings[r_click]" value="1" <?php checked( $s['r_click'], 1 ); ?>> <?php esc_html_e( 'নির্দিষ্ট বাটন/লিংকে ক্লিক করলে', 'banglablocks' ); ?></label>
						<input class="regular-text" type="text" name="banglablocks_settings[click_selector]" value="<?php echo esc_attr( $s['click_selector'] ); ?>" placeholder=".offer-button">
						<p class="description"><?php esc_html_e( 'একাধিক নিয়ম চালু রাখা যায়। ক্লিক নিয়মের জন্য CSS সিলেক্টর দিন (যেমন .offer-button বা #buy-now)।', 'banglablocks' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-logic"><?php esc_html_e( 'নিয়মের যুক্তি', 'banglablocks' ); ?></label></th>
					<td><select id="bb-logic" name="banglablocks_settings[rule_logic]">
						<option value="or" <?php selected( $s['rule_logic'], 'or' ); ?>><?php esc_html_e( 'যেকোনো একটি নিয়ম মিললেই দেখাও (OR)', 'banglablocks' ); ?></option>
						<option value="and" <?php selected( $s['rule_logic'], 'and' ); ?>><?php esc_html_e( 'সব নিয়ম মিললে দেখাও (AND)', 'banglablocks' ); ?></option>
					</select></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-device"><?php esc_html_e( 'ডিভাইস', 'banglablocks' ); ?></label></th>
					<td><select id="bb-device" name="banglablocks_settings[device]">
						<option value="all" <?php selected( $s['device'], 'all' ); ?>><?php esc_html_e( 'সব ডিভাইস', 'banglablocks' ); ?></option>
						<option value="mobile" <?php selected( $s['device'], 'mobile' ); ?>><?php esc_html_e( 'শুধু মোবাইল', 'banglablocks' ); ?></option>
						<option value="desktop" <?php selected( $s['device'], 'desktop' ); ?>><?php esc_html_e( 'শুধু ডেস্কটপ', 'banglablocks' ); ?></option>
					</select></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-url"><?php esc_html_e( 'URL-এ থাকলে দেখাও', 'banglablocks' ); ?></label></th>
					<td><input id="bb-url" class="regular-text" type="text" name="banglablocks_settings[url_contains]" value="<?php echo esc_attr( $s['url_contains'] ); ?>" placeholder="/shop/">
					<p class="description"><?php esc_html_e( 'খালি রাখলে সব URL-এ। উদাহরণ: /product/ দিলে শুধু প্রোডাক্ট পেজে।', 'banglablocks' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-countdown"><?php esc_html_e( 'অফার শেষের সময় (কাউন্টডাউন)', 'banglablocks' ); ?></label></th>
					<td><input id="bb-countdown" type="datetime-local" name="banglablocks_settings[countdown_end]" value="<?php echo esc_attr( $s['countdown_end'] ); ?>">
					<p class="description"><?php esc_html_e( 'খালি রাখলে কাউন্টডাউন দেখাবে না।', 'banglablocks' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-coupon"><?php esc_html_e( 'কুপন কোড', 'banglablocks' ); ?></label></th>
					<td><input id="bb-coupon" class="regular-text" type="text" name="banglablocks_settings[coupon]" value="<?php echo esc_attr( $s['coupon'] ); ?>" placeholder="EID30">
					<p class="description"><?php esc_html_e( 'দিলে পপআপে কুপন কোড ও কপি বাটন দেখাবে।', 'banglablocks' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-showon"><?php esc_html_e( 'কোথায় দেখাবে', 'banglablocks' ); ?></label></th>
					<td><select id="bb-showon" name="banglablocks_settings[show_on]">
						<option value="all" <?php selected( $s['show_on'], 'all' ); ?>><?php esc_html_e( 'সব পেজে', 'banglablocks' ); ?></option>
						<option value="home" <?php selected( $s['show_on'], 'home' ); ?>><?php esc_html_e( 'শুধু হোমপেজে', 'banglablocks' ); ?></option>
						<option value="shop" <?php selected( $s['show_on'], 'shop' ); ?>><?php esc_html_e( 'শুধু শপ/প্রোডাক্ট পেজে (WooCommerce)', 'banglablocks' ); ?></option>
					</select></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'ভাসমান WhatsApp বাটন', 'banglablocks' ); ?></th>
					<td><label><input type="checkbox" name="banglablocks_settings[wa_float]" value="1" <?php checked( $s['wa_float'], 1 ); ?>> <?php esc_html_e( 'সব পেজে নিচে WhatsApp বাটন দেখান', 'banglablocks' ); ?></label></td>
				</tr>
				<tr><th colspan="2"><h2 style="margin:8px 0 0"><?php esc_html_e( 'পপআপ ডিজাইন', 'banglablocks' ); ?></h2></th></tr>
				<tr>
					<th scope="row"><label for="bb-preset"><?php esc_html_e( 'রেডিমেড ডিজাইন (প্রিসেট)', 'banglablocks' ); ?></label></th>
					<td><select id="bb-preset">
						<option value=""><?php esc_html_e( '— নিজে সাজান —', 'banglablocks' ); ?></option>
						<option value="eid"><?php esc_html_e( 'ঈদ স্পেশাল', 'banglablocks' ); ?></option>
						<option value="boishakh"><?php esc_html_e( 'পহেলা বৈশাখ', 'banglablocks' ); ?></option>
						<option value="flash"><?php esc_html_e( 'ফ্ল্যাশ সেল', 'banglablocks' ); ?></option>
						<option value="minimal"><?php esc_html_e( 'সাধারণ মিনিমাল', 'banglablocks' ); ?></option>
					</select>
					<p class="description"><?php esc_html_e( 'প্রিসেট বাছলে রঙ ও ইফেক্ট নিজে বসে যাবে — পরে বদলাতেও পারবেন।', 'banglablocks' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-layout"><?php esc_html_e( 'পপআপের ধরন', 'banglablocks' ); ?></label></th>
					<td><select id="bb-layout" name="banglablocks_settings[design_layout]">
						<option value="center" <?php selected( $s['design_layout'], 'center' ); ?>><?php esc_html_e( 'মাঝখানে কার্ড', 'banglablocks' ); ?></option>
						<option value="bar" <?php selected( $s['design_layout'], 'bar' ); ?>><?php esc_html_e( 'নিচে বার', 'banglablocks' ); ?></option>
						<option value="corner" <?php selected( $s['design_layout'], 'corner' ); ?>><?php esc_html_e( 'কোণে স্লাইড-ইন', 'banglablocks' ); ?></option>
					</select></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'ব্যাকগ্রাউন্ড রঙ', 'banglablocks' ); ?></th>
					<td><input type="color" id="bb-bg1" name="banglablocks_settings[bg1]" value="<?php echo esc_attr( $s['bg1'] ); ?>">
					<input type="color" id="bb-bg2" name="banglablocks_settings[bg2]" value="<?php echo esc_attr( $s['bg2'] ); ?>">
					<label><input type="checkbox" id="bb-grad" name="banglablocks_settings[bg_gradient]" value="1" <?php checked( $s['bg_gradient'], 1 ); ?>> <?php esc_html_e( 'গ্রেডিয়েন্ট (দুই রঙ মেশানো)', 'banglablocks' ); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'লেখা ও বাটনের রঙ', 'banglablocks' ); ?></th>
					<td><?php esc_html_e( 'লেখা', 'banglablocks' ); ?> <input type="color" id="bb-text" name="banglablocks_settings[text_color]" value="<?php echo esc_attr( $s['text_color'] ); ?>">
					<?php esc_html_e( 'বাটন', 'banglablocks' ); ?> <input type="color" id="bb-btn" name="banglablocks_settings[btn_color]" value="<?php echo esc_attr( $s['btn_color'] ); ?>">
					<?php esc_html_e( 'বাটনের লেখা', 'banglablocks' ); ?> <input type="color" id="bb-btntext" name="banglablocks_settings[btn_text_color]" value="<?php echo esc_attr( $s['btn_text_color'] ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-radius"><?php esc_html_e( 'কোণার গোলভাব', 'banglablocks' ); ?></label></th>
					<td><input id="bb-radius" type="range" min="0" max="40" name="banglablocks_settings[radius]" value="<?php echo esc_attr( $s['radius'] ); ?>"> <span id="bb-radius-val"><?php echo esc_html( $s['radius'] ); ?>px</span></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-icon"><?php esc_html_e( 'আইকন', 'banglablocks' ); ?></label></th>
					<td><select id="bb-icon" name="banglablocks_settings[icon]">
						<option value="none" <?php selected( $s['icon'], 'none' ); ?>><?php esc_html_e( 'নেই', 'banglablocks' ); ?></option>
						<option value="tag" <?php selected( $s['icon'], 'tag' ); ?>><?php esc_html_e( 'প্রাইস ট্যাগ', 'banglablocks' ); ?></option>
						<option value="gift" <?php selected( $s['icon'], 'gift' ); ?>><?php esc_html_e( 'উপহার', 'banglablocks' ); ?></option>
						<option value="bolt" <?php selected( $s['icon'], 'bolt' ); ?>><?php esc_html_e( 'বজ্র (ফ্ল্যাশ)', 'banglablocks' ); ?></option>
						<option value="heart" <?php selected( $s['icon'], 'heart' ); ?>><?php esc_html_e( 'হার্ট', 'banglablocks' ); ?></option>
						<option value="star" <?php selected( $s['icon'], 'star' ); ?>><?php esc_html_e( 'তারা', 'banglablocks' ); ?></option>
						<option value="percent" <?php selected( $s['icon'], 'percent' ); ?>><?php esc_html_e( 'শতাংশ %', 'banglablocks' ); ?></option>
					</select></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-anim"><?php esc_html_e( 'আসার অ্যানিমেশন', 'banglablocks' ); ?></label></th>
					<td><select id="bb-anim" name="banglablocks_settings[animation]">
						<option value="fade" <?php selected( $s['animation'], 'fade' ); ?>><?php esc_html_e( 'ফেড', 'banglablocks' ); ?></option>
						<option value="zoom" <?php selected( $s['animation'], 'zoom' ); ?>><?php esc_html_e( 'জুম', 'banglablocks' ); ?></option>
						<option value="slide" <?php selected( $s['animation'], 'slide' ); ?>><?php esc_html_e( 'নিচ থেকে স্লাইড', 'banglablocks' ); ?></option>
					</select></td>
				</tr>
				<tr>
					<th scope="row"><label for="bb-effect"><?php esc_html_e( 'উৎসবের ইফেক্ট', 'banglablocks' ); ?></label></th>
					<td><select id="bb-effect" name="banglablocks_settings[effect]">
						<option value="none" <?php selected( $s['effect'], 'none' ); ?>><?php esc_html_e( 'নেই', 'banglablocks' ); ?></option>
						<option value="confetti" <?php selected( $s['effect'], 'confetti' ); ?>><?php esc_html_e( 'কনফেটি', 'banglablocks' ); ?></option>
						<option value="stars" <?php selected( $s['effect'], 'stars' ); ?>><?php esc_html_e( 'চাঁদ-তারা (ঈদ)', 'banglablocks' ); ?></option>
						<option value="snow" <?php selected( $s['effect'], 'snow' ); ?>><?php esc_html_e( 'তুষারপাত (শীত)', 'banglablocks' ); ?></option>
					</select></td>
				</tr>
			</table>
			<div class="bb-preview-wrap">
				<h2><?php esc_html_e( 'লাইভ প্রিভিউ', 'banglablocks' ); ?></h2>
				<p>
					<button type="button" class="button" id="bb-prev-desktop"><?php esc_html_e( 'ডেস্কটপ', 'banglablocks' ); ?></button>
					<button type="button" class="button" id="bb-prev-mobile"><?php esc_html_e( 'মোবাইল', 'banglablocks' ); ?></button>
					<button type="button" class="button" id="bb-prev-replay"><?php esc_html_e( 'অ্যানিমেশন আবার দেখুন', 'banglablocks' ); ?></button>
				</p>
				<div id="bb-preview-stage" class="bb-preview-stage">
					<div id="bb-preview-popup"></div>
				</div>
				<p class="description"><?php esc_html_e( 'সেটিংস বদলালেই প্রিভিউ সঙ্গে সঙ্গে বদলাবে — সেভ করার আগেই দেখে নিন।', 'banglablocks' ); ?></p>
			</div>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}


/**
 * Whether the popup should render on the current page.
 */
function banglablocks_popup_allowed_here( $s ) {
	if ( empty( $s['enabled'] ) ) {
		return false;
	}
	if ( isset( $_GET['bb_demo'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only demo flag.
		return true;
	}
	if ( 'home' === $s['show_on'] ) {
		return is_front_page();
	}
	if ( 'shop' === $s['show_on'] ) {
		return function_exists( 'is_shop' ) && ( is_shop() || is_product() || is_product_category() );
	}
	return true;
}

/**
 * Frontend popup assets + markup.
 */
function banglablocks_enqueue_popup() {
	$s = banglablocks_localized_settings();
	if ( is_admin() || ( ! banglablocks_popup_allowed_here( $s ) && empty( $s['wa_float'] ) ) ) {
		return;
	}
	wp_enqueue_style( 'banglablocks-popup', BANGLABLOCKS_URL . 'assets/popup.css', array(), BANGLABLOCKS_VERSION );
	wp_enqueue_script( 'banglablocks-popup', BANGLABLOCKS_URL . 'assets/popup.js', array(), BANGLABLOCKS_VERSION, true );
	wp_localize_script(
		'banglablocks-popup',
		'banglaBlocksPopup',
		array(
			'delay'    => (int) $s['delay'],
			'maxPerDay' => (int) $s['max_per_day'],
			'demoMode'  => isset( $_GET['bb_demo'] ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only demo flag.
			'trigger'   => $s['trigger'],
			'scrollPct' => (int) $s['scroll_pct'],
			'countdown' => $s['countdown_end'] ? ( new DateTime( $s['countdown_end'], wp_timezone() ) )->getTimestamp() * 1000 : 0,
			'effect'    => $s['effect'],
			'logic'     => $s['rule_logic'],
			'rules'     => array(
				'delay'  => (bool) $s['r_delay'],
				'scroll' => (bool) $s['r_scroll'],
				'exit'   => (bool) $s['r_exit'],
				'views'  => (bool) $s['r_views'],
				'idle'   => (bool) $s['r_idle'],
				'click'  => (bool) $s['r_click'],
			),
			'viewsCount' => (int) $s['views_count'],
			'idleSecs'   => (int) $s['idle_secs'],
			'clickSelector' => $s['click_selector'],
			'device'     => $s['device'],
			'urlContains' => $s['url_contains'],
			'lang'       => banglablocks_current_lang(),
			'labels'     => banglablocks_ui_labels(),
		)
	);
}
// Keep the popup script out of JS combine/delay optimizers (e.g. LiteSpeed Guest Mode) so triggers fire for visitors.
add_filter( 'script_loader_tag', function ( $tag, $handle ) {
	if ( 'banglablocks-popup' === $handle ) {
		$tag = str_replace( '<script ', '<script data-no-optimize="1" data-no-minify="1" data-no-defer="1" data-no-delay="1" ', $tag );
	}
	return $tag;
}, 10, 2 );

add_action( 'wp_enqueue_scripts', 'banglablocks_enqueue_popup' );

function banglablocks_render_popup() {
	$s = banglablocks_localized_settings();
	$labels = banglablocks_ui_labels();
	if ( ! banglablocks_popup_allowed_here( $s ) ) {
		return;
	}
	$wa_link = $s['whatsapp'] ? 'https://wa.me/' . $s['whatsapp'] : '';
	$bg      = $s['bg_gradient'] ? 'linear-gradient(135deg,' . $s['bg1'] . ',' . $s['bg2'] . ')' : $s['bg1'];
	$style   = '--bb-bg:' . $bg . ';--bb-text:' . $s['text_color'] . ';--bb-btn:' . $s['btn_color'] . ';--bb-btn-text:' . $s['btn_text_color'] . ';--bb-radius:' . (int) $s['radius'] . 'px';
	$icons   = array(
		'tag'     => '<path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".6" fill="currentColor"/>',
		'gift'    => '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5C11 3 12 8 12 8s1-5 4.5-5a2.5 2.5 0 0 1 0 5"/>',
		'bolt'    => '<path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"/>',
		'heart'   => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7z"/>',
		'star'    => '<path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"/>',
		'percent' => '<path d="M19 5 5 19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>',
	);
	$icon_svg = '';
	if ( isset( $icons[ $s['icon'] ] ) ) {
		$icon_svg = '<svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[ $s['icon'] ] . '</svg>';
	}
	?>
	<div id="banglablocks-popup" class="bb-popup"<?php echo isset( $_GET['bb_demo'] ) ? '' : ' hidden'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- demo flag only. ?> role="dialog" aria-modal="true" aria-labelledby="bb-popup-title" data-bb-countdown-end="<?php echo esc_attr( banglablocks_countdown_end_ms() ); ?>">
		<div class="bb-popup__backdrop" data-bb-close></div>
		<div class="bb-popup__card bb-layout-<?php echo esc_attr( $s['design_layout'] ); ?> bb-anim-<?php echo esc_attr( $s['animation'] ); ?>" style="<?php echo esc_attr( $style ); ?>">
			<?php if ( 'none' !== $s['effect'] ) : ?><div class="bb-fx" data-bb-fx="<?php echo esc_attr( $s['effect'] ); ?>" aria-hidden="true"></div><?php endif; ?>
			<button type="button" class="bb-popup__close" data-bb-close aria-label="<?php echo esc_attr( $labels['close'] ); ?>">&times;</button>
			<?php if ( $icon_svg ) : ?><div class="bb-popup__icon"><?php echo $icon_svg; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></div><?php endif; ?>
			<h2 id="bb-popup-title" class="bb-popup__title"><?php echo esc_html( $s['headline'] ); ?></h2>
			<p class="bb-popup__text"><?php echo esc_html( $s['text'] ); ?></p>
			<?php if ( ! empty( $s['countdown_end'] ) ) : ?>
				<div class="bb-popup__countdown" id="bb-countdown" aria-live="polite"></div>
			<?php endif; ?>
			<?php if ( ! empty( $s['coupon'] ) ) : ?>
				<div class="bb-popup__coupon">
					<code id="bb-coupon-code"><?php echo esc_html( $s['coupon'] ); ?></code>
					<button type="button" class="bb-popup__copy" data-bb-copy><?php echo esc_html( $labels['copy'] ); ?></button>
				</div>
			<?php endif; ?>
			<?php if ( $wa_link ) : ?>
				<a class="bb-popup__button" href="<?php echo esc_url( $wa_link ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $s['button_text'] ); ?></a>
			<?php endif; ?>
		</div>
	</div>
	<script data-no-optimize="1" data-no-minify="1">
	(function(){var p=document.getElementById('banglablocks-popup');if(!p)return;
	var L=<?php echo wp_json_encode( $labels ); ?>;
	function bn(n){return L.bn_digits?String(n).replace(/[0-9]/g,function(d){return '০১২৩৪৫৬৭৮৯'[d];}):String(n);}
	function pad(n){return (n<10?'0':'')+n;}
	var cd=document.getElementById('bb-countdown');
	var end=parseInt(p.getAttribute('data-bb-countdown-end')||'0',10);
	if(cd&&end>0){var tick=function(){var diff=end-Date.now();if(diff<=0){cd.textContent=L.ended;return;}var d=Math.floor(diff/86400000),h=Math.floor(diff%86400000/3600000),m=Math.floor(diff%3600000/60000),sec=Math.floor(diff%60000/1000);cd.innerHTML='<span>'+bn(pad(d))+'<small>'+L.day+'</small></span><span>'+bn(pad(h))+'<small>'+L.hour+'</small></span><span>'+bn(pad(m))+'<small>'+L.minute+'</small></span><span>'+bn(pad(sec))+'<small>'+L.second+'</small></span>';setTimeout(tick,1000);};tick();}
	p.querySelectorAll('[data-bb-close]').forEach(function(el){el.addEventListener('click',function(){p.hidden=true;});});
	var cb=p.querySelector('[data-bb-copy]');if(cb){cb.addEventListener('click',function(){var code=document.getElementById('bb-coupon-code');if(code&&navigator.clipboard){navigator.clipboard.writeText(code.textContent.trim());}cb.textContent=L.copied;});}
	})();
	</script>
	<?php
}

function banglablocks_countdown_end_ms() {
	$settings = banglablocks_get_settings();
	if ( empty( $settings['countdown_end'] ) ) {
		return 0;
	}
	$dt = new DateTime( $settings['countdown_end'], wp_timezone() );
	return $dt->getTimestamp() * 1000;
}

add_action( 'wp_footer', 'banglablocks_render_popup' );

/**
 * Floating WhatsApp button.
 */
function banglablocks_render_wa_float() {
	$s = banglablocks_get_settings();
	if ( empty( $s['wa_float'] ) || empty( $s['whatsapp'] ) ) {
		return;
	}
	printf(
		'<a class="bb-wa-float" href="%s" target="_blank" rel="noopener" aria-label="%s">%s</a>',
		esc_url( 'https://wa.me/' . $s['whatsapp'] ),
		esc_attr( banglablocks_ui_labels()['wa_label'] ),
		'<svg viewBox="0 0 32 32" width="28" height="28" fill="#fff" aria-hidden="true"><path d="M16 3C9.4 3 4 8.3 4 14.9c0 2.6.8 5 2.3 7L5 29l7.3-2.2c1.2.6 2.5.9 3.7.9 6.6 0 12-5.3 12-11.9C28 8.3 22.6 3 16 3zm5.9 16.9c-.3.8-1.6 1.6-2.2 1.6-.6.1-1.3.3-4.3-.9-3.6-1.4-5.9-5-6.1-5.3-.2-.2-1.4-1.9-1.4-3.6s.9-2.5 1.2-2.9c.3-.3.7-.4.9-.4h.7c.2 0 .5-.1.8.6l1.1 2.7c.1.2.2.5 0 .8l-.5.7-.5.6c-.2.2-.3.4-.1.7.2.3.8 1.4 1.8 2.2 1.2 1.1 2.3 1.5 2.6 1.6.3.2.5.1.7-.1l1-1.2c.2-.3.4-.2.7-.1l2.7 1.3c.3.2.5.2.6.4 0 .1 0 .7-.3 1.5z"/></svg>'
	);
}
add_action( 'wp_footer', 'banglablocks_render_wa_float' );

/**
 * [banglablocks_demo_button] — button that reloads the page in demo mode,
 * so visitors can test the popup regardless of the daily limit.
 */
function banglablocks_demo_button_shortcode() {
	$url = add_query_arg( 'bb_demo', '1' );
	return '<p style="text-align:center"><a href="' . esc_url( $url ) . '" style="display:inline-block;background:#16a34a;color:#fff;font-weight:700;font-size:18px;padding:14px 28px;border-radius:12px;text-decoration:none">' . esc_html( banglablocks_ui_labels()['demo_btn'] ) . '</a></p>';
}
add_shortcode( 'banglablocks_demo_button', 'banglablocks_demo_button_shortcode' );
