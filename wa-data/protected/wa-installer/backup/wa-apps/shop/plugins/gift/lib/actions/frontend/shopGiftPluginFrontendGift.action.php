<?php
class shopGiftPluginFrontendGiftAction extends waViewAction
{
    public function execute()
    {
        $plugin = wa()->getPlugin('gift');
        $product_ids = $plugin->getSettings('product_ids');
        $ids = array_filter(array_map('intval', explode(',', $product_ids)));
        $this->view->assign(['ids' => $ids]);
    }
}
