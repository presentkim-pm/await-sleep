<?php

/**
 *
 *  ____                           _   _  ___
 * |  _ \ _ __ ___  ___  ___ _ __ | |_| |/ (_)_ __ ___
 * | |_) | '__/ _ \/ __|/ _ \ '_ \| __| ' /| | '_ ` _ \
 * |  __/| | |  __/\__ \  __/ | | | |_| . \| | | | | | |
 * |_|   |_|  \___||___/\___|_| |_|\__|_|\_\_|_| |_| |_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the MIT License. see <https://opensource.org/licenses/MIT>.
 *
 * @author       PresentKim (debe3721@gmail.com)
 * @link         https://github.com/PresentKim
 * @license      https://opensource.org/licenses/MIT MIT License
 *
 *   (\ /)
 *  ( . .) ♥
 *  c(")(")
 *
 * @noinspection PhpUnused
 */

declare(strict_types=1);

namespace kim\present\awaitsleep;

use Generator;
use pocketmine\plugin\Plugin;
use pocketmine\scheduler\ClosureTask;
use pocketmine\scheduler\TaskScheduler;
use RuntimeException;
use SOFe\AwaitGenerator\Await;

final class AwaitSleep{
    private static ?TaskScheduler $scheduler = null;

    /** Register await-sleep scheduler from plugin */
    public static function register(Plugin $plugin) : void{
        self::$scheduler = $plugin->getScheduler();
    }

    /** Unregister await-sleep scheduler */
    public static function unregister() : void{
        self::$scheduler = null;
    }

    /**
     * Check if await-sleep scheduler is registered
     *
     * @return bool is await-sleep scheduler registered
     */
    public static function isRegistered() : bool{
        return self::$scheduler !== null;
    }

    /**
     * Task based fake sleep for a given number of ticks.
     *
     * A value of 0 or less resumes on the next tick. The generator is NOT resumed when the scheduler
     * cancels the task (for example when the registered plugin is disabled), it is simply left suspended.
     */
    public static function sleep(int $ticks) : Generator{
        $scheduler = self::$scheduler;
        if($scheduler === null){
            throw new RuntimeException("await-sleep is not registered");
        }

        yield from Await::promise(
            static fn(\Closure $resolve) => $scheduler->scheduleDelayedTask(new ClosureTask(static fn() => $resolve()), $ticks)
        );
    }
}
