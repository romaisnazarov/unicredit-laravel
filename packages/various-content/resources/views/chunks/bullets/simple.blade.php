@php
    /**
     * @var array $data
     **/

    if (empty($data['items'])) {
        return;
    }

    $items = $data['items'];
@endphp

<div class="card-long__wrapper-procent">
    @foreach($items as $item)
        <div class="card-long__wrap-text">
            <p class="text-subtitle mb-10">{{ $item['name'] }}</p>
            <p class="text-body">{!! $item['text'] !!}</p>
        </div>
    @endforeach
</div>