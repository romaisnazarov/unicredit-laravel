@empty(!$title)
    <fieldset>
        <div class="col p-0 px-3">
            <legend class="text-body-emphasis mt-2 mx-2">
                {{ $title }}
            </legend>
        </div>
    </fieldset>
@endempty
{{--remove overflow hidden class--}}
<div class="mb-3 rounded shadow-sm">
    @if($rows->isNotEmpty())
        <ol
            data-controller="zaryad-sortable"
            data-zaryad-sortable-selector-value=".reorder-handle"
            data-zaryad-sortable-model-value="{{ get_class($rows->first()) }}"
            data-zaryad-sortable-action-value="{{ route('platform.systems.sorting') }}"
            data-zaryad-sortable-success-message-value="{{ $successSortMessage }}"
            data-zaryad-sortable-failure-message-value="{{ $failureSortMessage }}"
            class="list-group">

            @foreach($rows as $model)
                {{-- handle through section --}}
                @php
                $isThroughSection = $model instanceof \Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder && $model->through === true;
                @endphp
                <li
                    data-model-id="{{ $model->getKey() }}"
                    @class([
                    'reorder-handle list-group-item list-group-item-action' => !$isThroughSection,
                    'd-flex justify-content-between align-items-center px-4 py-3'
                    ])>
                    <div class="me-4">
                        @if(!$isThroughSection)
                            <x-orchid-icon path="bs.arrow-down-up" class="cursor-move"/>
                        @endif
                        @if($model->getAttribute('sort') !== null)
                            <span class="sort-value ms-2">{{ $model->getAttribute('sort') }}</span>
                        @endif
                    </div>

                    @foreach($columns as $column)
                        <div class="{{ $loop->first ? 'me-auto' : 'ms-3' }}">
                            @if($showBlockHeaders)
                                <div class="text-muted fw-normal">
                                    {!! $column->buildDt($model) !!}
                                </div>
                            @endif

                            {!! $column->buildDd($model) !!}
                        </div>
                    @endforeach
                </li>
            @endforeach
        </ol>
    @else
        <div class="d-md-flex align-items-center px-md-0 px-2 pt-4 pb-5 w-100 text-md-start text-center">
            @isset($iconNotFound)
                <div class="col-auto mx-md-4 mb-3 mb-md-0">
                    <x-orchid-icon :path="$iconNotFound" class="block h1"/>
                </div>
            @endisset

            <div>
                <h3 class="fw-light">
                    {!!  $textNotFound !!}
                </h3>

                {!! $subNotFound !!}
            </div>
        </div>
    @endif
</div>
