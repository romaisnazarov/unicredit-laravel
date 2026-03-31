@php
/**
 * @var array $data
 * */

$benefit = $data['benefit'];
$benefitTranslation = $benefit['tod'];
$content = $benefitTranslation?->content ? json_decode($benefitTranslation->content, true) : null;
$settings = $data['settings'];
$showTitle = !empty($benefitTranslation['title']) && !$settings->isHidden();
$benefitsAfterText = $benefitTranslation['benefits_after_text'];
$withButton = !empty($benefitTranslation['link']) && !empty($benefitTranslation['link_caption']);
@endphp
<section @class(['universal-cards', $settings->sectionClasses()]) id="{{ hash('adler32', $data['id']) }}">
    <div class="container">
        <div class="row rg-40 rg-15@xs universal-cards__row">
            <div class="col-12 col-3@xs">
                <div class="card-long mb-25@xs">
                    <div class="row rg-25@xs">
                        <div class="col-6 col-3@xs">
                            <div class="card-long__wrapper">
                                <div class="card-long__part-top">
                                    @if($showTitle)
                                        <h3 class="mb-40 mb-20@xs">{!! $benefitTranslation['title'] !!}</h3>
                                    @endif
                                    @if($content)
                                        @foreach($benefit['blocks_tod'] as $content)
                                            @include('various-content::chunks.editor.' . $content['type'], ['block' => $content])
                                        @endforeach
                                    @else
                                        @if($benefitTranslation['description'])
                                            <p class="text-body">
                                                {!!$benefitTranslation['description']!!}
                                            </p>
                                        @endif
                                    @endif

                                    <div class="card-long__wrapper-procent">
                                        @isset($benefit['benefits_tod'])
                                            @foreach($benefit['benefits_tod'] as $item)
                                                <div class="card-long__wrap-text">
                                                    <div class="card-long__wrapper-svg">
                                                        @isset($item['icon'])
                                                            <x-svg-use class="card-long__wrapper-svg-icon" :slug="$item['icon']"/>
                                                        @endisset
                                                    </div>
                                                    <p class="text-subtitle mb-10">{{$item['name']??''}}</p>
                                                    <p class="text-body">{!! \Tech\MainKernel\Services\Short::tippy($item['text']??'') !!}</p>
                                                </div>
                                            @endforeach
                                        @endisset
                                    </div>
                                </div>
                                @if($withButton)
                                    <div @class([
                                                "card-long__part-bottom" => $withButton,
                                                "mt-0" => $benefitsAfterText
                                            ])>
                                        @includeWhen($withButton, 'various-content::chunks.benefit.button')
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-6 col-3@xs">
                            <x-picture
                                class="card-long__picture"
                                image-class="card-long__image border-radius-4"
                                :attachments="$benefitTranslation->picture()"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
