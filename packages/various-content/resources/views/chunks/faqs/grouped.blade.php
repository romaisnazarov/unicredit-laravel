@php
/**
 * @var \Tech\Various\Content\Views\Dto\ApprecriationDto $dto;
 */
@endphp

@forelse ($dto->items as $key => $items)
    <div class="faq__accordions-wrapper @if(!$loop->first) mt-40 @endif">
        @include('various-content::chunks.faqs.faq_heading', ['icon' => $items['icon'], 'title'=>$key])
        <div class="faq__accordion">
            @foreach($items['items'] as $item)
                @isset($item['question'])
                    @include('various-content::chunks.faqs.accordion', ['item' => $item])
                @endisset
            @endforeach
        </div>
    </div>
@empty

@endforelse
