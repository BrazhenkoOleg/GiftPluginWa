<?php
return array (
  'business' => 
  array (
    'name' => 'Бизнес',
    'description' => 'Спецпредложения от партнеров Webasyst',
    'vendor' => 'webasyst',
    'version' => '1.1.2',
    'handlers' => 
    array (
      'backend_settings' => 'backendSettingsSidebar',
      'controller_after.shopSettingsPaymentAction' => 'handleBackendSettingsPayments',
      'controller_after.shopSettingsPaymentSetupAction' => 'handleBackendSettingsPaymentSetup',
    ),
    'ui' => '2.0',
    'id' => 'business',
    'app_id' => 'shop',
  ),
  'migrate' => 
  array (
    'name' => 'Переход на Shop-Script',
    'description' => 'Перенос данных в Shop-Script из других CMS для интернет-магазинов',
    'img' => 'wa-apps/shop/plugins/migrate/img/migrate.png',
    'vendor' => 'webasyst',
    'version' => '2.3.0',
    'importexport' => true,
    'handlers' => 
    array (
      'backend_welcome' => 'backendWelcomeHandler',
    ),
    'id' => 'migrate',
    'app_id' => 'shop',
  ),
  'redirect' => 
  array (
    'name' => '301 Редирект',
    'description' => 'Помогает перейти на Shop-Script с других CMS и обновить адреса страниц интернет-магазина, сохранив их индексацию поисковыми системами.',
    'vendor' => 'webasyst',
    'version' => '1.2.0',
    'img' => 'wa-apps/shop/plugins/redirect/img/redirect.png',
    'icons' => 
    array (
      16 => 'img/redirect.png',
    ),
    'shop_settings' => true,
    'handlers' => 
    array (
      'frontend_error' => 'frontendError',
      'frontend_search' => 'frontendSearch',
    ),
    'id' => 'redirect',
    'app_id' => 'shop',
    'custom_settings' => true,
  ),
  'brands' => 
  array (
    'name' => 'Бренды',
    'description' => 'Фильтрация товаров по бренду (производителю) на витрине магазина',
    'vendor' => 'webasyst',
    'version' => '1.4.0',
    'img' => 'wa-apps/shop/plugins/brands/img/brands.png',
    'shop_settings' => true,
    'frontend' => true,
    'icons' => 
    array (
      16 => 'img/brands.png',
    ),
    'handlers' => 
    array (
      'frontend_nav' => 'frontendNav',
      'sitemap' => 'sitemap',
      'routing' => 'routing',
    ),
    'id' => 'brands',
    'app_id' => 'shop',
    'custom_settings' => true,
  ),
  'gift' => 
  array (
    'name' => 'Подарок для вас',
    'description' => 'Позволяет пользователю получить случайный товар — случайный товар из заданного списка.',
    'vendor' => 'Oleg',
    'version' => '1.0.0',
    'img' => 'wa-apps/shop/plugins/gift/img/gift.logo.png',
    'frontend' => true,
    'shop_settings' => true,
    'id' => 'gift',
    'app_id' => 'shop',
    'handlers' => 
    array (
      'routing' => 'routing',
    ),
    'custom_settings' => true,
  ),
);
