<?php 
/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
?>
<script>
if (typeof configure_stripe !== 'function') {
  var stripe_key = '<?php echo $payment_method['param2'];?>';
  var stripe_lib,
      stripe_loaded = false;

  function configure_stripe() {
    if (stripe_loaded) return;

    stripe_loaded = true;
    $.ajax({
      url: "https://js.stripe.com/v3/",
      dataType: "script",
      success: function () {
        stripe_lib = Stripe(stripe_key);
      },
    });
  }

  functionsOnReadyQueue.push(() => configure_stripe());
}

payment_modules.push({
  paymentid: <?php echo $payment_method['paymentid'];?>,
  exec_func: function(data) {
    stripe_lib
      .redirectToCheckout({
        // Make the id field from the Checkout Session creation API response
        // available to this file, so you can provide it as parameter here
        // instead of the {{CHECKOUT_SESSION_ID}} placeholder.
        sessionId: data,
      })
      .then(function (result) {
        func_disable_button($('#place_order button'), 1);
        show_notice("Unable to redirect to Stripe");
        // If `redirectToCheckout` fails due to a browser or network
        // error, display the localized error message to your customer
        // using `result.error.message`.
      });

    alert("Please, wait we are connecting you to Stripe");
  }
});
</script>