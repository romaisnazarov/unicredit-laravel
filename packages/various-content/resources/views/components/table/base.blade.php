@php
    /**
     * @var \Tech\Various\Content\Views\Dto\TableDto $dto
     */
@endphp

<section @class(['tabular-data', $dto->settings?->sectionClasses()]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        @if(!$dto->settings->isHidden())
            <h3 class="mb-40 mb-20@xs">{{ $dto->title }}</h3>
        @endif
        <div class="table">
            <table class="{{ $dto->tableClass }}">
                @if($dto->showHeader)
                    <thead>
                    <tr>
                        @foreach($dto->columns as $headerTitle => $isHeader)
                            <th><b>{{ $headerTitle }}</b></th>
                        @endforeach
                    </tr>
                    </thead>
                @endif

                <tbody>
                @foreach($dto->items as $item)
                    <tr>
                        @foreach($dto->columns as $headerTitle => $isHeader)
                            @if(!in_array($headerTitle, ['highlight', 'sort']))
                                @php
                                    $value = $item[$headerTitle] ?? '';
                                    $tag = $isHeader || !empty($item['highlight']) ? 'th' : 'td';
                                @endphp
                                <{{ $tag }}>
                                @if($isHeader || !empty($item['highlight']))
                                    <b>{!! $value !!}</b>
                                @else
                                    {!! $value !!}
                                @endif
                    </{{ $tag }}>
                    @endif
                    @endforeach
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
