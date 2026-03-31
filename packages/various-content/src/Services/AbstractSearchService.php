<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services;

use Illuminate\Database\Eloquent\Model;
use OpenSearch\Client;
use Illuminate\Support\Facades\Log;
use Exception;
use OpenSearch\Common\Exceptions\Missing404Exception;

abstract class AbstractSearchService
{
    public function __construct(protected readonly Client $client)
    {
    }

    abstract protected function getIndexName(): string;
    abstract protected function getRequiredDataFields(): array;
    abstract protected function formatDocumentData($model): array;
    abstract protected function buildQuery(array $filters): array;
    abstract protected function formatSearchResults(array $response): array;
    abstract protected function createIndex(string $index): void;

    public function search(array $filters): array
    {
        try {
            $params = [
                'index' => $this->getIndexName(),
                'body' => [
                    'query' => $this->buildQuery($filters),
                    'sort' => $this->getSortParams(),
                    'size' => $filters['per_page'],
                    'from' => ($filters['page'] ?? 1) * $filters['per_page'] - $filters['per_page']
                ]
            ];

            $response = $this->client->search($params);

            return $this->formatSearchResults($response);
        } catch (Exception $e) {
            Log::error('Search error: '.$e->getMessage());
            return [];
        }
    }

    public function createOrUpdateDocument(Model $model, string $index): void
    {
        if (!$this->client->indices()->exists(['index' => $index])) {
            $this->createIndex($index);
        }

        $documentData = $this->formatDocumentData($model);

        if (!$this->isValidDocument($documentData)) {
            Log::warning('Search data validation failed', [
                'model' => get_class($model),
                'id' => $model->id,
                'required_fields' => $this->getRequiredDataFields(),
                'actual_data' => json_encode($documentData, JSON_PRETTY_PRINT)
            ]);
            return;
        }

        $this->client->index([
            'index' => $index,
            'id' => $model->id,
            'body' => $documentData
        ]);
    }

    /**
     * Bulk create or update documents in OpenSearch.
     * This method assumes the index already exists (for use in reindex operations).
     *
     * @param array<Model> $models
     */
    public function bulkCreateOrUpdateDocuments(array $models, string $index): void
    {
        if (empty($models)) {
            return;
        }

        $params = ['body' => []];

        foreach ($models as $model) {
            $documentData = $this->formatDocumentData($model);

            if (!$this->isValidDocument($documentData)) {
                Log::warning('Search data validation failed in bulk operation', [
                    'model' => get_class($model),
                    'id' => $model->id,
                    'required_fields' => $this->getRequiredDataFields(),
                ]);
                continue;
            }

            $params['body'][] = [
                'index' => [
                    '_index' => $index,
                    '_id' => $model->id,
                ]
            ];
            $params['body'][] = $documentData;
        }

        if (!empty($params['body'])) {
            $this->client->bulk($params);
        }
    }

    public function deleteIndex(?string $index = null): void
    {
        $index = $index ?? $this->getIndexName();
        if ($this->client->indices()->exists(['index' => $index])) {
            $this->client->indices()->delete(['index' => $index]);
        }
    }

    /**
     * Ensure index exists, create it if it doesn't.
     */
    public function ensureIndexExists(string $index): void
    {
        if (!$this->client->indices()->exists(['index' => $index])) {
            $this->createIndex($index);
        }
    }

    public function deleteDocumentFromIndex(string $index, ?string $id): void
    {
        if ($this->client->indices()->exists(['index' => $index]) && $id) {
            try {
                $this->client->delete([
                    'index' => $index,
                    'id' => $id
                ]);
            } catch (Missing404Exception $e) {
            }
        }
    }

    protected function getSortParams(): array
    {
        return [
            ['_score' => ['order' => 'desc']]
        ];
    }

    protected function isValidDocument(array $documentData): bool
    {
        foreach ($this->getRequiredDataFields() as $field) {
            if (!array_key_exists($field, $documentData)) {
                return false;
            }

            if (!$this->isValidField($documentData[$field])) {
                return false;
            }
        }

        return true;
    }

    protected function isValidField($value): bool
    {
        if (is_bool($value)) {
            return true;
        }

        if (is_numeric($value)) {
            return true;
        }

        return !empty($value);
    }
}
