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
var stripe_elements = [];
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
  init_func: function(data) {
		var elements = stripe_lib.elements();
		var elementStyles = {
			base: {
				fontSize: '16px',
				color: '#000',
				fontFamily: 'sans-serif',
			}
		};

    var elementClasses = {
      focus: 'focused',
      empty: 'empty',
      invalid: 'invalid',
		};

    var cardNumber = elements.create('cardNumber', {
      style: elementStyles,
      classes: elementClasses,
    });

    var cardExpiry = elements.create('cardExpiry', {
			style: elementStyles,
			classes: elementClasses,
		});

		cardExpiry.mount('#ex_date');
		var cardCvc = elements.create('cardCvc', {
			style: elementStyles,
			classes: elementClasses,
		});

    cardCvc.mount('#cv_code');
    cardNumber.mount('#card_number');

    stripe_elements = [cardNumber, cardExpiry, cardCvc];
  },
  before_checkout: function(data) {
   var clientSecret = $('#cc-info-stripe').attr('secret');
    stripe_lib.confirmCardPayment(clientSecret, {
      payment_method: {
        card: stripe_elements[0]
      }
    }).then(function(result) {
      if (result.error) {
        unload();
        alert('<b>Payment validation failed: '+result.error.message+'</b><br />Try to enter again or try another card.');
      } else  {
        if (result.paymentIntent.status === 'succeeded') {
          stripe_lib.retrievePaymentIntent(clientSecret).then(function(result) {
	      		$('#stripe_token').val(result.paymentIntent.id);
            $.ajax({
              type: "POST",
              url: '/checkout/place_order',
              data: $('#checkoutform').serialize(),
              success: function(data)
              {
                unload();
                if (data == "StripeError") {
                  $("#stripe_token").val("");
                  $("#payment-method-nonce").val("");
                  $(".checkout_popup").css("opacity", 1);
                  show_notice("There was error processing your credit card.");
                  return false;
                }

                var tmp = data.split('|');
                if (tmp[0] == 'E') {
                  alert(tmp[1]);
                  return false;
                }

                self.location = '/invoice/'+data+'/success';
              }
            });
          });
        }
      }
    });
  }
});
</script>