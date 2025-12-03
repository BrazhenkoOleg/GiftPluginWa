<?php

class crmContactDeleteMethod extends crmApiAbstractMethod
{
    protected $method = self::METHOD_DELETE;

    public function execute()
    {
        $contact_ids = (array) $this->get('id', true);

        $contact_ids = crmHelper::dropNotPositive($contact_ids);
        if (empty($contact_ids)) {
            throw new waAPIException('empty_id', sprintf_wp('Missing required parameter: “%s”.', 'id'), 400);
        }

        $operation = new crmContactOperationDelete(['contacts' => $this->getContactsMicrolist($contact_ids, ['id', 'name', 'is_user'])]);
        $result = $operation->execute();

        if ($result['count'] > 30) {
            crmHelper::logAction('contacts_delete', $result['log_params']);
        } else {
            crmHelper::logAction('contact_delete', $result['log_params']);
        }

        $this->response = [
            'count'   => ifset($result, 'count', null),
            'message' => sprintf(
                _w("%d contact has been deleted", "%d contacts have been deleted", $result['count']),
                $result['count']
            )
        ];
    }
}
