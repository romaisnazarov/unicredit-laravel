<?php

declare(strict_types=1);

namespace Tech\Model\Action\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Tech\Model\Action\Services\Virtual\VirtualRelation;
use Tech\Model\Action\Services\Virtual\VirtualTreeRegistry;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;

class ShowRelationTreeCommand extends Command
{
    protected $signature = 'model-action:show-relation-tree
                            {--entity= }';

    protected $description = 'Show relation tree register entity';


    public function handle(): void
    {
        $mapEntity = [
            'page' => PageBuilder::class,
            'section' => PageSectionBuilder::class
        ];

        $entity = $this->option('entity');

        if (!isset($mapEntity[$entity])) {
            $this->error('Entity '.$entity.' not found');
            return;
        }

        /**
         * @var $model Model
         * */
        $model = $mapEntity[$entity];

        $res = app(VirtualTreeRegistry::class)->getRelationsFor(new $model());

        if (empty($res)) {
            $this->error('Entity '.$entity.' has not relations');
            return;
        }

        echo self::render($res);
    }

    public static function render(array $tree, int $depth = 0): string
    {
        $output = '';

        foreach ($tree as $node) {
            if ($node instanceof VirtualRelation) {
                $indent = str_repeat('  ', $depth);
                $handler = $node->handler ?? 'default';
                $output .= "{$indent}- {$node->name} (handler: {$handler})\n";

                if (!empty($node->getRelations())) {
                    $output .= self::render($node->getRelations(), $depth + 1);
                }
            }
        }

        return $output;
    }
}
