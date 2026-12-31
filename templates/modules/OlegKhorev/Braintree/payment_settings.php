<?php
/**
* SPA-Cart
* Copyright (c) Oleg Khorev
*
* Released under the MIT License.
* https://github.com/olegkhorev/php-spa-cart
*/
?>
<tr>
  <td class="td-align-center"><label>{lng[Payment method]}</label><input type="text" name="data[{$payment_method['paymentid']}][name]" size="20" value="{php echo escape($payment_method['name'], 2)}" /></td>
  <td class="td-align-center"><label>{lng[Comment]}</label><input type="text" name="data[{$payment_method['paymentid']}][details]" size="20" value="{php echo escape($payment_method['details'], 2)}" /></td>
  <td class="td-align-center"><label>{lng[Mode]}</label>
  <select name="data[{$payment_method['paymentid']}][live]">
    <option value="0">{lng[Test]}</option>
    <option value="1"{if $payment_method['live'] == 1} selected="selected"{/if}>{lng[Live]}</option>
  </select>
  </td>
  <td class="td-nowrap"><label>{lng[Params]}</label>
    <input type="text" name="data[{$payment_method['paymentid']}][param1]" size="20" placeholder="Merchant ID"  value="{php echo escape($payment_method['param1'], 2)}" />
    <input type="text" name="data[{$payment_method['paymentid']}][param2]" size="20" placeholder="Public key"  value="{php echo escape($payment_method['param2'], 2)}" />
    <input type="text" name="data[{$payment_method['paymentid']}][param3]" size="20" placeholder="Private key"  value="{php echo escape($payment_method['param3'], 2)}" />
  </td>
  <td class="td-align-center"><label>{lng[Pos]}</label><input type="text" name="data[{$payment_method['paymentid']}][orderby]" size="4" value="{$payment_method['orderby']}" /></td>
  <td class="td-nowrap td-align-center"><label>{lng[Enabled]}</label><input type="checkbox" name="data[{$payment_method['paymentid']}][enabled]" value="1"{if $payment_method['enabled']} checked{/if} /></td>
</tr>