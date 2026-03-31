@php
    use \Tech\Various\Content\Enums\BenefitListTemplate;
        /**
         * @var array $data
         * @var \Tech\Various\Content\Views\Settings\BenefitSettings $settings
         * */
        $benefit = $data['benefit'];
        $settings = $data['settings'];
        $benefitTranslation = $benefit['tod'];
        $content = $benefitTranslation?->content ? json_decode($benefitTranslation->content, true) : null;
        $withButton = !empty($benefitTranslation['link']) && !empty($benefitTranslation['link_caption']);
        $titleClasses = $benefitTranslation['title_class'] ?? 'section-headline mb-15';
        $showTitle = !empty($benefitTranslation['title']) && !$settings->isHidden();
        $withBottomCard = $withButton || !empty($benefitTranslation['benefits']);
        $benefitListTemplateEnum = BenefitListTemplate::tryFrom($benefitTranslation['benefits_template']);
        $benefitsAfterText = $benefitTranslation['benefits_after_text'];
@endphp

<section @class(['universal-cards', $settings->sectionClasses()]) id="{{ hash('adler32', $data['id']) }}">
    <div @class(['container', 'px-0' => $isTabContent ?? false])>
        <div class="row rg-15 universal-cards__row">
            <div class="col-12 col-3@xs">
                <div class="card-long">
                    <div class="row rg-20@xs">
                        <div @class([
                                'col-6 col-3@xs',
                                'order-1' => $settings->longCardImagePosition()->isRight(),
                                'order-2 order-1@xs' => $settings->longCardImagePosition()->isLeft(),
                            ])>
                            <div class="card-long__wrapper">
                                <div class="card-long__part-top">
                                    @if($showTitle)
                                        <h3 class="{{ $titleClasses }}">{!! $benefitTranslation['title'] !!}</h3>
                                    @endif
                                    @if($content)
                                        @foreach($benefit['blocks_tod'] as $content)
                                            @include('various-content::chunks.editor.' . $content['type'], ['block' => $content])
                                        @endforeach
                                    @else
                                        @if($benefitTranslation['description'])
                                            @if(!$benefitTranslation['description_has_wrap'])
                                                {!! $benefitTranslation['description'] !!}
                                            @else
                                                <div @class(["text-body", "mb-40 mb-20@xs" => !$withButton || !empty($benefitTranslation['benefits'])])>
                                                    {!! $benefitTranslation['description'] !!}
                                                </div>
                                            @endif
                                        @endif
                                    @endif
                                    @includeWhen($withButton && !empty($benefit['benefits_tod']),
                                        BenefitListTemplate::DEFAULT->template(),
                                        ['benefits' => $benefit['benefits_tod']])
                                </div>
                                @if($withBottomCard)
                                    <div @class([
                                                "card-long__part-bottom" => $benefitListTemplateEnum?->isNotNumbered() ?? true,
                                                "mt-0" => $benefitsAfterText
                                            ])>
                                        @includeWhen(!$withButton && !empty($benefit['benefits_tod']),
                                            $benefitListTemplateEnum?->template() ?? BenefitListTemplate::DEFAULT->template(),
                                            ['benefits' => $benefit['benefits_tod']])
                                        @includeWhen($withButton, 'various-content::chunks.benefit.button')
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div @class([
                                'col-6 col-3@xs',
                                'order-1 order-2@xs' => $settings->longCardImagePosition()->isLeft(),
                                'order-2' => $settings->longCardImagePosition()->isRight(),
                            ])>
                            <x-picture
                                class="about__picture"
                                image-class="about__image"
                                :attachments="$benefitTranslation->picture()"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
