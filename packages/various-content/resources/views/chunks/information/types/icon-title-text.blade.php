@php
    /**
     * @var array $lines
     * @var array $content
     */
@endphp
<div class="card-info card-info_not-card mb-40 mb-20@xs">
    <div class="card-info__top">
        @if(!empty($icon))
            <x-svg-use class="card-info__top-icon" slug="{{$icon}}"/>
        @endif
        <p class="text-hero mb-10">{!! $textTitle !!}</p>
    </div>
    <div class="card-info__bottom">
    @if(!empty($content))
        <div class="content-margin">
            @foreach($content as $item)
                @include('various-content::chunks.editor.' . $item['type'], ['block' => $item])
            @endforeach
        </div>
    @elseif(!empty($lines))
            @foreach($lines as $text)
                <p @class(["text-body", "mb-15" => !$loop->last])>{!! \Tech\MainKernel\Services\Short::tippy($text) !!}</p>
            @endforeach
    @endif
    </div>
</div>
