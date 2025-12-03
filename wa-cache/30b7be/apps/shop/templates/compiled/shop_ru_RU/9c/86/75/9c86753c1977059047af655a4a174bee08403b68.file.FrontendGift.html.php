<?php /* Smarty version Smarty-3.1.14, created on 2025-12-03 23:20:51
         compiled from "D:\xampp\htdocs\wa\wa-apps\shop\plugins\gift\templates\actions\frontend\FrontendGift.html" */ ?>
<?php /*%%SmartyHeaderCode:18868449916930b7c3149264-84735329%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9c86753c1977059047af655a4a174bee08403b68' => 
    array (
      0 => 'D:\\xampp\\htdocs\\wa\\wa-apps\\shop\\plugins\\gift\\templates\\actions\\frontend\\FrontendGift.html',
      1 => 1764799871,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '18868449916930b7c3149264-84735329',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'products' => 0,
    'p' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.14',
  'unifunc' => 'content_6930b7c3176789_78032259',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6930b7c3176789_78032259')) {function content_6930b7c3176789_78032259($_smarty_tpl) {?><style>
#gift-wheel { max-width: 700px; margin: 20px auto; text-align: center; font-family: Arial, sans-serif; }
h1 { margin-bottom: 20px; }

#wheel-wrapper { overflow: hidden; border: 1px solid #eee; border-radius: 10px; position: relative; height: 204px; }

#gift-wheel-container { display: flex; gap: 12px; position: absolute; left: 0; top: 0; }

.wheel-item { flex: 0 0 auto; width: 120px; padding: 10px; border: 2px solid #ddd; border-radius: 10px; text-align: center; background: #fafafa; transition: border-color 0.3s, box-shadow 0.3s; }
.wheel-item img { max-width: 100px; max-height: 100px; }
.wheel-item.wheel-highlight { border-color: #ff9800; box-shadow: 0 0 15px rgba(255,152,0,0.7); }

#spin-wheel-button { font-size: 18px; padding: 10px 20px; border-radius: 8px; background: #4caf50; color: white; border: none; cursor: pointer; margin-top: 15px; transition: 0.3s; }
#spin-wheel-button:hover { background: #43a047; }

#wheel-result { display: none; margin-top: 20px; padding: 15px; background: #e3f2fd; border-radius: 8px; }

#gift-email-form input[type="email"] { width: 100%; padding: 8px; margin: 8px 0; border: 1px solid #ccc; border-radius: 6px; }
#gift-email-form input[type="submit"] { padding: 10px 20px; background: #2196f3; border: none; color: white; border-radius: 6px; cursor: pointer; transition: 0.3s; }
#gift-email-form input[type="submit"]:hover { background: #1976d2; }
#gift-email-status { display: none; margin-left: 10px; color: green; }
</style>

<div id="gift-wheel">
  <h1>Подарок для вас!</h1>
  <div id="wheel-wrapper">
    <div id="gift-wheel-container">
      <?php  $_smarty_tpl->tpl_vars['p'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['p']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['products']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['p']->key => $_smarty_tpl->tpl_vars['p']->value){
$_smarty_tpl->tpl_vars['p']->_loop = true;
?>
      <div class="wheel-item" data-id="<?php echo $_smarty_tpl->tpl_vars['p']->value['id'];?>
" data-name="<?php echo $_smarty_tpl->tpl_vars['p']->value['name'];?>
">
        <?php if (isset($_smarty_tpl->tpl_vars['p']->value['image_path'])&&$_smarty_tpl->tpl_vars['p']->value['image_path']){?>
          <img src="<?php echo $_smarty_tpl->tpl_vars['p']->value['image_path'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['p']->value['name'];?>
">
        <?php }else{ ?>
          <div style="height:100px; display:flex; align-items:center; justify-content:center;"><?php echo $_smarty_tpl->tpl_vars['p']->value['name'];?>
</div>
        <?php }?>
        <div style="margin-top:6px;"><?php echo $_smarty_tpl->tpl_vars['p']->value['name'];?>
</div>
      </div>
      <?php } ?>
    </div>
  </div>

  <button id="spin-wheel-button">Крутить</button>

  <div id="wheel-result">
    <p style="font-size:18px;">Вы выиграли: <strong id="gift-name" style="color:#d32f2f;"></strong></p>
    <form id="gift-email-form">
      <input type="hidden" name="product_id" id="selected-product-id">
      <input type="email" name="email" placeholder="Ваш email" required>
      <input type="submit" value="Получить подарок">
      <span id="gift-email-status">Отправлено!</span>
    </form>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<script>
$(function() {
    var container = $('#gift-wheel-container');
    var wrapper = $('#wheel-wrapper');
    var items = $('.wheel-item');
    if(items.length === 0) return;

    container.append(container.html());

    var totalItems = items.length;
    var itemWidth = items.outerWidth(true);
    var pos = 0;

    function spinWheel(callback) {
        var winnerIndex = Math.floor(Math.random() * totalItems);
        var center = wrapper.width()/2 - itemWidth/2;
        var winnerPos = winnerIndex * itemWidth;

        var duration = 5000;
        var start = 0;
        var startPos = pos;
        var extraRotations = totalItems * itemWidth * 5;
        var distance = extraRotations + winnerPos - startPos;

        function animate(timestamp) {
            if(!start) start = timestamp;
            var elapsed = timestamp - start;
            var t = elapsed / duration;
            if(t>1) t=1;

            var progress = 1 - Math.pow(1 - t, 3);
            var currentPos = startPos + distance * progress;

            currentPos = currentPos % (totalItems*itemWidth);
            container.css('transform', 'translateX(' + (center - currentPos) + 'px)');

            var centerPos = currentPos;
            items.removeClass('wheel-highlight');
            items.each(function(i){
                var itemCenter = i*itemWidth + itemWidth/2;
                if(Math.abs(itemCenter - centerPos) < itemWidth/2) $(this).addClass('wheel-highlight');
            });

            if(t < 1) requestAnimationFrame(animate);
            else {
                pos = winnerPos;
                container.css('transform','translateX(' + (center - pos) + 'px)');
                items.removeClass('wheel-highlight');
                items.eq(winnerIndex).addClass('wheel-highlight');
                callback(items.eq(winnerIndex));
            }
        }
        requestAnimationFrame(animate);
    }

    $('#spin-wheel-button').on('click', function() {
        var btn = $(this);
        btn.prop('disabled',true).text("Крутим...");
        spinWheel(function(winner){
            $('#gift-name').text(winner.data('name'));
            $('#selected-product-id').val(winner.data('id'));
            $('#wheel-result').fadeIn();
            btn.prop('disabled',false).text("Крутить");
        });
    });

    var $form = $('#gift-email-form');
    var $status = $('#gift-email-status');

    $form.on('submit', function(e) {
        e.preventDefault();
        $status.hide();

        var email = $form.find('input[name="email"]').val();
        var product_id = $form.find('input[name="product_id"]').val();

        $.ajax({
            url: "/wa/shop/gift/mail/",
            method: "POST",
            data: {
                'email': email,
                'product_id': product_id
            },
            dataType: "json",
            success: function(resp) {
                if (resp.status === 'ok') {
                    $status.text("Отправлено!").fadeIn().delay(1500).fadeOut();
                    $form.trigger('reset');
                } else {
                    $status.text("Ошибка: " + resp.errors).fadeIn();
                }
            },
            error: function(xhr) {
                console.log("AJAX error:", xhr.responseText);
                $status.text("Ошибка при отправке.").fadeIn();
            }
        });
    });
});
</script>

<?php }} ?>