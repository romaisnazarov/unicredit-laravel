<div class="faq__heading">
    @isset($icon)
        <x-svg-use class="faq__svg" :slug="$icon"/>
    @endisset
    @isset($title)
        <h3>{!! $title !!}</h3>
    @endisset
</div>
