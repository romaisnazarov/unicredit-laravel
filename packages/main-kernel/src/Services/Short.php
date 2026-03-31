<?php

declare(strict_types=1);

namespace Tech\MainKernel\Services;

class Short
{
    public static function tippy($text): string
    {
        $v = new self()->processTipTags($text);
        return match (gettype($v)) {
            "NULL" => '',
            'array' => implode('', $v),
            default => $v
        };
    }

    protected function processTipTags($text): array|string|null
    {
        return preg_replace_callback(
            '/#TIP\s*([^#]*)#(.*?)#\/TIP#/s',
            static function ($matches) {
                $rawParams = mb_trim($matches[1]);
                $content = mb_trim($matches[2]);

                if (empty($content)) {
                    return '';
                }

                $attributes = '';
                if (!empty($rawParams)) {
                    preg_match_all('/(\w+)=("([^"]+)")/', $rawParams, $paramMatches, PREG_SET_ORDER);

                    foreach ($paramMatches as $param) {
                        $name = htmlspecialchars($param[1], ENT_QUOTES);
                        $value = htmlspecialchars($param[3], ENT_QUOTES);

                        if ($name === 'width') {
                            $name = 'max-width';
                        }

                        $attributes .= " data-tippy-{$name}=\"{$value}\"";
                    }
                }
                //TODO Заменить на view
                return '<span class="info info_text d-inline-block">
                        <i class="info__img" data-tippy="<p class=&quot;text-body mr-30&quot;>'.htmlspecialchars($content, ENT_QUOTES).'</p>
                        <button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>"'.$attributes.' data-tippy-theme="info-theme"></i>
                    </span>';
            },
            $text
        );
    }
}
