<div class="modal modal-cookie js-show" data-modal="invoice-form">
    <div class="modal__bg"></div>
    <div class="modal__body modal-cookie__modal-body">
        <div class="modal-cookie__content">
            <h2 class="section-title">Cookies</h2>
            <p class="text-disclaimer">{!! html_entity_decode($page['cookie_data']['cookie_text']) ?? 'cookie_text' !!}</p>
            <div class="modal-cookie__wrapper-buttons">
                <button class="button w-100 modal-cookie__button-all" data-cookie="all">Принять все
                </button>
                <button class="button button_white button_light w-100 modal-cookie__button-necessary" data-cookie="necessary">Только обязательные
                </button>
            </div>
        </div>
    </div>
</div>
