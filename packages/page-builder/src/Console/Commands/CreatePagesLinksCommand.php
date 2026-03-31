<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Storage;
use Tech\Page\Builder\Services\PageBuilderService;
use Throwable;

final class CreatePagesLinksCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pages:links {--use-local-domain= : tru - use local domain, false - use bank domain }';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @throws Throwable
     */
    public function handle(): void
    {
        $links = app(PageBuilderService::class)->getLinks();

        $changedLinks = [];
        foreach ($links as $url => $title) {
            if ($url === '/o-nas/novosti/{slug}') {
                $changedLinks['/o-nas/novosti/better-for-children'] = $title;
            } else {
                $changedLinks[$url] = $title;
            }
        }

        $domain = $this->input->getOption('use-local-domain') === true ? config('app.url') : 'https://pws.intranet';

        $templateContent = $this->generateTemplate($changedLinks, $domain);

        $this->save($templateContent);
    }

    /**
     * @param non-empty-string $templateContent
     * @return non-empty-string
     */
    public function save(string $templateContent): string
    {
        $timestamp = Carbon::now()->format('Y_m_d_His');
        $filename = "links-{$timestamp}.html";

        Storage::disk('local')->put("templates/{$filename}", $templateContent);

        return $filename;
    }

    /**
     * @param array<non-empty-string, non-empty-string> $links
     *
     * @throws Throwable
     */
    private function generateTemplate(array $links, string $domain): string
    {
        return view('page-builder::templates.list', compact('links', 'domain'))->render();
    }
}
