<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\News;

use Carbon\Carbon;
use Override;
use Tech\Various\Content\Models\News\News;
use Tech\Various\Content\Services\AbstractSearchService;

class NewsSearchService extends AbstractSearchService
{
    protected function getIndexName(): string
    {
        return 'news_index';
    }

    protected function getRequiredDataFields(): array
    {
        return ['id', 'title', 'active'];
    }

    protected function formatDocumentData($model): array
    {
        /** @var News $model */
        return $model->newsSearchData();
    }

    protected function formatSearchResults(array $response): array
    {
        return [
            'ids' => collect($response['hits']['hits'])->pluck('_source.id')->toArray(),
            'total' => $response['hits']['total']['value']
        ];
    }

    public function deleteDocument(string $id): void
    {
        $this->deleteDocumentFromIndex($this->getIndexName(), $id);
    }

    #[Override] protected function getSortParams(): array
    {
        return [
            ['date' => ['order' => 'desc']],
            ['_score' => ['order' => 'desc']],
        ];
    }

    protected function createIndex($index): void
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
                                'filter' => ['lowercase']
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
                                ]
                            ]
                        ],
                        'active' => ['type' => 'boolean'],
                        'date' => ['type' => 'date'],
                        'tag_ids' => [
                            'type' => 'keyword',
                            'index' => true
                        ],
                        'short_description' => [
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
                                    'boost' => 4.0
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
                                'short_description.exact' => [
                                    'query' => $searchQuery,
                                    'boost' => 0.8
                                ]
                            ]
                        ],
                        [
                            'match' => [
                                'short_description' => [
                                    'query' => $searchQuery,
                                    'operator' => 'and',
                                    'fuzziness' => 'AUTO',
                                    'boost' => 0.5
                                ]
                            ]
                        ],
                    ],
                    'minimum_should_match' => 1
                ]
            ];
        }

        if (!empty($filters['tags'])) {
            $must[] = [
                'terms' => [
                    'tag_ids' => (array)$filters['tags']
                ]
            ];
        }

        if (!empty($filters['date_from']) || !empty($filters['date_to'])) {
            $range = [];
            if (!empty($filters['date_from'])) {
                $range['gte'] = Carbon::parse($filters['date_from'])->startOfDay()->toIso8601String();
            }

            if (!empty($filters['date_to'])) {
                $range['lt'] = Carbon::parse($filters['date_to'])->endOfDay()->toIso8601String();
            }

            $must[] = ['range' => ['date' => $range]];
        }

        $must[] = ['term' => ['active' => true]];

        return ['bool' => ['must' => $must]];
    }
}
