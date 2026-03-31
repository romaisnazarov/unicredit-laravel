<section class="tabs-features mt-80 mt-60@xs tabs">
    @php
        //todo: remove
    @endphp

    <div class="container">
        <h2 class="h3 primary-k10 mb-40 mb-20@xs">Привилегии c картой EXTRA</h2>
        <div class="tabs__buttons tabs__buttons_fix-width mb-20">
            <button class="tabs__button js-tabs-button-active" type="button" data-tab="tab-1"><span>Кэшбэк на выбор</span>
            </button>
            <button class="tabs__button" type="button" data-tab="tab-2"><span>комфорт в путешествиях</span>
            </button>
            <button class="tabs__button" type="button" data-tab="tab-3"><span>Программа «Привет!»</span>
            </button>
            <button class="tabs__button" type="button" data-tab="tab-4"><span>другие преимущества</span>
            </button>
        </div>
        <div data-tab-content="tab-1">
            <div class="tabs-features__content">
                <div class="tabs-features__list">
                    <div class="card-feature">
                        <div class="card-feature__content">
                            <div class="card-feature__left">
                                <picture class="card-feature__picture">
                                    <source srcset="{{ asset('assets/images/tabs-features/card-feature-1-xs.webp') }}" media="(max-width: 1024px)"/>
                                    <source srcset="{{ asset('assets/images/tabs-features/card-feature-1-lg.webp') }}" media="(max-width: 1919px)"/><x-image class="card-feature__image" :image-path="asset('assets/images/tabs-features/card-feature-1-xxl.webp')"/>
                                </picture>
                            </div>
                            <div class="card-feature__right">
                                <div class="card-feature__right-top">
                                    <h3 class="primary-k10">Умный кэшбэк</h3>
                                    <p class="text-subtitle primary-k10">Получайте до 7% кэшбэка в одной из категорий:</p>
                                    <div class="tag-list">
                                        <span class="tag tag_gray">рестораны и кафе</span>
                                        <span class="tag tag_gray">развлечения и игры</span>
                                        <span class="tag tag_gray">одежда и обувь</span>
                                        <span class="tag tag_gray">авто и транспорт</span>
                                        <span class="tag tag_gray">красота и здоровье</span>
                                    </div>
                                    <p class="text-subtitle primary-k10">Как это работает:</p>
                                    <p class="text-body primary-k10"><b>7%</b> если траты превышают 100 000 ₽ в месяц</p>
                                    <p class="text-body primary-k10"><b>3%</b> если траты от 10 000 ₽ до 100 000 ₽</p>
                                    <p class="text-body primary-k10"><b>1%</b> на все остальные покупки</p>
                                    <p class="text-body primary-k10">Если доля трат в выбранной категории превышает 25%, <br>на разницу начисляется 1% кэшбэка без ограничений</p>
                                </div>
                                <div class="card-feature__right-bottom">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-feature">
                        <div class="card-feature__content">
                            <div class="card-feature__left">
                                <picture class="card-feature__picture">
                                    <source srcset="{{ asset('assets/images/tabs-features/card-feature-2-xs.webp') }}" media="(max-width: 1024px)"/>
                                    <source srcset="{{ asset('assets/images/tabs-features/card-feature-2-lg.webp') }}" media="(max-width: 1919px)"/><x-image class="card-feature__image" :image-path="asset('assets/images/tabs-features/card-feature-2-xxl.webp')"/>
                                </picture>
                            </div>
                            <div class="card-feature__right">
                                <div class="card-feature__right-top">
                                    <h3 class="primary-k10">Мили</h3>
                                    <p class="text-subtitle primary-k10">На все покупки:</p>
                                    <p class="text-body primary-k10"><b>1%</b> при тратах от 10 000 ₽ до 100 000 ₽</p>
                                    <p class="text-body primary-k10"><b>3%</b> при тратах свыше 100 000 ₽</p>
                                    <p class="text-subtitle primary-k10">Дополнительно мили на travel.unicredit.ru</p>
                                    <p class="text-body primary-k10"><b>7%</b> за отели</p>
                                    <p class="text-body primary-k10"><b>2%</b> за авиа и ж/д билеты</p>
                                    <p class="text-body primary-k10"><b>3%</b> за аренду автомобиля</p>
                                    <p class="text-body primary-k10"><b>3%</b> за билеты на автобус</p>
                                </div>
                                <div class="card-feature__right-bottom">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-feature">
                        <div class="card-feature__content">
                            <div class="card-feature__left">
                                <picture class="card-feature__picture">
                                    <source srcset="{{ asset('assets/images/tabs-features/card-feature-3-xs.webp') }}" media="(max-width: 1024px)"/>
                                    <source srcset="{{ asset('assets/images/tabs-features/card-feature-3-lg.webp') }}" media="(max-width: 1919px)"/><x-image class="card-feature__image" :image-path="asset('assets/images/tabs-features/card-feature-3-xxl.webp')"/>
                                </picture>
                            </div>
                            <div class="card-feature__right">
                                <div class="card-feature__right-top">
                                    <h3 class="primary-k10">Кэшбэк на все</h3>
                                    <p class="text-subtitle primary-k10">В зависимости от суммы трат за месяц:</p>
                                    <p class="text-body primary-k10"><b>5%</b> при тратах более 100 000 ₽</p>
                                    <p class="text-body primary-k10"><b>2%</b> при тратах от 50 000 ₽ до 100 000 ₽</p>
                                    <p class="text-body primary-k10"><b>1%</b> на все остальные покупки</p>
                                </div>
                                <div class="card-feature__right-bottom">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div data-tab-content="tab-2">
            <div class="tabs-features__content">
                <div class="card-info-image mt-60 mt-20@xs mb-60 mb-20@xs">
                    <div class="card-info-image__content">
                        <div class="card-info-image__left">
                            <h3 class="primary-k10">Начинайте путешествие с сервисом Mir Pass </h3>
                            <p class="text-body primary-k10">Вы можете получить доступ в бизнес-залы аэропортов и ж/д вокзалов России и зарубежья, а так же получить скидки при посещении кафе  и ресторанов в аэропортах России</p>
                            <hr class="divider" />
                            <p class="text-subtitle primary-k10">1 000 000 ₽ в банке = 1 бесплатный проход в бизнес-зал в месяц  или скидка в ресторане</p>
                            <ul class="list">
                                <li>Доступ в бизнес-залы аэропортов и ж/д вокзалов России и зарубежья,  а так же скидки при посещении кафе и ресторанов в аэропортах России</li>
                                <li>QR-код для посещения бизнес-зала или ресторана со скидкой после регистрации. Код можно найти в разделе Mir Pass <a href="#" target="_blank">в личном кабинете  на сайте vamprivet.ru</a> или в разделе Бизнес-залы Mir Pass приложения <a href="#" target="_blank">«Привет!» </a></li>
                                <li>Ежемесячное информирование о доступном количестве скидок  в ресторанах аэропортов и проходов в бизнес-залы за счет банка  в отчете об использовании вашей карте</li>
                            </ul>
                        </div>
                        <div class="card-info-image__right">
                            <picture>
                                <source srcset="{{ asset('assets/images/tabs-features/card-info-image-1-lg.webp') }}" media="(max-width: 1024px)"/>
                                <source srcset="{{ asset('assets/images/tabs-features/card-info-image-1-lg.webp') }}" media="(max-width: 1919px)"/><x-image class="card-info-image__image" :image-path="asset('assets/images/tabs-features/card-info-image-1-lg.webp')"/>
                            </picture>
                        </div>
                    </div>
                </div>
                <div class="tabs-features__list">
                    <div class="card-feature">
                        <div class="card-feature__content">
                            <div class="card-feature__left">
                                <picture class="card-feature__picture">
                                    <source srcset="{{ asset('assets/images/tabs-features/card-feature-4-lg.webp') }}" media="(max-width: 1024px)"/>
                                    <source srcset="{{ asset('assets/images/tabs-features/card-feature-4-lg.webp') }}" media="(max-width: 1919px)"/><x-image class="card-feature__image" :image-path="asset('assets/images/tabs-features/card-feature-4-lg.webp')"/>
                                </picture>
                            </div>
                            <div class="card-feature__right">
                                <div class="card-feature__right-top">
                                    <h3 class="primary-k10">Доступ в бизнес-залы Mir Pass</h3>
                                    <p class="text-body primary-k10">В аэропортах и на вокзалах ориентируйтесь по указателям <b>•ON•PASS.</b>  На входе в бизнес-зал сообщите сотруднику, что вы используете программу <b>•ON•PASS</b> и покажите QR-код.
                                    </p>
                                    <hr class="divider" />
                                    <ul class="list">
                                        <li>Посещение бизнес-зала с семьёй или друзьями доступно только вместе с вами. Условия пребывания определяются каждым конкретным бизнес-залом</li>
                                        <li><b>3 бесплатных прохода </b>карты в следующем месяце после активации карты (при условии ее активации не позднее месяца следующего  за месяцем выпуска карты) <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;>Для карт EXTRA платежной системы «Мир», если ранее у клиента была карта аналогичного уровня и/или выше, приветственные проходы  не предоставляются</p><button class=&quot;info__button-close&quot;><svg width=&quot;24&quot; height=&quot;24&quot; viewBox=&quot;0 0 24 24&quot; fill=&quot;none&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;>
<path fill-rule=&quot;evenodd&quot; clip-rule=&quot;evenodd&quot; d=&quot;M18.5145 4L12 10.5145L5.485 4L4 5.4855L10.5145 12L4 18.5145L5.485 20L12 13.4855L18.5145 20L20 18.5145L13.4855 12L20 5.4855L18.5145 4Z&quot; fill=&quot;#262626&quot;/></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="339"></i></span> , в иных случаях каждый проход, включая гостей, вы оплачиваете самостоятельно, без участия банка</li>
                                    </ul>
                                </div>
                                <div class="card-feature__right-bottom">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-feature">
                        <div class="card-feature__content">
                            <div class="card-feature__left">
                                <picture class="card-feature__picture">
                                    <source srcset="{{ asset('assets/images/tabs-features/card-feature-5-lg.webp') }}" media="(max-width: 1024px)"/>
                                    <source srcset="{{ asset('assets/images/tabs-features/card-feature-5-lg.webp') }}" media="(max-width: 1919px)"/><x-image class="card-feature__image" :image-path="asset('assets/images/tabs-features/card-feature-5-lg.webp')"/>
                                </picture>
                            </div>
                            <div class="card-feature__right">
                                <div class="card-feature__right-top">
                                    <h3 class="primary-k10">Скидки в ресторанах и кафе аэропортов</h3>
                                    <p class="text-body primary-k10"><b>1 500 ₽ и равна одному проходу в бизнес-зал аэропорта.</b>  За одно посещение ресторана по программе <b>•ON•FOOD</b> вы можете использовать QR-код несколько раз, скидки суммируются <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;><b>Например:</b><br>Ваш счёт в ресторане составил 1&nbsp;700&nbsp;₽. При использовании QR-кода ·ON·FOOD вам необходимо будет доплатить 200 ₽.<br><br>
Ваш счёт в ресторане составил  2&nbsp;800&nbsp;₽. Вы можете применить QR-код ·ON·FOOD два раза, полностью оплатив счёт (остаток не возвращается).</p><button class=&quot;info__button-close&quot;><svg width=&quot;24&quot; height=&quot;24&quot; viewBox=&quot;0 0 24 24&quot; fill=&quot;none&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;>
<path fill-rule=&quot;evenodd&quot; clip-rule=&quot;evenodd&quot; d=&quot;M18.5145 4L12 10.5145L5.485 4L4 5.4855L10.5145 12L4 18.5145L5.485 20L12 13.4855L18.5145 20L20 18.5145L13.4855 12L20 5.4855L18.5145 4Z&quot; fill=&quot;#262626&quot;/></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span></p>
                                    <hr class="divider" />
                                    <ul class="list">
                                        <li>Количество доступных проходов в бизнес-зал уменьшается  на количество использованных скидок в ресторанах и кафе</li>
                                        <li><a href="#" target="_blank">Рестораны</a>, участвующие в программе, представлены в 4 крупнейших аэропортах России</li>
                                        <li>Скидки доступны не более <b>4 раз в месяц</b></li>
                                    </ul>
                                </div>
                                <div class="card-feature__right-bottom">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-feature">
                        <div class="card-feature__content">
                            <div class="card-feature__left">
                                <picture class="card-feature__picture">
                                    <source srcset="{{ asset('assets/images/tabs-features/card-feature-6-lg.webp') }}" media="(max-width: 1024px)"/>
                                    <source srcset="{{ asset('assets/images/tabs-features/card-feature-6-lg.webp') }}" media="(max-width: 1919px)"/><x-image class="card-feature__image" :image-path="asset('assets/images/tabs-features/card-feature-6-lg.webp')"/>
                                </picture>
                            </div>
                            <div class="card-feature__right">
                                <div class="card-feature__right-top">
                                    <h3 class="primary-k10">Страхование во время поездок</h3>
                                    <p class="text-body primary-k10">Программа страхования для выезжающих за рубеж и на территории России (100 км от вашего дома) <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;>Услугу по страхованию предоставляет САО «Ресо-Гарантия» (Лицензия CЛ&nbsp;№&nbsp;1209  от 22.02.2022 г. выдана Банком России). reso.ru</p><button class=&quot;info__button-close&quot;><svg width=&quot;24&quot; height=&quot;24&quot; viewBox=&quot;0 0 24 24&quot; fill=&quot;none&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;>
<path fill-rule=&quot;evenodd&quot; clip-rule=&quot;evenodd&quot; d=&quot;M18.5145 4L12 10.5145L5.485 4L4 5.4855L10.5145 12L4 18.5145L5.485 20L12 13.4855L18.5145 20L20 18.5145L13.4855 12L20 5.4855L18.5145 4Z&quot; fill=&quot;#262626&quot;/></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span> , распространяется  на держателя основной рублевой карты EXTRA</p>
                                </div>
                                <div class="card-feature__right-bottom">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div data-tab-content="tab-3">
            <div class="tabs-features__content">
                <div class="card-info-image mt-60 mt-20@xs">
                    <div class="card-info-image__content">
                        <div class="card-info-image__left">
                            <h3 class="primary-k10">Программа лояльности «Привет!»</h3>
                            <p class="text-body primary-k10">В рамках программы лояльности «Привет!» платежной системы вы можете получать <b>дополнительный повышенный кэшбэк до 30%, скидки и призы</b> за участие в <a href="#" target="_blank">акциях</a>, отмеченных знаками «Только с Mir Supreme» и «Выгоднее с Mir Supreme» в разделе «Все акции»</p>
                            <ul class="list">
                                <li>Оплачивайте счёт в ресторанах картой EXTRA платежной системы «Мир» и получайте дополнительно 7% <a href="#" target="_blank">кэшбэка</a>!</li>
                                <li>Скидки и кэшбэк от партнеров платежной системы <b>суммируются</b>  с дисконтными программами магазинов и с вознаграждением от банка</li>
                                <li>Кэшбэк на карту начисляется не ранее 3 рабочих дней с момента покупки</li>
                            </ul>
                            <a class="button button_text-button" href="#">Правила программы
                                <x-svg-use class="button__icon" slug="arrow-right"/>
                            </a>
                        </div>
                        <div class="card-info-image__right">
                            <picture>
                                <source srcset="{{ asset('assets/images/tabs-features/card-info-image-2-lg.webp') }}" media="(max-width: 1024px)"/>
                                <source srcset="{{ asset('assets/images/tabs-features/card-info-image-2-lg.webp') }}" media="(max-width: 1919px)"/><x-image class="card-info-image__image" :image-path="asset('assets/images/tabs-features/card-info-image-2-lg.webp')"/>
                            </picture>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div data-tab-content="tab-4">
            <div class="tabs-features__content">
                <div class="card-info-image mt-60 mt-20@xs">
                    <div class="card-info-image__content">
                        <div class="card-info-image__left">
                            <h3 class="primary-k10">Выделенная телефонная линия</h3>
                        </div>
                        <div class="card-info-image__right">
                            <p class="text-body primary-k10">Для привилегированных клиентов Банка работает выделенная телефонная линия, которая позволит вам оперативно получать необходимую информацию, при необходимости узнать об операциях, совершенных с использованием карты, активировать или заблокировать карту</p>
                            <hr class="divider" />
                            <p class="text-subtitle primary-k10">Номер телефона для вас: <a href="tel:88007008303">8 800 700 83 03</a>.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
