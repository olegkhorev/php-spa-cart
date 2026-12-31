/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
var register_form = [];
register_form["firstname"] = "{lng[Firstname]}";
register_form["lastname"] = "{lng[Lastname]}";
register_form["email"] = "{lng[E-mail]}";
register_form["password"] = "{lng[Password]}";

register_form["address"] = "{lng[Address]}";
register_form["city"] = "{lng[City]}";
register_form["zipcode"] = "{lng[Zip/Postal code]}";
register_form["phone"] = "{lng[Phone]}";

(function ($) {
  "use strict";
  $(document).ready(function () {
    if (page == "checkout") {
      checkout_actions();
      coupon_actions();
      checkout_changes();
      $("#place_order *").attr("disabled", true);
    }
  });
})($);

var payment_module = [];
function checkout_actions() {
  states_actions();
  if ($("#same_address").is(":checked")) {
    $(".billing_address input").prop("required", false);
    $(".billing_address input").attr("required", false);
    $(".billing_address input").removeProp("required");
    $(".billing_address input").removeAttr("required");
  } else {
    $(".billing_address input").prop("required", true);
  }

  $("#same_address")
    .unbind("change")
    .change(function () {
      if ($(this).is(":checked")) {
        $(".billing_address input").prop("required", false);
        $(".billing_address input").attr("required", false);
        $(".billing_address input").removeProp("required");
        $(".billing_address input").removeAttr("required");
      } else {
        $(".billing_address input").prop("required", true);
      }

      $(".billing_address").toggle();
    });

  $("#paymentid").unbind('change').change(function () {
    $('.payment-method-template').addClass('hidden');
    $('.payment-method-' + $(this).val()).removeClass('hidden');
    payment_module = [];
      for (x in payment_modules) {
        if (payment_modules[x].paymentid == $(this).val()) {
          payment_module = payment_modules[x];
          if (payment_module.init_func)
            payment_module.init_func();
        }
      }
  });

  $("#checkout_user_form")
    .unbind("submit")
    .on("submit", function (e) {
      e.preventDefault();
      var allgood = true;
      $("#checkout_user_form input").each(function () {
        var o = $(this);
        if (!o.val()) {
        }
      });

      if (!allgood) return false;

      func_disable_button($('#checkout_user_form button'));
      $.ajax({
        type: "POST",
        url: "/checkout/user_form",
        data: $("#checkout_user_form").serialize(),
        success: function (data) {
          func_disable_button($('#checkout_user_form button'), 1);
          if (data == "Email") {
            show_notice("{lng[Enterd email already registered for another user]}");
          } else {
            $("#place_order").animate({ opacity: 1 }, 200);
            $("#place_order *").attr("disabled", false);
            $("#place_order").html(data);
            init_translate();
            checkout_actions();
            $("html, body").animate(
              {
                scrollTop: $("#checkoutform").offset().top - 200,
              },
              500,
            );
//            if ($("#paymentid").val() == "2") $("#cc-info").show();
            mdl_elements();
            $("#paymentid").trigger('change');
          }
        },
      });

      return false;
    });

  $("#place_order button")
    .unbind("click")
    .on("click", function (e) {
      func_disable_button($('#place_order button'));
      aload();
      $(".checkout_popup").css("pointer-events", "none");
      if (payment_module && typeof payment_module.before_checkout === 'function') {
        $(".checkout_popup").css("pointer-events", "auto");
        payment_module.before_checkout();
        return false;
      }

      $.ajax({
        type: "POST",
        url: "/checkout/place_order",
        data: $("#checkoutform").serialize(),
        success: function (data) {
          if (data == 'PAYMENT_DISABLED') {
            $(".checkout_popup").css("pointer-events", "auto");
            func_disable_button($('#place_order button'), 1);
            show_notice("{lng[This payment method is disabled]}");
            return false;
          }

          if (data == "Error") {
            $(".checkout_popup").css("pointer-events", "auto");
            func_disable_button($('#place_order button'), 1);
            unload();
            show_notice("{lng[Please, contact us.]}");
            return false;
          }

          if (payment_module && typeof payment_module.exec_func === 'function') {
            $(".checkout_popup").css("pointer-events", "auto");
            payment_module.exec_func(data);
            return false;
          }

          self.location = "/invoice/" + data + "/success";
        }
      });
    });

  $(".apply_gc").unbind("click").on("click", function () {
    bc = false;
    var id = alert('<div class="coupon_screen"></div>', 1, "", "coupon_alert");
    $(".coupon_screen").html(
      '<h3>{lng[Please, enter your gift certificate]}</h3><div class="group"><input type="text" size="30" required /><span class="highlight"></span><span class="bar"></span><label>{lng[Enter your Gift Card code here]}</label></div><div class="coupon-error"></div><button>{lng[Apply]}</button><br/><br/>',
    );
    $(".coupon_screen input").on("keyup", function () {
      $(".coupon-error").hide();
    });

    mdl_elements();
    $(".coupon_screen button").on("click", function () {
      if (!$(".coupon_screen input").val()) {
        func_highlight($(".coupon_screen input"));
        return false;
      }

      func_disable_button($('.coupon_screen button'));
      $.ajax({ url: "/checkout?gc=" + $(".coupon_screen input").val() }).done(
        function (r) {
          func_disable_button($('.coupon_screen button'), 1);
          if (r == "S") {
            $(".coupon_alert").remove();
            refresh_coupon();
          } else {
            $(".coupon-error").html(r);
            $(".coupon-error").show();
          }
        },
      );
    });
  });

  $(".apply_coupon").unbind("click").on("click", function () {
    bc = false;
    var id = alert('<div class="coupon_screen"></div>', 1, "", "coupon_alert");
    $(".coupon_screen").html(
      '<h3>{lng[Please, enter your discount coupon]}</h3><div class="group"><input type="text" size="30" required /><span class="highlight"></span><span class="bar"></span><label>{lng[Enter your coupon code here]}</label></div><div class="coupon-error"></div><button>{lng[Apply]}</button><br/><br/>',
    );
    $(".coupon_screen input").on("keyup", function () {
      $(".coupon-error").hide();
    });

    mdl_elements();
    $(".coupon_screen button").on("click", function () {
      if (!$(".coupon_screen input").val()) {
        func_highlight($(".coupon_screen input"));
        return false;
      }

      func_disable_button($('.coupon_screen button'));
      $.ajax({
        url: "/checkout?coupon=" + $(".coupon_screen input").val(),
      }).done(function (r) {
        func_disable_button($('.coupon_screen button'), 1);
        if (r == "S") {
          $(".coupon_alert").remove();
          refresh_coupon();
        } else {
          $(".coupon-error").html(r);
          $(".coupon-error").show();
        }
      });
    });
  });

  $("#local_pickup").change(function () {
    if ($(this).is(":checked")) {
      recalculate_shipping("L");
    } else {
      recalculate_shipping($('[name="shippingid"]').val());
    }
  });
}

function recalculate_shipping(shippingid) {
  $("#place_order").animate({ opacity: 0.6 }, 50);
  $("#place_order *").attr("disabled", true);
  $.ajax({
    type: "POST",
    url: "/checkout?shippingid=" + shippingid,
    success: function (data) {
      $("#place_order").animate({ opacity: 1 }, 200);
      $("#place_order *").attr("disabled", false);
      $("#place_order").html(data);
      checkout_actions();
      $("#paymentid").trigger("change");
    },
  });
}

function checkout_changes() {
  $("#checkout_user_form input").on("paste change keyup click", function () {
    $("#place_order *").attr("disabled", true);
    $("#place_order").css("opacity", 0.3);
  });

  $("#checkout_user_form select").change(function () {
    $("#place_order *").attr("disabled", true);
    $("#place_order").css("opacity", 0.3);
  });
}

function coupon_actions() {
  $(".remove_coupon").unbind("click").on("click", function () {
    $.ajax({ url: "/checkout/remove_coupon" }).done(function () {
      refresh_coupon();
    });
  });

  $(".remove_gc").unbind("click").on("click", function () {
    $.ajax({ url: "/checkout/remove_gc" }).done(function () {
      refresh_coupon();
    });
  });
}

function refresh_coupon() {
  if ($(".checkout_popup").is(":visible")) $(".checkout-link").click();
  else if ($(".cart_popup").is(":visible")) $(".cart-link").click();
  else window.location.reload();
}