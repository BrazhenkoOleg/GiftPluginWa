<?php
class shopGiftPluginBackendSaveSettingsAction extends waViewAction
{
    public function execute()
    {
        $plugin = wa()->getPlugin('gift');

        // Получаем массив выбранных товаров из POST
        $product_ids = waRequest::post('product_ids', [], waRequest::TYPE_ARRAY);

        // Сохраняем
        $plugin->setProductIds(array_map('intval', $product_ids));

        // Возвращаем JSON
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => 'ok']);
        exit; // важно завершить выполнение, чтобы Smarty не пытался рендерить шаблон
    }
}
