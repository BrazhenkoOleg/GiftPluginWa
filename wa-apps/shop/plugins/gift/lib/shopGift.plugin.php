<?php
class shopGiftPlugin extends shopPlugin
{
    // Получаем массив выбранных product_ids
    public function getProductIds(): array
    {
        $ids = $this->getSettings('product_ids');
        if (!$ids) return [];

        if (is_string($ids)) {
            return array_filter(array_map('intval', explode(',', $ids)));
        }

        if (is_array($ids)) {
            return array_map('intval', $ids);
        }

        return [];
    }

    // Сохраняем product_ids
    public function setProductIds(array $ids): void
    {
        $ids_string = implode(',', $ids);
        $model = new waAppSettingsModel();
        $model->set(['shop', 'gift'], 'product_ids', $ids_string);
    }
}
