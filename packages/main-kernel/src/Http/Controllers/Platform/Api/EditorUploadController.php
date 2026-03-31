<?php

declare(strict_types=1);

namespace Tech\MainKernel\Http\Controllers\Platform\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use League\Flysystem\FilesystemException;
use Tech\MainKernel\Http\Requests\Platform\DeleteFileRequest;
use Tech\MainKernel\Http\Requests\Platform\FetchFileRequest;
use Tech\MainKernel\Http\Requests\Platform\FileListRequest;
use Tech\MainKernel\Http\Requests\Platform\UploadImageRequest;
use Tech\MainKernel\Http\Requests\Platform\UploadVideoRequest;
use Tech\MainKernel\Services\FileService;

class EditorUploadController extends Controller
{
    public function __construct(protected FileService $service)
    {
    }

    /**
     * @throws FilesystemException
     */
    public function uploadImage(UploadImageRequest $request): JsonResponse
    {
        $attachment = $this->service->store($request->file('image'), $request->input('group'));
        return $this->json($attachment);
    }

    /**
     * @throws FilesystemException
     */
    public function uploadVideo(UploadVideoRequest $request): JsonResponse
    {
        $attachment = $this->service->store($request->file('file'), $request->input('group'));
        return $this->json($attachment);
    }

    /**
     * @throws FilesystemException
     */
    public function fetchImage(FetchFileRequest $request): JsonResponse
    {
        $attachment = $this->service->storeFromUrl($request->input('url'), $request->input('group'));

        if (!$attachment) {
            return response()->json(['success' => 0, 'error' => __('image.upload_failed')], 400);
        }

        return $this->json($attachment);
    }

    public function imageList(FileListRequest $request): JsonResponse
    {
        return response()->json([
            'success' => 1,
            'files' => $this->service->getList($request->input('images_id')),
        ]);
    }

    public function imageDelete(DeleteFileRequest $request): JsonResponse
    {
        $this->service->deleteById($request->input('id'));

        return response()->json(['success' => 1]);
    }

    private function json($attachment): JsonResponse
    {
        $url = $this->service->normalizeUrl($attachment->url());

        return response()->json([
            'success' => 1,
            'file' => [
                'url' => $url,
                'id' => $attachment->getKey(),
            ],
        ]);
    }
}
