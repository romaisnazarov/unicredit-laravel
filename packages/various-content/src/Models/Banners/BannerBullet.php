<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Banners;

use Illuminate\Contracts\Support\Arrayable;
use JsonSerializable;

/**
 * @phpstan-type BannerBulletFromArray array{
 *     title: string,
 *     description: string,
 *     button_caption:string,
 *     button_link:string
 * }
 *
 * @implements Arrayable<int, BannerBulletFromArray>
 */
final class BannerBullet implements Arrayable, JsonSerializable
{
    public string $title = '';
    public string $description = '';
    public string $button_caption = '';
    public string $button_link = '';

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'button_caption' => $this->button_caption,
            'button_link' => $this->button_link,
        ];
    }

    public function jsonSerialize(): string
    {
        return serialize($this->toArray());
    }

    /**
     * @param BannerBulletFromArray|null $array
     */
    public static function fromArray(?array $array): self
    {
        $instance = new self();

        if ($array === null) {
            return $instance;
        }

        foreach ($array as $key => $value) {
            $instance->$key = (string) $value;
        }

        return $instance;
    }
}
