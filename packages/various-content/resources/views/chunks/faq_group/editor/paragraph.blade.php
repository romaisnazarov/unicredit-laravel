@if(!empty($block['data']['text']))
    <p @class(['text-body', 'mb-15', ...array_filter([$block['tunes']['paragraphType']['typeClassName'] ?? null])])>{!! $block['data']['text'] !!}</p>
@endif
