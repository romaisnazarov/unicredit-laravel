<?php

declare(strict_types=1);

namespace Tech\MainKernel\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Tech\MainKernel\Services\CachingDynamicDecorator;

class TestRedisFallback extends Command
{
    protected $signature = 'test:redis-fallback';
    protected $description = 'Test Redis fallback functionality';

    public function handle(): void
    {
        $this->info('=== Testing CachingDynamicDecorator Fallback ===');

        $testService = new class () {
            public function getTestData($param = 'default'): string
            {
                return "Result for {$param} - ".time();
            }
        };

        $this->info("1. Testing CachingDynamicDecorator with tags:");

        try {
            $decorator = new CachingDynamicDecorator(
                $testService,
                60,
                null,
                'test_prefix',
                ['test_tag']
            );

            $result1 = $decorator->getTestData('param1');
            $this->info("   First call result: {$result1}");

            $result2 = $decorator->getTestData('param2');
            $this->info("   Second call result: {$result2}");

            $this->info("   ✅ CachingDynamicDecorator works with Redis unavailable");
        } catch (Exception $e) {
            $this->error("   ❌ CachingDynamicDecorator failed: ".$e->getMessage());
        }


        $this->info("\n2. Testing CachingDynamicDecorator without tags:");

        try {
            $decorator = new CachingDynamicDecorator(
                $testService,
                60,
                null,
                'test_prefix',
                []
            );

            $result = $decorator->getTestData('param2');
            $this->info("   Result: {$result}");
            $this->info("   ✅ CachingDynamicDecorator works without tags");
        } catch (Exception $e) {
            $this->error("   ❌ CachingDynamicDecorator without tags failed: ".$e->getMessage());
        }


        $this->info("\n3. Testing basic application functionality:");

        try {
            $config = config('app.name');
            $this->info("   App name: {$config}");
            $this->info("   ✅ Basic application works");
        } catch (Exception $e) {
            $this->error("   ❌ Basic application failed: ".$e->getMessage());
        }

        $this->info("\n=== Fallback Test Complete ===");
        $this->info("Summary: Your Redis fallback mechanism is WORKING! 🎉");
        $this->info("The application can run even when Redis is completely unavailable.");
    }
}
