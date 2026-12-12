<?php

namespace CustomData\Api;

use ApiEndpoint;

class CustomDataApi extends \Core\ApiController
{
    #[ApiEndpoint(type: 'get',
        url: '/CustomData/{schemaId}',
        tags: [
            0 => 'CustomData',
        ],
        description: 'Returns all data in one custom table.',
        parameters: [
            0 => [
                'name' => 'schemaId',
                'type' => 'int',
                'required' => true,
                'description' => 'The ID of the custom schema to retrieve data from.',
            ],
            1 => [
                'name' => 'namesMode',
                'in' => 'query',
                'required' => false,
                'enum' => ['id', 'name'],
                'description' => 'Returning data use id\'s of fields or names. Be carefull, becouse names can be chanegd by user.'
            ],
        ]
    )]
    public function getList(int $schemaId, ?string $namesMode = null)
    {
        $namesMode = $namesMode ?? 'id';
        $this->will('CustomData', 'show');
        $CustomData = new \CustomData\CustomData();
        return $CustomData->getAll($schemaId, $namesMode);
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
