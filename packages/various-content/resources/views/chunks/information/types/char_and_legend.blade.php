<div class="card-detail {{ $classes }}">
    <div class="row rg-40">
        <div class="col-4 col-3@xs">
            <div class="card-detail__left">
                <x-picture :attachments="$picture"/>
            </div>
        </div>
        <div class="col-8 col-3@xs">
            <div class="card-detail__right">
                <div class="legend mt-20 mt-0@xs">
                    @foreach($legend as $item)
                        <div class="legend__item">
                            <span class="legend__color" style="background-color: {{$item['color']}};"></span>
                            <p class="text-body primary-k10">{!! $item['name'] !!}</p>
                            <p class="text-subtitle primary-k10 ml-auto@xs">{{  $item['percent'] }}%</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
