@if(!isset($block['data']['caption']))
    @php
        return;
    @endphp
@endif

<video controls="true" poster="{{$block['data']['file']['url']}}">
    <source src="{{$block['data']['caption']}}" type="video/mp4"/>
</video>


