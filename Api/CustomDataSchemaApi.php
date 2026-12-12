<?php

namespace CustomData\Api;

use ApiEndpoint;

class CustomDataSchemaApi extends \Core\ApiController
{
    #[ApiEndpoint(type: 'get',
        url: 'CustomData',
        tags: [
            0 => 'CustomData',
        ],
        description: 'This endpoint lists custom schemas. Custom schema allows to keep data in database by user-defined schema. For LLM: if user want\'s to find something you can\'t see in list of endpoints, try checking this endpoint.',
        responses: [
            200 =>
                [
                    'content' =>
                        [
                            'application/json' =>
                                [
                                    'schema' =>
                                        [
                                            'type' => 'array',
                                            'items' =>
                                                [
                                                    'type' => 'object',
                                                    'properties' =>
                                                        [
                                                            'id' =>
                                                                [
                                                                    'type' => 'integer',
                                                                ],
                                                            'name' =>
                                                                [
                                                                    'type' => 'string',
                                                                ],
                                                            'is_archived' =>
                                                                [
                                                                    'type' => 'boolean',
                                                                ],
                                                            'created' =>
                                                                [
                                                                    'type' => 'string',
                                                                    'format' => 'date-time',
                                                                ],
                                                            'updated' =>
                                                                [
                                                                    'type' => 'string',
                                                                    'format' => 'date-time',
                                                                ],
                                                        ],
                                                ],
                                        ],
                                ],
                        ],
                ],
        ],
    )]
    public function getList()
    {
        $this->will('CustomDataSchema', 'show');
        $CustomDataSchema = new \CustomData\CustomDataSchema();
        $ret = $CustomDataSchema->getAll();
        foreach ($ret as $x) {
            $x->_links = ['schema' => ['href' => "/CustomData/{$x->id}/Schema"]];
        }
        return $ret;
    }


    #[ApiEndpoint(
        type: 'get',
        url: 'CustomData/{schemaId}/Schema',
        tags: [
            0 => 'CustomData',
        ],
        description: 'Get one schema of CustomData with fields.',
        responses: [
            200 =>
                [
                    'content' =>
                        [
                            'application/json' =>
                                [
                                    'schema' =>
                                        [
                                            'type' => 'object',
                                            'properties' =>
                                                [
                                                    'id' =>
                                                        [
                                                            'type' => 'integer',
                                                            'format' => NULL,
                                                        ],
                                                    'name' =>
                                                        [
                                                            'type' => 'string',
                                                            'format' => NULL,
                                                        ],
                                                    'is_archived' =>
                                                        [
                                                            'type' => 'boolean',
                                                            'format' => NULL,
                                                        ],
                                                    'created' =>
                                                        [
                                                            'type' => 'string',
                                                            'format' => 'date-time',
                                                        ],
                                                    'updated' =>
                                                        [
                                                            'type' => 'string',
                                                            'format' => 'date-time',
                                                        ],
                                                ],
                                        ],
                                ],
                        ],
                ],
        ],
        parameters: [
            0 =>
                [
                    'name' => 'schemaId',
                    'in' => 'path',
                    'required' => true,
                ]
        ],
    )]
    public function getOneById(int $id)
    {
        $this->will('CustomDataSchema', 'show');
        $CustomDataSchema = new \CustomData\CustomDataSchema();
        return $CustomDataSchema->getById($id);
    }


    #[ApiEndpoint(
        type: 'post',
        url: 'CustomData',
        tags: [
            0 => 'CustomData',
        ],
        description: 'Create new custom schema table. Fields are columns.',
        responses: [
            200 =>
                [
                    'content' =>
                        [
                            'application/json' =>
                                [
                                    'schema' =>
                                        [
                                            'type' => 'object',
                                            'properties' =>
                                                [
                                                    'id' =>
                                                        [
                                                            'type' => 'integer',
                                                            'format' => NULL,
                                                        ],
                                                    'name' =>
                                                        [
                                                            'type' => 'string',
                                                            'format' => NULL,
                                                        ],
                                                    'is_archived' =>
                                                        [
                                                            'type' => 'boolean',
                                                            'format' => NULL,
                                                        ],
                                                    'created' =>
                                                        [
                                                            'type' => 'string',
                                                            'format' => 'date-time',
                                                        ],
                                                    'updated' =>
                                                        [
                                                            'type' => 'string',
                                                            'format' => 'date-time',
                                                        ],
                                                ],
                                        ],
                                ],
                        ],
                ],
        ],
        requestBody: [
            'content' =>
                [
                    'application/json' =>
                        [
                            'schema' =>
                                [
                                    'type' => 'object',
                                    'properties' =>
                                        [
                                            'name' =>
                                                [
                                                    'type' => 'string',
                                                    'format' => NULL,
                                                ],
                                            'fields' =>
                                                [
                                                    'type' => 'array',
                                                    'items' => [
                                                        'type' => 'object',
                                                        'properties' => [
                                                            'name' =>
                                                                [
                                                                    'type' => 'string',
                                                                ],
                                                            'type' =>
                                                                [
                                                                    'type' => 'string',
                                                                    'enum' => ['text'],
                                                                ],
                                                        ]
                                                    ]
                                                ],
                                        ],
                                ],
                        ],
                ],
        ],
    )]
    public function insert($data)
    {
        $this->will('CustomDataSchema', 'add');
        $CustomDataSchema = new \CustomData\CustomDataSchema();
        $id = $CustomDataSchema->insert($data);
        return $CustomDataSchema->getById($id);
    }

    #[ApiEndpoint(
        type: 'put',
        url: 'CustomData/{schemaId}/schema',
        tags: [
            0 => 'CustomData',
        ],
        description: 'Update custom schema table. Fields are columns.',
        responses: [
            200 =>
                [
                    'content' =>
                        [
                            'application/json' =>
                                [
                                    'schema' =>
                                        [
                                            'type' => 'object',
                                            'properties' =>
                                                [
                                                    'id' =>
                                                        [
                                                            'type' => 'integer',
                                                            'format' => NULL,
                                                        ],
                                                    'name' =>
                                                        [
                                                            'type' => 'string',
                                                            'format' => NULL,
                                                        ],
                                                    'is_archived' =>
                                                        [
                                                            'type' => 'boolean',
                                                            'format' => NULL,
                                                        ],
                                                    'created' =>
                                                        [
                                                            'type' => 'string',
                                                            'format' => 'date-time',
                                                        ],
                                                    'updated' =>
                                                        [
                                                            'type' => 'string',
                                                            'format' => 'date-time',
                                                        ],
                                                ],
                                        ],
                                ],
                        ],
                ],
        ],
        parameters: [
            0 =>
                [
                    'name' => 'schemaId',
                    'in' => 'path',
                    'required' => true,
                ],
        ],
        requestBody: [
            'content' =>
                [
                    'application/json' =>
                        [
                            'schema' =>
                                [
                                    'type' => 'object',
                                    'properties' =>
                                        [
                                            'name' =>
                                                [
                                                    'type' => 'string',
                                                    'format' => NULL,
                                                ],
                                            'fields' =>
                                                [
                                                    'type' => 'array',
                                                    'items' => [
                                                        'type' => 'object',
                                                        'properties' => [
                                                            'name' =>
                                                                [
                                                                    'type' => 'string',
                                                                ],
                                                            'type' =>
                                                                [
                                                                    'type' => 'string',
                                                                    'enum' => ['text'],
                                                                ],
                                                        ]
                                                    ]
                                                ],
                                        ],
                                ],
                        ],
                ],
        ],
    )]
    public function update($data, int $id)
    {
        $this->will('CustomDataSchema', 'edit');
        $CustomDataSchema = new \CustomData\CustomDataSchema();
        $CustomDataSchema->update($id, $data);
        return $CustomDataSchema->getById($id);
    }


}
