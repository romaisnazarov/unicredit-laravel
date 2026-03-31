@php
    $video = isset($picture['XXL']) ? $picture['XXL']->url() : '';
@endphp

    <div class="card-video">
        <video class="card-video__video minH-[400px] maxH-[600px]" controls="true">
            <source src="{{$video}}" type="video/mp4"/>
        </video>
    </div>


