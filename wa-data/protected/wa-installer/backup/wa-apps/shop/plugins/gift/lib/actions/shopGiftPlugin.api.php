<?php
class shopGiftPluginApi extends waJsonController
{
    public function execute()
    {
        $action = waRequest::post('action', '');
        $plugin = wa()->getPlugin('gift');

        switch ($action) {
            case 'get_gift':
                $ids = array_filter(array_map('intval', explode(',', $plugin->getSettings('product_ids'))));
                if (!$ids) { $this->errors = ['Нет доступных товаров']; return; }

                $random_id = $ids[array_rand($ids)];
                $product_model = new shopProductModel();
                $product = $product_model->getById($random_id);
                if (!$product) { $this->errors = ['Товар не найден']; return; }

                $this->response = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => shop_currency($product['price']),
                    'image' => shopImage::getUrl($product),
                    'url' => wa()->getRouteUrl('/frontend/product/', ['product_url' => $product['url']]),
                ];
                break;

            case 'send_email':
                $email = waRequest::post('email');
                $product = waRequest::post('product');

                if (!waEmailValidator::isValid($email)) { $this->errors = ['Некорректный Email']; return; }

                $subject = "Ваш подарок!";
                $body = "Здравствуйте!\n\nВаш подарок — товар: «{$product['name']}»\nЦена: {$product['price']}\nСсылка: {$product['url']}\n\nСпасибо, что участвуете в акции!";
                $message = new waMailMessage($subject, nl2br($body));
                $message->setTo($email);
                $message->send();

                $this->response = ['status' => 'ok'];
                break;
        }
    }
}
