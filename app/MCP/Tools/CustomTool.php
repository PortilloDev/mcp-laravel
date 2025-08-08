<?php

namespace App\MCP\Tools;

use Illuminate\Support\Facades\Validator;
use OPGG\LaravelMcpServer\Enums\ProcessMessageType;
use OPGG\LaravelMcpServer\Exceptions\Enums\JsonRpcErrorCode;
use OPGG\LaravelMcpServer\Exceptions\JsonRpcErrorException;
use OPGG\LaravelMcpServer\Services\ToolService\ToolInterface;
class CustomTool implements ToolInterface
{

    public function isStreaming(): bool
    {
        return false;
    }


    public function name(): string
    {
        return 'custom';
    }


    public function description(): string
    {
        return 'Description of CustomTool - explain what this tool does and its purpose. Replace with specific details about functionality, inputs, outputs, and use cases.';
    }


    public function inputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'userId' => [
                    'type' => 'integer',
                    'description' => 'The unique identifier for the user.',
                ],
                'text' => [
                    'type' => 'string',
                    'description' => 'Description for the user.',
                ],
                'includeDetails' => [
                    'type' => 'boolean',
                    'description' => 'Whether to include extended details in the response.',
                    'default' => false, // You can specify default values
                ],
            ],
            'required' => ['userId'], // Specifies which properties are mandatory
        ];
    }

    public function annotations(): array
    {
        return [
            'title' => 'CustomTool',
            'readOnlyHint' => true,
            'destructiveHint' => false,
            'idempotentHint' => false,
            'openWorldHint' => false,

            // Custom annotations are also allowed
        ];
    }

    public function execute(array $arguments): mixed
    {
        // 1. Validar entrada
        $validator = Validator::make($arguments, [
            'text' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            throw new JsonRpcErrorException(
                message: 'Validation failed: ' . $validator->errors()->first(),
                code: JsonRpcErrorCode::INVALID_PARAMS
            );
        }

        // 2. Procesar
        $text = $arguments['text'];

        // 3. Responder (estructura libre, pero clara)
        return [
            'text'   => $text,
            'length' => mb_strlen($text),
            'meta'   => [
                'executed_at' => now()->toISOString(),
                'tool'        => 'EchoTool',
            ],
        ];
    }

}
