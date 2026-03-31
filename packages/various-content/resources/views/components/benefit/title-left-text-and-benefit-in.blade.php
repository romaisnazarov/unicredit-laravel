@php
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
@endphp

<section @class(['universal-cards', $settings->sectionClasses()]) id="{{ hash('adler32', $data['id']) }}">
    <div class="container">
        <div class="row rg-15 universal-cards__row">
            <div class="col-12 col-3@xs">
                <div class="card-long">
                    <div class="row rg-25@xs">
                        <div class="col-6 col-3@xs">
                            <div class="card-long__wrapper">
                                <div class="card-long__part-top">
                                    @if($showTitle)
                                        <h3 class="section-headline mb-15">{!! $title !!}</h3>
                                    @endif
                                    @foreach($description as $item)

                                        @if(Str::contains($item,'#benefits#'))
                                            <div class="card-long__wrapper-svg-text ">
                                                @isset($benefit['benefits_tod'])
                                                    @foreach($benefit['benefits_tod'] as $item)
                                                        <div class="card-long__wrapper-svg">
                                                            @isset($item['icon'])
                                                                <x-svg-use class="card-long__wrapper-svg-icon" :slug="$item['icon']"/>
                                                            @endisset
                                                            <div class="card-long__wrap-svg-text">
                                                                <p class="text-body">{!! $item['name']??'' !!}</p>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @endisset
                                            </div>
                                        @else
                                            <p @class(["text-body",
                                            "mb-40 mb-20@xs" => !$loop->last , "mt-40 mt-20@xs" => $loop->last
                                            ])>{!! $item !!}</p>
                                        @endif
                                    @endforeach
                                </div>
                                <div class="card-long__part-bottom">
                                    <a class="button mt-75@sm mt-0@xs w-100@xs card-long__button" href="#!">Оформить
                                        онлайн
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-3@xs">
                            <x-picture class="card-long__picture" image-class="card-long__image border-radius-4"
                                       :attachments="$benefitTranslation->picture()"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



