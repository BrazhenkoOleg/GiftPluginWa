<?php
class shopGiftPluginSettingsAction extends waViewAction
{
    public function execute()
    {
        $plugin = wa()->getPlugin('gift');
        $product_model = new shopProductModel();
        $products = $product_model->select('id,name')->fetchAll();
        $saved_ids = $plugin->getProductIds();

        $this->view->assign([
            'products' => $products,
            'saved_ids' => $saved_ids,
        ]);
    }
}

