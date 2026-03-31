<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Http\Downloader;

use Symfony\Component\HttpFoundation\StreamedResponse;

interface DownloadHandlerInterface
{
    public function stream(): StreamedResponse;
}
