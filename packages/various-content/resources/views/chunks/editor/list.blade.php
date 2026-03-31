@include(
    'various-content::chunks.editor.list.' . $block['data']['style'],
    [
        'items' => $block['data']['items'],
        'meta' => $block['data']['meta'] ?? []
    ]
)
