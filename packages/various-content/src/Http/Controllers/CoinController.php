<?php

declare(strict_types=1);

namespace Tech\Various\Content\Http\Controllers;

use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Header;
use Knuckles\Scribe\Attributes\Response;
use Tech\MainKernel\Http\Controllers\Controller;
use Tech\Various\Content\Http\Resources\CoinModalResource;
use Tech\Various\Content\Services\Coins\CoinService;

class CoinController extends Controller
{
    public function __construct(
        protected CoinService $coinService
    ) {
    }

    #[Endpoint('Монеты: информация для модального окна', 'Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы')]
    #[Header('locale', 'ru')]
    #[Header('X-CSRF-TOKEN', 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1')]
    #[Response('{
    "data": {
        "title": "Январь — гексаграмм",
        "content": {
            "time": 1744968401856,
            "blocks": [
                {
                    "id": "9Psx8fKuxd",
                    "type": "paragraph",
                    "data": {
                        "text": "<b>Византийская империя. Констант II (641–668). 654–659&nbsp;гг. &lt;br&gt;</b><b>Гексаграмм. Серебро. ГМИИ. №&nbsp;232178. &lt;br&gt;</b><b>Лицевая сторона&nbsp;— бюсты Константа II (слева) и&nbsp;Константина IV впрямь.</b>"
                    }
                },
                {
                    "id": "z7FlgdG4KB",
                    "type": "paragraph",
                    "data": {
                        "text": "Гексаграмм (греч. εξαγραμμον) — серебряная византийская монета, введённая императором Ираклием в&nbsp;615&nbsp;г."
                    }
                },
                {
                    "id": "jBOFvyuUG7",
                    "type": "paragraph",
                    "data": {
                        "text": "Ранее серебро не&nbsp;играло важной роли в&nbsp;византийской экономике, которая базировалась на&nbsp;обращении золотых и&nbsp;бронзовых монет. Однако длительная борьба Византии с&nbsp;персами, которую вёл&nbsp;Ираклий, потребовала напряжения всех государственных ресурсов и&nbsp;введения нового серебряного номинала."
                    }
                },
                {
                    "id": "o8TzlMsiZ6",
                    "type": "paragraph",
                    "data": {
                        "text": "Эти&nbsp;монеты чеканились из&nbsp;конфискованной церковной утвари, и&nbsp;их&nbsp;название, которое переводится как&nbsp;«монета весом в&nbsp;шесть граммов», напрямую связано с&nbsp;их&nbsp;весом. Он&nbsp;составлял около&nbsp;6,80&nbsp;гр., что&nbsp;было равно шести римским скрупулам или&nbsp;греческим граммам."
                    }
                },
                {
                    "id": "YPSiPdZgNK",
                    "type": "paragraph",
                    "data": {
                        "text": "Лицевую сторону гексаграмма занимали изображения византийских императоров, на&nbsp;оборотной стороне был&nbsp;изображён Голгофский крест, сопровождаемый латинской легендой «Господи, помоги римлянам», наглядно отражавшей то&nbsp;отчаянное положение, в&nbsp;котором оказалась Византия из-за&nbsp;войны с&nbsp;персами."
                    }
                },
                {
                    "id": "Im5B4WIWwM",
                    "type": "paragraph",
                    "data": {
                        "text": "Изменение соотношения стоимости золота и&nbsp;серебра постепенно привело к&nbsp;тому, что&nbsp;чеканка этих монет стала невыгодна для&nbsp;казны, и&nbsp;к&nbsp;концу VII&nbsp;в. гексаграммы выходят из&nbsp;обращения на&nbsp;рынке Византийской империи."
                    }
                }
            ],
            "version": "2.31.0-rc.7"
        },
        "preview_picture": {
            "XXL": {
                "url": "http://localhost/storage/2025/04/18/b1b0435255dceaf2ddaf9ae513fec28d59263c1e.webp",
                "alt": null,
                "description": null,
                "original_name": "card-news-history-coins-1-xxl.webp",
                "extension": "webp",
                "size": 69454
            },
            "LG": {
                "url": "http://localhost/storage/2025/04/18/cc813bcee2451667b3a8340e0450f5131dc89f66.webp",
                "alt": null,
                "description": null,
                "original_name": "card-news-history-coins-1-lg.webp",
                "extension": "webp",
                "size": 37390
            },
            "XS": {
                "url": "http://localhost/storage/2025/04/18/71032d94f3c09b87aee33e032b8b47602bf053ba.webp",
                "alt": null,
                "description": null,
                "original_name": "card-news-history-coins-1-xs.webp",
                "extension": "webp",
                "size": 32650
            }
        },
        "detail_picture": {
            "XXL": {
                "url": "http://localhost/storage/2025/04/18/0a435481729e90525a319562eb5ef3f4df106dab.webp",
                "alt": null,
                "description": null,
                "original_name": "card-news-history-coins-2-xxl.webp",
                "extension": "webp",
                "size": 90200
            },
            "LG": {
                "url": "http://localhost/storage/2025/04/18/96fad562c2c545294d5e344dc3d5046ce6ced5d4.webp",
                "alt": null,
                "description": null,
                "original_name": "card-news-history-coins-2-lg.webp",
                "extension": "webp",
                "size": 50518
            },
            "XS": {
                "url": "http://localhost/storage/2025/04/18/e2543c924cad76096a40e00d8ea47bb470c35419.webp",
                "alt": null,
                "description": null,
                "original_name": "card-news-history-coins-2-xs.webp",
                "extension": "webp",
                "size": 42692
            }
        }
    }
}')]
    public function modal(string $id): CoinModalResource
    {
        return CoinModalResource::make($this->coinService->modalInfo($id));
    }
}
