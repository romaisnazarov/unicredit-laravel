@include(
    'various-content::chunks.faq_group.editor.list.' . $block['data']['style'],
    [
        'items' => $block['data']['items'],
        'meta' => $block['data']['meta'] ?? []
    ]
)
