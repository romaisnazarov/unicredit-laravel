<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Http\Downloader;

use Symfony\Component\HttpFoundation\StreamedResponse;

class Downloader
{
    public function __construct(protected DownloadHandlerInterface $handler)
    {
    }

    public function stream(): StreamedResponse
    {
        return $this->handler->stream();
    }
}
