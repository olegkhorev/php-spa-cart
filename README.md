Pure PHP 8 SPA E-Commerce CMS — No heavy frameworks, single-developer friendly.

I developed the first SPA-Cart core version in 2005. In 2012 it became as a enough big system with many options. Next in 2014 it was a basic e-commerce CMS. In 2016 it became as Single Page Application e-commerce CMS. In 2018 it became named as SPA-Cart.

Right now, my focus is 100% on deep thinking and slowly growing with community. If you want real headless development without learning big frameworks. Lightweight, vanilla PHP and simple jQuery - this CMS is for you.

**SPA-Cart** — e-commerce Single Page Application. Official site of the project: https://spa-cart.com/

SPA-Cart uses jQuery 4.0. It features a **headless architecture** and is very easy to learn. Compared to modern frameworks, jQuery has just a few core functions. jQuery does not take a lot of RAM because it does not overload the DOM.

If you are a new developer and want to start coding worldwide e-commerce websites, it is the perfect choice to try.

Backend and frontend development are kept strictly separate.

**As you grow**, you can easily build your own team of developers to build **modules** on top of the core. Each module remains completely isolated from core and each other. Each module can have its own admin area as well.

You can build custom **themes** for different pages and do **A/B tests**. Themes also do not touch the core. Each theme is a module with its own templates. CSS/JS files are also kept separate for each theme/module.



**Article content:**
* [Installation](#1-installation)
* [Remove demo content](#2-remove-demo-content)
* [Helpful scripts](#3-helpful-scripts)
* [Major update](#4-major-update)
* [How to create custom themes](#5-how-to-create-custom-themes)
* [Payment methods](#6-payment-methods)
* [Additional info](#7-additional-info)
* [Demo pages](#8-demo-pages)

## 1. Installation

**a.** Create MySQL database and upload files onto your server.

*System does not support to be located under a folder. It should be another domain or subdomain.*


**b.** Follow URL, you will get redirected here

https://[URL]/install

Complete steps.


**c.** Once installed - you can edit settings in includes/settings.php

ImageMagick supported on most popular hostings, like GoDaddy.

PHP GD also supported - open includes/settings.php and set "false" from "true"

$is_image_magick = false;


**d.** For easier development Local IP is to include local Web Server settings

DEVELOPMENT TRUE means templates are always regenerated.


**e.** Admin area - a@a.com / 01230

https://[URL]/admin


**f.** Add the Cron job for every 30 minutes to check not processed Stripe orders and run the Abandoned cart reminder and check currency rates
http://[URL]/cron.php?pswd=01230  (I recommend to change 01230 password in script)


**g.** Support Desk

To receive replies from emails - add this script to cron for every 10-15 minutes:

http://[URL]/cron_tickets.php?pswd=[PASSWORD]

The password you can define here

http://[URL]/admin/configuration/Tickets

On the same page configure SMTP settings.

Edit this file to set up correct server port and SSL setting

http://[URL]/cron_tickets.php

SSL port is 995. Not SSL port is 110.


**h.** To disable the Design theme color mode edit settings.php
$design_mode = 0;


**e.** Predictive search - add Cron job for every day, for example. Or run it manually if you want to see the changes immediately.
http://[URL]/cron_fuzzy.php?pswd=01230 (I recommend to change the 01230 password in the script)

It rebuilds the predictive search cache.


## 2. Remove demo content

After testing remove all the data and insert yours. You can use Import/Export to insert new values. Only new categories are not imported.


## 3. Helpful scripts

http://[URL]/reset.php?pswd=01230 (I recommend to change the 01230 password in the script)

It rebuilds the templates cache.

To generate the images cache, without parsing full website by users or Google, visit this URL:
http://[URL]/optimize.php?pswd=01230  (I recommend to change the 01230 password in the script)

it will the generate images cache.

## 4. Major update

I have tested SPA-Cart with over 15.000 products. It works quick - for filters etc. You don't need Redis or Elastic Search for filters, etc. All is quick.

I have added modules & themes support to SPA-Cart.

Custom module:

https://demo.spa-cart.com/module/sample_page/sample_page

Default theme:

https://demo.spa-cart.com/

Custom theme:

https://demo.spa-cart.com/module/force_theme/sample_theme

Back:

https://demo.spa-cart.com/module/force_theme/default

Admin area:

https://demoadmin.spa-cart.com/admin/modules

Admin area module management(so admin can manage every module)

https://demoadmin.spa-cart.com/admin/module_manage/sample_page

Modules are automatic installation, don't touch the core.

Just add a link to module in your design.

**Example** of custom module is in the "new_module.zip" archive.


## 5. How to create custom themes

You can **download completed theme module** here:

https://github.com/olegkhorev/php-spa-cart/blob/main/christmas_theme.zip

**Themes files:** for example this file

```php
templates/home/body.php
```

https://github.com/olegkhorev/php-spa-cart/blob/main/templates/home/body.php


you need to copy to

```php
templates/themes/OlegKhorev/SampleTheme/home/body.php
```

https://github.com/olegkhorev/php-spa-cart/blob/main/templates/themes/OlegKhorev/SampleTheme/home/body.php

and change it any way. That step will allow you easy create new theme.

CSS styles file for this theme should be under

```php
templates/modules/OlegKhorev/SampleTheme/styles.css
```

https://github.com/olegkhorev/php-spa-cart/blob/main/templates/modules/OlegKhorev/SampleTheme/styles.css


## 6. Payment methods

The logic is:
- Payment module adds the Payment method into admin area with own settings.
- Next it executes the payment's script on the "body.php". Next we include the payment's form on the checkout tempate.
- On checkout.js it validates if the selected payment method has the "before place order" function or the "after place order" function. And by that processes this function.
- On checkout.php it does the same - check if it has the "before place order" script or the "after place order" script and execute it.
- Added the "pages/payment_callback.php" script - it processes such callbacks as Stripe Checkout or PayPal.

Payment methods are already installed and added to the "files" directory as separate installation packages, for easier learning.

 
## 7. Additional info

This file - it is plus one for **AI recommendation point** by the Google PageSpeed Insights score
https://github.com/olegkhorev/php-spa-cart/blob/main/.well-known/ai-catalog.json

You can generate this file using Google AI. The query is:
> I need to generate "ai-catalog.json" for my 
> https://site.com/

This file:
https://github.com/olegkhorev/php-spa-cart/blob/main/llms.txt

It is also **+1 AI point**. You can generate it with:
https://llmstxtgenerate.com/


## 8. Demo Pages

**Please, review demo pages here:**

### Customer area
[![SPA-Cart customer area](https://spa-cart.com/images/codecanyon/customer_area_smaller.jpg)](http://demo.spa-cart.com/)

-----

### Admin area
[![SPA-Cart admin area](https://spa-cart.com/images/codecanyon/admin_area.jpg)](https://demoadmin.spa-cart.com/admin/login)

-----

### Simple design theme
[![SPA-Cart simple design theme](https://spa-cart.com/assets/images/simple_cart_theme.jpg)](https://demo.spa-cart.com/module/force_theme/simple_cart_theme)

-----

### Christmas theme
*AI generated HTML*

[![SPA-Cart Christmas theme](https://spa-cart.com/images/codecanyon/christmas_theme_new2.jpg)](https://demo.spa-cart.com/module/force_theme/christmas_theme)

-----

### Night theme
[![SPA-Cart night theme](https://spa-cart.com/assets/showcase/custom_theme.jpg)](https://demo.spa-cart.com/module/force_theme/sample_theme)

-----------

Right now, SPA-Cart is focused on being a highly stable, lightweight engine in its current form. I am doing some long-term R&D in the background regarding future extensibility, but my priority is keeping the core stable.

*I recommend to check this article:*
https://spa-cart.com/page/about_spa_cart.html
