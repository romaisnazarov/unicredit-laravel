<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum AttachmentType: string
{
    case BANNER = 'banner';
    case BANNER_QR = 'banner_qr';
    case NEWS = 'news';
    case NEWS_DETAIL = 'news_detail';
    case PARTNER = 'partner';
    case PROGRAM = 'program';
    case OFFER = 'offer';
    case FIRST_SECTION_PICTURE = 'first_section_picture';
    case ABOUT_PICTURE = 'about_picture';
    case INFORMATION_ITEM = 'information_item';
    case INFORMATION_ITEM_RIGHT = 'information_item_right';
    case DOCUMENT = 'document';
    case UNIVERSAL_CARD = 'universal_card';
    case BENEFIT = 'benefit';

    case EDITOR = 'editor_section';

    case COIN = 'coin';

    case COIN_DETAIL = 'coin_detail';

    case FAQ = 'faq';
}
