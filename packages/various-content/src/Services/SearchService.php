<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Tech\Page\Builder\Enums\TechnicalPage;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Various\Content\Models\Documents\Document;
use Tech\Various\Content\Models\SearchModel;

class SearchService extends AbstractSearchService
{
    protected function getIndexName(): string
    {
        return implode(',', $this->getSearchableIndexes());
    }

    protected function getRequiredDataFields(): array
    {
        return ['id', 'model', 'title', 'active'];
    }

    protected function formatDocumentData($model): array
    {
        /** @var SearchModel $model */
        return $model->searchData()->toArray();
    }

    protected function formatSearchResults(array $response): array
    {
        return [
            'items' => collect($response['hits']['hits'])->map(static fn ($hit) => [
                'id' => $hit['_source']['id'],
                'model' => $hit['_source']['model']
            ])->toArray(),
            'total' => $response['hits']['total']['value']
        ];
    }

    public function deleteDocument(SearchModel $item): void
    {
        $index = $item::searchIndex();
        $this->deleteDocumentFromIndex($index, $item->id);
    }

    /**
     * @param class-string<SearchModel> $modelClass
     */
    public function bulkDeleteDocuments(string $modelClass, array $ids): void
    {
        $index = $modelClass::searchIndex();

        if (!$this->client->indices()->exists(['index' => $index])) {
            return;
        }

        $params = ['body' => []];

        foreach ($ids as $id) {
            $params['body'][] = [
                'delete' => [
                    '_index' => $index,
                    '_id' => $id
                ]
            ];
        }

        $this->client->bulk($params);
    }

    protected function createIndex(string $index): void
    {
        if ($this->client->indices()->exists(['index' => $index])) {
            return;
        }

        $params = [
            'index' => $index,
            'body' => [
                'settings' => [
                    'analysis' => [
                        'filter' => [
                            'russian_stop' => [
                                'type' => 'stop',
                                'stopwords' => '_russian_'
                            ],
                            'russian_stemmer' => [
                                'type' => 'stemmer',
                                'language' => 'russian'
                            ],
                        ],
                        'analyzer' => [
                            'russian_search_analyzer' => [
                                'tokenizer' => 'standard',
                                'filter' => [
                                    'lowercase',
                                    'russian_stop',
                                    'russian_stemmer'
                                ]
                            ],
                            'russian_exact_analyzer' => [
                                'tokenizer' => 'standard',
                                'filter' => [
                                    'lowercase'
                                ]
                            ]
                        ]
                    ]
                ],
                'mappings' => [
                    'properties' => [
                        'id' => ['type' => 'keyword'],
                        'title' => [
                            'type' => 'text',
                            'analyzer' => 'russian_search_analyzer',
                            'fields' => [
                                'exact' => [
                                    'type' => 'text',
                                    'analyzer' => 'russian_exact_analyzer'
                                ],
                                'keyword' => [
                                    'type' => 'keyword',
                                ],
                                'suggest' => [
                                    'type' => 'search_as_you_type'
                                ]
                            ]
                        ],
                        'active' => ['type' => 'boolean'],
                        'type' => ['type' => 'keyword'],
                        'date' => ['type' => 'date', 'format' => 'yyyy-MM-dd'],
                        'link' => ['type' => 'keyword'],
                        'model' => ['type' => 'keyword'],
                        'content' => [
                            'type' => 'text',
                            'analyzer' => 'russian_search_analyzer',
                            'fields' => [
                                'exact' => [
                                    'type' => 'text',
                                    'analyzer' => 'russian_exact_analyzer'
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        ];

        $this->client->indices()->create($params);
    }

    protected function buildQuery(array $filters): array
    {
        $must = [];

        if (!empty($filters['title'])) {
            $searchQuery = $filters['title'];

            $must[] = [
                'bool' => [
                    'should' => [
                        [
                            'match_phrase' => [
                                'title.exact' => [
                                    'query' => $searchQuery,
                                    'boost' => 20.0
                                ]
                            ]
                        ],
                        [
                            'term' => [
                                'title.keyword' => [
                                    'value' => $searchQuery,
                                    'boost' => 10.0
                                ]
                            ]
                        ],
                        [
                            'match' => [
                                'title' => [
                                    'query' => $searchQuery,
                                    'operator' => 'and',
                                    'fuzziness' => 'AUTO',
                                    'boost' => 2.0
                                ]
                            ]
                        ],
                        [
                            'match' => [
                                'title' => [
                                    'query' => $searchQuery,
                                    'operator' => 'or',
                                    'fuzziness' => 'AUTO',
                                    'boost' => 1.0
                                ]
                            ]
                        ],
                        [
                            'match_phrase' => [
                                'content.exact' => [
                                    'query' => $searchQuery,
                                    'boost' => 0.5
                                ]
                            ]
                        ],
                        [
                            'match' => [
                                'content' => [
                                    'query' => $searchQuery,
                                    'fuzziness' => 'AUTO',
                                    'boost' => 0.2
                                ]
                            ]
                        ],
                    ],
                    'minimum_should_match' => 1
                ]
            ];
        }
        if (!empty($filters['type'])) {
            $types = $filters['type'];
            if (count($types) === 1) {
                $must[] = [
                    'term' => [
                        'type' => [
                            'value' => $types[0]
                        ]
                    ]
                ];
            } else {
                $must[] = [
                    'terms' => [
                        'type' => $types
                    ]
                ];
            }
        }

        if (!empty($filters['date_from']) || !empty($filters['date_to'])) {
            $dateRange = [];

            if (!empty($filters['date_from'])) {
                $dateRange['gte'] = $filters['date_from'];
            }

            if (!empty($filters['date_to'])) {
                $dateRange['lte'] = $filters['date_to'];
            }

            $must[] = [
                'range' => [
                    'date' => $dateRange
                ]
            ];
        }

        $must[] = ['term' => ['active' => ['value' => true]]];

        return [
            'bool' => [
                'must' => $must
            ]
        ];
    }

    /**
     * TODO: Придумать как раскидать все эти огромные массивы
     */
    public function getSuggestions(string $query, int $limit = 5): array
    {
        $params = [
            'index' => $this->getIndexName(),
            'body' => [
                'size' => $limit,
                'query' => [
                    'bool' => [
                        'should' => [
                            [
                                'wildcard' => [
                                    'title.keyword' => [
                                        'value' => $query.'*',
                                        'boost' => 20.0
                                    ]
                                ]
                            ],
                            [
                                'wildcard' => [
                                    'title.keyword' => [
                                        'value' => '*'.$query.'*',
                                        'boost' => 15.0
                                    ]
                                ]
                            ],
                            [
                                'match_phrase_prefix' => [
                                    'title' => [
                                        'query' => $query,
                                        'boost' => 2.0,
                                        'slop' => 0
                                    ]
                                ]
                            ],
                            [
                                'match' => [
                                    'title' => [
                                        'query' => $query,
                                        'boost' => 1.0
                                    ]
                                ]
                            ]
                        ],
                        'minimum_should_match' => 1,
                        'filter' => [
                            ['term' => ['active' => true]]
                        ]
                    ]
                ],
                'collapse' => [
                    'field' => 'title.keyword'
                ],
                'sort' => [
                    ['_score' => ['order' => 'desc']]
                ],
                '_source' => ['title', 'id', 'model', 'type']
            ]
        ];

        $response = $this->client->search($params);
        $suggestions = [];
        $technicalPageIds = TechnicalPage::allIds();

        foreach ($response['hits']['hits'] as $hit) {
            $source = $hit['_source'];
            $modelClass = $source['model'] ?? null;
            $id = $source['id'] ?? null;

            if ($modelClass === PageBuilder::class && in_array($id, $technicalPageIds, true)) {
                continue;
            }

            $suggestions[] = [
                'title' => strip_tags($source['title']),
                'type' => $source['type'] ?? null
            ];

            if (count($suggestions) >= $limit) {
                break;
            }
        }

        return $suggestions;
    }

    /**
     * @return class-string<SearchModel>[]
     */
    public function getSearchableModels(): array
    {
        /** @var array<class-string<SearchModel>> $configuredModels */
        $configuredModels = config('opensearch.global_search_models', []);

        $validModels = array_filter($configuredModels, static function ($class) {
            if (!is_subclass_of($class, SearchModel::class)) {
                logger()->warning(sprintf(
                    'Search model %s skipped: must extend SearchModel',
                    $class
                ));
                return false;
            }

            return true;
        });

        return array_values($validModels);
    }

    public function getSearchPaginate(array $searchResult, int $perPage, int $page): LengthAwarePaginator
    {
        return new LengthAwarePaginator(
            $this->loadAndSortModels($searchResult['items'] ?? []),
            $searchResult['total'] ?? 0,
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    private function loadAndSortModels(array $items): Collection
    {
        if (empty($items)) {
            return collect();
        }

        $idsByModel = [];

        foreach ($items as $item) {
            $modelClass = $item['model'];
            if (!class_exists($modelClass)) {
                continue;
            }
            $idsByModel[$modelClass][] = $item['id'];
        }

        $loadedModels = [];
        /** @var class-string<SearchModel> $modelClass */
        foreach ($idsByModel as $modelClass => $ids) {
            $query = $modelClass::withSearchAdditionalRelations()
                ->whereIn('id', $ids);

            if ($modelClass === PageBuilder::class) {
                $query->whereNotIn('id', TechnicalPage::allIds());
            }

            $loadedModels[$modelClass] = $query->get()->keyBy('id');
        }

        return collect($items)
            ->map(static fn ($item) => $loadedModels[$item['model']][$item['id']] ?? null)
            ->filter()
            ->filter(static function ($model) {
                // Фильтруем документы с недопустимыми расширениями
                if ($model instanceof Document) {
                    $model->loadMissing(['tod.attachments']);
                    $attachment = $model->tod?->attachments->first();

                    if ($attachment === null || empty($attachment->extension)) {
                        return false;
                    }

                    // Список разрешенных расширений для документов в поиске
                    $allowedExtensions = [
                        'pdf', 'doc', 'docx', 'xlsx', 'xls', 'zip', 'rtf', 'xml', 'ppt', 'dat', 'csv', 'qif'
                    ];

                    return in_array(mb_strtolower($attachment->extension), $allowedExtensions, true);
                }

                return true;
            });
    }

    /**
     * @return array<string>
     */
    private function getSearchableIndexes(): array
    {
        return array_map(
            /** @var class-string<SearchModel> $modelClass */
            static fn (string $modelClass) => $modelClass::searchIndex(),
            $this->getSearchableModels()
        );
    }
}
