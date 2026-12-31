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
</script>
<?php 
if ($payment_method['param1'] && $payment_method['param2'] && $payment_method['param3']) {
    if ($payment_method['live']) {
        Braintree_Configuration::environment('production');
    } else  {
        Braintree_Configuration::environment('sandbox');
    }

    Braintree_Configuration::merchantId($payment_method['param1']);
    Braintree_Configuration::publicKey($payment_method['param2']);
    Braintree_Configuration::privateKey($payment_method['param3']);
    /*
     * Uncomment for development
     *
        if (DEVELOPMENT) {
            Braintree_Configuration::environment('development');
        }
    */

    try {
        $client_token = Braintree\ClientToken::generate();
    } catch (Exception $e) {
        try {
            $client_token = Braintree\ClientToken::generate();
        } catch (Exception $e) {
            try {
                $client_token = Braintree\ClientToken::generate();
            } catch (Exception $e) {
                $client_token = Braintree\ClientToken::generate();
            }
        }
    }
}

?>
<?php if ($client_token) {?>
<div id="braintree-payment-form">
<input hidden name="payment_method_nonce" id="payment-method-nonce">
<table>
<tr>
 <td colspan="2">
    <label>Credit Card #</label>
    <div class="height-50p" id="bt_card_number"></div>
 </td>
</tr>
<tr>
 <td><label>Expiration</label>
      <div class="cc-input" id="bt_ex_date"></div>
 </td>
 <td><label>CVV</label>
      <div class="cc-input" id="bt_cv_code"></div>
 </td>
</tr>
</table>
</div>
<?php } ?>

<?php if ($client_token) {?>
<script>
var form = document.querySelector('#checkoutform');
var submit = document.querySelector('#card-submit');
var client_token = "<?php echo $client_token;?>",
	threeDSecure = '';

braintree.client.create({
  authorization: client_token
}, function (err, clientInstance) {
  if (err) {
    console.error(err);
    return;
  }


  braintree.hostedFields.create({
    client: clientInstance,
    styles: {
      'input': {
        'color': '#999',
        'font-size': '16px',
        'transition': 'color 0.1s',
        'line-height': '3'
      },
      'input.invalid': {
        'color': '#E53A40'
      },
      '::-webkit-input-placeholder': {
        'color': 'rgba(0,0,0,0.6)'
      },
      ':-moz-placeholder': {
        'color': 'rgba(0,0,0,0.6)'
      },
      '::-moz-placeholder': {
        'color': 'rgba(0,0,0,0.6)'
      },
      ':-ms-input-placeholder': {
        'color': 'rgba(0,0,0,0.6)'
      }

    },
    fields: {
      number: {
        selector: '#bt_card_number',
        placeholder: '1111 1111 1111 1111'
      },
      cvv: {
        selector: '#bt_cv_code',
        placeholder: '123'
      },
      expirationDate: {
        selector: '#bt_ex_date',
        placeholder: '10 / 2022'
      }
    }
  }, function (err, hostedFieldsInstance) {
    if (err) {
      console.error(err);
      return;
    }

    hostedFieldsInstance.on('validityChange', function (event) {
      var formValid = Object.keys(event.fields).every(function (key) {
        return event.fields[key].isValid;
      });

      if (formValid) {
        $('#button-pay').addClass('show-button');
      } else  {
        $('#button-pay').removeClass('show-button');
      }
    });

    hostedFieldsInstance.on('empty', function (event) {
      $('header').removeClass('header-slide');
      $('#card-image').removeClass();
      $(form).removeClass();
    });

    hostedFieldsInstance.on('cardTypeChange', function (event) {
      if (event.cards.length === 1) {
        $(form).removeClass().addClass(event.cards[0].type);
        $('#card-image').removeClass().addClass(event.cards[0].type);
        $('header').addClass('header-slide');

        if (event.cards[0].code.size === 4) {
          hostedFieldsInstance.setAttribute({
            field: 'cvv',
            attribute: 'placeholder',
            value: '1234'
          });
        }
      } else  {
        hostedFieldsInstance.setAttribute({
          field: 'cvv',
          attribute: 'placeholder',
          value: '123'
        });
      }
    });

	  hostedFieldsInstance_obj = hostedFieldsInstance;
  });
});
</script>
<?php } ?>