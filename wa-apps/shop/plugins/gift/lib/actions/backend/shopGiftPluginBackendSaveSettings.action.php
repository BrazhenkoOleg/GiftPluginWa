<?php
class shopGiftPluginBackendSaveSettingsAction extends waViewAction
{
    public function execute()
    {
        $plugin = wa()->getPlugin('gift');
        $product_ids = waRequest::post('product_ids', [], waRequest::TYPE_ARRAY);

        $plugin->setProductIds(array_map('intval', $product_ids));

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => 'ok']);
        exit;
    }
}
