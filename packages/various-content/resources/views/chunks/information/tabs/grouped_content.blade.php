@php
    $typeTitle = \Tech\Various\Content\Enums\InformationItemType::TITLE->value;
    $typeDoc = \Tech\Various\Content\Enums\InformationItemType::DOCUMENT->value;
@endphp
<div class="tabs-data__content">
    <div class="row">
        <div class="col-12">
            @foreach($tab->getAttribute('items') as $item)
                @unless($item->getAttribute('view_data')?->getData())
                    @continue
                @endunless

                @if($item->getAttribute('type') === $typeTitle)
                        <div class="card-annual-report mb-40 mb-20@xs">
                    @include($item->getAttribute('view_data')->getTemplate(), $item->getAttribute('view_data')->getData())
                @else
                    @include($item->getAttribute('view_data')->getTemplate(), $item->getAttribute('view_data')->getData())

                    @if($item->getAttribute('type') === $typeDoc)
                        </div>
                    @endif
                @endif
            @endforeach
        </div>
    </div>
</div>
