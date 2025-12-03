<?php /* Smarty version Smarty-3.1.14, created on 2025-12-03 13:36:59
         compiled from "D:\xampp\htdocs\wa\wa-apps\shop\themes\default\list-thumbs.html" */ ?>
<?php /*%%SmartyHeaderCode:199955447369302eebb707c8-80886777%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7fdd9762521235e73ff55f818e6ba78532c6f1ca' => 
    array (
      0 => 'D:\\xampp\\htdocs\\wa\\wa-apps\\shop\\themes\\default\\list-thumbs.html',
      1 => 1702452397,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '199955447369302eebb707c8-80886777',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'wa' => 0,
    'has_sidebar' => 0,
    'theme_settings' => 0,
    'products' => 0,
    'p' => 0,
    'sku' => 0,
    'badge_html' => 0,
    'wa_theme_url' => 0,
    'available' => 0,
    'f_code' => 0,
    'features' => 0,
    'f_value' => 0,
    'add2cart_label' => 0,
    '_cart_url' => 0,
    'pages_count' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.14',
  'unifunc' => 'content_69302eebbc9dd5_96501993',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_69302eebbc9dd5_96501993')) {function content_69302eebbc9dd5_96501993($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_truncate')) include 'D:\\xampp\\htdocs\\wa\\wa-system\\vendors\\smarty3\\plugins\\modifier.truncate.php';
if (!is_callable('smarty_function_wa_pagination')) include 'D:\\xampp\\htdocs\\wa\\wa-system/vendors/smarty-plugins\\function.wa_pagination.php';
?><?php $_smarty_tpl->tpl_vars['_cart_url'] = new Smarty_variable($_smarty_tpl->tpl_vars['wa']->value->getUrl('shop/frontend/order'), null, 0);?>

<!-- products thumbnail list view -->

<?php if ($_smarty_tpl->tpl_vars['wa']->value->shop->cart->total()>0){?><?php $_smarty_tpl->tpl_vars['add2cart_label'] = new Smarty_variable(_wd('shop','Add to cart'), null, 0);?><?php }else{ ?><?php $_smarty_tpl->tpl_vars['add2cart_label'] = new Smarty_variable(_wd('shop','Buy'), null, 0);?><?php }?>

<ul class="thumbs product-list row cols<?php if ($_smarty_tpl->tpl_vars['has_sidebar']->value){?>4<?php }else{ ?>5<?php }?> cols2-mobile cols3-tablet gap20">
<?php if (!empty($_smarty_tpl->tpl_vars['theme_settings']->value['list_features'])){?>
    <?php $_smarty_tpl->tpl_vars['features'] = new Smarty_variable($_smarty_tpl->tpl_vars['wa']->value->shop->features($_smarty_tpl->tpl_vars['products']->value), null, 0);?>
<?php }?>
<?php  $_smarty_tpl->tpl_vars['p'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['p']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['products']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['p']->key => $_smarty_tpl->tpl_vars['p']->value){
$_smarty_tpl->tpl_vars['p']->_loop = true;
?>
    <?php $_smarty_tpl->tpl_vars['available'] = new Smarty_variable($_smarty_tpl->tpl_vars['wa']->value->shop->settings('ignore_stock_count')||$_smarty_tpl->tpl_vars['p']->value['count']===null||$_smarty_tpl->tpl_vars['p']->value['count']>0, null, 0);?>

    <?php if (!empty($_smarty_tpl->tpl_vars['p']->value['skus'])&&!empty($_smarty_tpl->tpl_vars['p']->value['skus'][$_smarty_tpl->tpl_vars['p']->value['sku_id']])){?>
        <?php $_smarty_tpl->tpl_vars['sku'] = new Smarty_variable($_smarty_tpl->tpl_vars['p']->value['skus'][$_smarty_tpl->tpl_vars['p']->value['sku_id']], null, 0);?>
        <?php if (empty($_smarty_tpl->tpl_vars['sku']->value['available'])&&(count($_smarty_tpl->tpl_vars['p']->value['skus'])===1)){?><?php $_smarty_tpl->tpl_vars['available'] = new Smarty_variable(false, null, 0);?><?php }?>
    <?php }?>

    <li class="wa-flex wa-flex-column col<?php if ($_smarty_tpl->tpl_vars['has_sidebar']->value){?> w3<?php }?>" itemscope itemtype ="http://schema.org/Product">
        <a href="<?php echo $_smarty_tpl->tpl_vars['p']->value['frontend_url'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['p']->value['name'];?>
" class="wa-mb-8 text-center">
            <div class="image">
                <div class="badge-wrapper">
                    <?php $_smarty_tpl->tpl_vars['badge_html'] = new Smarty_variable($_smarty_tpl->tpl_vars['wa']->value->shop->badgeHtml($_smarty_tpl->tpl_vars['p']->value['badge']), null, 0);?>
                    <?php if ($_smarty_tpl->tpl_vars['badge_html']->value){?>
                        <div class="corner bottom left"><?php echo $_smarty_tpl->tpl_vars['badge_html']->value;?>
</div>
                    <?php }?>
                    <?php if ($_smarty_tpl->tpl_vars['wa']->value->shop->config('enable_2x')){?>
                        <?php echo $_smarty_tpl->tpl_vars['wa']->value->shop->productImgHtml($_smarty_tpl->tpl_vars['p']->value,'255',array('itemprop'=>'image','alt'=>$_smarty_tpl->tpl_vars['p']->value['name'],'default'=>((string)$_smarty_tpl->tpl_vars['wa_theme_url']->value)."img/dummy200.png",'srcset'=>((string)$_smarty_tpl->tpl_vars['wa']->value->shop->productImgUrl($_smarty_tpl->tpl_vars['p']->value,'255@2x'))." 2x"));?>

                    <?php }else{ ?>
                        <?php echo $_smarty_tpl->tpl_vars['wa']->value->shop->productImgHtml($_smarty_tpl->tpl_vars['p']->value,'177',array('itemprop'=>'image','alt'=>$_smarty_tpl->tpl_vars['p']->value['name'],'default'=>((string)$_smarty_tpl->tpl_vars['wa_theme_url']->value)."img/dummy200.png"));?>

                    <?php }?>
                </div>
            </div>
        </a>

        <div class="pricing wa-flex wa-flex-wrap justify-content-between align-items-center wa-mb-16">
            <span class="price nowrap"><?php echo shop_currency_html($_smarty_tpl->tpl_vars['p']->value['price']);?>
</span>
            <?php if ($_smarty_tpl->tpl_vars['available']->value&&$_smarty_tpl->tpl_vars['p']->value['compare_price']>0){?>
                <span class="compare-at-price nowrap"> <?php echo shop_currency_html($_smarty_tpl->tpl_vars['p']->value['compare_price']);?>
</span>
            <?php }?>
        </div>

        <a href="<?php echo $_smarty_tpl->tpl_vars['p']->value['frontend_url'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['p']->value['name'];?>
">
            <h5 class="<?php if (!$_smarty_tpl->tpl_vars['p']->value['summary']){?>wa-mb-4<?php }?>"><span itemprop="name"><?php echo $_smarty_tpl->tpl_vars['p']->value['name'];?>
</span></h5>
            <?php if ($_smarty_tpl->tpl_vars['p']->value['summary']){?><span itemprop="description" class="summary"><?php echo smarty_modifier_truncate(strip_tags($_smarty_tpl->tpl_vars['p']->value['summary']),100);?>
</span><?php }?>
        </a>

        <?php if (!empty($_smarty_tpl->tpl_vars['p']->value['features'])){?>
            <ul class="features">
                <?php  $_smarty_tpl->tpl_vars['f_value'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['f_value']->_loop = false;
 $_smarty_tpl->tpl_vars['f_code'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['p']->value['features']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['f_value']->key => $_smarty_tpl->tpl_vars['f_value']->value){
$_smarty_tpl->tpl_vars['f_value']->_loop = true;
 $_smarty_tpl->tpl_vars['f_code']->value = $_smarty_tpl->tpl_vars['f_value']->key;
?>
                    <li<?php if ($_smarty_tpl->tpl_vars['features']->value[$_smarty_tpl->tpl_vars['f_code']->value]['type']=='divider'){?> class="divider"<?php }?>>
                    <span class="name">
                        <?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['features']->value[$_smarty_tpl->tpl_vars['f_code']->value]['name'], ENT_QUOTES, 'UTF-8', true);?>

                    </span>
                    <span class="value<?php if ($_smarty_tpl->tpl_vars['features']->value[$_smarty_tpl->tpl_vars['f_code']->value]['type']=='color'){?> is-color<?php }?>" itemprop="<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['f_code']->value, ENT_QUOTES, 'UTF-8', true);?>
">
                        <?php if (is_array($_smarty_tpl->tpl_vars['f_value']->value)){?>
                            <?php if ($_smarty_tpl->tpl_vars['features']->value[$_smarty_tpl->tpl_vars['f_code']->value]['type']=='color'){?>
                                <?php echo implode(' ',$_smarty_tpl->tpl_vars['f_value']->value);?>

                            <?php }else{ ?>
                                <?php echo implode(', ',$_smarty_tpl->tpl_vars['f_value']->value);?>

                            <?php }?>
                        <?php }else{ ?>
                            <?php echo $_smarty_tpl->tpl_vars['f_value']->value;?>

                        <?php }?>
                    </span>
                    </li>
                <?php } ?>
            </ul>
        <?php }?>
        <?php if ($_smarty_tpl->tpl_vars['p']->value['rating']>0){?>
            <span class="rating nowrap wa-mt-8"><?php echo $_smarty_tpl->tpl_vars['wa']->value->shop->ratingHtml($_smarty_tpl->tpl_vars['p']->value['rating'],16);?>
</span>
        <?php }?>
        <div itemprop="offers" class="offers wa-mt-auto wa-pt-20" itemscope itemtype="http://schema.org/Offer">
            <meta itemprop="price" content="<?php echo shop_currency($_smarty_tpl->tpl_vars['p']->value['price'],null,null,0);?>
">
            <meta itemprop="priceCurrency" content="<?php echo $_smarty_tpl->tpl_vars['wa']->value->shop->currency();?>
">
            <?php if ($_smarty_tpl->tpl_vars['available']->value){?>
                <form class="purchase addtocart" <?php if ($_smarty_tpl->tpl_vars['p']->value['sku_count']>1){?>data-url="<?php echo $_smarty_tpl->tpl_vars['p']->value['frontend_url'];?>
<?php if (strpos($_smarty_tpl->tpl_vars['p']->value['frontend_url'],'?')){?>&<?php }else{ ?>?<?php }?>cart=1"<?php }?> method="post" action="<?php echo $_smarty_tpl->tpl_vars['wa']->value->getUrl('shop/frontendCart/add');?>
">
                    <input type="hidden" name="product_id" value="<?php echo $_smarty_tpl->tpl_vars['p']->value['id'];?>
">
                    <div class="wa-flex align-items-center">
                        <button type="submit" class="addtocart-btn"><?php echo $_smarty_tpl->tpl_vars['add2cart_label']->value;?>
</button>
                        <i class="adding2cart"></i>
                        <?php if (!empty($_smarty_tpl->tpl_vars['theme_settings']->value['compare_products'])){?><a data-product="<?php echo $_smarty_tpl->tpl_vars['p']->value['id'];?>
" class="compare" href="#" title="Сравнить">
                            <svg class="compare compare-from-list<?php if ($_smarty_tpl->tpl_vars['wa']->value->shop->inComparison($_smarty_tpl->tpl_vars['p']->value['id'])){?> active<?php }?>" width="28" height="28" viewBox="0 0 28 28" xmlns="http://www.w3.org/2000/svg" version="1.1" preserveAspectRatio="xMinYMin">
                                <use xlink:href="#img-comparison"></use>
                            </svg>
                            </a><?php }?>
                        <span class="added2cart" style="display: none;"><?php echo sprintf('%s теперь <a href="%s"><strong>в вашей корзине покупок</strong></a>',$_smarty_tpl->tpl_vars['p']->value['name'],$_smarty_tpl->tpl_vars['_cart_url']->value);?>
</span>
                    </div>
                </form>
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
<div class="block <?php if ($_smarty_tpl->tpl_vars['theme_settings']->value['pagination']=='lazyloading'){?>lazyloading-paging<?php }else{ ?>paging-nav<?php }?>"  data-times="2" data-link-text="Загрузить еще" data-loading-str="Загрузка...">
    <?php echo smarty_function_wa_pagination(array('total'=>$_smarty_tpl->tpl_vars['pages_count']->value,'attrs'=>array('class'=>"menu-h")),$_smarty_tpl);?>

</div>
<?php }?>
<?php }} ?>