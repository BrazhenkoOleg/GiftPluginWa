<?php

class shopGiftPluginFrontendGiftAction extends waViewAction
{
    public function execute()
    {
        $plugin = wa()->getPlugin('gift');
        $products_ids = $plugin->getProductIds();

        $product_model = new shopProductModel();
        $images_model  = new shopProductImagesModel();

        $products_data = [];

        foreach ($products_ids as $id) {

            $p = $product_model->getById($id);
            if (!$p) {
                continue;
            }

            // Получаем основное изображение товара
            if (!empty($p['image_id'])) {
                $image = $images_model->getById($p['image_id']);
                if ($image) {
                    // передаём объект изображения — БЕЗ ошибок
                    $p['image_path'] = shopImage::getUrl($image, '200x200');
                } else {
                    $p['image_path'] = null;
                }
            } else {
                $p['image_path'] = null;
            }

            $products_data[] = $p;
        }

        $this->view->assign('products', $products_data);
        $this->setTemplate('FrontendGift.html');
    }
}
