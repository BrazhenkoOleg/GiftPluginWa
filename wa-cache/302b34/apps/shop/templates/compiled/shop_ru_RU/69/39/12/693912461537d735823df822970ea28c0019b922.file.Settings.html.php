<?php /* Smarty version Smarty-3.1.14, created on 2025-12-03 13:21:25
         compiled from "D:\xampp\htdocs\wa\wa-apps\shop\plugins\gift\templates\actions\settings\Settings.html" */ ?>
<?php /*%%SmartyHeaderCode:66875473369302b45dc9b94-89820762%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '693912461537d735823df822970ea28c0019b922' => 
    array (
      0 => 'D:\\xampp\\htdocs\\wa\\wa-apps\\shop\\plugins\\gift\\templates\\actions\\settings\\Settings.html',
      1 => 1764735814,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '66875473369302b45dc9b94-89820762',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'wa' => 0,
    'products' => 0,
    'p' => 0,
    'saved_ids' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.14',
  'unifunc' => 'content_69302b45decdc3_16663866',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_69302b45decdc3_16663866')) {function content_69302b45decdc3_16663866($_smarty_tpl) {?><style>
    #plugins-settings-form label {
        display: block;
        margin-bottom: 5px;
        cursor: pointer;
    }

    #plugins-settings-form input[type="checkbox"] {
        margin-right: 8px;
    }

    #plugins-settings-form .field.submit {
        margin-top: 15px;
    }

    #plugins-settings-form-status {
        display: none;
        margin-left: 10px;
        color: green;
    }

    /* Подсветка выбранных чекбоксов */
    #plugins-settings-form .value.is-active {
        background: rgba(123, 123, 123, 0.1);
        border-radius: 4px;
        padding: 2px 4px;
    }
</style>

<h1>Подарок для вас — Настройки</h1>

<form id="plugins-settings-form" method="post" action="?plugin=gift&action=saveSettings">
    <?php echo $_smarty_tpl->tpl_vars['wa']->value->csrf();?>


    <div class="fields-group">
        <div class="field">
            <div class="name">Товары для акции</div>
            <div class="value">
                <?php  $_smarty_tpl->tpl_vars['p'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['p']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['products']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['p']->key => $_smarty_tpl->tpl_vars['p']->value){
$_smarty_tpl->tpl_vars['p']->_loop = true;
?>
                    <label class="<?php if (in_array($_smarty_tpl->tpl_vars['p']->value['id'],$_smarty_tpl->tpl_vars['saved_ids']->value)){?>is-active<?php }?>">
                        <input type="checkbox" name="product_ids[]" value="<?php echo $_smarty_tpl->tpl_vars['p']->value['id'];?>
"
                            <?php if (in_array($_smarty_tpl->tpl_vars['p']->value['id'],$_smarty_tpl->tpl_vars['saved_ids']->value)){?>checked<?php }?>>
                        <?php echo $_smarty_tpl->tpl_vars['p']->value['name'];?>

                    </label>
                <?php } ?>
                <p class="hint">Выберите товары, которые будут участвовать в акции "Подарок для вас"</p>
            </div>
        </div>
    </div>

    <div class="field submit">
        <input type="submit" class="button green" value="Сохранить">
        <span id="plugins-settings-form-status">Сохранено</span>
    </div>
</form>

<script type="text/javascript">
(function($){
    $("#plugins-settings-form").on('submit', function(e){
        e.preventDefault();
        var $form = $(this);
        $.post($form.attr('action'), $form.serialize(), function(response){
            console.log(response); // Для отладки
            if(response && response.status === 'ok') {
                $("#plugins-settings-form-status").fadeIn(200).delay(1000).fadeOut(200);
            }
        }, 'json')
        .fail(function(jqXHR){
            console.error("Ошибка AJAX:", jqXHR.responseText);
        });
    });
})(jQuery);
</script>





<?php }} ?>