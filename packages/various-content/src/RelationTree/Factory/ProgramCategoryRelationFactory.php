<?php

declare(strict_types=1);

namespace Tech\Various\Content\RelationTree\Factory;

use Illuminate\Database\Eloquent\Model;
use Tech\Model\Action\Services\Virtual\VirtualRelation;
use Tech\Page\Builder\RelationTree\Factory\TranslationAttachmentRelationFactory;
use Tech\Various\Content\Models\Programs\Program;
use Tech\Various\Content\Models\Programs\ProgramCategories;

class ProgramCategoryRelationFactory
{
    public static function getRelation(): VirtualRelation
    {
        return new VirtualRelation('program_categories', relationCallback: static fn (Model $model) => $model->belongsToMany(
            ProgramCategories::class,
            'page_section_builder_program_categories',
            'section_builder_id',
            'program_category_id'
        ))
            ->relation(TranslationAttachmentRelationFactory::getRelation())
            ->relation(new VirtualRelation(
                'programs',
                relationCallback: static fn (Model $model) => $model->hasMany(Program::class, 'program_category_id')
            )
                ->relation(TranslationAttachmentRelationFactory::getRelation()));
    }
}
