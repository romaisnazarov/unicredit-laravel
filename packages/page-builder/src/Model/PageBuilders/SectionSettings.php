<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\PageBuilders;

use Illuminate\Contracts\Database\Eloquent\Castable;
use Illuminate\Contracts\Support\Arrayable;
use JsonSerializable;
use Tech\Page\Builder\Casts\SectionSettingsCast;
use Tech\Various\Content\Services\View\HtmlHelper;

final class SectionSettings implements Arrayable, Castable, JsonSerializable
{
    public function __construct(
        public bool $is_hidden = false,
        public array $tags = [],
        public array $classes = [],
        public array $additional = [],
        public array $original = [],
    ) {
    }

    public static function fromArray(?array $array): self
    {
        if ($array === null) {
            return new self();
        }

        return new self(
            (bool) ($array['is_hidden'] ?? false),
            $array['tags'] ?? [],
            $array['classes'] ?? [],
            $array['additional'] ?? [],
            $array,
        );
    }

    public function toArray(): array
    {
        return [
            'is_hidden' => $this->is_hidden,
            'tags' => $this->tags,
            'classes' => $this->classes,
            'additional' => $this->additional,
            'original' => $this->original,
        ];
    }

    public function jsonSerialize(): string
    {
        return serialize($this->toArray());
    }

    public function isHidden(): bool
    {
        return $this->is_hidden;
    }

    public function sectionClasses(bool $useDefaultMt = true): string
    {
        $sectionClasses = $this->getClassesByDot('section');

        if ($useDefaultMt) {
            $mtClasses = $this->getClassesByDot('section.mt');

            if (empty($mtClasses)) {
                $sectionClasses .= ' mt-80 mt-60@xs';
            }
        }

        return mb_trim($sectionClasses);
    }

    public function getClassesByDot(string $position): string
    {
        return HtmlHelper::getClassesByDotPosition($this->classes, $position);
    }

    public static function castUsing(array $arguments): string
    {
        return SectionSettingsCast::class;
    }

    public function getAdditionalByDot(string $position): string|array|int|null
    {
        return data_get($this->additional, $position);
    }

    public function getOriginalByDot(string $position): string|array|int|null
    {
        return data_get($this->original, $position);
    }
}
