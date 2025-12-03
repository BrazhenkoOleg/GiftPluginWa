<?php

return array(
    'product_ids' => array(
        'title'        => 'Товары для акции',
        'description'  => 'Выберите товары, участвующие в акции "Подарок для вас"',
        'control_type' => waHtmlControl::CHECKBOX, 
        'options_callback' => array('shopGiftPlugin', 'getProductsList'),
        'multiple'     => true, 
        'value'        => array(),
    ),
);
