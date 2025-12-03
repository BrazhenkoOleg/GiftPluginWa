<?php /* Smarty version Smarty-3.1.14, created on 2025-12-03 13:21:21
         compiled from "D:\xampp\htdocs\wa\wa-apps\shop\templates\actions\orders\Orders.html" */ ?>
<?php /*%%SmartyHeaderCode:160104289369302b416497e1-65680165%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c29a3211480159ca14fbe48f8cb9866e2e0724fe' => 
    array (
      0 => 'D:\\xampp\\htdocs\\wa\\wa-apps\\shop\\templates\\actions\\orders\\Orders.html',
      1 => 1727082901,
      2 => 'file',
    ),
    '21cd362edda20f48ef1855169894ecc638222990' => 
    array (
      0 => 'D:\\xampp\\htdocs\\wa\\wa-apps\\shop\\templates\\includes\\availableWithPremiumAlert.html',
      1 => 1747226955,
      2 => 'file',
    ),
    '65d093fccd5dbe0ca4db3214200fa7bea6de4ea2' => 
    array (
      0 => 'D:\\xampp\\htdocs\\wa\\wa-apps\\shop\\templates\\actions\\orders\\skeleton\\table_sidebar.html',
      1 => 1685102762,
      2 => 'file',
    ),
    '6a6812299e89c2f4f662206f6cc0e9001f6f66df' => 
    array (
      0 => 'D:\\xampp\\htdocs\\wa\\wa-apps\\shop\\templates\\actions\\orders\\skeleton\\table.html',
      1 => 1684928851,
      2 => 'file',
    ),
    'c0f240a2403c9033d05ed967f2f63ebcae73cae8' => 
    array (
      0 => 'D:\\xampp\\htdocs\\wa\\wa-apps\\shop\\templates\\actions\\orders\\include.template_order_list_table.html',
      1 => 1726562919,
      2 => 'file',
    ),
    '771a210b523bb9c5c3b42c5bbffbef9d418dede0' => 
    array (
      0 => 'D:\\xampp\\htdocs\\wa\\wa-apps\\shop\\templates\\actions\\orders\\skeleton\\orders_list.inc.html',
      1 => 1685102762,
      2 => 'file',
    ),
    'fbd655be15c7f2ccc3e999496cd6f500bec75f00' => 
    array (
      0 => 'D:\\xampp\\htdocs\\wa\\wa-apps\\shop\\templates\\actions\\orders\\skeleton\\kanban.html',
      1 => 1684239960,
      2 => 'file',
    ),
    '72b4199cb1cfa741a54c3cb34d1ef89b7cf19edc' => 
    array (
      0 => 'D:\\xampp\\htdocs\\wa\\wa-apps\\shop\\templates\\actions\\orders\\include.template_order_list_kanban.html',
      1 => 1702452397,
      2 => 'file',
    ),
    '542bbcd1de04287856e0fa1e9563eb8453bf1b05' => 
    array (
      0 => 'D:\\xampp\\htdocs\\wa\\wa-apps\\shop\\templates\\actions\\orders\\include.template_order_list_kanban_card.html',
      1 => 1743679218,
      2 => 'file',
    ),
    '0814ca6588a3e706af14f7f3a98f1a0b7a1f4514' => 
    array (
      0 => 'D:\\xampp\\htdocs\\wa\\wa-apps\\shop\\templates\\actions\\orders\\skeleton\\split_body.html',
      1 => 1685102762,
      2 => 'file',
    ),
    '537bc230c0303306fa8d96a6ed55a7e780fad48b' => 
    array (
      0 => 'D:\\xampp\\htdocs\\wa\\wa-apps\\shop\\templates\\actions\\orders\\skeleton\\split.html',
      1 => 1713188366,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '160104289369302b416497e1-65680165',
  'function' => 
  array (
    'dummy_no_orders' => 
    array (
      'parameter' => 
      array (
        'target' => 'body',
      ),
      'compiled' => '',
    ),
    'table_orders' => 
    array (
      'parameter' => 
      array (
        'count' => 2,
      ),
      'compiled' => '',
    ),
    'split_orders' => 
    array (
      'parameter' => 
      array (
        'count' => 2,
        'margin_height' => '1px',
      ),
      'compiled' => '',
    ),
    'split_orders_actions' => 
    array (
      'parameter' => 
      array (
        'count' => 2,
      ),
      'compiled' => '',
    ),
  ),
  'variables' => 
  array (
    'view' => 0,
    'params' => 0,
    'target' => 0,
    'is_orders_empty' => 0,
    'is_view_split_pos' => 0,
    'wa_app_url' => 0,
    'orders' => 0,
    '_dummy_no_orders_body' => 0,
    'wa_app_static_url' => 0,
    'wa' => 0,
    'state_names' => 0,
    'state' => 0,
    '_dummy_kanban_premium' => 0,
    'params_str' => 0,
    'actions' => 0,
    'a' => 0,
    'a_id' => 0,
    '_available_for_states_str' => 0,
    'state_transitions' => 0,
    'count' => 0,
    'total_count' => 0,
    'show_mobile_ad' => 0,
    'show_premium_ad' => 0,
    'template_content' => 0,
    'template' => 0,
    'state_id' => 0,
    'state_name' => 0,
    'order' => 0,
    'plugin_hash' => 0,
    'params_extended' => 0,
    'total_processing' => 0,
    'all_order_state_ids' => 0,
    'timeout' => 0,
    'last_update_datetime' => 0,
    'counters' => 0,
    'state_counters' => 0,
    'sort' => 0,
    'orders_sales_html' => 0,
  ),
  'has_nocache_code' => 0,
  'version' => 'Smarty-3.1.14',
  'unifunc' => 'content_69302b4174c7a8_42646206',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_69302b4174c7a8_42646206')) {function content_69302b4174c7a8_42646206($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_join')) include 'D:\\xampp\\htdocs\\wa\\wa-system/vendors/smarty-plugins\\modifier.join.php';
if (!is_callable('smarty_modifier_replace')) include 'D:\\xampp\\htdocs\\wa\\wa-system\\vendors\\smarty3\\plugins\\modifier.replace.php';
?><?php $_smarty_tpl->tpl_vars['is_view_split_pos'] = new Smarty_variable($_smarty_tpl->tpl_vars['view']->value==='split'&&!empty($_smarty_tpl->tpl_vars['params']->value['viewpos']), null, 0);?>
<?php if (!function_exists('smarty_template_function_dummy_no_orders')) {
    function smarty_template_function_dummy_no_orders($_smarty_tpl,$params) {
    $saved_tpl_vars = $_smarty_tpl->tpl_vars;
    foreach ($_smarty_tpl->smarty->template_functions['dummy_no_orders']['parameter'] as $key => $value) {$_smarty_tpl->tpl_vars[$key] = new Smarty_variable($value);};
    foreach ($params as $key => $value) {$_smarty_tpl->tpl_vars[$key] = new Smarty_variable($value);}?>
<i class="fas fa-shopping-cart text-light-gray opacity-80" style="font-size: <?php if ($_smarty_tpl->tpl_vars['target']->value==='body'){?>10<?php }else{ ?>6<?php }?>rem; margin-right: 1.5rem;"></i>
    <?php if ($_smarty_tpl->tpl_vars['is_orders_empty']->value){?>
        <p class="gray <?php if ($_smarty_tpl->tpl_vars['target']->value!=='body'){?>small<?php }?>">Скоро здесь будет много заказов!</p>
        <?php if (!$_smarty_tpl->tpl_vars['is_view_split_pos']->value){?>
            <?php if (shopHelper::isSettingsMarketplacesSectionVisible()){?>
                <a class="button rounded light-gray<?php if ($_smarty_tpl->tpl_vars['target']->value!=='body'){?> small<?php }?>" href="<?php echo $_smarty_tpl->tpl_vars['wa_app_url']->value;?>
?action=settings#/marketplaces/">Настроить каналы продаж</a>
                <a class="button rounded custom-mt-16 nobutton<?php if ($_smarty_tpl->tpl_vars['target']->value!=='body'){?> small<?php }?>" href="https://support.webasyst.ru/shop-script/45383/getting-your-first-sale/" target="_blank">Как получить первый заказ <i class="fas fa-external-link-alt opacity-50 fa-xs"></i></a>
            <?php }else{ ?>
                <a class="button rounded light-gray<?php if ($_smarty_tpl->tpl_vars['target']->value!=='body'){?> small<?php }?>" href="https://support.webasyst.ru/shop-script/45383/getting-your-first-sale/" target="_blank">Как получить первый заказ <i class="fas fa-external-link-alt opacity-50 fa-xs"></i></a>
            <?php }?>
        <?php }?>
    <?php }else{ ?>
        <p class="gray <?php if ($_smarty_tpl->tpl_vars['target']->value!=='body'){?>small<?php }?>">В этом списке нет заказов.</p>
    <?php }?>

    <?php if ($_smarty_tpl->tpl_vars['is_view_split_pos']->value){?>
        <a class="button rounded light-gray small" href="?action=settings#/pos/"><i class="fas fa-cog fa-sm text-gray"></i> Настроить кассу</a>
    <?php }?>
<?php $_smarty_tpl->tpl_vars = $saved_tpl_vars;
foreach (Smarty::$global_tpl_vars as $key => $value) if(!isset($_smarty_tpl->tpl_vars[$key])) $_smarty_tpl->tpl_vars[$key] = $value;}}?>

<?php $_smarty_tpl->_capture_stack[0][] = array('default', "_dummy_no_orders_body", null); ob_start(); ?>
<div class="content contentbox box not-blank width-100 s-no-orders-<?php echo $_smarty_tpl->tpl_vars['view']->value;?>
 js-no-orders" style="min-height: calc(100vh - 3.5rem - 50px); display: grid; place-items:center">
    <div class="align-center">
        <?php if ($_smarty_tpl->tpl_vars['view']->value=='split'){?>
            <i class="fas fa-store text-light-gray opacity-20" style="font-size: 10rem; margin-right: 1.5rem;"></i>
        <?php }else{ ?>
            <?php smarty_template_function_dummy_no_orders($_smarty_tpl,array());?>

        <?php }?>
    </div>
</div>
<?php list($_capture_buffer, $_capture_assign, $_capture_append) = array_pop($_smarty_tpl->_capture_stack[0]);
if (!empty($_capture_buffer)) {
 if (isset($_capture_assign)) $_smarty_tpl->assign($_capture_assign, ob_get_contents());
 if (isset( $_capture_append)) $_smarty_tpl->append( $_capture_append, ob_get_contents());
 Smarty::$_smarty_vars['capture'][$_capture_buffer]=ob_get_clean();
} else $_smarty_tpl->capture_error();?>
<?php $_smarty_tpl->_capture_stack[0][] = array('default', "_dummy_kanban_premium", null); ob_start(); ?>
    <div class="s-kanban flexbox js-fix-max-width" style="max-width: calc(100vw - 18rem);">
        <div class="flexbox fixed space-12 width-100">
            <?php $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['i']->step = 1;$_smarty_tpl->tpl_vars['i']->total = (int)ceil(($_smarty_tpl->tpl_vars['i']->step > 0 ? 4+1 - (1) : 1-(4)+1)/abs($_smarty_tpl->tpl_vars['i']->step));
if ($_smarty_tpl->tpl_vars['i']->total > 0){
for ($_smarty_tpl->tpl_vars['i']->value = 1, $_smarty_tpl->tpl_vars['i']->iteration = 1;$_smarty_tpl->tpl_vars['i']->iteration <= $_smarty_tpl->tpl_vars['i']->total;$_smarty_tpl->tpl_vars['i']->value += $_smarty_tpl->tpl_vars['i']->step, $_smarty_tpl->tpl_vars['i']->iteration++){
$_smarty_tpl->tpl_vars['i']->first = $_smarty_tpl->tpl_vars['i']->iteration == 1;$_smarty_tpl->tpl_vars['i']->last = $_smarty_tpl->tpl_vars['i']->iteration == $_smarty_tpl->tpl_vars['i']->total;?>
                <div class="s-kanban__list">
                    <div class="s-kanban__list__body hide-scrollbar custom-px-12">
                        <div class="s-kanban__list__body__footer"></div>
                    </div>
                    <div class="s-kanban__list__fade"></div>
                </div>
            <?php }} ?>
        </div>
        <div class="s-kanban-premium">
            <?php /*  Call merged included template "templates/includes/availableWithPremiumAlert.html" */
$_tpl_stack[] = $_smarty_tpl;
 $_smarty_tpl = $_smarty_tpl->setupInlineSubTemplate("templates/includes/availableWithPremiumAlert.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array('title'=>"Канбан"), 0, '160104289369302b416497e1-65680165');
content_69302b4167df91_67381547($_smarty_tpl);
$_smarty_tpl = array_pop($_tpl_stack); /*  End of included template "templates/includes/availableWithPremiumAlert.html" */?>
        </div>
    </div>
<?php list($_capture_buffer, $_capture_assign, $_capture_append) = array_pop($_smarty_tpl->_capture_stack[0]);
if (!empty($_capture_buffer)) {
 if (isset($_capture_assign)) $_smarty_tpl->assign($_capture_assign, ob_get_contents());
 if (isset( $_capture_append)) $_smarty_tpl->append( $_capture_append, ob_get_contents());
 Smarty::$_smarty_vars['capture'][$_capture_buffer]=ob_get_clean();
} else $_smarty_tpl->capture_error();?>

<?php if (empty($_smarty_tpl->tpl_vars['orders']->value)){?>
    <?php if ($_smarty_tpl->tpl_vars['view']->value!=='kanban'){?>
        <?php if ($_smarty_tpl->tpl_vars['view']->value=='split'){?>
        <div class="sidebar blank width-adaptive-widest wide-mobile overflow-visible" id="s-orders">
            <div class="sidebar-header" style="position: sticky; top: 0; z-index: 1;"></div>
            <div class="sidebar-body">
                <div class="width-100 align-center custom-mt-32">
                    <?php smarty_template_function_dummy_no_orders($_smarty_tpl,array('target'=>'sidebar'));?>

                </div>
            </div>
        </div>
        <?php }?>
        <?php echo $_smarty_tpl->tpl_vars['_dummy_no_orders_body']->value;?>

    <?php }else{ ?>
        <link href="<?php echo $_smarty_tpl->tpl_vars['wa_app_static_url']->value;?>
css/backend/orders/kanban.css?v=<?php echo $_smarty_tpl->tpl_vars['wa']->value->version();?>
" rel="stylesheet" />
        <?php if (shopLicensing::isPremium()){?>
        <div class="s-kanban flexbox js-fix-max-width" style="max-width: calc(100vw - 18rem);">
            <div class="flexbox fixed space-12 width-100">
                <?php  $_smarty_tpl->tpl_vars['state'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['state']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['state_names']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['state']->key => $_smarty_tpl->tpl_vars['state']->value){
$_smarty_tpl->tpl_vars['state']->_loop = true;
?>
                <div class="s-kanban__list">
                    <div class="flexbox middle custom-p-12">
                        <div class="wide text-ellipsis" style="color:<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['state']->value['options']['style']['color'], ENT_QUOTES, 'UTF-8', true);?>
;font-weight:<?php echo (($tmp = @htmlspecialchars((string)$_smarty_tpl->tpl_vars['state']->value['options']['style']['font-weight'], ENT_QUOTES, 'UTF-8', true))===null||$tmp==='' ? 'normal' : $tmp);?>
;" data-wa-tooltip-content="<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['state']->value['name'], ENT_QUOTES, 'UTF-8', true);?>
">
                            <span class="s-status-wrapper large nowrap">
                                <i class="<?php ob_start();?><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['state']->value['options']['icon'], ENT_QUOTES, 'UTF-8', true);?>
<?php $_tmp1=ob_get_clean();?><?php echo $_smarty_tpl->tpl_vars['wa']->value->shop->convertIcon($_tmp1);?>
"></i> <?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['state']->value['name'], ENT_QUOTES, 'UTF-8', true);?>

                            </span>
                        </div>
                        <div>
                            <span class="s-kanban__list__count gray bold" data-status-id="processing">0</span>
                        </div>
                    </div>
                    <div data-kanban-list-status-id="processing" data-kanban-list-total="0" class="s-kanban__list__body hide-scrollbar custom-px-12">
                        <div class="s-kanban__list__body__footer">
                            <div class="spinner custom-p-8 js-kanban-spinner" style="display: none;"></div>
                        </div>
                    </div>
                    <div class="s-kanban__list__fade"></div>
                </div>
                <?php } ?>
            </div>
        </div>
        <?php }else{ ?>
            <?php echo $_smarty_tpl->tpl_vars['_dummy_kanban_premium']->value;?>

        <?php }?>
    <?php }?>
<?php }else{ ?>
<div class="<?php if ($_smarty_tpl->tpl_vars['view']->value!='table'&&$_smarty_tpl->tpl_vars['view']->value!='kanban'){?>sidebar flexbox vertical blank width-adaptive-widest wide-mobile <?php }else{ ?>width-100<?php }?> overflow-visible" id="s-orders">
    <?php if ($_smarty_tpl->tpl_vars['view']->value=='split'){?>
        <div class="sidebar-header"></div>
    <?php }?>
    <div<?php if ($_smarty_tpl->tpl_vars['view']->value!='table'&&$_smarty_tpl->tpl_vars['view']->value!='kanban'){?> class="s-orders-body wide" style="min-height: 0;"<?php }?>>
        <?php if ($_smarty_tpl->tpl_vars['view']->value=='split'){?>
            <ul class="list s-orders" id="order-list">
            </ul>
            <?php $_smarty_tpl->_capture_stack[0][] = array("template-order-list-split", null, null); ob_start(); ?>
                
                {% var orders = o.orders; %}
                {% for (var i = 0, n = orders.length; i < n; i += 1) { %}
                    {% var order = orders[i]; %}
                    <li class="item order s-order-status-pending{% if (order.unsettled==='1') { %} s-unsettled{% } %} width-100-mobile" data-order-id="{%#order.id%}" data-state-id="{%#order.state_id%}">

                        {% if (!$.isEmptyObject(order.contact)) { %}
                            <a class="image" href="#/orders/<?php if ($_smarty_tpl->tpl_vars['params_str']->value){?><?php echo $_smarty_tpl->tpl_vars['params_str']->value;?>
&<?php }?>id={%#order.id%}/">
                                <img src="{%#order.contact.photo_50x50%}" class="userpic userpic-48">
                            </a>
                            {% var state_color = '#ccc'; %}
                            {% var state_name = ''; %}
                            {% var paid_state_name = ''; %}
                            {% if (order.state_id in o.states) { %}
                                {% state_color = o.states[order.state_id].options.style.color; %}
                                {% state_name = o.states[order.state_id].name; %}
                                {% paid_state_name = o.states.paid.name; %}
                            {% } %}
                            <a class="details" href="#/orders/<?php if ($_smarty_tpl->tpl_vars['params_str']->value){?><?php echo $_smarty_tpl->tpl_vars['params_str']->value;?>
&<?php }?>id={%#order.id%}/">
                                {% include('template-order-list-split-details', { order: order, state_color: state_color, state_name: state_name, paid_state_name: paid_state_name }); %}
                            </a>
                        {% } %}

                    </li>
                {% } %}
                
            <?php list($_capture_buffer, $_capture_assign, $_capture_append) = array_pop($_smarty_tpl->_capture_stack[0]);
if (!empty($_capture_buffer)) {
 if (isset($_capture_assign)) $_smarty_tpl->assign($_capture_assign, ob_get_contents());
 if (isset( $_capture_append)) $_smarty_tpl->append( $_capture_append, ob_get_contents());
 Smarty::$_smarty_vars['capture'][$_capture_buffer]=ob_get_clean();
} else $_smarty_tpl->capture_error();?>
            <?php $_smarty_tpl->_capture_stack[0][] = array("template-order-list-split-details", null, null); ob_start(); ?>
                
                    <div class="flexbox middle nowrap space-8 full-width small">
                        <span class="flexbox middle space-8">
                            <strong class="s-order-status-badge badge uppercase small" style="background-color: {%#o.state_color%};" title="{%#o.state_name%}">
                                <span class="text-ellipsis">{%#o.state_name%}</span>
                            </strong>
                            {% if ((o.order.params?.sales_channel||'').substr(0, 4) === 'pos:') { %}
                            <i class="fas fa-cash-register text-light-gray"></i>
                            {% } %}
                        </span>
                        <span class="count align-right">
                            {% if (o.order.paid_date) { %}
                            <span class="text-green custom-ml-4 cursor-pointer" data-wa-tooltip-content="Оплачен {% if (o.order.paid_datetime_str) { %}{%#o.order.paid_datetime_str%}{% } else { %}{%#o.order.paid_date_str%}{% } %}" data-wa-tooltip-placement="left">
                                <i class="fas fa-check-circle"></i>
                            </span>
                            {% } %}
                            <strong class="black semibold {%=(o.order.state_id == 'new') ? 'highlighted' : '' %}">{%#o.order.total_str%}</strong>
                        </span>
                    </div>

                    <p class="small custom-mb-4">
                        <span class="semibold custom-mr-4">{%#o.order.id_str%}</span>
                        {% if (o.order.contact.name) { %}
                            <span class="opacity-80 break-words">{%#o.order.contact.name%}</span>
                        {% } %}
                    </p>
                    <p class="hint">
                        <span class="gray">Создан {%#o.order.create_datetime_str%}</span>
                        {% if (o.order.paid_date) { %}
                            <br><span class="gray">Оплачен {% if (o.order.paid_datetime_str) { %}{%#o.order.paid_datetime_str%}{% } else { %}{%#o.order.paid_date_str%}{% } %}</span>
                        {% } %}
                    </p>
                
            <?php list($_capture_buffer, $_capture_assign, $_capture_append) = array_pop($_smarty_tpl->_capture_stack[0]);
if (!empty($_capture_buffer)) {
 if (isset($_capture_assign)) $_smarty_tpl->assign($_capture_assign, ob_get_contents());
 if (isset( $_capture_append)) $_smarty_tpl->append( $_capture_append, ob_get_contents());
 Smarty::$_smarty_vars['capture'][$_capture_buffer]=ob_get_clean();
} else $_smarty_tpl->capture_error();?>
        <?php }elseif($_smarty_tpl->tpl_vars['view']->value=='table'){?>
            <div class="dropdown js-selection-dropdown custom-mx-16 custom-my-4 s-orders-selection-menu" id="s-orders-selection-menu" style="display: none;">
                <label>
                    <span class="wa-checkbox">
                        <input type="checkbox" name="" class="s-order-list-select-all">
                        <span>
                            <span class="icon">
                                <i class="fas fa-check"></i>
                            </span>
                        </span>
                    </span>
                </label>
                <a href="#" class="dropdown-toggle button small nobutton custom-ml-4" data-sort="">
                    С отмеченными
                    <i class="fas fa-spin fa-spinner loading js-selection-menu-loading" style="display: none"></i>
                </a>

                <div class="dropdown-body" style="">
                    <ul class="menu wf-actions">
                        <?php  $_smarty_tpl->tpl_vars['a'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['a']->_loop = false;
 $_smarty_tpl->tpl_vars['a_id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['actions']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['a']->key => $_smarty_tpl->tpl_vars['a']->value){
$_smarty_tpl->tpl_vars['a']->_loop = true;
 $_smarty_tpl->tpl_vars['a_id']->value = $_smarty_tpl->tpl_vars['a']->key;
?>

                            <?php $_smarty_tpl->tpl_vars['_available_for_states'] = new Smarty_variable((($tmp = @$_smarty_tpl->tpl_vars['a']->value['available_for_states'])===null||$tmp==='' ? array() : $tmp), null, 0);?>
                            <?php $_smarty_tpl->tpl_vars['_available_for_states_str'] = new Smarty_variable(smarty_modifier_join($_smarty_tpl->tpl_vars['a']->value['available_for_states'],','), null, 0);?>

                            <li class="disabled s-wf-action-item js-wf-action-item" data-action-id="<?php echo $_smarty_tpl->tpl_vars['a_id']->value;?>
" data-available-for-states="<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['_available_for_states_str']->value, ENT_QUOTES, 'UTF-8', true);?>
">
                                <a href="javascript:void(0);" data-action-id="<?php echo $_smarty_tpl->tpl_vars['a_id']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['a']->value['name'];?>
</a>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>

            <div id="skeleton_table">
                <?php /*  Call merged included template "./skeleton/table.html" */
$_tpl_stack[] = $_smarty_tpl;
 $_smarty_tpl = $_smarty_tpl->setupInlineSubTemplate('./skeleton/table.html', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array('no_sidebar'=>true), 0, '160104289369302b416497e1-65680165');
content_69302b416b1466_84861497($_smarty_tpl);
$_smarty_tpl = array_pop($_tpl_stack); /*  End of included template "./skeleton/table.html" */?>
            </div>
            <div class="s-order-table-wrapper scrollable-x">
                <table class="zebra bigdata s-order-table custom-mt-0 single-lined" id="order-list" data-skeleton="#skeleton_table">
                    <tbody></tbody>
                </table>
            </div>

            <?php $_smarty_tpl->_capture_stack[0][] = array("template-order-list-table", null, null); ob_start(); ?>
                <?php /*  Call merged included template "./include.template_order_list_table.html" */
$_tpl_stack[] = $_smarty_tpl;
 $_smarty_tpl = $_smarty_tpl->setupInlineSubTemplate('./include.template_order_list_table.html', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0, '160104289369302b416497e1-65680165');
content_69302b416ba928_26223724($_smarty_tpl);
$_smarty_tpl = array_pop($_tpl_stack); /*  End of included template "./include.template_order_list_table.html" */?>
            <?php list($_capture_buffer, $_capture_assign, $_capture_append) = array_pop($_smarty_tpl->_capture_stack[0]);
if (!empty($_capture_buffer)) {
 if (isset($_capture_assign)) $_smarty_tpl->assign($_capture_assign, ob_get_contents());
 if (isset( $_capture_append)) $_smarty_tpl->append( $_capture_append, ob_get_contents());
 Smarty::$_smarty_vars['capture'][$_capture_buffer]=ob_get_clean();
} else $_smarty_tpl->capture_error();?>
        <?php }elseif($_smarty_tpl->tpl_vars['view']->value=='kanban'){?>
            <link href="<?php echo $_smarty_tpl->tpl_vars['wa_app_static_url']->value;?>
css/backend/orders/kanban.css?v=<?php echo $_smarty_tpl->tpl_vars['wa']->value->version();?>
" rel="stylesheet" />
            <?php if (shopLicensing::isPremium()){?>
                <script src="<?php echo $_smarty_tpl->tpl_vars['wa_app_static_url']->value;?>
js/backend/orders/kanban.js?v=<?php echo $_smarty_tpl->tpl_vars['wa']->value->version();?>
"></script>
                <script>
                    Kanban.init({
                        filter_params: <?php echo json_encode($_smarty_tpl->tpl_vars['params']->value);?>
,
                        filter_params_str: '<?php echo $_smarty_tpl->tpl_vars['params_str']->value;?>
',
                        state_transitions: <?php echo json_encode($_smarty_tpl->tpl_vars['state_transitions']->value);?>
,
                        locale: {
                            'no_action_for_states': <?php echo json_encode(_w("No actions are available to transfer orders to this status."));?>
,
                            'action_requires_user_input': <?php echo json_encode(_w("The action transferring orders to this status requires additional data. Please use the action button on the order-viewing screen."));?>

                        }
                    })
                </script>

                <div id="skeleton_kanban">
                    <?php /*  Call merged included template "./skeleton/kanban.html" */
$_tpl_stack[] = $_smarty_tpl;
 $_smarty_tpl = $_smarty_tpl->setupInlineSubTemplate('./skeleton/kanban.html', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array('select'=>'kanban','no_sidebar'=>true), 0, '160104289369302b416497e1-65680165');
content_69302b416ce7b6_61135341($_smarty_tpl);
$_smarty_tpl = array_pop($_tpl_stack); /*  End of included template "./skeleton/kanban.html" */?>
                </div>
                <div class="s-kanban flexbox js-fix-max-width">
                    <div class="flexbox fixed space-12 width-100" id="order-list" data-skeleton="#skeleton_kanban"></div>
                </div>

                <?php $_smarty_tpl->_capture_stack[0][] = array("template-order-list-kanban", null, null); ob_start(); ?>
                    <?php /*  Call merged included template "./include.template_order_list_kanban.html" */
$_tpl_stack[] = $_smarty_tpl;
 $_smarty_tpl = $_smarty_tpl->setupInlineSubTemplate('./include.template_order_list_kanban.html', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0, '160104289369302b416497e1-65680165');
content_69302b416da2a9_94285731($_smarty_tpl);
$_smarty_tpl = array_pop($_tpl_stack); /*  End of included template "./include.template_order_list_kanban.html" */?>
                <?php list($_capture_buffer, $_capture_assign, $_capture_append) = array_pop($_smarty_tpl->_capture_stack[0]);
if (!empty($_capture_buffer)) {
 if (isset($_capture_assign)) $_smarty_tpl->assign($_capture_assign, ob_get_contents());
 if (isset( $_capture_append)) $_smarty_tpl->append( $_capture_append, ob_get_contents());
 Smarty::$_smarty_vars['capture'][$_capture_buffer]=ob_get_clean();
} else $_smarty_tpl->capture_error();?>
                <?php $_smarty_tpl->_capture_stack[0][] = array("template-order-list-kanban-card", null, null); ob_start(); ?>
                    <?php /*  Call merged included template "./include.template_order_list_kanban_card.html" */
$_tpl_stack[] = $_smarty_tpl;
 $_smarty_tpl = $_smarty_tpl->setupInlineSubTemplate('./include.template_order_list_kanban_card.html', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0, '160104289369302b416497e1-65680165');
content_69302b416dced2_68203275($_smarty_tpl);
$_smarty_tpl = array_pop($_tpl_stack); /*  End of included template "./include.template_order_list_kanban_card.html" */?>
                <?php list($_capture_buffer, $_capture_assign, $_capture_append) = array_pop($_smarty_tpl->_capture_stack[0]);
if (!empty($_capture_buffer)) {
 if (isset($_capture_assign)) $_smarty_tpl->assign($_capture_assign, ob_get_contents());
 if (isset( $_capture_append)) $_smarty_tpl->append( $_capture_append, ob_get_contents());
 Smarty::$_smarty_vars['capture'][$_capture_buffer]=ob_get_clean();
} else $_smarty_tpl->capture_error();?>
            <?php }else{ ?>
                <?php echo $_smarty_tpl->tpl_vars['_dummy_kanban_premium']->value;?>

            <?php }?>
        <?php }?>

        <?php if ($_smarty_tpl->tpl_vars['view']->value!='kanban'){?>
        <div class="lazyloading-wrapper small <?php if ($_smarty_tpl->tpl_vars['view']->value=='table'){?>custom-ml-16<?php }else{ ?>custom-pb-20<?php }?>">
            <div class="lazyloading-progress-string custom-mb-16"><?php echo _w('%d order','%d orders',$_smarty_tpl->tpl_vars['count']->value);?>
&nbsp;<?php echo sprintf(_w('of %d'),$_smarty_tpl->tpl_vars['total_count']->value);?>
</div>
            <?php if ($_smarty_tpl->tpl_vars['count']->value<$_smarty_tpl->tpl_vars['total_count']->value){?>
                <div>
                    <a href="javascript:void(0);" class="lazyloading-link custom-mb-24">Показать больше заказов</a>
                </div>
            <?php }?>
            <span class="lazyloading-progress" style="display:none">
                <i class="fas fa-spinner fa-spin"></i> Загрузка <span class="lazyloading-chunk"><?php echo _w('%d order','%d orders',min($_smarty_tpl->tpl_vars['total_count']->value-$_smarty_tpl->tpl_vars['count']->value,$_smarty_tpl->tpl_vars['count']->value));?>
...</span>
            </span>
        </div>
        <?php }?>
    </div>

    <?php if ($_smarty_tpl->tpl_vars['view']->value=='split'){?>
        <div class="s-tiny-ad">

            <?php if (!empty($_smarty_tpl->tpl_vars['show_mobile_ad']->value)){?>
                <div class="s-tiny-ad-box">

                    <a href="javascript:void(0)" class="s-tiny-ad-close" data-key="mobile" title="Закрыть">&times;</a>
                    <h5 class="heading"><span><span class="icon custom-mr-8"><img src="<?php echo $_smarty_tpl->tpl_vars['wa_app_static_url']->value;?>
img/shop.svg" style="width: 20px; height: 20px; position: relative; top: -2px;" alt="Shop-Script" /></span> Мобильное приложение</span></h5>

                    <div class="flexbox space-12">
                        <div>
                            <a href="https://apps.apple.com/<?php if ($_smarty_tpl->tpl_vars['wa']->value->locale()=='ru_RU'){?>ru<?php }else{ ?>us<?php }?>/app/webasyst-shop-script/id6443853956" target="_blank">
                                <img src="<?php echo $_smarty_tpl->tpl_vars['wa_app_static_url']->value;?>
img/badge-appstore<?php if ($_smarty_tpl->tpl_vars['wa']->value->locale()=='ru_RU'){?>-ru<?php }else{ ?>-en<?php }?>.png" class="s-mobile-badge" alt="App Store">
                            </a>
                            <a href="https://play.google.com/store/apps/details?id=com.webasyst.shopscript" target="_blank">
                                <img src="<?php echo $_smarty_tpl->tpl_vars['wa_app_static_url']->value;?>
img/badge-google-play<?php if ($_smarty_tpl->tpl_vars['wa']->value->locale()=='ru_RU'){?>-ru<?php }else{ ?>-en<?php }?>.png" class="s-mobile-badge" alt="Google Play">
                            </a>
                            <?php if ($_smarty_tpl->tpl_vars['wa']->value->locale()=='ru_RU'){?>
                                <a href="https://apps.rustore.ru/app/com.webasyst.shopscript" target="_blank">
                                    <img src="<?php echo $_smarty_tpl->tpl_vars['wa_app_static_url']->value;?>
img/badge-rustore.svg" class="s-mobile-badge" alt="RuStore">
                                </a>
                            <?php }?>
                        </div>

                        <div class="align-center middle">
                            <a href="https://www.webasyst.<?php if ($_smarty_tpl->tpl_vars['wa']->value->locale()=='ru_RU'){?>ru<?php }else{ ?>com<?php }?>/mobile/" target="_blank">
                                <img src="https://www.webasyst.<?php if ($_smarty_tpl->tpl_vars['wa']->value->locale()=='ru_RU'){?>ru<?php }else{ ?>com<?php }?>/wa-apps/site/themes/webasystcom/img/mobile-qr-<?php if ($_smarty_tpl->tpl_vars['wa']->value->locale()=='ru_RU'){?>ru<?php }else{ ?>en<?php }?>.webp" class="s-mobile-qr <?php if ($_smarty_tpl->tpl_vars['wa']->value->locale()!='ru_RU'){?>s-tiny<?php }?>" />
                            </a>
                            <p class="custom-mt-4 small<?php if ($_smarty_tpl->tpl_vars['wa']->value->locale()!='ru_RU'){?> s-tiny<?php }?>">
                                Установите Shop-Script на свой телефон.
                            </p>
                        </div>
                    </div>
                </div>
            <?php }elseif(!empty($_smarty_tpl->tpl_vars['show_premium_ad']->value)){?>
                <div class="s-tiny-ad-box">
                    <a href="javascript:void(0)" class="s-tiny-ad-close" data-key="premium" title="Закрыть">&times;</a>
                    <?php /*  Call merged included template "templates/includes/availableWithPremiumAlert.html" */
$_tpl_stack[] = $_smarty_tpl;
 $_smarty_tpl = $_smarty_tpl->setupInlineSubTemplate("templates/includes/availableWithPremiumAlert.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array('size_tiny'=>true,'title'=>"Премиум",'body'=>"Используйте все возможности платформы для успешного развития своего бизнеса.",'button'=>"Что включено в премиум?"), 0, '160104289369302b416497e1-65680165');
content_69302b4167df91_67381547($_smarty_tpl);
$_smarty_tpl = array_pop($_tpl_stack); /*  End of included template "templates/includes/availableWithPremiumAlert.html" */?>
                </div>
            <?php }?>
        </div>
    <?php }?>
</div>

<?php if ($_smarty_tpl->tpl_vars['view']->value=='split'){?>
<div class="width-100" id="skeleton_split">
    <?php /*  Call merged included template "./skeleton/split.html" */
$_tpl_stack[] = $_smarty_tpl;
 $_smarty_tpl = $_smarty_tpl->setupInlineSubTemplate('./skeleton/split.html', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array('no_sidebar'=>true), 0, '160104289369302b416497e1-65680165');
content_69302b416fe7d3_63439010($_smarty_tpl);
$_smarty_tpl = array_pop($_tpl_stack); /*  End of included template "./skeleton/split.html" */?>
</div>
<?php }?>
<div class="content desktop-and-tablet-only hide-scrollbar" id="s-order" <?php if ($_smarty_tpl->tpl_vars['view']->value=='table'||$_smarty_tpl->tpl_vars['view']->value=='kanban'){?>style="display:none;"<?php }?> <?php if ($_smarty_tpl->tpl_vars['view']->value=='split'){?>data-skeleton="#skeleton_split"<?php }?>></div>
<?php $_smarty_tpl->_capture_stack[0][] = array("template-order-list-printforms-menu-items", null, null); ob_start(); ?>
    
        {% var printform, printform_iterator = $.shop.iterator(o.printforms); %}
        {% if (printform_iterator.len() > 0) { %}
            <li class="s-printform-item-sep"></li>
            {% while (printform = printform_iterator.next()) { %}
                <li class="s-printform-item">
                    <label>
                        <span class="wa-checkbox">
                            <input type="checkbox" checked="true" data-id="{%#printform_iterator.key()%}" value="{%#printform.url%}">
                            <span>
                                <span class="icon">
                                    <i class="fas fa-check"></i>
                                </span>
                            </span>
                        </span>
                        <span {% if (!printform.all) { %}style="opacity: 0.5;"{% } %}>
                            {%=printform.name%}
                            {% if (printform.owner_name) { %}
                                —
                                {%=printform.owner_name%}
                            {% } %}
                        </span>
                    </label>
                </li>
            {% } %}
            <li class="s-printform-item-button">
                <input type='button' class="small" value="Печать">
            </li>
        {% } %}
    
<?php list($_capture_buffer, $_capture_assign, $_capture_append) = array_pop($_smarty_tpl->_capture_stack[0]);
if (!empty($_capture_buffer)) {
 if (isset($_capture_assign)) $_smarty_tpl->assign($_capture_assign, ob_get_contents());
 if (isset( $_capture_append)) $_smarty_tpl->append( $_capture_append, ob_get_contents());
 Smarty::$_smarty_vars['capture'][$_capture_buffer]=ob_get_clean();
} else $_smarty_tpl->capture_error();?>



<?php  $_smarty_tpl->tpl_vars['template_content'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['template_content']->_loop = false;
 $_smarty_tpl->tpl_vars['template'] = new Smarty_Variable;
 $_from = ifempty(Smarty::$_smarty_vars['capture'],array()); if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['template_content']->key => $_smarty_tpl->tpl_vars['template_content']->value){
$_smarty_tpl->tpl_vars['template_content']->_loop = true;
 $_smarty_tpl->tpl_vars['template']->value = $_smarty_tpl->tpl_vars['template_content']->key;
?>
    <?php if ($_smarty_tpl->tpl_vars['template_content']->value&&(strpos($_smarty_tpl->tpl_vars['template']->value,'template-')===0)){?>
        <script id="<?php echo $_smarty_tpl->tpl_vars['template']->value;?>
" type="text/html">
            <?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['template_content']->value,'</','<\/');?>

        </script>
        <?php $_smarty_tpl->_capture_stack[0][] = array($_smarty_tpl->tpl_vars['template']->value, null, null); ob_start(); ?><?php list($_capture_buffer, $_capture_assign, $_capture_append) = array_pop($_smarty_tpl->_capture_stack[0]);
if (!empty($_capture_buffer)) {
 if (isset($_capture_assign)) $_smarty_tpl->assign($_capture_assign, ob_get_contents());
 if (isset( $_capture_append)) $_smarty_tpl->append( $_capture_append, ob_get_contents());
 Smarty::$_smarty_vars['capture'][$_capture_buffer]=ob_get_clean();
} else $_smarty_tpl->capture_error();?>
    <?php }?>
<?php } ?>

<?php }?>

<?php if ($_smarty_tpl->tpl_vars['is_view_split_pos']->value){?>
<script src="<?php echo $_smarty_tpl->tpl_vars['wa_app_static_url']->value;?>
js/backend/orders/sales-stats.js?v<?php echo $_smarty_tpl->tpl_vars['wa']->value->version();?>
"></script>
<?php }?>
<script>
( function($) {
    const state_icons = {};
    <?php if ($_smarty_tpl->tpl_vars['state_names']->value){?>
        <?php  $_smarty_tpl->tpl_vars['state_name'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['state_name']->_loop = false;
 $_smarty_tpl->tpl_vars['state_id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['state_names']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['state_name']->key => $_smarty_tpl->tpl_vars['state_name']->value){
$_smarty_tpl->tpl_vars['state_name']->_loop = true;
 $_smarty_tpl->tpl_vars['state_id']->value = $_smarty_tpl->tpl_vars['state_name']->key;
?>
            state_icons['<?php echo $_smarty_tpl->tpl_vars['state_id']->value;?>
'] = '<?php ob_start();?><?php echo $_smarty_tpl->tpl_vars['state_name']->value['options']['icon'];?>
<?php $_tmp2=ob_get_clean();?><?php echo $_smarty_tpl->tpl_vars['wa']->value->shop->convertIcon($_tmp2);?>
'
        <?php } ?>
    <?php }?>

    $('#skeleton_<?php echo $_smarty_tpl->tpl_vars['view']->value;?>
').skeletonLoader({
        content: '[data-skeleton="#skeleton_<?php echo $_smarty_tpl->tpl_vars['view']->value;?>
"]',
        delay: 10,
        show: true,
        deleteSkeleton: false
    });

    $.order_list.init({
        id: <?php if ($_smarty_tpl->tpl_vars['view']->value!='table'&&!empty($_smarty_tpl->tpl_vars['order']->value['id'])){?><?php echo $_smarty_tpl->tpl_vars['order']->value['id'];?>
<?php }else{ ?>0<?php }?>,
        view: '<?php echo $_smarty_tpl->tpl_vars['view']->value;?>
',
        plugin_hash: '<?php echo $_smarty_tpl->tpl_vars['plugin_hash']->value;?>
',
        filter_params: <?php echo json_encode($_smarty_tpl->tpl_vars['params']->value);?>
,
        filter_params_str: <?php echo json_encode($_smarty_tpl->tpl_vars['params_str']->value);?>
,
        filter_params_extended: <?php echo json_encode($_smarty_tpl->tpl_vars['params_extended']->value);?>
,
        orders: <?php echo json_encode($_smarty_tpl->tpl_vars['orders']->value);?>
,
        total_count: <?php echo $_smarty_tpl->tpl_vars['total_count']->value;?>
,
        total_processing: <?php echo json_encode($_smarty_tpl->tpl_vars['total_processing']->value);?>
,
        all_order_state_ids: <?php echo json_encode($_smarty_tpl->tpl_vars['all_order_state_ids']->value);?>
,
        count: <?php echo $_smarty_tpl->tpl_vars['count']->value;?>
,
        lazy_loading: {
            auto: <?php if ($_smarty_tpl->tpl_vars['view']->value=='kanban'){?>false<?php }else{ ?>true<?php }?>
        },
        update_process: {
            timeout: <?php echo $_smarty_tpl->tpl_vars['timeout']->value;?>
,
            last_update_datetime: <?php echo json_encode($_smarty_tpl->tpl_vars['last_update_datetime']->value);?>

        },
        title_suffix: '<?php ob_start();?><?php echo $_smarty_tpl->tpl_vars['wa']->value->accountName(false);?>
<?php $_tmp3=ob_get_clean();?><?php echo strtr((' — ').($_tmp3), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", "\n" => "\\n", "</" => "<\/" ));?>
',
        state_names: <?php echo json_encode($_smarty_tpl->tpl_vars['state_names']->value);?>
,
        state_icons,
        counters: <?php echo json_encode($_smarty_tpl->tpl_vars['counters']->value);?>
,
        state_counters: <?php echo json_encode($_smarty_tpl->tpl_vars['state_counters']->value);?>
,
        $selectionMenu: $("#s-orders-selection-menu"),
        sort: <?php echo json_encode($_smarty_tpl->tpl_vars['sort']->value);?>
,
        locale: {
            'error': "Произошла ошибка"
        },
        templates: {
            dummy_no_orders_body: <?php echo json_encode($_smarty_tpl->tpl_vars['_dummy_no_orders_body']->value);?>

        }
    });

    if ('<?php echo $_smarty_tpl->tpl_vars['view']->value;?>
' === 'split') {
        const class_hide_mobile = 'desktop-and-tablet-only';
        if (new RegExp('id=\\d+').test(window.location.hash)) {
            $('#s-order').removeClass(class_hide_mobile);
            $('#s-orders').addClass(class_hide_mobile);
        } else {
            $('#skeleton_split').addClass(class_hide_mobile);
        }

        $(".s-tiny-ad .s-tiny-ad-close").on('click', function (e) {
            e.preventDefault();
            $(this).closest('.s-tiny-ad').hide();
            $.post("<?php echo $_smarty_tpl->tpl_vars['wa_app_url']->value;?>
?module=backend&action=sidebarMenuSaveState", {
                <?php if (!empty($_smarty_tpl->tpl_vars['show_mobile_ad']->value)){?>hide_mobile_ad<?php }else{ ?>hide_premium_ad<?php }?>: 1
            });
        });
    }

    <?php if ($_smarty_tpl->tpl_vars['is_view_split_pos']->value){?>
    $.orders_sales.init({
        $wrapper: $('#js-orders-stats'),
        preloaded_html: <?php echo json_encode((($tmp = @$_smarty_tpl->tpl_vars['orders_sales_html']->value)===null||$tmp==='' ? null : $tmp));?>
,
        date: <?php echo json_encode($_smarty_tpl->tpl_vars['params']->value['viewpos']);?>

    });
    <?php }?>
})(jQuery);


$(window).off('wa_loaded').on('wa_loaded', function (e, view) {
    if (view.includes('<?php echo $_smarty_tpl->tpl_vars['view']->value;?>
')) {
        $.skeletonLoader.hide();
    }
});

(function() {
    $("#s-orders [data-wa-tooltip-content]").waTooltip();
})();
</script>
<?php }} ?><?php /* Smarty version Smarty-3.1.14, created on 2025-12-03 13:21:21
         compiled from "D:\xampp\htdocs\wa\wa-apps\shop\templates\includes\availableWithPremiumAlert.html" */ ?>
<?php if ($_valid && !is_callable('content_69302b4167df91_67381547')) {function content_69302b4167df91_67381547($_smarty_tpl) {?><div class="s-premium-block stars-animation-container align-center blank" style="padding:<?php if (empty($_smarty_tpl->tpl_vars['size_tiny']->value)){?>2rem 2rem 3rem<?php }else{ ?>1rem 2rem<?php }?>;">
    <?php if (empty($_smarty_tpl->tpl_vars['size_tiny']->value)){?>
        <style>
            @media screen and (min-width: 761px) {
                .s-premium-block { min-width: 580px; }
            }
        </style>
    <?php }?>
    <div class="s-premium-star<?php if (!empty($_smarty_tpl->tpl_vars['size_tiny']->value)&&empty($_smarty_tpl->tpl_vars['no_cover']->value)){?> s-premium-star--cover<?php }?>"></div>
    <div class="stars-animation" style="transform:translate(-58%, -155%);">
        <div class="stars-animation--left">
            <?php $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['i']->step = 1;$_smarty_tpl->tpl_vars['i']->total = (int)ceil(($_smarty_tpl->tpl_vars['i']->step > 0 ? 25+1 - (0) : 0-(25)+1)/abs($_smarty_tpl->tpl_vars['i']->step));
if ($_smarty_tpl->tpl_vars['i']->total > 0){
for ($_smarty_tpl->tpl_vars['i']->value = 0, $_smarty_tpl->tpl_vars['i']->iteration = 1;$_smarty_tpl->tpl_vars['i']->iteration <= $_smarty_tpl->tpl_vars['i']->total;$_smarty_tpl->tpl_vars['i']->value += $_smarty_tpl->tpl_vars['i']->step, $_smarty_tpl->tpl_vars['i']->iteration++){
$_smarty_tpl->tpl_vars['i']->first = $_smarty_tpl->tpl_vars['i']->iteration == 1;$_smarty_tpl->tpl_vars['i']->last = $_smarty_tpl->tpl_vars['i']->iteration == $_smarty_tpl->tpl_vars['i']->total;?>
                <span style="--star-i:<?php echo rand(10,30);?>
;top:<?php echo rand(10,50);?>
px;left:<?php echo rand(10,50);?>
px;"></span>
            <?php }} ?>
        </div>
        <div class="stars-animation--right">
            <?php $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['i']->step = 1;$_smarty_tpl->tpl_vars['i']->total = (int)ceil(($_smarty_tpl->tpl_vars['i']->step > 0 ? 25+1 - (0) : 0-(25)+1)/abs($_smarty_tpl->tpl_vars['i']->step));
if ($_smarty_tpl->tpl_vars['i']->total > 0){
for ($_smarty_tpl->tpl_vars['i']->value = 0, $_smarty_tpl->tpl_vars['i']->iteration = 1;$_smarty_tpl->tpl_vars['i']->iteration <= $_smarty_tpl->tpl_vars['i']->total;$_smarty_tpl->tpl_vars['i']->value += $_smarty_tpl->tpl_vars['i']->step, $_smarty_tpl->tpl_vars['i']->iteration++){
$_smarty_tpl->tpl_vars['i']->first = $_smarty_tpl->tpl_vars['i']->iteration == 1;$_smarty_tpl->tpl_vars['i']->last = $_smarty_tpl->tpl_vars['i']->iteration == $_smarty_tpl->tpl_vars['i']->total;?>
                <span style="--star-i:<?php echo rand(10,30);?>
;top:<?php echo rand(10,50);?>
px;left:<?php echo rand(10,50);?>
px;"></span>
            <?php }} ?>
        </div>
    </div>

    <?php if (!empty($_smarty_tpl->tpl_vars['title']->value)){?>
        <h3 class="custom-mx-auto" style="max-width:290px;"><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
</h3>
    <?php }?>

    <p class="custom-mx-auto custom-mt-0" style="max-width:310px;">
        <?php if (!empty($_smarty_tpl->tpl_vars['body']->value)){?>
            <?php echo $_smarty_tpl->tpl_vars['body']->value;?>

        <?php }else{ ?>
            Эта возможность станет доступна сразу после перехода на премиум.
        <?php }?>
    </p>
    <a href="<?php echo $_smarty_tpl->tpl_vars['wa_app_url']->value;?>
?action=settings#/premium/" class="button rounded s-premium-btn nowrap"><?php if (!empty($_smarty_tpl->tpl_vars['button']->value)){?><?php echo $_smarty_tpl->tpl_vars['button']->value;?>
<?php }else{ ?>Что еще включено в премиум?<?php }?></a>
</div>
<?php }} ?><?php /* Smarty version Smarty-3.1.14, created on 2025-12-03 13:21:21
         compiled from "D:\xampp\htdocs\wa\wa-apps\shop\templates\actions\orders\skeleton\table.html" */ ?>
<?php if ($_valid && !is_callable('content_69302b416b1466_84861497')) {function content_69302b416b1466_84861497($_smarty_tpl) {?><?php if (!function_exists('smarty_template_function_table_orders')) {
    function smarty_template_function_table_orders($_smarty_tpl,$params) {
    $saved_tpl_vars = $_smarty_tpl->tpl_vars;
    foreach ($_smarty_tpl->smarty->template_functions['table_orders']['parameter'] as $key => $value) {$_smarty_tpl->tpl_vars[$key] = new Smarty_variable($value);};
    foreach ($params as $key => $value) {$_smarty_tpl->tpl_vars[$key] = new Smarty_variable($value);}?>
    <?php $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['i']->step = 1;$_smarty_tpl->tpl_vars['i']->total = (int)ceil(($_smarty_tpl->tpl_vars['i']->step > 0 ? $_smarty_tpl->tpl_vars['count']->value+1 - (1) : 1-($_smarty_tpl->tpl_vars['count']->value)+1)/abs($_smarty_tpl->tpl_vars['i']->step));
if ($_smarty_tpl->tpl_vars['i']->total > 0){
for ($_smarty_tpl->tpl_vars['i']->value = 1, $_smarty_tpl->tpl_vars['i']->iteration = 1;$_smarty_tpl->tpl_vars['i']->iteration <= $_smarty_tpl->tpl_vars['i']->total;$_smarty_tpl->tpl_vars['i']->value += $_smarty_tpl->tpl_vars['i']->step, $_smarty_tpl->tpl_vars['i']->iteration++){
$_smarty_tpl->tpl_vars['i']->first = $_smarty_tpl->tpl_vars['i']->iteration == 1;$_smarty_tpl->tpl_vars['i']->last = $_smarty_tpl->tpl_vars['i']->iteration == $_smarty_tpl->tpl_vars['i']->total;?>
    <span class="skeleton-list custom-m-0 custom-ml-40 custom-mt-4" style="height: 30px;"></span>
    <?php }} ?>
<?php $_smarty_tpl->tpl_vars = $saved_tpl_vars;
foreach (Smarty::$global_tpl_vars as $key => $value) if(!isset($_smarty_tpl->tpl_vars[$key])) $_smarty_tpl->tpl_vars[$key] = $value;}}?>

<div class="skeleton">
    <?php if (empty($_smarty_tpl->tpl_vars['no_sidebar']->value)){?>
        <?php /*  Call merged included template "./table_sidebar.html" */
$_tpl_stack[] = $_smarty_tpl;
 $_smarty_tpl = $_smarty_tpl->setupInlineSubTemplate('./table_sidebar.html', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0, '160104289369302b416497e1-65680165');
content_69302b416b4cf4_84259610($_smarty_tpl);
$_smarty_tpl = array_pop($_tpl_stack); /*  End of included template "./table_sidebar.html" */?>
    <?php }?>
    <div class="custom-my-16 custom-pr-12">
        <?php smarty_template_function_table_orders($_smarty_tpl,array('count'=>10));?>

    </div>
</div>
<?php }} ?><?php /* Smarty version Smarty-3.1.14, created on 2025-12-03 13:21:21
         compiled from "D:\xampp\htdocs\wa\wa-apps\shop\templates\actions\orders\skeleton\table_sidebar.html" */ ?>
<?php if ($_valid && !is_callable('content_69302b416b4cf4_84259610')) {function content_69302b416b4cf4_84259610($_smarty_tpl) {?><div class="flexbox full-width custom-pl-12">
    <div class="flexbox box middle custom-pt-16">
        <span class="skeleton-custom-circle custom-m-0 custom-mr-16" style="width: 16px;height: 16px;"></span>

        <?php if (!empty($_smarty_tpl->tpl_vars['select']->value)&&$_smarty_tpl->tpl_vars['select']->value=='kanban'){?>
        <span class="skeleton-line custom-m-0 custom-ml-8 custom-mr-16" style="width: 15px;height: 15px;"></span>
        <span class="button light-gray rounded" style="width: 38px;height: 30px;"></span>
        <?php }else{ ?>
        <span class="button light-gray rounded" style="width: 38px;height: 30px;"></span>
        <span class="skeleton-line custom-m-0 custom-ml-8 custom-mr-16" style="width: 15px;height: 15px;"></span>
        <?php }?>

        <div class="custom-ml-32 flexbox space-8">
            <?php $_smarty_tpl->tpl_vars['_i'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['_i']->step = 1;$_smarty_tpl->tpl_vars['_i']->total = (int)ceil(($_smarty_tpl->tpl_vars['_i']->step > 0 ? 3+1 - (0) : 0-(3)+1)/abs($_smarty_tpl->tpl_vars['_i']->step));
if ($_smarty_tpl->tpl_vars['_i']->total > 0){
for ($_smarty_tpl->tpl_vars['_i']->value = 0, $_smarty_tpl->tpl_vars['_i']->iteration = 1;$_smarty_tpl->tpl_vars['_i']->iteration <= $_smarty_tpl->tpl_vars['_i']->total;$_smarty_tpl->tpl_vars['_i']->value += $_smarty_tpl->tpl_vars['_i']->step, $_smarty_tpl->tpl_vars['_i']->iteration++){
$_smarty_tpl->tpl_vars['_i']->first = $_smarty_tpl->tpl_vars['_i']->iteration == 1;$_smarty_tpl->tpl_vars['_i']->last = $_smarty_tpl->tpl_vars['_i']->iteration == $_smarty_tpl->tpl_vars['_i']->total;?>
            <span class="skeleton-line custom-m-0" style="width: 100px;height: 30px;"></span>
            <?php }} ?>
        </div>
        <span class="skeleton-line custom-m-0 custom-mr-16 custom-ml-16" style="width: 130px;height: 30px;"></span>
        <span class="skeleton-line custom-m-0 custom-mr-32" style="width: 140px;height: 30px;"></span>
        <span class="skeleton-line custom-m-0 custom-ml-8" style="width: 100px;height: 30px;"></span>
        <span class="skeleton-line custom-ml-8 custom-mr-16 custom-mb-0" style="width: 110px;height: 30px;"></span>
    </div>
    <div class="flexbox box middle custom-pt-16 space-12">
        <span class="skeleton-line custom-m-0" style="width: 150px;height: 30px;"></span>
        <span class="button light-gray rounded" style="width: 25px;height: 25px;"></span>
        <span class="button light-gray rounded custom-mr-8" style="width: 110px;height: 30px;"></span>
    </div>
</div>
<?php }} ?><?php /* Smarty version Smarty-3.1.14, created on 2025-12-03 13:21:21
         compiled from "D:\xampp\htdocs\wa\wa-apps\shop\templates\actions\orders\include.template_order_list_table.html" */ ?>
<?php if ($_valid && !is_callable('content_69302b416ba928_26223724')) {function content_69302b416ba928_26223724($_smarty_tpl) {?>
    {% var orders = o.orders; %}
    {% var check_all = o.check_all; %}
    {% var order, order_iterator = $.shop.iterator(orders); %}
    {% while (order = order_iterator.next()) { %}
        {% var state_color = '#ccc'; %}
        {% var state_name = ''; %}
        {% if (order.state_id in o.states) { %}
            {% state_color = o.states[order.state_id].options.style.color; %}
            {% state_name = o.states[order.state_id].name; %}
        {% } %}

        <tr class="order{% if (order.unsettled==='1') { %} s-unsettled{% } %}  {% if (check_all) { %}selected{% } %}" data-order-id="{%#order.id%}" data-state-id="{%#order.state_id%}">
            {% if (!o.hide_checkbox) { %}
                <td><label class="custom-ml-12"><span class="wa-checkbox"><input type="checkbox" {% if (check_all) { %}checked="checked"{% } %}><span><span class="icon"><i class="fas fa-check"></i></span></span></span></label></td>
            {% } %}
            <td>
                <div class="s-order-status" title="{%#state_name%}">
                    <strong class="badge uppercase text-ellipsis" style="background-color: {%#state_color%}">{%#state_name%}</strong>
                    {% if ((order.params?.sales_channel||'').substr(0, 4) === 'pos:') { %}
                    <i class="fas fa-cash-register large text-light-gray"></i>
                    {% } %}
                </div>
            </td>
            <td class="nowrap">
                <div><a href="?action=orders#/order/{%#order.id%}/<?php if ($_smarty_tpl->tpl_vars['params_str']->value){?><?php echo $_smarty_tpl->tpl_vars['params_str']->value;?>
/<?php }?>"><span class="semibold">{%#order.id_str%}</span></a>
                </div>
            </td>
            <td>
                <div><a href="?action=orders#/order/{%#order.id%}/<?php if ($_smarty_tpl->tpl_vars['params_str']->value){?><?php echo $_smarty_tpl->tpl_vars['params_str']->value;?>
/<?php }?>">{% if (order.contact.name) { %}{%#order.contact.name%}{% } else { %}<span class="hint">не указан</span>{% } %}</a><i class="shortener"></i></div>
            </td>
            <td class="nowrap align-right">
                <div>
                    <a href="?action=orders#/order/{%#order.id%}/<?php if ($_smarty_tpl->tpl_vars['params_str']->value){?><?php echo $_smarty_tpl->tpl_vars['params_str']->value;?>
/<?php }?>" class="custom-mr-4 bold">
                        {%#order.total_str%}
                    </a>
                    {% if (order.paid_date) { %}
                        <span class="text-green custom-mr-4 cursor-pointer" data-wa-tooltip-content="Оплачен {% if (order.paid_datetime_str) { %}{%#order.paid_datetime_str%}{% } else { %}{%#order.paid_date_str%}{% } %}" data-wa-tooltip-placement="left">
                            <i class="fas fa-check-circle"></i>
                        </span>
                    {% } %}
                </div>
            </td>
            <td>
                <div>
                    <a href="?action=orders#/order/{%#order.id%}/<?php if ($_smarty_tpl->tpl_vars['params_str']->value){?><?php echo $_smarty_tpl->tpl_vars['params_str']->value;?>
/<?php }?>">
                        {%#order.shipping_name%}
                        <span class="small gray">{%#order.courier_name%} {%#order.shipping_interval%}</span>
                    </a>
                    <i class="shortener"></i>
                </div>
            </td>
            <td>
                <div><a href="?action=orders#/order/{%#order.id%}/<?php if ($_smarty_tpl->tpl_vars['params_str']->value){?><?php echo $_smarty_tpl->tpl_vars['params_str']->value;?>
/<?php }?>">{%#order.payment_name%}</a><i class="shortener"></i></div>
            </td>
            <td class="nowrap align-right">
                <div class="small gray"><a href="?action=orders#/order/{%#order.id%}/<?php if ($_smarty_tpl->tpl_vars['params_str']->value){?><?php echo $_smarty_tpl->tpl_vars['params_str']->value;?>
/<?php }?>"><span class="custom-mr-8">{%#order.create_datetime_str%}</span></a></div>
            </td>
        </tr>
    {% } %}

<?php }} ?><?php /* Smarty version Smarty-3.1.14, created on 2025-12-03 13:21:21
         compiled from "D:\xampp\htdocs\wa\wa-apps\shop\templates\actions\orders\skeleton\kanban.html" */ ?>
<?php if ($_valid && !is_callable('content_69302b416ce7b6_61135341')) {function content_69302b416ce7b6_61135341($_smarty_tpl) {?><?php /*  Call merged included template "./orders_list.inc.html" */
$_tpl_stack[] = $_smarty_tpl;
 $_smarty_tpl = $_smarty_tpl->setupInlineSubTemplate('./orders_list.inc.html', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0, '160104289369302b416497e1-65680165');
content_69302b416d01f6_73990932($_smarty_tpl);
$_smarty_tpl = array_pop($_tpl_stack); /*  End of included template "./orders_list.inc.html" */?>

<div class="skeleton" style="width: 100%; max-width: 100vw; overflow: hidden;">
    <?php if (empty($_smarty_tpl->tpl_vars['no_sidebar']->value)){?>
    <?php /*  Call merged included template "./table_sidebar.html" */
$_tpl_stack[] = $_smarty_tpl;
 $_smarty_tpl = $_smarty_tpl->setupInlineSubTemplate('./table_sidebar.html', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0, '160104289369302b416497e1-65680165');
content_69302b416b4cf4_84259610($_smarty_tpl);
$_smarty_tpl = array_pop($_tpl_stack); /*  End of included template "./table_sidebar.html" */?>
    <?php }?>

    <div class="flexbox full-width box">
        <span class="skeleton-line custom-m-0 custom-mr-16" style="min-width: 320px;width: 24%;height: 75vh;">
            <span class="skeleton-line custom-ml-8 custom-mt-8" style="width: 60%;height: 17px;"></span>
            <div style="padding: 0 20px;">
                <?php smarty_template_function_split_orders($_smarty_tpl,array('count'=>1,'margin_height'=>'8px'));?>

            </div>
        </span>
        <span class="skeleton-line custom-m-0 custom-mr-16" style="min-width: 320px;width: 24%;height: 75vh;">
            <span class="skeleton-line custom-ml-8 custom-mt-8" style="width: 50%;height: 17px;"></span>
            <div style="padding: 0 20px;">
                <?php smarty_template_function_split_orders($_smarty_tpl,array('count'=>3,'margin_height'=>'8px'));?>

            </div>
        </span>
        <span class="skeleton-line custom-m-0 custom-mr-16" style="min-width: 320px;width: 24%;height: 75vh;">
            <span class="skeleton-line custom-ml-8 custom-mt-8" style="width: 70%;height: 17px;"></span>
            <div style="padding: 0 20px;">
                <?php smarty_template_function_split_orders($_smarty_tpl,array('count'=>2,'margin_height'=>'8px'));?>

            </div>
        </span>
        <span class="skeleton-line custom-m-0 custom-mr-16" style="min-width: 320px;width: 24%;height: 75vh;">
            <span class="skeleton-line custom-ml-8 custom-mt-8" style="width: 55%;height: 17px;"></span>
            <div style="padding: 0 20px;">
                <?php smarty_template_function_split_orders($_smarty_tpl,array('count'=>4,'margin_height'=>'8px'));?>

            </div>
        </span>
    </div>
</div>
<?php }} ?><?php /* Smarty version Smarty-3.1.14, created on 2025-12-03 13:21:21
         compiled from "D:\xampp\htdocs\wa\wa-apps\shop\templates\actions\orders\skeleton\orders_list.inc.html" */ ?>
<?php if ($_valid && !is_callable('content_69302b416d01f6_73990932')) {function content_69302b416d01f6_73990932($_smarty_tpl) {?><?php if (!function_exists('smarty_template_function_split_orders')) {
    function smarty_template_function_split_orders($_smarty_tpl,$params) {
    $saved_tpl_vars = $_smarty_tpl->tpl_vars;
    foreach ($_smarty_tpl->smarty->template_functions['split_orders']['parameter'] as $key => $value) {$_smarty_tpl->tpl_vars[$key] = new Smarty_variable($value);};
    foreach ($params as $key => $value) {$_smarty_tpl->tpl_vars[$key] = new Smarty_variable($value);}?>
    <?php $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['i']->step = 1;$_smarty_tpl->tpl_vars['i']->total = (int)ceil(($_smarty_tpl->tpl_vars['i']->step > 0 ? $_smarty_tpl->tpl_vars['count']->value+1 - (1) : 1-($_smarty_tpl->tpl_vars['count']->value)+1)/abs($_smarty_tpl->tpl_vars['i']->step));
if ($_smarty_tpl->tpl_vars['i']->total > 0){
for ($_smarty_tpl->tpl_vars['i']->value = 1, $_smarty_tpl->tpl_vars['i']->iteration = 1;$_smarty_tpl->tpl_vars['i']->iteration <= $_smarty_tpl->tpl_vars['i']->total;$_smarty_tpl->tpl_vars['i']->value += $_smarty_tpl->tpl_vars['i']->step, $_smarty_tpl->tpl_vars['i']->iteration++){
$_smarty_tpl->tpl_vars['i']->first = $_smarty_tpl->tpl_vars['i']->iteration == 1;$_smarty_tpl->tpl_vars['i']->last = $_smarty_tpl->tpl_vars['i']->iteration == $_smarty_tpl->tpl_vars['i']->total;?>
    <span class="skeleton-line" style="width: 99%;height: 64px;padding: 11px;margin: <?php echo $_smarty_tpl->tpl_vars['margin_height']->value;?>
 -10px;background: var(--background-color-blank);">
        <div class="flexbox width-100">
            <span class="skeleton-custom-circle custom-pr-8" style="width: 65px;height: 65px;"></span>
            <div class="flexbox width-100">
                <div>
                    <span class="skeleton-line" style="width: 85px;height: 16px;"></span>
                    <span class="skeleton-line custom-ml-8" style="width: 55px;height: 10px;"></span>
                    <span class="skeleton-line custom-ml-8" style="width: 80%;height: 5px;"></span>
                </div>
                <span class="skeleton-line" style="opacity: 0;"></span>
                <span class="skeleton-line" style="width: 75px;height: 16px;"></span>
            </div>
        </div>
    </span>
    <?php }} ?>
<?php $_smarty_tpl->tpl_vars = $saved_tpl_vars;
foreach (Smarty::$global_tpl_vars as $key => $value) if(!isset($_smarty_tpl->tpl_vars[$key])) $_smarty_tpl->tpl_vars[$key] = $value;}}?>

<?php }} ?><?php /* Smarty version Smarty-3.1.14, created on 2025-12-03 13:21:21
         compiled from "D:\xampp\htdocs\wa\wa-apps\shop\templates\actions\orders\include.template_order_list_kanban.html" */ ?>
<?php if ($_valid && !is_callable('content_69302b416da2a9_94285731')) {function content_69302b416da2a9_94285731($_smarty_tpl) {?>
    {%
        const states = o.states;
        const orders = o.orders;
        const state_icons = o.state_icons;
        const state_counters = o.state_counters;
    %}

    {% for (state in states) { %}

        {%
            const state_icon = state_icons[state] || '';
            const state_counter = state_counters[state] || '0';
            const state_color = states[state]['options']['style']['color'] || '#fff';
            const state_fontWeight = states[state]['options']['style']['font-weight'] || 'normal';
            const state_name = states[state]['name'];
        %}
        <div class="s-kanban__list">
            <div class="flexbox middle custom-p-12">
                <div class="wide text-ellipsis" style="color:{%=state_color%};font-weight:{%=state_fontWeight%}" data-wa-tooltip-content="{%=states[state]['name']%}">
                    <span class="s-status-wrapper nowrap">
                        <i class="{%=state_icon%}"></i> {%=states[state]['name']%}
                    </span>
                </div>
                <div>
                    <span class="s-kanban__list__count gray bold" data-status-id="{%#state%}">{%=state_counter%}</span>
                </div>
            </div>
            <div data-kanban-list-status-id="{%#state%}" data-kanban-list-total="{%#state_counter%}" class="s-kanban__list__body hide-scrollbar custom-px-12">
                {% for (order of orders) { %}
                    {% if (order.state_id == state) { %}
                        {% include('template-order-list-kanban-card', { state_name, state, order, state_color });  %}
                    {% } %}
                {% } %}
                <div class="s-kanban__list__body__footer">
                    <div class="spinner custom-p-8 js-kanban-spinner" style="display: none;"></div>
                </div>
            </div>
            <div class="s-kanban__list__fade"></div>
        </div>
    {% } %}

<?php }} ?><?php /* Smarty version Smarty-3.1.14, created on 2025-12-03 13:21:21
         compiled from "D:\xampp\htdocs\wa\wa-apps\shop\templates\actions\orders\include.template_order_list_kanban_card.html" */ ?>
<?php if ($_valid && !is_callable('content_69302b416dced2_68203275')) {function content_69302b416dced2_68203275($_smarty_tpl) {?>
<div data-order-id="{%#o.order.id%}" data-state-id="{%#o.state%}" class="order_ s-kanban__list__body__item custom-p-12 custom-mb-8 blank">
    <div class="flexbox">
        <div class="s-kanban-item-title custom-mr-8">
            <span class="userpic userpic48{% if (o.order.state_id == 'new') { %} highlighted {% } %} bold" title="">
                <img src="{%=o.order.order_icon ? o.order.order_icon : o.order.contact.photo_50x50 %}" alt="">
            </span>
        </div>
        <div class="s-kanban-item-body wide">
            <div class="s-kanban-item-top-wrapper custom-mb-4">
                <div class="s-kanban-item-top">
                    <span class="js-state s-kanban-item-state badge uppercase small cursor-pointer text-ellipsis" data-wa-tooltip-content="{%=o.state_name%}" data-wa-tooltip-placement="left" style="background-color: {%=o.state_color%}">{%=o.state_name%}</span>
                    {% if ((order.params?.sales_channel||'').substr(0, 4) === 'pos:') { %}
                    <i class="fas fa-cash-register text-light-gray"></i>
                    {% } %}
                </div>
                <div class="nowrap semibold align-right">
                    {%if (o.order.paid_date_str) { %}
                        <span class="text-green custom-ml-4 cursor-pointer" data-wa-tooltip-content="Оплачен {%=o.order.paid_datetime_str %}" data-wa-tooltip-placement="left">
                            <i class="fas fa-check-circle"></i>
                        </span>
                    {% } %}
                    {%#o.order.total_str%}
                </div>
            </div>
            <div class="flexbox space-4">
                <div class="wide">
                    <p class="custom-mt-0 custom-mb-4" style="line-height: 1.2;">
                        <a href="?action=orders#/order/{%=o.order.id%}/" class="semibold custom-mr-4">{%=o.order.id_str%}</a>
                        <span class="opacity-80 break-words">{% if (o.order.contact.name) { %}{%#o.order.contact.name%}{% } %}</span>
                    </p>
                    <p class="hint custom-mt-4">
                        <span>
                        Создан {%=o.order.create_datetime_str%}
                        {%if (o.order.paid_date_str) { %}
                        <br>Оплачен {%=o.order.paid_datetime_str %}
                        {% } %}
                        </span>
                    </p>
                </div>
                <span class="align-right">
                    {%if (o.order.shipping_logo) { %}
                    <img style="max-height: 24px;vertical-align: text-top;" src="{%#o.order.shipping_logo%}" alt="{%#o.order.shipping_name.replace(/(<([^>]+)>)/gi, '')%}" title="{%#o.order.shipping_name.replace(/(<([^>]+)>)/gi, '')%}">
                    {% } %}
                    {%if (o.order.payment_logo) { %}
                    <img class="custom-ml-4" style="max-height: 24px;vertical-align: text-top;" src="{%#o.order.payment_logo%}" alt="{%#o.order.payment_name.replace(/(<([^>]+)>)/gi, '')%}" title="{%#o.order.payment_name.replace(/(<([^>]+)>)/gi, '')%}">
                    {% } %}
                </span>
            </div>
        </div>
    </div>

    
</div>

<?php }} ?><?php /* Smarty version Smarty-3.1.14, created on 2025-12-03 13:21:21
         compiled from "D:\xampp\htdocs\wa\wa-apps\shop\templates\actions\orders\skeleton\split.html" */ ?>
<?php if ($_valid && !is_callable('content_69302b416fe7d3_63439010')) {function content_69302b416fe7d3_63439010($_smarty_tpl) {?><?php /*  Call merged included template "./orders_list.inc.html" */
$_tpl_stack[] = $_smarty_tpl;
 $_smarty_tpl = $_smarty_tpl->setupInlineSubTemplate('./orders_list.inc.html', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0, '160104289369302b416497e1-65680165');
content_69302b416d01f6_73990932($_smarty_tpl);
$_smarty_tpl = array_pop($_tpl_stack); /*  End of included template "./orders_list.inc.html" */?>

<div class="skeleton">
    <div class="flexbox not-blank">
        <?php if (empty($_smarty_tpl->tpl_vars['no_sidebar']->value)){?>
        <div class="sidebar width-adaptive-widest height-auto custom-mr-0 box wide-mobile blank" id="js-split-order-sidebar">

            <?php if (empty($_smarty_tpl->tpl_vars['only_orders']->value)){?>
            <div class="flexbox middle custom-mb-16 custom-pt-4">
                <span class="button light-gray rounded custom-mr-16" style="width: 38px;height: 30px;"></span>
                <span class="skeleton-custom-circle custom-m-0 custom-mr-16" style="width: 16px;height: 16px;"></span>
                <span class="skeleton-line custom-m-0 custom-ml-8 custom-mr-16" style="width: 15px;height: 15px;"></span>
                <span class="skeleton-custom-circle custom-ml-auto custom-mb-0 custom-mr-16" style="width: 16px;height: 16px;"></span>
                <span class="skeleton-custom-circle custom-mb-0 custom-mr-16" style="width: 16px;height: 16px;"></span>
                <span class="skeleton-custom-circle custom-mb-0" style="width: 30px;height: 30px;"></span>
            </div>

            <div class="flexbox full-width">
                <span class="skeleton-custom-box" style="width: 49%; height: 69px;"></span>
                <span class="skeleton-custom-box" style="width: 49%; height: 69px;"></span>
            </div>
            <?php }?>

            <?php smarty_template_function_split_orders($_smarty_tpl,array('count'=>5));?>

            <div class="flexbox custom-mt-32">
                <span class="custom-m-auto custom-mb-32 skeleton-line" style="width: 30%; height: 7px"></span>
            </div>
        </div>
        <?php }?>
        <?php /*  Call merged included template "./split_body.html" */
$_tpl_stack[] = $_smarty_tpl;
 $_smarty_tpl = $_smarty_tpl->setupInlineSubTemplate('./split_body.html', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0, '160104289369302b416497e1-65680165');
content_69302b41706165_94172393($_smarty_tpl);
$_smarty_tpl = array_pop($_tpl_stack); /*  End of included template "./split_body.html" */?>
    </div>
</div>
<?php }} ?><?php /* Smarty version Smarty-3.1.14, created on 2025-12-03 13:21:21
         compiled from "D:\xampp\htdocs\wa\wa-apps\shop\templates\actions\orders\skeleton\split_body.html" */ ?>
<?php if ($_valid && !is_callable('content_69302b41706165_94172393')) {function content_69302b41706165_94172393($_smarty_tpl) {?><?php if (!function_exists('smarty_template_function_split_orders')) {
    function smarty_template_function_split_orders($_smarty_tpl,$params) {
    $saved_tpl_vars = $_smarty_tpl->tpl_vars;
    foreach ($_smarty_tpl->smarty->template_functions['split_orders']['parameter'] as $key => $value) {$_smarty_tpl->tpl_vars[$key] = new Smarty_variable($value);};
    foreach ($params as $key => $value) {$_smarty_tpl->tpl_vars[$key] = new Smarty_variable($value);}?>
    <?php $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['i']->step = 1;$_smarty_tpl->tpl_vars['i']->total = (int)ceil(($_smarty_tpl->tpl_vars['i']->step > 0 ? $_smarty_tpl->tpl_vars['count']->value+1 - (1) : 1-($_smarty_tpl->tpl_vars['count']->value)+1)/abs($_smarty_tpl->tpl_vars['i']->step));
if ($_smarty_tpl->tpl_vars['i']->total > 0){
for ($_smarty_tpl->tpl_vars['i']->value = 1, $_smarty_tpl->tpl_vars['i']->iteration = 1;$_smarty_tpl->tpl_vars['i']->iteration <= $_smarty_tpl->tpl_vars['i']->total;$_smarty_tpl->tpl_vars['i']->value += $_smarty_tpl->tpl_vars['i']->step, $_smarty_tpl->tpl_vars['i']->iteration++){
$_smarty_tpl->tpl_vars['i']->first = $_smarty_tpl->tpl_vars['i']->iteration == 1;$_smarty_tpl->tpl_vars['i']->last = $_smarty_tpl->tpl_vars['i']->iteration == $_smarty_tpl->tpl_vars['i']->total;?>
    <span class="skeleton-line" style="width: 99%;height: 67px;padding: 11px;margin: <?php echo $_smarty_tpl->tpl_vars['margin_height']->value;?>
 -10px;">
        <span class="skeleton-custom-circle" style="width: 65px;height: 65px;"></span>
    </span>
    <?php }} ?>
<?php $_smarty_tpl->tpl_vars = $saved_tpl_vars;
foreach (Smarty::$global_tpl_vars as $key => $value) if(!isset($_smarty_tpl->tpl_vars[$key])) $_smarty_tpl->tpl_vars[$key] = $value;}}?>

<?php if (!function_exists('smarty_template_function_split_orders_actions')) {
    function smarty_template_function_split_orders_actions($_smarty_tpl,$params) {
    $saved_tpl_vars = $_smarty_tpl->tpl_vars;
    foreach ($_smarty_tpl->smarty->template_functions['split_orders_actions']['parameter'] as $key => $value) {$_smarty_tpl->tpl_vars[$key] = new Smarty_variable($value);};
    foreach ($params as $key => $value) {$_smarty_tpl->tpl_vars[$key] = new Smarty_variable($value);}?>
    <?php $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['i']->step = 1;$_smarty_tpl->tpl_vars['i']->total = (int)ceil(($_smarty_tpl->tpl_vars['i']->step > 0 ? $_smarty_tpl->tpl_vars['count']->value+1 - (1) : 1-($_smarty_tpl->tpl_vars['count']->value)+1)/abs($_smarty_tpl->tpl_vars['i']->step));
if ($_smarty_tpl->tpl_vars['i']->total > 0){
for ($_smarty_tpl->tpl_vars['i']->value = 1, $_smarty_tpl->tpl_vars['i']->iteration = 1;$_smarty_tpl->tpl_vars['i']->iteration <= $_smarty_tpl->tpl_vars['i']->total;$_smarty_tpl->tpl_vars['i']->value += $_smarty_tpl->tpl_vars['i']->step, $_smarty_tpl->tpl_vars['i']->iteration++){
$_smarty_tpl->tpl_vars['i']->first = $_smarty_tpl->tpl_vars['i']->iteration == 1;$_smarty_tpl->tpl_vars['i']->last = $_smarty_tpl->tpl_vars['i']->iteration == $_smarty_tpl->tpl_vars['i']->total;?>
    <span class="button custom-mr-16 custom-mt-8 rounded light-gray" style="width: 140px;height: 40px;"></span>
    <?php }} ?>
<?php $_smarty_tpl->tpl_vars = $saved_tpl_vars;
foreach (Smarty::$global_tpl_vars as $key => $value) if(!isset($_smarty_tpl->tpl_vars[$key])) $_smarty_tpl->tpl_vars[$key] = $value;}}?>


<div class="article wider" id="js-split-order-content">
<style type="text/css">
@media screen and (max-width: 1200px) {
    .s-order-aux { display: none; }
}
</style>
<div class="article-body custom-py-20">
    <div class="content flexbox">
        <div class="width-100">
            <div class="flexbox middle">
                <span class="skeleton-header custom-mb-8" style="width: 14%;"></span>
                <span class="skeleton-line custom-ml-8 custom-mb-8" style="width: 14%;height: 30px;"></span>
                <span class="skeleton-line custom-ml-8 custom-mb-8" style="width: 15%;height: 17px;"></span>
            </div>
            <div class="flexbox wrap">
                <?php smarty_template_function_split_orders_actions($_smarty_tpl,array('count'=>5));?>

            </div>
            <span class="skeleton-custom-box custom-mt-32 custom-mb-12" style="height: 112px;margin-bottom: 1rem;"></span>

            <div class="flexbox custom-mb-24 space-16">
                <span class="skeleton-custom-box custom-mt-0" style="height: 160px;"></span>
                <span class="skeleton-custom-box custom-mt-0" style="height: 160px;"></span>
            </div>

            <span class="skeleton-custom-box custom-mt-32" style="height: 250px; margin-bottom: 2rem;"></span>

            <div class="flexbox">
                <span class="custom-ml-auto custom-mr-32 skeleton-line" style="height: 15px; width: 80px; margin-bottom: 2rem;"></span>
                <span class="skeleton-line custom-ml-32" style="height: 15px; width: 80px; margin-bottom: 2rem;"></span>
            </div>
            <div class="flexbox">
                <span class="custom-ml-auto custom-mr-32 skeleton-line" style="height: 21px; width: 80px; margin-bottom: 2rem;"></span>
                <span class="skeleton-line custom-ml-32" style="height: 21px; width: 80px; margin-bottom: 2rem;"></span>
            </div>
            <span class="skeleton-line" style="width: 40%;height: 15px;"></span>
            <span class="skeleton-line" style="width: 25%;height: 10px;"></span>
        </div>
        <div class="sidebar s-order-aux right width-adaptive mobile-friendly">
            <div class="box contentbox">
                <span class="skeleton-line" style="height: 10px; width: 90%;"></span>
                <div class="custom-mt-40" style="display: flex;flex-direction: column;justify-content: center;align-items: center;">
                    <span class="skeleton-line" style="height: 5px;"></span>
                    <span class="skeleton-line" style="height: 5px;"></span>
                    <span class="skeleton-line" style="height: 5px;"></span>
                    <span class="skeleton-line" style="height: 5px;"></span>
                    <span class="skeleton-line" style="height: 5px;"></span>

                    <span class="skeleton-line" style="height: 5px;"></span>
                    <span class="skeleton-line" style="height: 5px;"></span>
                    <span class="skeleton-line" style="height: 5px;"></span>

                    <span class="skeleton-line custom-mt-32 custom-mb-32" style="height: 2px;"></span>

                    <span class="skeleton-list custom-m-0 custom-ml-40 custom-mt-16" style="height: 14px; width: 85%;"></span>
                    <span class="skeleton-list custom-m-0 custom-ml-40 custom-mt-16" style="height: 14px; width: 85%;"></span>
                    <span class="skeleton-list custom-m-0 custom-ml-40 custom-mt-16" style="height: 14px; width: 85%;"></span>

                    <span class="button custom-mr-16 rounded light-gray custom-ml-0 custom-mt-16" style="width: 60px;height: 20px; align-self: flex-start;"></span>

                    <span class="skeleton-line custom-mt-32 custom-mb-32" style="height: 2px;"></span>
                    <span class="skeleton-line" style="height: 15px;"></span>
                </div>
                <span class="skeleton-line" style="height: 5px; width: 50%"></span>
                <span class="skeleton-line" style="height: 5px; width: 50%"></span>
            </div>
        </div>
    </div>
</div>
</div>
<?php }} ?>