<?php /* Smarty version Smarty-3.1.14, created on 2025-12-03 13:36:59
         compiled from "D:\xampp\htdocs\wa\wa-apps\shop\themes\default\list-thumbs-mini.html" */ ?>
<?php /*%%SmartyHeaderCode:45959891269302eebcc8139-97619316%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e22e6b6cba2852df9d5df8af5b05025076721648' => 
    array (
      0 => 'D:\\xampp\\htdocs\\wa\\wa-apps\\shop\\themes\\default\\list-thumbs-mini.html',
      1 => 1744733640,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '45959891269302eebcc8139-97619316',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'wa' => 0,
    'ulclass' => 0,
    'products' => 0,
    'p' => 0,
    'wa_theme_url' => 0,
    'available' => 0,
    'without_form' => 0,
    '_cart_url' => 0,
    'pages_count' => 0,
    'theme_settings' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.14',
  'unifunc' => 'content_69302eebd104b5_05945263',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_69302eebd104b5_05945263')) {function content_69302eebd104b5_05945263($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_truncate')) include 'D:\\xampp\\htdocs\\wa\\wa-system\\vendors\\smarty3\\plugins\\modifier.truncate.php';
if (!is_callable('smarty_function_wa_pagination')) include 'D:\\xampp\\htdocs\\wa\\wa-system/vendors/smarty-plugins\\function.wa_pagination.php';
?><?php $_smarty_tpl->tpl_vars['_cart_url'] = new Smarty_variable($_smarty_tpl->tpl_vars['wa']->value->getUrl('shop/frontend/order'), null, 0);?>

<!-- products mini thumbnail list view: related products, etc. -->
<ul class="thumbs product-list mini<?php if (!empty($_smarty_tpl->tpl_vars['ulclass']->value)){?> <?php echo $_smarty_tpl->tpl_vars['ulclass']->value;?>
<?php }?>">
<?php  $_smarty_tpl->tpl_vars['p'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['p']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['products']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['p']->key => $_smarty_tpl->tpl_vars['p']->value){
$_smarty_tpl->tpl_vars['p']->_loop = true;
?>
    <?php $_smarty_tpl->tpl_vars['available'] = new Smarty_variable($_smarty_tpl->tpl_vars['wa']->value->shop->settings('ignore_stock_count')||$_smarty_tpl->tpl_vars['p']->value['count']===null||$_smarty_tpl->tpl_vars['p']->value['count']>0, null, 0);?>
    <li itemscope itemtype ="http://schema.org/Product">
        <a href="<?php echo $_smarty_tpl->tpl_vars['p']->value['frontend_url'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['p']->value['name'];?>
" class="wa-mb-8 text-center">
            <div class="image">
                <div class="badge-wrapper">
                    
                    <?php if ($_smarty_tpl->tpl_vars['wa']->value->shop->config('enable_2x')){?>
                        <?php echo $_smarty_tpl->tpl_vars['wa']->value->shop->productImgHtml($_smarty_tpl->tpl_vars['p']->value,'96x96',array('itemprop'=>'image','alt'=>$_smarty_tpl->tpl_vars['p']->value['name'],'default'=>((string)$_smarty_tpl->tpl_vars['wa_theme_url']->value)."img/dummy96.png",'srcset'=>((string)$_smarty_tpl->tpl_vars['wa']->value->shop->productImgUrl($_smarty_tpl->tpl_vars['p']->value,'96x96@2x'))." 2x"));?>

                    <?php }else{ ?>
                        <?php echo $_smarty_tpl->tpl_vars['wa']->value->shop->productImgHtml($_smarty_tpl->tpl_vars['p']->value,'96x96',array('itemprop'=>'image','alt'=>$_smarty_tpl->tpl_vars['p']->value['name'],'default'=>((string)$_smarty_tpl->tpl_vars['wa_theme_url']->value)."img/dummy96.png"));?>

                    <?php }?>
                </div>
            </div>
            <meta itemprop="name" content="<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['p']->value['name'], ENT_QUOTES, 'UTF-8', true);?>
">
            <meta itemprop="description" content="<?php echo smarty_modifier_truncate(strip_tags($_smarty_tpl->tpl_vars['p']->value['description']),'100');?>
">
        </a>

        <div class="pricing wa-flex wa-flex-wrap justify-content-between align-items-center">
            <span class="price nowrap wa-mb-0"><?php echo shop_currency_html($_smarty_tpl->tpl_vars['p']->value['price']);?>
</span>
            <?php if ($_smarty_tpl->tpl_vars['available']->value&&$_smarty_tpl->tpl_vars['p']->value['compare_price']>0){?>
                <span class="compare-at-price nowrap small"> <?php echo shop_currency_html($_smarty_tpl->tpl_vars['p']->value['compare_price']);?>
</span>
            <?php }?>
        </div>

        <?php if ($_smarty_tpl->tpl_vars['p']->value['rating']>0){?>
            <span class="rating nowrap wa-mt-8"><?php echo $_smarty_tpl->tpl_vars['wa']->value->shop->ratingHtml($_smarty_tpl->tpl_vars['p']->value['rating'],16);?>
</span>
        <?php }?>
        <div itemprop="offers" class="offers wa-mt-auto wa-pt-8 wa-mt-8" itemscope itemtype="http://schema.org/Offer">
            <meta itemprop="price" content="<?php echo shop_currency($_smarty_tpl->tpl_vars['p']->value['price'],null,null,0);?>
">
            <meta itemprop="priceCurrency" content="<?php echo $_smarty_tpl->tpl_vars['wa']->value->shop->currency();?>
">
            <a href="<?php echo $_smarty_tpl->tpl_vars['p']->value['frontend_url'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['p']->value['name'];?>
">
                <h5 class="wa-mb-20"><span itemprop="name"><?php echo $_smarty_tpl->tpl_vars['p']->value['name'];?>
</span></h5>
            </a>
            <?php if ($_smarty_tpl->tpl_vars['available']->value){?>
                <?php if (!empty($_smarty_tpl->tpl_vars['without_form']->value)){?>
                    <div class="purchase addtocart" <?php if ($_smarty_tpl->tpl_vars['p']->value['sku_count']>1){?>data-url="<?php echo $_smarty_tpl->tpl_vars['p']->value['frontend_url'];?>
<?php if (strpos($_smarty_tpl->tpl_vars['p']->value['frontend_url'],'?')){?>&<?php }else{ ?>?<?php }?>cart=1"<?php }?>>
                        <button type="button" data-product_id="<?php echo $_smarty_tpl->tpl_vars['p']->value['id'];?>
" data-url="<?php echo $_smarty_tpl->tpl_vars['wa']->value->getUrl('shop/frontendCart/add');?>
" class="text-white">В корзину</button>
                        <i class="adding2cart"></i>
                        <span class="added2cart" style="display: none;"><?php echo sprintf('%s теперь <a href="%s"><strong>в вашей корзине покупок</strong></a>',$_smarty_tpl->tpl_vars['p']->value['name'],$_smarty_tpl->tpl_vars['_cart_url']->value);?>
</span>
                    </div>
                <?php }else{ ?>
                    <form class="purchase addtocart" <?php if ($_smarty_tpl->tpl_vars['p']->value['sku_count']>1){?>data-url="<?php echo $_smarty_tpl->tpl_vars['p']->value['frontend_url'];?>
<?php if (strpos($_smarty_tpl->tpl_vars['p']->value['frontend_url'],'?')){?>&<?php }else{ ?>?<?php }?>cart=1"<?php }?> method="post" action="<?php echo $_smarty_tpl->tpl_vars['wa']->value->getUrl('shop/frontendCart/add');?>
">
                        <input type="hidden" name="product_id" value="<?php echo $_smarty_tpl->tpl_vars['p']->value['id'];?>
">
                        <button type="submit">В корзину</button>
                        <i class="adding2cart"></i>
                        <span class="added2cart" style="display: none;"><?php echo sprintf('%s теперь <a href="%s"><strong>в вашей корзине покупок</strong></a>',$_smarty_tpl->tpl_vars['p']->value['name'],$_smarty_tpl->tpl_vars['_cart_url']->value);?>
</span>
                    </form>
                <?php }?>
                <link itemprop="availability" href="http://schema.org/InStock">
            <?php }else{ ?>
                <div class="out-of-stock">
                    <strong>
                        <?php if ($_smarty_tpl->tpl_vars['wa']->value->shop->settings('ignore_stock_count')){?>
                            <?php echo _wd('shop','Pre-order only');?>

                        <?php }else{ ?>
                            <?php echo _wd('shop','Out of stock');?>

                        <?php }?>
                    </strong>
                </div>
                <link itemprop="availability" href="http://schema.org/OutOfStock">
            <?php }?>
        </div>
    </li>
<?php } ?>
</ul>

<?php if (isset($_smarty_tpl->tpl_vars['pages_count']->value)&&$_smarty_tpl->tpl_vars['pages_count']->value>1){?>
<div class="block <?php if ($_smarty_tpl->tpl_vars['theme_settings']->value['pagination']=='lazyloading'){?>lazyloading-paging<?php }else{ ?>paging-nav<?php }?>" data-loading-str="Загрузка...">
    <?php echo smarty_function_wa_pagination(array('total'=>$_smarty_tpl->tpl_vars['pages_count']->value,'attrs'=>array('class'=>"menu-h")),$_smarty_tpl);?>

</div>
<?php }?>
<?php }} ?>