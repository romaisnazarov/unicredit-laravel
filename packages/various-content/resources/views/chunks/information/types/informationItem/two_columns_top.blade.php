@php
    /**
    * @var \Tech\Various\Content\Models\Information\InformationTab $tab
     */
@endphp
<div class="details mt-40 mt-25@xs">
    <div @class(['container', 'px-0' => $isTabContent ?? false])>
        <div class="card-detail">
            <div class="row rg-20">
                <div class="col-4 col-3@xs">
                    <div class="card-detail__left">
                        <h3 class="section-headline">{{ $title }}</h3>
                    </div>
                </div>
                <div class="col-8 col-3@xs">
                    <div class="card-detail__right">
                        @foreach($info as $tab)
                            @include('various-content::chunks.information.core.show_tab_items', compact('tab'))
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
