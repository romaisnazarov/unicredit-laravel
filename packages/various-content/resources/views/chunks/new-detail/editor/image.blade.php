@if(!isset($block['data']['file']['url']))
    @php
        return;
    @endphp
@endif
<div class="news-content__wrap-image">
    <picture>
        <img src="{{$block['data']['file']['url']}}" alt="" loading="lazy" decoding="async"/>
    </picture>
    @if(!empty($block['data']['caption']))
        <p>{{$block['data']['caption']}}</p>
    @endif
</div>
