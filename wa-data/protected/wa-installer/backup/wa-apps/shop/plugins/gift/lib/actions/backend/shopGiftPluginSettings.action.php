<?php
class shopGiftPluginSettingsAction extends waViewAction
{
    public function execute()
    {
        $plugin = wa()->getPlugin('gift');
        $this->view->assign('settings', $plugin->getSettings());
    }
}
