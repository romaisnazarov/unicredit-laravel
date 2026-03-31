<?php
/**
 * @var array $data
 * */

$title = $data['title'] ?? '';
$description = $data['description'] ?? '';
$button = $data['button'] ? reset($data['button']) : null;
$chips = $data['chips'] ?? [];
?>
<section class="search mt-80 mt-60@xs">
    <div class="container">
        <div class="row">
            <div class="col-6 col-3@xs">
                <h3 class="mb-15 mb-10@xs">{{$title}}</h3>
                <p class="text-body mb-25 mb-15@xs">{{$description}}</p>
                @if($button)
                    <a class="button button_text-button" href="{{$button['link']}}">{{$button['name']}}
                        <x-svg-use class="button__icon" slug="arrow-right"/>
                    </a>
                @endif

            </div>
            <div class="col-6 col-3@xs mt-30@xs">
                <form class="search-form" action="#">
                    <input class="search-form__input" type="search" placeholder="Что вы хотите найти?"/>
                    <a class="button search-form__button" href="#">Найти</a>
                    <x-svg-use class="search-form__icon" slug="search"/>
                </form>
                <div class="search__results">
                    @foreach($chips as $c)
                        <a class="search__chip" href="{{$c['q']}}">{{$c['text']}}</a>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</section>
