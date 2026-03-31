<div class="accordion">
    <div class="accordion__title-wrap">
        <p class="text-subtitle accordion__title">{!! $item['question'] !!}</p>
        <x-svg-use class="accordion__svg-icon" slug="arrow-dropdown"/>
    </div>
    <div class="accordion__body">
        <div class="accordion__content">
            <div class="accordion__text-wrap">
                <p class="text-body">{!! $item['answer'] !!}</p>
            </div>
        </div>
    </div>
</div>
