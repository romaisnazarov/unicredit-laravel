@php
    $contents = $program->contents_tod ?? [];
@endphp
<div class="col-{{ 12 / $columns }} col-3@xs">
    <div class="card-simple p-25 p-15@xs bg-primary-k1 {{$height ?? ''}}">
        <p class="text-hero border-bottom mb-25 pb-10">{!! $program->tod?->title !!}</p>

        @forelse($contents as $content)
            @php
                $class = '';
                if($content['type'] == "subtitle") {
                    $class .= "text-subtitle " . (!$loop->last ? 'mb-10 ' : '');
                }

                if($content['type'] == "text") {
                    $class .= "text-body " .  (!$loop->last ? 'mb-15 ' : '');
                }
                $class .= $content['class'] ?? '';
            @endphp
            <p class="{{ $class }}">{!! $content['text'] !!}</p>
        @empty

        @endforelse
    </div>
</div>
