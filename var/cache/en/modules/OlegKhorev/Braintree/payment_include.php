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
payment_modules.push({
  paymentid: <?php echo $payment_method['paymentid'];?>,
  before_checkout: function(data) {
    aload();
    $(".checkout_popup").css("pointer-events", "none");
    hostedFieldsInstance_obj.tokenize(function (err, payload) {
      if (err) {
        unload();
        func_disable_button($('#place_order button'), 1);
        $(".checkout_popup").css("pointer-events", "auto");
        alert(err.message);
        console.error(err);
        return;
      }

      braintree.threeDSecure.create(
        {
          authorization: client_token,
          version: 2,
        },
        function (createError, threeDSecure) {
          threeDSecure.on("lookup-complete", function (data, next) {
            // check lookup data
            next();
          });

          threeDSecure.verifyCard(
            {
              amount: $("#order_total").val(),
              nonce: payload.nonce,
              bin: payload.details.bin,
              // other fields such as billing address
            },
            function (verifyError, payload) {
              $(".checkout_popup").css("pointer-events", "auto");
              if (verifyError) {
                unload();
                func_disable_button($('#place_order button'), 1);
                alert(verifyError.message);
                if (
                  verifyError.code ===
                  "THREEDS_VERIFY_CARD_CANCELED_BY_MERCHANT "
                ) {
                  // flow was cancelled by merchant, 3ds info can be found in the payload
                  // for cancelVerifyCard
                }

                return;
              }

              if (
                "undefined" != typeof payload.verificationDetails &&
                payload.verificationDetails.liabilityShiftPossible ==
                  false &&
                payload.verificationDetails.liabilityShifted == false &&
                this.isAcceptNo3dSecure == false
              ) {
              }

              $("#payment-method-nonce").val(payload.nonce);
              $.ajax({
                type: "POST",
                url: "/checkout/place_order",
                data: $("#checkoutform").serialize(), // serializes the form's elements.
                success: function (data) {
                  func_disable_button($('#place_order button'), 1);
                  if (data == "Error") {
                    unload();
                    $(".checkout_popup").css("pointer-events", "auto");
                    $(".checkout_popup").css("pointer-events", "auto");
                    show_notice("Please, contact us.");
                  } else  if (data == "StripeError") {
                    $("#stripe_token").val("");
                    $("#payment-method-nonce").val("");
                    $(".checkout_popup").css("opacity", 1);
                    show_notice("There was error processing your credit card.");
                  } else  {
                    self.location = "/invoice/" + data + "/success";
                  }
                },
              });
            },
          );
        },
      );
    });
  }
});
</script>