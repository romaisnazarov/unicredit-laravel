@php
    /**
     * @var \Tech\Various\Content\Views\Dto\ApprecriationDto $dto;
     */
@endphp
<div class="faq__accordions-wrapper">
    <div class="faq__accordion">
        @foreach($dto->items as $item)
           @include('various-content::chunks.faqs.accordion', $item)
        @endforeach
    </div>
</div>

