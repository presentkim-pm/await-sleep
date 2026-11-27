<?php

declare(strict_types=1);

namespace kim\present\awaitsleep\tests;

use kim\present\awaitsleep\AwaitSleep;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\TestCase;
use pocketmine\plugin\Plugin;
use pocketmine\scheduler\TaskScheduler;
use SOFe\AwaitGenerator\Await;

use function kim\present\awaitsleep\asleep;

#[CoversClass(AwaitSleep::class)]
#[CoversFunction('kim\present\awaitsleep\asleep')]
final class AwaitSleepTest extends TestCase{

    private TaskScheduler $scheduler;

    protected function setUp() : void{
        $this->scheduler = new TaskScheduler("test");
        $plugin = $this->createStub(Plugin::class);
        $plugin->method('getScheduler')->willReturn($this->scheduler);
        AwaitSleep::register($plugin);
    }

    protected function tearDown() : void{
        AwaitSleep::unregister();
    }

    private function tick(int $tick) : void{
        $this->scheduler->mainThreadHeartbeat($tick);
    }

    public function testRegistration() : void{
        self::assertTrue(AwaitSleep::isRegistered());
        AwaitSleep::unregister();
        self::assertFalse(AwaitSleep::isRegistered());
    }

    public function testSleepResumesAfterTicks() : void{
        $log = [];
        Await::f2c(function() use (&$log) : \Generator{
            $log[] = "start";
            yield from AwaitSleep::sleep(5);
            $log[] = "end";
        });
        self::assertSame(["start"], $log);
        $this->tick(1);
        $this->tick(4);
        self::assertSame(["start"], $log);
        $this->tick(5);
        self::assertSame(["start", "end"], $log);
        $this->tick(6);
        self::assertSame(["start", "end"], $log, "resumed only once");
    }

    public function testAsleepFunctionIsAutoloadedAndWorks() : void{
        $done = false;
        Await::f2c(function() use (&$done) : \Generator{
            yield from asleep(2);
            $done = true;
        });
        $this->tick(1);
        self::assertFalse($done);
        $this->tick(2);
        self::assertTrue($done);
    }

    public function testNonPositiveTicksResumeOnNextHeartbeat() : void{
        $done = 0;
        Await::f2c(function() use (&$done) : \Generator{
            yield from AwaitSleep::sleep(0);
            ++$done;
            yield from AwaitSleep::sleep(-3);
            ++$done;
        });
        $this->tick(0);
        self::assertSame(2, $done);
    }

    public function testSleepWithoutRegistrationThrowsInGenerator() : void{
        AwaitSleep::unregister();
        $caught = null;
        Await::f2c(function() use (&$caught) : \Generator{
            try{
                yield from AwaitSleep::sleep(1);
            }catch(\RuntimeException $e){
                $caught = $e;
            }
        });
        self::assertNotNull($caught);
        self::assertSame("await-sleep is not registered", $caught->getMessage());
    }

    public function testSleepUsesSchedulerRegisteredAtCallTime() : void{
        $done = false;
        Await::f2c(function() use (&$done) : \Generator{
            yield from AwaitSleep::sleep(1);
            $done = true;
        });
        AwaitSleep::unregister(); // must not break the already scheduled task
        $this->tick(1);
        self::assertTrue($done);
    }

    public function testCancelledSleepIsNeverResumed() : void{
        $done = false;
        Await::f2c(function() use (&$done) : \Generator{
            yield from AwaitSleep::sleep(1);
            $done = true;
        });
        $this->scheduler->shutdown();
        self::assertFalse($done);
    }

    public function testConcurrentSleeps() : void{
        $order = [];
        foreach([3 => "c", 1 => "a", 2 => "b"] as $ticks => $name){
            Await::f2c(function() use ($ticks, $name, &$order) : \Generator{
                yield from AwaitSleep::sleep($ticks);
                $order[] = $name;
            });
        }
        $this->tick(3);
        self::assertSame(["a", "b", "c"], $order);
    }
}
