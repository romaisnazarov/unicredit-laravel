<div class="modal modal-coins" data-modal="invoice-form">
    <div class="modal__bg"></div>
    <div class="modal__body modal-coins__modal-body">
        <x-svg-use class="modal__button-close modal-coins__button-close" slug="close"/>
        <div class="modal-coins__content">
            <x-picture class="modal-coins__wrapper-image" image-class="modal-coins__image" :attachments="$item->tod->detailPicture()"/>
            <div class="modal-coins__content-text"></div>
        </div>
    </div>
</div>
