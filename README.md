<!-- PROJECT BADGES -->
<div align="center">

[![Packagist][packagist-badge]][packagist-url]
[![CI][ci-badge]][ci-url]
[![Stars][stars-badge]][stars-url]
[![License][license-badge]][license-url]

</div>


<!-- PROJECT LOGO -->
<br />
<div align="center">
  <img src="https://raw.githubusercontent.com/presentkim-pm/await-sleep/main/assets/icon.png" alt="Logo" width="80" height="80"/>
  <h3>await-sleep</h3>
  <p align="center">
    Scheduler based <code>asleep()</code> for <a href="https://github.com/SOF3/await-generator">await-generator</a>: <code>yield from</code> a number of ticks.

[Packagist][packagist-url] · [Changelog](CHANGELOG.md) · [Report a bug][issues-url] · [Request a feature][issues-url]

  </p>
</div>

```php
AwaitSleep::register($this); // once, in your plugin

Await::f2c(function() : \Generator{
    yield from asleep(20); // 20 ticks
    $this->getLogger()->info("One second later");
});
```

-----

## 🌟 Why await-sleep?

await-generator's own `Await::sleep()` needs a scheduler of your own. await-sleep plugs in the plugin's `TaskScheduler`.

- **Tick based** : the delay is counted by the server scheduler, so it follows the server's TPS
- **One line** : `yield from asleep($ticks)` or `yield from AwaitSleep::sleep($ticks)`
- **Predictable** : sleeping without a registered plugin throws a `RuntimeException` inside your generator
- **Tested** : on PHP 8.4 / 8.5 against the real `TaskScheduler`

-----

## 📦 Installation

```sh
composer require presentkim/await-sleep
```

This also installs [`sof3/await-generator`](https://packagist.org/packages/sof3/await-generator).

| Requirement | Version                                                           |
|-------------|-------------------------------------------------------------------|
| Server      | [axolotl-pm/PocketMine-MP][axolotl-url] (fork of PocketMine-MP 5) |
| PHP         | **8.4** or newer                                                  |

> The Poggit virion for the original PocketMine-MP 5.44 and older is kept on the
> [`legacy/pmmp-5.44`][legacy-url] branch (no longer maintained).

-----

## 🚀 Quick start

1. Register your plugin once, so await-sleep knows which scheduler to use

```php
use kim\present\awaitsleep\AwaitSleep;
use pocketmine\plugin\PluginBase;

class TestPlugin extends PluginBase{
    public function onLoad() : void{
        AwaitSleep::register($this);
    }
}
```

2. `yield from AwaitSleep::sleep(int $ticks)` or the shorthand `asleep(int $ticks)`

```php
use kim\present\awaitsleep\AwaitSleep;
use pocketmine\plugin\PluginBase;
use SOFe\AwaitGenerator\Await;

use function kim\present\awaitsleep\asleep;

class TestPlugin extends PluginBase{
    public function onLoad() : void{
        AwaitSleep::register($this);
    }

    public function onEnable() : void{
        Await::f2c(function() : \Generator{
            $this->getLogger()->info("Start");
            yield from AwaitSleep::sleep(20);
            $this->getLogger()->info("After 20 ticks");
            yield from asleep(20);
            $this->getLogger()->info("End");
        });
    }
}
```

> When the plugin that registered the scheduler is disabled, the scheduler cancels its tasks and the generators that
> were sleeping are never resumed (they are simply released). A tick count of 0 or less resumes on the next tick.

-----

## 📖 API reference

| Member                                | Description                                                              |
|---------------------------------------|--------------------------------------------------------------------------|
| `AwaitSleep::register(Plugin $plugin)` | Use the plugin's scheduler (the last registered plugin wins)             |
| `AwaitSleep::unregister()`            | Forget the scheduler                                                     |
| `AwaitSleep::isRegistered() : bool`   | Whether a scheduler is registered                                        |
| `AwaitSleep::sleep(int $ticks)`       | Generator that resumes after `$ticks` ticks, throws `RuntimeException` if not registered |
| `asleep(int $ticks)`                  | Shorthand for `AwaitSleep::sleep()`, namespace `kim\present\awaitsleep`  |

-----

## 🧪 Development

```sh
composer install --ignore-platform-req='ext-*'
composer test
```

-----

## 📄 License

Distributed under the **MIT** License. See [LICENSE][license-url] for more information.


[packagist-badge]: https://img.shields.io/packagist/v/presentkim/await-sleep.svg?style=for-the-badge

[packagist-url]: https://packagist.org/packages/presentkim/await-sleep

[ci-badge]: https://img.shields.io/github/actions/workflow/status/presentkim-pm/await-sleep/ci.yml?branch=main&style=for-the-badge

[ci-url]: https://github.com/presentkim-pm/await-sleep/actions/workflows/ci.yml

[stars-badge]: https://img.shields.io/github/stars/presentkim-pm/await-sleep.svg?style=for-the-badge

[license-badge]: https://img.shields.io/github/license/presentkim-pm/await-sleep.svg?style=for-the-badge

[stars-url]: https://github.com/presentkim-pm/await-sleep/stargazers

[issues-url]: https://github.com/presentkim-pm/await-sleep/issues

[license-url]: https://github.com/presentkim-pm/await-sleep/blob/main/LICENSE

[legacy-url]: https://github.com/presentkim-pm/await-sleep/tree/legacy/pmmp-5.44

[axolotl-url]: https://github.com/axolotl-pm/PocketMine-MP
