<div class="check-list">
    <ul class="check-list__items">
        @foreach ($block['data']['items'] as $item)
            <li class="check-list__item">
                @if($item['meta']['checked'])
                    <span style="display: inline-flex; align-items: center; justify-content: center; width: 20px; height: 20px; background-color: #4CAF50; color: white; border-radius: 3px; margin-right: 10px; flex-shrink: 0;">✓</span>
                @else
                    <span style="display: inline-flex; align-items: center; justify-content: center; width: 20px; height: 20px; border: 2px solid #ccc; border-radius: 3px; margin-right: 10px; flex-shrink: 0;">○</span>
                @endif
                <span style="line-height: 1.4;">{!! html_entity_decode($item['content']) !!}</span>

                @if(!empty($item['items']))
                    <ul style="list-style: none; padding-left: 30px; margin: 10px 0 0 0;">
                        @foreach ($item['items'] as $subItem)
                            <li style="display: flex; align-items: flex-start; margin-bottom: 8px; gap: 10px;">
                                @if($subItem['meta']['checked'])
                                    <span style="display: inline-flex; align-items: center; justify-content: center; width: 18px; height: 18px; background-color: #4CAF50; color: white; border-radius: 3px; flex-shrink: 0;">✓</span>
                                @else
                                    <span style="display: inline-flex; align-items: center; justify-content: center; width: 18px; height: 18px; border: 2px solid #ccc; border-radius: 3px; flex-shrink: 0;">○</span>
                                @endif
                                <span style="line-height: 1.4;">{!! html_entity_decode($subItem['content']) !!}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>
</div>
