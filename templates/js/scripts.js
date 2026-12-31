/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
var $window = $(window),
  original_content,
  original_pageid,
  original_title,
  original_page,
  original_bread_crumbs,
  history_push = true,
  $animation_elements = $(
    ".page-container-2, .page-container-news, .page-container-blog",
  ),
  are_you_sure = "{lng[Are you sure?]}",
  mobile_screen = 850,
  instant_search_ajax,
  yes = "{lng[Yes]}",
  no = "{lng[No]}",
  ok = "{lng[Ok]}",
  chat_w = 0,
  alerts = Math.floor(Math.random() * 10000),
  at,
  bc = true,
  confirmed = false,
  ajaxed = false,
  hp = false,
  ie = window.navigator.appName == "Microsoft Internet Explorer",
  ff = navigator.userAgent.toLowerCase().indexOf("firefox") > -1,
  wid,
  rtm,
  cursor = [],
  $ = jQuery,
  pushed = false,
  original_content,
  original_title,
  original_bread_crumbs,
  body_loading_t,
  body_id,
  pushed_history_ok = false,
  mobile_design = false,
  dontloadfilter = false;

if (typeof window.janrain !== "object") window.janrain = {};
if (typeof window.janrain.settings !== "object") window.janrain.settings = {};

$(window).scroll(function () {
  on_scroll_header();
  scrolltop();
});

$(document).on("keyup", function (e) {
  if (e.keyCode == 27) {
    removePopups();
  }
});

(function ($) {
  "use strict";
  $(document).ready(function () {
    if ($("html.itsinvoicepage").length) return;

    console.log("#");
    console.log("# {lng[This part is development tools. Please, never share any info from here to anyone.]}");
    console.log("#");
    if (!getCookie("allow_cookies") && !$("html.area-a").length) {
      $("body").append(
        '<div class="allow-cookies"><p>{lng[We use cookies for a better user experience]}</p><button>{lng[Accept]}</button></div>',
      );
      $(".allow-cookies button").on("click", function () {
        $(".allow-cookies").remove();
        setCookie("allow_cookies", "1", 30);
      });
    }

    setInterval(function () {
      $.ajax({
        url: "/refresh",
      });
    }, 15000);

    body_id = $("body").attr("id");
    on_scroll_header();
    mobile_design = $("body").data("mobile");
    functionsOnReadyQueue.forEach(fn => fn());
    $("#subsform").on("submit", function () {
      var r = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
      if ($("#sub-email").val() && r.test($("#sub-email").val())) {
        func_disable_button($('#foot-subscribe button'));
        $.ajax({
          url: "/subscribe?email=" + $("#sub-email").val(),
        }).done(function (r) {
          func_disable_button($('#foot-subscribe button'), 1);
          show_notice(r);
          $(".alert_message").css("top", "150px");
          unfade();
        });
      } else {
        func_highlight($("#subscribe"));
      }

      return false;
    });

    $(document).mousemove(function (e) {
      cursor = [e.pageX, e.pageY];
    });

    $(".alerts").on("click", function () {
      bc = false;
    });

    $(document).on("click", function () {
      if (bc != false) {
        $(".popup, .alert_message, .alerts:not(.admin-alerts)").not(".login_alert").remove();
        $(".login_alert").hide();
        unfade();
      }

      bc = true;
    });

    $(".search input").on("focus", function () {
      if ($(this).val() == "Search") $(this).val("");
    });

    original_content = $(".ajax_container").html();
    original_title = $("title").html();
    original_page = page;
    original_bread_crumbs = $("#bread_crumbs_container").html();

    if (page == "home" || page == "category" || (page == "brands" && pageid))
      is_ajax_page = true;

    if (is_ajax_page) ajax_clicks();

    $(".currency_select span").on("click", function () {
      aload();
      $.ajax({
        url: "/set_currency/" + $(this).data("id"),
      }).done(function () {
        location.reload();
      });

      return false;
    });

    $(".language_select span").on("click", function () {
      aload();
      $.ajax({
        url: "/set_language/" + $(this).data("id"),
      }).done(function () {
        location.reload();
      });

      return false;
    });
    1;
    $(".currency_select select").change(function () {
      aload();
      $.ajax({
        url: "/set_currency/" + $(this).val(),
      }).done(function () {
        location.reload();
      });
    });

    $(".language_select select").change(function () {
      aload();
      $.ajax({
        url: "/set_language/" + $(this).val(),
      }).done(function () {
        location.reload();
      });
    });

    cart_clicks();
    original_pageid = pageid;
    search_form_init();
    instant_search();
    responsive_init();
    scrolltop();
  });
})($);

function ajax_clicks() {
  if ($("html.area-a").length) return;

  init_translate();
  $(".filter_switcher")
    .unbind("click")
    .on("click", function () {
      $("body").toggleClass("filteropen");
    });

  $("body").removeClass("filteropen");
  left_filter_max_height();
  mdl_elements();
  $animation_elements = $(
    ".page-container-2, .page-container-news, .page-container-blog",
  );
  $window.trigger("scroll");
  mobile_menu_clicked = true;
  mobile_menu_open();
  wl_actions();

  try {
    ga("set", "page", window.location.pathname);
    ga("send", "pageview");
  } catch (err) {}

  $(".searchform")
    .unbind("submit")
    .on("submit", function () {
      var substring = $(this).find('input[type="text"]').val();
      if (!substring) return false;

      $('body').removeClass('search-form-shown');
      if (mobile_design) {
        $("html, body").animate(
          {
            scrollTop: 0,
          },
          500,
        );
      }

      var h = "/search?q=" + substring;
      if (!pushed) {
        pushed = true;
      }

      var site_loader_to = setTimeout(function () {
        $("body").append(
          '<div id="content-loading"><div class="cssload-container"><div class="cssload-speeding-wheel"></div></div></div>',
        );
      }, 1000);
      func_disable_button($('.search button'));
      $.ajax({
        dataType: "json",
        url: h,
        error: function () {
          self.location = h;
        },
        success: function (r) {
          func_disable_button($('.search button'), 1);
          clearTimeout(site_loader_to);
          $("#content-loading").remove();
          $("body").attr("id", "body-search");
          $(".ajax_container").html(r[0]);
          $("#bread_crumbs_container").html(r[2]);
          ajax_clicks();
          if (history_push)
            window.history.pushState(
              {
                pageTitle: r[1],
                bread_crumbs: r[2],
                page: r[3],
                parentid: r[4],
                pageid: r[5],
              },
              "",
              h,
            );

          document.title = r[1];
          proceed_clicks(r[3]);
          tabs_clicks();
        },
      });

      return false;
    });

  // Correct back from checkout to cart link
  if ($('.back-to-cart').length && mobile_screen > $(window).width()) {
    $('.back-to-cart').addClass('ajax_link');
    $('.back-to-cart').removeClass('cart-link');
  }

  if ($(".exec_page_js").length) {
    eval($(".exec_page_js").html());
  }

  $("form.ajax-form").unbind('submit').on('submit', function (event) {
    event.preventDefault();
    // Fix for blog post comment
    if ($("#newrecord").length)
      document.blogform.comment.value = $("#newrecord").html();

    // New ticket message processing
    if ($('#post_new_message').length && !$('#post_new_message').val()) {
      $('#error_mes').fadeIn();
      return false;
    } else {
      $('#error_mes').fadeOut();
    }

    // Email us form processing
    if ($('#body-help').length) {
      if (!document.help.subject.value || !document.help.message.value || !document.help.email.value) {
        $('#error_mes').fadeIn();
        return false;
      } else {
        $('#error_mes').fadeOut();
      }
    }

    var form_data = new FormData($(this)[0]),
      files = [];

    if ($(this).attr("href")) var h = $(this).attr("href");
    else if ($(this).attr("action")) var h = $(this).attr("action");
    else var h = window.location.href;

    $(this)
      .find("input")
      .each(function () {
        if ($(this).attr("type") == "file") {
          if (!$(this).val()) {
            files[files.length] = $(this).attr("name");
            form_data.delete($(this).attr("name"));
          }
        }
      });

    func_disable_button($('button'));
    var site_loader_to = setTimeout(function () {
      $("body").append(
        '<div id="content-loading"><div class="cssload-container"><div class="cssload-speeding-wheel"></div></div></div>',
      );
    }, 1000);

    $.ajax({
      url: h,
      type: "POST",
      data: form_data,
      cache: false,
      contentType: false,
      processData: false,
      error: function () {
        self.location = h;
      },
      success: function (r, textStatus, request) {
        func_disable_button($('button'), 1);
        clearTimeout(site_loader_to);
        $("#content-loading").remove();
        if (request.getResponseHeader("where_redirect")) {
          $("body").append(
            '<a class="ajax_link hidden click_history" href="' +
              request.getResponseHeader("where_redirect") +
            '"></a>',
          );

          ajax_clicks();
          $(".click_history").click();
          $(".click_history").remove();
          return false;
        }

        $("#content-loading").remove();
        self.location = h;
      },
    });

    return false;
  });

  $(
    "#menu a, a.ajax_link, .account-invoices-list a, .button_ajax_link, .ajax_mobile_link, .logo-link, .bread_crumbs a, #subcategories a, .brands a, .test-links a, .foot a, .cart_product_link, .ajax_link_mobile",
  )
    .unbind("click")
    .on("click", function (e) {
      if ($(this).hasClass("no-ajax")) return true;

      if ($(this).hasClass("ajax_link_mobile") && mobile_screen < $(window).width()) return false;

      if ($(this).closest(".product_popup").length) $(".fade").click();

      $('body').removeClass('search-form-shown');
      if (mobile_design) {
        $("html, body").animate(
          {
            scrollTop: 0,
          },
          500,
        );
        mobile_menu_clicked = false;
        $(".mobile-left_menu").animate({ left: -500 }, 500);
      } else {
        $("html, body").animate(
          {
            scrollTop: 0,
          },
          500,
        );
      }

      var h = $(this).attr("href") || $(this).attr("href");
      if (!pushed) {
        pushed = true;
      }

      var site_loader_to = setTimeout(function () {
        $("body").append(
          '<div id="content-loading"><div class="cssload-container"><div class="cssload-speeding-wheel"></div></div></div>',
        );
      }, 1000);

      $.ajax({
        dataType: "json",
        url: create_ajax_link(h),
        error: function () {
          self.location = h;
        },
        success: function (r) {
          clearTimeout(site_loader_to);
          $("#content-loading").remove();
          if (r[6]) $("body").attr("id", "body-module-" + r[6]);
          else $("body").attr("id", "body-" + r[3]);

          $(".ajax_container").html(r[0]);

          $("#bread_crumbs_container").html(r[2]);
          ajax_clicks();
          page = r[3];
          if (history_push)
            window.history.pushState(
              {
                pageTitle: r[1],
                bread_crumbs: r[2],
                page: r[3],
                parentid: r[4],
                pageid: r[5],
                moduleid: r[6],
              },
              "",
              h,
            );

          document.title = r[1];
          pageid = r[5];
          recalc_menus(r[3], r[4]);
          proceed_clicks(r[3]);
          tabs_clicks();
          // Close popups
          if (!$('.alerts').length)
            $('.close-popup').click();

          history_push = true;
        },
      });

      return false;
    });

  cart_clicks();
  try {
    login_clicks();
    register_actions();
  } catch (err) {}

  try {
    profile_clicks();
  } catch (err) {}

  contact_form();
}

function contact_form() {
  $("#body-help .submit_help")
    .unbind("click")
    .on("click", function () {
      var allgood = true;
      $('#help_form .group input').each(function () {
        if (!$(this).val()) {
          $(this).addClass("error");
          allgood = false;
        }
      });

      $("#help_form .group textarea").each(function () {
        if (!$(this).val()) {
          $(this).addClass("error");
          allgood = false;
        }
      });

      if (allgood)
        $(document.help).submit();
    });
}

window.onpopstate = function (e) {
  if (current_area == "A") {
    $("body").append(
      '<a class="ajax_link hidden click_history" href="' +
        window.location.href +
        '"></a>',
    );
    ajax_clicks_admin();
    history_push = false;
    $(".click_history").click();
    $(".click_history").remove();
    return;
  }

  if (is_ajax_page) {
    $("body").append(
      '<a class="ajax_link hidden click_history" href="' +
        window.location.href +
        '"></a>',
    );
    ajax_clicks();
    history_push = false;
    $(".click_history").click();
    $(".click_history").remove();
  }
};

function proceed_clicks(whats_page) {
  if (
    whats_page == "category" ||
    whats_page == "search" ||
    (whats_page == "brands" && pageid)
  ) {
    $("body").addClass("withfilter");
    if (dontloadfilter) dontloadfilter = false;
    else load_filter();
  } else {
    $("body").removeClass("withfilter");
  }

  products_clicks();
  banners();
  product_clicks();
  filter_clicks();
  cart_actions();
  coupon_actions();
  cart_clicks();
  checkout_actions();
}

$(window).resize(function () {
  if ($(".fade").length > 0) fade();
});

function aload() {
  $(".loading").show();
}

function unload() {
  $(".loading").hide();
}

function alert(message, nook, h, classes, noshake, alert2, nofade) {
  clearTimeout(at);
  var id = alerts;
  if (alert2)
    $("body").append(
      '<div class="alert_message ' +
        classes +
        '" id="a' +
        id +
        '" tabindex="' +
        id +
        '"><div class="background"></div><div class="alert_content"><span class="close_alert">x</span>' +
        message +
        (nook ? "" : '<div class="close-alert"><button>' + ok + "</button>") +
        "</div></div>",
    );
  else {
    if (!nofade) fade();

    bc = false;
    $("body").append(
      '<div class="alert_message ' +
        classes +
        '" id="a' +
        id +
        '" tabindex="' +
        id +
        '"><span class="close_alert">x</span>' +
        message +
        (nook ? "" : '<div class="close-alert"><button>' + ok + "</button>") +
        "</div></div>",
    );
  }

  if (noshake == 2) {
    $("#a" + id).hide();
    $("#a" + id).show();
  }

  $("#a" + id + " .close_alert").on("click", function () {
    var transform_add = '';
    if ($(this).closest('.alert_message.res_p').length) {
      transform_add = 'translate(-50%, -50%) ';
    }

    var othis = $(this);
    bc = false;
    if (alert2) var e = $(this).parent().parent();
    else var e = $(this).parent();

    e.css("opacity", 1).css("transform", transform_add + "matrix(1.1, 0, 0, 1.1, 0, 70)");
    setTimeout(function () {
      e.css("transform", transform_add + "matrix(1, 0, 0, 1, 0, 0)");
      if (
        othis.closest(".login_alert").length ||
        othis.closest(".register_alert").length
      ) {
        unfade();
        $('.popup').removeClass('popup_pointer_events');
      }

      if (
        !$(".popup").length &&
        !$(".register_alert").length &&
        !$(".login_alert").length
      )
        unfade();

      setTimeout(function () {
        e.remove();
      }, 200);
    }, 200);
  });

  $("#a" + id + " .close-alert button").on("click", function () {
    bc = false;
    bb = true;
    var e = $("#a" + id);
    e.css("opacity", 1).css("transform", "matrix(1.1, 0, 0, 1.1, 0, 70)");
    setTimeout(function () {
      e.css("transform", "matrix(1, 0, 0, 1, 0, 0)");
      if (
        !$(".popup").length &&
        !$(".register_alert").length &&
        !$(".login_alert").length
      )
        unfade();

      setTimeout(function () {
        e.remove();
      }, 200);
    }, 200);
  });

  $(".alert_message").on("click", function () {
    bc = false;
    bb = true;
  });

  if (h)
    at = setTimeout(function () {
      $("#a" + id).fadeOut();
      unfade();
    }, 5000);

  $("#a" + id).focus();
  $("#a" + id).on("keyup", function (e) {
    if (e.which == 27) {
      $("#a" + id).hide();
      if (!$(".popup").length) unfade();
    }
  });

  alerts += 1;

  return id;
}

function confirm(text, o, goto) {
  if (!text) text = are_you_sure;

  $(".confirm").remove();
  bc = false;
  alert(
    text +
      '<br /><br /><button class="yes">' +
      yes +
      '</button> <button onclick="javascript: $(\'.confirm\').remove(); unfade();" class="no">' +
      no +
      "</button>",
    1,
    "",
    "confirm",
    2,
  );
  $(".confirm").focus();
  $(".confirm .yes").on("click", function () {
    bc = false;
    confirmed = true;
    if (goto) self.location = goto;
    else o.trigger("click");

    unfade();
    $(".confirm").remove();
    confirmed = false;
  });

  $(".confirm").keydown(function (e) {
    if (e.which == 13) $(".confirm .yes").trigger("click");
    else if (e.which == 27) $(".confirm .no").trigger("click");
  });
}

function fade() {
  if ($(".fade").length == 0) {
    $("html").prepend('<div class="fade"></div>');
    $(".fade").show();
  }

  $(".fade")
    .unbind("click")
    .on("click", function () {
      bc = false;
      removePopups();
    });
}

function removePopups(no_unfade) {
  if (current_area == "C")
    setTimeout(function () {
      if ($("#body-product").length) {
        oid = 0;
        product_clicks();
      }
    }, 500);

  if (no_unfade) {
    $(".popup, .alert, .alert_message:not(.not_remove)").remove();
    return;
  }

  $(".popup, .alert, .alert_message:not(.res_p)")
    .css("opacity", 1)
    .css("transform", "matrix(1.1, 0, 0, 1.1, 0, 70)");
  
  $(".alert_message.res_p")
    .css("opacity", 1)
    .css("transform", "translate(-50%, -50%) matrix(1.1, 0, 0, 1.1, 0, 70)");

  setTimeout(function () {
    $(".popup, .alert, .alert_message:not(.res_p)").css(
      "transform",
      "matrix(1, 0, 0, 1, 0, 0)",
    );
    $(".alert_message.res_p").css(
      "transform",
      "translate(-50%, -50%) matrix(1, 0, 0, 1, 0, 0)",
    );

    unfade();

    setTimeout(function () {
      $(".popup, .alert, .alert_message:not(.not_remove)").remove();
    }, 200);
  }, 200);
}

function unfade() {
  clearTimeout(at);
  if (
    ($(".checkout_popup").is(":visible") ||
      $(".product_popup").is(":visible")) &&
    ($(".login_alert").is(":visible") || $(".register_alert").is(":visible"))
  ) {
    setTimeout(function () {
      if (
        !$(".checkout_popup").is(":visible") &&
        !$(".product_popup").is(":visible")
      ) {
        $(".prev").remove();
        $(".fade").remove();
      }
    }, 500);
    return;
  }

  $(".fade").remove();
}

function price_format(price, thousand_delim, decimal_delim, precision) {
  var thousand_delim =
    arguments.length > 1 && thousand_delim !== false ? thousand_delim : "";
  var decimal_delim =
    arguments.length > 2 && decimal_delim !== false ? decimal_delim : ".";
  var precision = arguments.length > 3 && precision !== false ? precision : "2";

  if (precision > 0) {
    precision = Math.pow(10, precision);
    price = Math.round(price * precision) / precision;
    var top = Math.floor(price);
    var bottom = Math.round((price - top) * precision) + precision;
  } else {
    var top = Math.round(price);
    var bottom = 0;
  }

  top = top + "";
  bottom = bottom + "";
  var cnt = 0;
  for (var x = top.length; x >= 0; x--) {
    if (cnt % 3 == 0 && cnt > 0 && x > 0)
      top = top.substr(0, x) + thousand_delim + top.substr(x, top.length);

    cnt++;
  }

  return bottom > 0
    ? top + decimal_delim + bottom.substr(1, bottom.length)
    : top;
}

function IsNumeric(num) {
  return num >= 0 || num < 0;
}

function wl_actions() {
  $(".clear-wl").on("click", function () {
    $.ajax({ url: "/wishlist/clear" }).done(function (r) {});
    removePopups();
    return false;
  });

  $(".remove-wl-link").on("click", function () {
    var url = $(this).attr("href");
    $.ajax({ url: url }).done(function (r) {
      if ($(window).width() < 850) {
        $('.mobile_wishlist_link').click();
      } else {
        $('.wishlist-link').click();
      }
    });

    return false;
  });
}

function setCookie(name, value, expires, inSeconds) {
  var cookie = encodeURIComponent(name) + "=" + encodeURIComponent(value);

  if (expires != null) {
    var amount = Number(expires);
    if (!isNaN(amount)) {
      var ms = inSeconds ? amount * 1000 : amount * 24 * 60 * 60 * 1000;
      var date = new Date(Date.now() + ms);
      cookie += "; expires=" + date.toUTCString();
    }
  }

  cookie += "; path=/; SameSite=Lax";
  if (location.protocol === "https:") cookie += "; Secure";

  document.cookie = cookie;
}

function getCookie(cn) {
  var i,
    x,
    y,
    a = document.cookie.split(";");
  for (i = 0; i < a.length; i++) {
    x = a[i].substr(0, a[i].indexOf("="));
    y = a[i].substr(a[i].indexOf("=") + 1);
    x = x.replace(/^\s+|\s+$/g, "");
    if (x == cn) return y;
  }
}

function func_highlight(el) {
  if ($("html.area-c").length) {
    el.addClass("error");
    return;
  }

  el.css("background", "#ff3000");
  setTimeout(function () {
    el.css("background", "#fff");
    setTimeout(function () {
      el.css("background", "#ff3000");
      setTimeout(function () {
        el.css("background", "#fff");
      }, 200);
    }, 200);
  }, 100);
}

function print_invoice(el) {
  $("#iframe-invoice").remove();
  $(
    "<iframe id='iframe-invoice' name='invoice' style='height: 0px; width: 0px;' src='" +
      el.attr("href") +
      "' />",
  ).appendTo("body");
  $("#iframe-invoice").on("load", function () {
    window.frames["invoice"].focus();
    window.frames["invoice"].print();
  });

  return false;
}

function strstr(haystack, needle, bool) {
  var pos = 0;

  pos = haystack.indexOf(needle);
  if (pos == -1) return false;
  else {
    if (bool) return haystack.substr(0, pos);
    else return haystack.slice(pos);
  }
}

function recalc_menus(pg, pi) {
  $(".menu-container li").removeClass("active");
  if (pi) {
    $("li#menu-" + pi).addClass("active");
  } else {
    $("li#menu-" + pg).addClass("active");
  }
}

function on_scroll_header() {
  if ($("body").data("mobile") || $("body").hasClass("admin-area")) return;

  if ($(this).scrollTop() > 190) {
    $("body").addClass("scrolled");
  } else {
    $("body").removeClass("scrolled");
  }
}

function instant_search() {
  $(".search input")
    .unbind("focus")
    .on("focus", function () {
      var val = $(this).val();
      if (val.length < 2) {
        return;
      }

      setTimeout(function () {
        search_instant(val);
      }, 300);
    });

  $(".search input").on("keyup", function () {
    if ($(this).val().length < 2) {
      return;
    }

    search_instant($(this).val());
  });
}

function search_instant(val) {
  try {
    instant_search_ajax.abort();
  } catch (err) {}

  $(".instant-search-results").hide();
  $('.instant-search-loader').show();
  instant_search_ajax = $.ajax({
    url: "/instant_search?q=" + encodeURIComponent(val),
  }).done(function (r) {
    $('.instant-search-loader').hide();
    $(".instant-search-results").html(r);
    $(".instant-search-results").show();
    ajax_clicks();
    $(".did-you-mean span").on("click", function () {
      $(".instant-search-results").hide();
      $('#searchform input[type="text"]').val($(this).text());
      search_instant($(this).text());
    });

    $(".load-more-products").on("click", function () {
      $(".searchform_desktop").submit();
      $(".instant-search-results").hide();
      $('body').removeClass('search-form-shown');
    });
  });
}

function responsive_init() {
  $(".navigation-toggle").on("click", function () {
    mobile_menu_open();
    $("body").removeClass("filteropen");
  });
}

var mobile_menu_clicked = false;
$(".mobile-menu-fade").on("click", function () {
  mobile_menu_open();
});

function mobile_menu_open() {
  if (mobile_menu_clicked) {
    mobile_menu_clicked = false;
    $(".mobile-left_menu").animate({ left: -500 }, 500);
    $(".navigation-toggle").removeClass("is-active");
    $(".mobile-menu-fade").fadeOut();
  } else {
    var top = $(window).scrollTop() + 80;
    $(".mobile-left_menu").css("top", top + "px");
    mobile_menu_clicked = true;
    $(".mobile-left_menu").animate({ left: 0 }, 500);
    $(".navigation-toggle").addClass("is-active");
    $(".mobile-menu-fade").fadeIn();
  }
}

function create_ajax_link(href) {
  try {
    if (href.indexOf("?") == -1) {
      href = href + "?its_ajax_page=1";
    } else {
      href = href + "&its_ajax_page=1";
    }
  } catch (err) {}

  return href;
}

function scrolltop() {
  if ($(window).scrollTop() > 100) $("#scrolltop").show();
  else $("#scrolltop").hide();

  $("#scrolltop")
    .unbind("click")
    .on("click", function () {
      $("html, body").animate(
        {
          scrollTop: 0,
        },
        500,
      );
    });
}

function check_if_in_view() {
  return false;
  var window_height = $window.height();
  var window_top_position = $window.scrollTop();
  var window_bottom_position = window_top_position + window_height;

  $.each($animation_elements, function () {
    var $element = $(this);
    var element_height = $element.outerHeight();
    var element_top_position = $element.offset().top;
    var element_bottom_position = element_top_position + element_height;

    //check to see if this current container is within viewport
    if (
      element_bottom_position >= window_top_position &&
      element_top_position <= window_bottom_position
    ) {
      $element.addClass("in-view");
    } else {
    }
  });
}

function close_ticket(id, what) {
  if (what == "1") {
    $("#ticket-status-" + id).html("{lng[Closed]}");
    var sid = "C";
    show_notice("Ticket closed");
  } else {
    $("#ticket-status-" + id).html("{lng[Cancelled]}");
    show_notice("Ticket cancelled");
    var sid = "3";
  }

  $("#ticket-status-links-" + id).html("");
  $.ajax({ url: "/ticket/status/" + id + "/" + sid });
}

$("body").on("keyup focus", function (event) {
  if (
    $(event.target).prop("nodeName").toLowerCase() == "input" ||
    $(event.target).prop("nodeName").toLowerCase() == "textarea"
  ) {
    $(event.target).removeClass("error");
  }
});

function mdl_elements() {
  $("div.group:not(.mdl_element)").each(function () {
    $(this).addClass("mdl_element");
    if ($(this).find("input").val()) {
      $(this).addClass("withval");
    }

    $(this)
      .find("input")
      .on("input", function () {
        if ($(this).val()) {
          $(this).parent().addClass("withval");
        } else $(this).parent().removeClass("withval");
      });

    if ($(this).find("textarea").val()) {
      $(this).addClass("withval");
    }

    $(this)
      .find("textarea")
      .on("input", function () {
        if ($(this).val()) {
          $(this).parent().addClass("withval");
        } else $(this).parent().removeClass("withval");
      });
  });
}

function init_translate() {
  $(".translate")
    .unbind("click")
    .on("click", function (e) {
      e.preventDefault();
      e.stopPropagation();
      var lbl = $(this).find(".hidden.translate-phrase").html(),
        word = $(this).find(".hidden.word").html();
      alert(
        '<textarea id="translate_me">' +
          lbl +
          '</textarea><div class="close-alert"><button>Save</button></div>',
        "1",
        "",
        "translate-alert",
      );
      $(".translate-alert").on("click", function () {
        $.ajax({
          url:
            "/translate?lbl=" +
            encodeURIComponent(word) +
            "&translate=" +
            encodeURIComponent($(".translate-alert textarea").val()),
        });
      });
    });
}

function str_replace(search, replace, subject) {
  return subject.split(search).join(replace);
}

function func_disable_button(btn, enable) {
  if (enable) {
    btn.removeClass("button_disabled");
  } else {
    btn.addClass("button_disabled");
  }
}

function search_form_init() {
  $('.searchform_mobile, .search-dd button').on('click', function() {
    $('body').addClass('search-form-shown');
    var el = $(".search-popup");
    el
      .css("opacity", 0)
      .css("transform", "translate(-50%, 0) matrix(0.1, 0, 0, 0.1, 0, 0)");
    setTimeout(function () {
      el
        .css("opacity", 1)
        .css("transform", "translate(-50%, 0) matrix(1.1, 0, 0, 1.1, 0, 70)");
      setTimeout(function () {
        el.css("transform", "translate(-50%, 0) matrix(1, 0, 0, 1, 0, 0)");
        setTimeout(function () {
          $('.search input[type="text"]').focus();
        }, 200);
      }, 200);
    }, 200);

  });

  $('.search-fade').on('click', function() {
    var el = $(".search-popup");
    el.css("opacity", 1).css("transform", "translate(-50%, 0) matrix(1.1, 0, 0, 1.1, 0, 70)");
    setTimeout(function () {
      el.css("transform", "translate(-50%, 0) matrix(1, 0, 0, 1, 0, 0)");
      setTimeout(function () {
        $('body').removeClass('search-form-shown');
      }, 200);
    }, 200);
  });

  $('.search-popup .close-popup').on('click', function() {
    $('.search-fade').click();
  });
}

var top_notifications;
const removeTop_toast = (top_toast) => {
  top_toast.classList.add("hide");
  if (top_toast.timeoutId) clearTimeout(top_toast.timeoutId); // Clearing the timeout for the top_toast
  setTimeout(() => top_toast.remove(), 500); // Removing the top_toast after 500ms
};

const createTop_toast = (text, timer, type) => {
  if (!type) type = "";

  var top_toast = document.createElement("li");
  top_toast.className = `top_toast success ${type}`;
  top_toast.innerHTML = `<div class="top_column">
                        <span>${text}</span>
                    </div>
                    <i>×</i>`;

  top_toast.style.setProperty("--duration", parseInt(timer) / 1000 + "s");
  top_notifications = document.querySelector(".top_notifications");
  top_notifications.append(top_toast);
  top_toast.timeoutId = setTimeout(() => removeTop_toast(top_toast), timer);
  top_toast.addEventListener("click", () => removeTop_toast(top_toast));
};

function show_notice(text, delay, type) {
  if (!delay) delay = 4000;

  createTop_toast(text, delay, type);
}