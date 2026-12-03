<?php
/**
 * Sign in / create account, in the design's layout (design-prototype/account.html).
 * Field names, nonces and hooks are WooCommerce's own (template version 9.9.0).
 *
 * @version 9.9.0
 */
defined( 'ABSPATH' ) || exit;

$kupe_register = 'yes' === get_option( 'woocommerce_enable_myaccount_registration' );
$kupe_arrow    = kupe_icon( 'arrow' );
$kupe_tick     = kupe_icon( 'check' );

do_action( 'woocommerce_before_customer_login_form' ); ?>

<div class="account" id="customer_login">
	<form class="form woocommerce-form woocommerce-form-login login" method="post" novalidate>
		<h2 class="h3">Sign in</h2>
		<?php do_action( 'woocommerce_login_form_start' ); ?>
		<div class="field"><label for="username">Email address</label><input id="username" name="username" type="text" required autocomplete="username" inputmode="email" value="<?php echo ( ! empty( $_POST['username'] ) && is_string( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; // phpcs:ignore ?>"></div>
		<div class="field"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"></div>
		<?php do_action( 'woocommerce_login_form' ); ?>
		<label class="check"><input name="rememberme" type="checkbox" id="rememberme" value="forever"> <span>Keep me signed in</span></label>
		<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
		<button class="btn btn--ink" type="submit" name="login" value="Log in" style="justify-self:start">Sign in <?php echo $kupe_arrow; // phpcs:ignore ?></button>
		<p class="hint"><a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" style="text-decoration:underline">Forgot your password?</a></p>
		<?php do_action( 'woocommerce_login_form_end' ); ?>
	</form>

	<?php if ( $kupe_register ) : ?>
	<form class="form woocommerce-form woocommerce-form-register register" method="post" <?php do_action( 'woocommerce_register_form_tag' ); ?>>
		<h2 class="h3">New to Kupe?</h2>
		<?php do_action( 'woocommerce_register_form_start' ); ?>
		<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
			<div class="field"><label for="reg_username">Username</label><input id="reg_username" name="username" type="text" required autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; // phpcs:ignore ?>"></div>
		<?php endif; ?>
		<p class="hint">Create an account with just your email.<?php echo 'no' === get_option( 'woocommerce_registration_generate_password' ) ? '' : ' We’ll send you a link to set your password.'; ?></p>
		<div class="field"><label for="reg_email">Email address</label><input id="reg_email" name="email" type="email" required autocomplete="email" inputmode="email" value="<?php echo ( ! empty( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; // phpcs:ignore ?>"></div>
		<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
			<div class="field"><label for="reg_password">Password</label><input id="reg_password" name="password" type="password" required autocomplete="new-password"></div>
		<?php endif; ?>
		<?php do_action( 'woocommerce_register_form' ); ?>
		<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
		<button class="btn btn--ghost" type="submit" name="register" value="Register" style="justify-self:start">Create account</button>
		<ul class="ticks account__perks">
			<li><?php echo $kupe_tick; // phpcs:ignore ?><span>Track every order in one place</span></li>
			<li><?php echo $kupe_tick; // phpcs:ignore ?><span>Faster checkout with saved details</span></li>
			<li><?php echo $kupe_tick; // phpcs:ignore ?><span>First to hear about sales</span></li>
		</ul>
		<?php do_action( 'woocommerce_register_form_end' ); ?>
	</form>
	<?php endif; ?>
</div>

<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
