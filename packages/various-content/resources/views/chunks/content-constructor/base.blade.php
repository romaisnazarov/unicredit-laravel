@php
    if (!empty($data['content'])) {
        $createListAndReset = function(string $type, array &$list, array &$contents, bool &$divider) {
            if (!empty($list)) {
                $contents[] = [
                    'type' => $type === 'list_item' ? 'list' : 'text-list',
                    'divider' => $divider,
                    'items' => $list
                ];
                $list = [];
                $divider = false;
            }
        };

        $contents = [];
        $currentList = [];
        $listType = '';
        $dividerAfter = false;

        foreach ($data['content'] as $content) {
            if (in_array($content['type'], ['list_item', 'text_list_item'], true)) {
                if ($listType !== $content['type']) {
                    $createListAndReset($listType, $currentList, $contents, $dividerAfter);
                    $listType = $content['type'];
                }

                $currentList[] = [
                    'text' => $content['text'],
                    'class' => $content['class'] ?? ''
                ];

                if ($content['divider'] ?? false) {
                    $dividerAfter = true;
                }
            } else {
                $createListAndReset($listType, $currentList, $contents, $dividerAfter);
                $contents[] = $content;
                $listType = '';
            }
        }

        $createListAndReset($listType, $currentList, $contents, $dividerAfter);
    }
@endphp

@if(!empty($contents))
    @foreach($contents as $content)
        @if($content['type'] === 'tags')
            @php
                $tags = explode(',', $content['text'])
            @endphp
            <div @class([
                        'tag-list',
                        $content['class'] ?? '' => !empty($content['class'])
                    ])>
                @foreach($tags as $tag)
                    <span class="tag tag_gray px-12">{!! trim($tag) !!}</span>
                @endforeach
            </div>
        @elseif($content['type'] === 'list' && !empty($content['items']))
            <ul @class([
                            'list mt-10',
                            $content['class'] ?? '' => !empty($content['class'])
                    ])>
                @foreach($content['items'] as $li)
                    <li @class([
                        $li['class']
                    ])>
                        {!! $li['text'] !!}
                    </li>
                @endforeach
            </ul>
        @elseif($content['type'] === 'text-list' && !empty($content['items']))
            <div class="mb-20">
                @foreach($content['items'] as $item)
                    <p class="text-body {{$item['class']}}">
                        {!! $item['text'] !!}
                    </p>
                @endforeach
            </div>
        @else
            <p @class([
                    'text-subtitle mb-10' => $content['type'] === 'subtitle',
                    'text-body' => $content['type'] === 'text',
                    $content['class'] ?? '' => !empty($content['class'])
                ])>{!! $content['text'] !!}</p>
        @endif

        @if((bool)$content['divider'] === true)
            <hr class="divider">
        @endif
    @endforeach
@endif
