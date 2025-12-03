<?php

class shopGiftPluginFrontendSpinController extends waController
{
    public function execute()
    {
        // Если запрос на получение товаров
        if (waRequest::get('get_products')) {
            $plugin = wa()->getPlugin('gift');
            $product_ids = $plugin->getProductIds();

            $product_model = new shopProductModel();
            $products_data = [];
            foreach ($product_ids as $id) {
                $p = $product_model->getById($id);
                if ($p) {
                    $products_data[] = [
                        'id' => $p['id'],
                        'name' => $p['name'],
                        'price' => $p['price'],
                        'image' => !empty($p['image_path']) ? $p['image_path'] : '',
                    ];
                }
            }

            $this->response = [
                'status' => 'ok',
                'products' => $products_data,
            ];
            return $this->responseAsJson($this->response);
        }
    }

    private function responseAsJson($data)
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
