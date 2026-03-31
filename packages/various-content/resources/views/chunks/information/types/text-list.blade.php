@if(isset($title))
    <p @class(["text-subtitle primary-k10", "mt-20" => isset($isFirst) && !$isFirst])>{!! $title !!}</p>
@endif

<{{ $list_tag }} @class([
    'list' => $is_list ?? true,
    'border-bottom' => (bool)$line,
    $classes ?? ''
])>
    @foreach($text as $item)
        <li>{!! \Tech\MainKernel\Services\Short::tippy($item['text']) !!}</li>
    @endforeach
</{{ $list_tag }}>
