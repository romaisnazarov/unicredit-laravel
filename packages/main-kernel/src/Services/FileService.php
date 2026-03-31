<?php

declare(strict_types=1);

namespace Tech\MainKernel\Services;

use Illuminate\Support\Collection;
use League\Flysystem\FilesystemException;
use Dashboard;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Orchid\Attachment\File;
use Orchid\Attachment\Models\Attachment;

class FileService
{
    /**
     * Store uploaded image.
     *
     * @throws FilesystemException
     */
    public function store(UploadedFile $file, ?string $group = null): Attachment
    {
        return new File($file, group: $group)->load();
    }

    /**
     * Download and store image from URL.
     *
     * @throws FilesystemException
     */
    public function storeFromUrl(string $url, ?string $group = null): ?Attachment
    {
        $response = Http::get($url);

        if ($response->failed()) {
            return null;
        }

        $fileName = basename(parse_url($url, PHP_URL_PATH));
        $tempPath = tempnam(sys_get_temp_dir(), 'editor_');
        file_put_contents($tempPath, $response->body());

        $uploaded = new UploadedFile($tempPath, $fileName, null, null, true);

        return $this->store($uploaded, $group);
    }

    /**
     * Преобразует URL в абсолютный формат на основе текущего запроса.
     * Гарантирует, что URL будет соответствовать текущему домену и порту,
     * что предотвращает ошибки CSP.
     *
     * @param string|null $url Относительный или абсолютный URL
     * @return string Абсолютный URL с текущим доменом
     */
    public function normalizeUrl(?string $url): string
    {
        if (!$url) {
            return '';
        }

        $request = request();
        $scheme = $request->getScheme();
        $host = $request->getHost();
        $port = $request->getPort();

        $baseUrl = $scheme.'://'.$host;
        if ($port && !in_array($port, [80, 443], true)) {
            $baseUrl .= ':'.$port;
        }

        if (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://')) {
            return $baseUrl.'/'.mb_ltrim($url, '/');
        }

        $parsedUrl = parse_url($url);
        if ($parsedUrl && isset($parsedUrl['path'])) {
            $normalizedUrl = $baseUrl.$parsedUrl['path'];
            if (isset($parsedUrl['query'])) {
                $normalizedUrl .= '?'.$parsedUrl['query'];
            }
            return $normalizedUrl;
        }

        return $url;
    }

    /**
     * Get list of attachments.
     */
    public function getList(array $ids): array
    {
        $attachments = Attachment::query()
            ->whereIn('id', $ids)
            ->get();

        return $attachments->map(function ($attachment) {
            $url = $this->normalizeUrl($attachment->url());

            return [
                'url' => $url,
                'id' => $attachment->getKey(),
                'group' => $attachment->group,
            ];
        })->values()->toArray();
    }

    /**
     * Delete attachment by ID.
     */
    public function deleteById(int $id): void
    {
        Dashboard::modelClass(Attachment::class)
            ->where('id', $id)
            ->delete();
    }

    public function getFilesHashMapById(array $ids): array
    {
        return Attachment::query()
            ->whereIn('id', $ids)
            ->get()
            ->map->only(['id', 'hash'])
            ->pluck('hash', 'id')
            ->toArray();
    }

    public function getFilesIdMapByHash(array $hashes): array
    {
        return Attachment::query()
            ->whereIn('hash', $hashes)
            ->get()
            ->map->only(['id', 'hash'])
            ->pluck('id', 'hash')
            ->toArray();
    }

    public function getCollectionById(array $ids): Collection
    {
        return Attachment::query()
            ->whereIn('id', $ids)
            ->get();
    }

    public function replaceFileHashById(array $hashes): ?array
    {
        if (empty($hashes)) {
            return null;
        }

        $mapping = Attachment::whereIn('hash', $hashes)
            ->pluck('id', 'hash')
            ->toArray();

        $result = [];
        foreach ($hashes as $hash) {
            if (isset($mapping[$hash])) {
                $result[] = $mapping[$hash];
            }
        }

        return empty($result) ? null : $result;
    }

    public function replaceFileIdByHash(array $ids): ?array
    {
        if (empty($ids)) {
            return null;
        }

        $hashes = Attachment::whereIn('id', $ids)
            ->pluck('hash')
            ->filter()
            ->toArray();

        return empty($hashes) ? null : $hashes;
    }
}
