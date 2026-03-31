@php
    //todo: проверить надобность и сделать динамиечской если нужно
@endphp
<section class="calculate mt-80 mt-60@xs tabs">
    <div class="container">
        <div class="row mb-40 mb-30@xs">
            <div class="col-6 col-3@xs mb-30@xs">
                <h3 class="white">Рассчитайте выгоду</h3>
            </div>
            <div class="col-6 col-3@xs">
                <div class="tabs__buttons tabs__buttons_dark overflow-auto">
                    <button class="tabs__button js-tabs-button-active" type="button" data-tab="request"><span>По запросу</span></button>
                    <button class="tabs__button" type="button" data-tab="sum"><span>Макс. сумма</span></button>
                    <button class="tabs__button" type="button" data-tab="term"><span>Макс. срок</span></button>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-6 col-3@xs mb-40@xs">
                <div class="calculate__wrapper">
                    <div>
                        <p class="text-body primary-k3 mb-10">Желаемая сумма кредита</p>
                        <div class="range" data-limit-text="₽">
                            <div class="range__input-text" data-limit-text="₽"></div>
                            <input class="range__input-range" type="range" min="100000" max="2000000" step="1000" />
                            <div class="range__limits"></div>
                        </div>
                    </div>
                    <div>
                        <p class="text-body primary-k3 mb-10">Срок кредита</p>
                        <div class="range" data-limit-text="месяца">
                            <div class="range__input-text" data-limit-text="месяца"></div>
                            <input class="range__input-range" type="range" min="24" max="60" step="12" />
                            <div class="range__limits"></div>
                        </div>
                    </div>
                    <div>
                        <p class="text-body primary-k3 mb-10">Ваш ежемесячный доход</p>
                        <div class="range" data-limit-text="₽">
                            <div class="range__input-text" data-limit-text="₽"></div>
                            <input class="range__input-range" type="range" min="20000" max="1000000" step="1000" />
                            <div class="range__limits"></div>
                        </div>
                    </div>
                    <div class="switch">
                        <label class="switch__container">
                            <input type="checkbox" checked="checked" /><span class="switch__slider"></span>
                        </label><span class="switch__label">Я клиент банка</span>
                        <label class="switch__container">
                            <input type="checkbox" checked="checked" /><span class="switch__slider"></span>
                        </label><span class="switch__label">Я получаю зарплату на карту</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-3@xs">
                <div class="calculate__offer">
                    <p class="text-body primary-k3 mb-10">Наше предложение</p>
                    <span class="text-headline white calculate__offer-value" data-currency="₽">50 000</span>
                    <div class="calculate__container-score mt-30 mb-30">
                        <div class="d-flex flex-direction-column rg-10">
                            <p class="text-body primary-k3">Процентная ставка</p>
                            <h4 class="white">24.90%</h4>
                        </div>
                        <div class="d-flex flex-direction-column rg-10">
                            <p class="text-body primary-k3">ПСК (% годовых)</p>
                            <h4 class="white">24,847%-40,500%</h4>
                        </div>
                    </div>
                    <div class="calculate__container-btn">
                        <a class="button w-100@xs" href="#">Оформить заявку
                        </a>
                        <a class="button button_white w-100@xs" href="#">Узнать условия
                        </a>
                    </div>
                    <p class="text-disclaimer primary-k3 mt-auto mt-40@xs">Предварительный расчет. Не является публичной офертой.<br>Ставка рассчитывается индивидуально. Полная информация о ставках и ПСК</p>
                </div>
            </div>
        </div>
    </div>
</section>
