@php
    /**
     * @var array $block
     */
    use Tech\Various\Content\Services\Editor\EditorBlockHelper;

    $marginClass = EditorBlockHelper::marginClasses($block);
@endphp

@if(!empty($block['data']['video_url']))
    <div @class([
       'card-video',
       $marginClass => !empty($marginClass)
   ])>
        <video class="card-video__video minH-[400px] maxH-[600px]" controls="true"
               @if(!empty($block['data']['poster_url'])) poster="{{$block['data']['poster_url']}}"@endif>
            <source src="{{$block['data']['video_url']}}" type="video/mp4"/>
        </video>
    </div>
@endif
