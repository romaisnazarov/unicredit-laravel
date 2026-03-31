<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\OpenSearch\Pages;

use PDPhilip\OpenSearch\Eloquent\Model;

final class Page extends Model
{
    /** @var string */
    protected $connection = 'opensearch';

    /** @var string */
    protected $index = 'pages';

    /** @var list<string> */
    protected $fillable = [
        'title',
        'body',
        'link',
        'locale',
        'page_id',
        'site_section_id',
        'entity_name',
        'entity_id'
    ];

    public const CREATED_AT = null;
    public const UPDATED_AT = null;
}
