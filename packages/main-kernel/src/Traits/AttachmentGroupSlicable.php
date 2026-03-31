<?php

declare(strict_types=1);

namespace Tech\MainKernel\Traits;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection as SupportCollection;
use LogicException;
use Orchid\Attachment\Attachable;
use Orchid\Attachment\Models\Attachment;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\Various\Content\Enums\AttachmentType;

trait AttachmentGroupSlicable
{
    use Attachable;

    /**
     * @return Collection<int, Attachment>
     */
    protected function makeAndGetAttributeFromAttachmentsByGroupByBreakpoint(
        string $attributeNameRoot,
        AttachmentType $groupType,
        BreakpointEnum $breakpoint
    ): Collection {
        $attributeName = sprintf('%s_%s', $attributeNameRoot, $breakpoint->lowerName());
        $group = self::group($groupType, $breakpoint);

        return $this->makeAndGetAttributeFromAttachmentsByGroup($attributeName, $group);
    }

    public static function group(AttachmentType $groupType, BreakpointEnum $breakpoint): string
    {
        return sprintf('%s_%s', $groupType->value, $breakpoint->lowerName());
    }

    public static function picturesTitleByBreakpoint(BreakpointEnum $breakpoint): string
    {
        return $breakpoint->title();
    }

    /**
     * @return Collection<int, Attachment>
     */
    protected function makeAndGetAttributeFromAttachmentsByGroup(string $attribute, string $group): Collection
    {
        if (! $this instanceof Model) {
            throw new LogicException('This method only for Models');
        }

        if (! $this->relationLoaded('attachments')) {
            $this->load('attachments');
        }

        if (! ($this->hasAttribute($attribute))) {
            /** @var Collection<int, Attachment> $attachments */
            $attachments = $this->attachments;
            $pictures = $attachments->where('group', $group)->values();
            $this->setAttribute(
                $attribute,
                $pictures
            );

            return $pictures;
        }

        return $this->getAttribute($attribute);
    }

    /**
     * Обрезаем все вариации брекпойнтов до минимального количества из загруженных.
     * desktop - 5, mobile - 3 => desktop - 3, mobile - 3
     * desktop - 4, mobile - 6 => desktop - 4, mobile - 4
     * Также объединяем для удобства использования в представлении
     *
     * @param array<string, Collection<int, Attachment>> $mapAttachmentsBySize
     * @return SupportCollection<int, SupportCollection<string, Attachment>>|SupportCollection<int,
     * mixed>
     */
    protected function collectAndPrepareAnySizesAttachments(
        array $mapAttachmentsBySize,
        bool $showAllIfSomeBreakpointEmpty = true
    ): SupportCollection {
        $mapAttachmentsBySizeCollection = collect($mapAttachmentsBySize);
        if ($mapAttachmentsBySizeCollection->isEmpty()) {
            /** @phpstan-ignore-next-line */
            return $mapAttachmentsBySizeCollection;
        }

        $countPictures = $mapAttachmentsBySizeCollection->min(static fn ($breakpointAttachments) => $breakpointAttachments->count());
        if ($showAllIfSomeBreakpointEmpty && $countPictures === 0) {
            $countPictures = $mapAttachmentsBySizeCollection->max(static fn ($breakpointAttachments) => $breakpointAttachments->count());
        }
        $result = collect();
        $breakpoints = $mapAttachmentsBySizeCollection->keys();
        for ($i = 0; $i < $countPictures; $i++) {
            $itemCollection = collect();
            foreach ($breakpoints as $breakpoint) {
                $iAttachmentFromBreakpoints = $mapAttachmentsBySizeCollection->get($breakpoint)?->get($i);
                if ($iAttachmentFromBreakpoints !== null) {
                    $itemCollection->put($breakpoint, $iAttachmentFromBreakpoints);
                }
            }
            $result->add($itemCollection);
        }

        return $result;
    }

    /**
     * @param array<string, null|Attachment> $pictureByBreakpoint
     * @return SupportCollection<string, Attachment>
     */
    protected function collectAndFilterSinglePicture(array $pictureByBreakpoint): SupportCollection
    {
        return collect($pictureByBreakpoint)->filter();
    }
}
