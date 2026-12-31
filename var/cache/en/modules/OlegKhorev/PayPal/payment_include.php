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
  exec_func: function(data) {
    if (strstr(data, "paypal.com")) {
      $(".checkout_popup").css("pointer-events", "none");
      $("body").append(data);
      document.paypalform.submit();
      alert("Please, wait while we are connecting you to PayPal");
    } else  {
      self.location = "/invoice/" + data + "/success";
    }
  }
});
</script>