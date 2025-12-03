<?php /* Smarty version Smarty-3.1.14, created on 2025-12-03 13:21:20
         compiled from "D:\xampp\htdocs\wa\wa-apps\shop\templates\actions\backend\BackendLoc.html" */ ?>
<?php /*%%SmartyHeaderCode:175646270269302b408be785-73337807%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8781cb613c8efcf819c8eaf93139c9355faabed2' => 
    array (
      0 => 'D:\\xampp\\htdocs\\wa\\wa-apps\\shop\\templates\\actions\\backend\\BackendLoc.html',
      1 => 1540900260,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '175646270269302b408be785-73337807',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'strings' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.14',
  'unifunc' => 'content_69302b408e14e9_83957121',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_69302b408e14e9_83957121')) {function content_69302b408e14e9_83957121($_smarty_tpl) {?>$.wa.locale = $.extend($.wa.locale, <?php ob_start();?><?php echo json_encode($_smarty_tpl->tpl_vars['strings']->value);?>
<?php $_tmp1=ob_get_clean();?><?php echo $_tmp1;?>
);<?php }} ?>