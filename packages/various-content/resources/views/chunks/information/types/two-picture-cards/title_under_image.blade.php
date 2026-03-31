<div class="mb-40">
    <div class="card-double-image">
        <div class="card-double-image__card-left">
            <div class="mb-0">
                <x-picture image-class="card-double-image__image" :attachments="$left['picture']"/>
            </div>
            @if(!empty($left['title']))
                <p class="text-body mb-15 card-double-image__text-before">{!! $left['title'] !!}</p>
            @endif
        </div>
        <div class="card-double-image__card-right">
            <div class="mb-0">
                <x-picture image-class="card-double-image__image" :attachments="$right['picture']"/>
            </div>
            @if(!empty($right['title']))
                <p class="text-body mt-15">{!!  $right['title'] !!}</p>
            @endif
        </div>
    </div>
</div>
