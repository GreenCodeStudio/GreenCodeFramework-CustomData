<?php

namespace CustomData\Api;

class CustomDataApi extends \Core\ApiController
{

    public function getList()
    {
        $this->will('CustomData', 'show');
        $CustomData = new \CustomData\CustomData();
        return $CustomData->getAll();
    }

    public function getOneById(int $id)
    {
        $this->will('CustomData', 'show');
        $CustomData = new \CustomData\CustomData();
        return $CustomData->getById($id);
    }

    public function insert($data)
    {
        $this->will('CustomData', 'add');
        $CustomData = new \CustomData\CustomData();
        $id = $CustomData->insert($data);
        return $CustomData->getById($id);
    }

    public function update($data, int $id)
    {
        $this->will('CustomData', 'edit');
        $CustomData = new \CustomData\CustomData();
        $CustomData->update($id, $data);
        return $CustomData->getById($id);
    }


}
