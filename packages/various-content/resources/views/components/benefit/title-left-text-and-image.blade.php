@php
    use \Tech\Various\Content\Enums\BenefitListTemplate;
    /**
    * @var array $data
    * @var \Tech\Various\Content\Models\Benefits\Benefit $benefit
     */
    $benefit = $data['benefit'];
    $benefitTranslation = $benefit['tod'];
    $title = $benefitTranslation->title;
    $description = $benefitTranslation->description;
    $description = explode("\n",$description);
    $settings = $data['settings'];
    $showTitle = !empty($title) && !$settings->isHidden();
    $benefitContent = !empty($benefitTranslation['content']) ? json_decode($benefitTranslation['content'], true, 512, JSON_THROW_ON_ERROR) : [];
    $withButton = !empty($benefitTranslation['link']) && !empty($benefitTranslation['link_caption']);
    $withBottomCard = $withButton || !empty($benefitTranslation['benefits']);
    $benefitsAfterText = $benefitTranslation['benefits_after_text'];
    $benefitListTemplateEnum = BenefitListTemplate::tryFrom($benefitTranslation['benefits_template']);
    $isFirstBlock = true;
$mtClass = [];
@endphp

<section @class(['details', $settings->sectionClasses()]) id="{{ hash('adler32', $data['id']) }}">
    <div class="container">
        <div class="card-detail">
            <div class="row rg-20">
                <div class="col-4 col-3@xs">
                    <div class="card-detail__left">
                        @if($showTitle)
                            <h3>{!! $title !!}</h3>
                        @endif
                    </div>
                </div>
                <div class="col-8 col-3@xs">
                    <div class="card-detail__right">
                        @foreach($description as $item)
                            @if(trim($item) == '#picture#')
                                <x-picture :attachments="$benefitTranslation->picture()"/>
                            @else
                                <p class="text-body primary-k10">{!! $item !!}</p>
                            @endif
                        @endforeach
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
                        @if(!empty($benefitContent))
                            @foreach($benefit['blocks_tod'] as $content)
                                @php
                                    $mtClass = [];
                                    if ($isFirstBlock && $withBottomCard) {
                                        $mtClass = ['mt-40 mt-20@xs'];
                                        $isFirstBlock = false;
                                    }
                                @endphp
                                @include('various-content::chunks.editor.' . $content['type'], ['block' => $content, 'mt' => $mtClass])
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

