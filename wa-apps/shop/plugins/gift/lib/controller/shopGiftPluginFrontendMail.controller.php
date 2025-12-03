<?php

class shopGiftPluginFrontendMailController extends waJsonController
{
    public function execute()
    {
        $email = waRequest::post('email', '', waRequest::TYPE_STRING_TRIM);
        $product_id = waRequest::post('product_id', 0, waRequest::TYPE_INT);

        if (!$email || !$product_id) {
            $this->errors = 'Не указан email или товар';
            return;
        }

        $product_model = new shopProductModel();
        $product = $product_model->getById($product_id);

        if (!$product) {
            $this->errors = 'Товар не найден';
            return;
        }

        $subject = 'Ваш подарок!';
        $product_url = wa()->getRouteUrl('shop/frontend/product', ['product_url' => $product['url']], true);

        $body = '<!DOCTYPE html>
            <html lang="ru">
            <head>
            <meta charset="UTF-8">
            <title>Ваш подарок</title>
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; background: #f9f9f9; }
                h1 { color: #d32f2f; }
                a { color: #2196f3; text-decoration: none; }
                .footer { margin-top: 20px; font-size: 12px; color: #777; }
            </style>
            </head>
            <body>
            <div class="container">
                <h1>Поздравляем!</h1>
                <p>Вы выиграли подарок:</p>
                <p><strong>' . htmlspecialchars($product['name']) . '</strong></p>
                <p>Цена: ' . shop_currency($product['price'], $product['currency']) . '</p>
                <p>Ссылка на товар: <a href="' . $product_url . '">' . $product_url . '</a></p>
                <p>Спасибо за участие в акции!</p>
                <div class="footer">Это автоматическое сообщение. Пожалуйста, не отвечайте на него.</div>
            </div>
            </body>
            </html>';

        try {
            $mail = new waMailMessage($subject, $body, 'text/html');
            $mail->setTo($email);
            $mail->setFrom('myweb1234@mail.ru', 'Магазин');

            if (!$mail->send()) {
                throw new waException('Не удалось отправить письмо.');
            }

            $this->response = ['status' => 'ok'];

        } catch (Exception $e) {
            $this->errors = 'Ошибка отправки: ' . $e->getMessage();
        }
    }
}
