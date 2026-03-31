<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class InlineDocumentTool extends EditorTool
{
    protected string $class = 'InlineDocument';
    protected string $key = 'inline_document';
    public function __construct(array $config = [])
    {
        parent::__construct(array_merge([
            'isTest' => env('IS_TEST'),
            'testUser' => env('TEST_BASIC_USER'),
            'testPass' => env('TEST_BASIC_PASS'),
        ], $config));
    }
}
