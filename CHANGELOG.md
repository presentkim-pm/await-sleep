# Changelog

## 2.0.0 (2026-11-27)

The Poggit virion version for the original [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) 5.x is kept on the
[`legacy/pmmp-5.44`](https://github.com/presentkim-pm/await-sleep/tree/legacy/pmmp-5.44) branch.

### ⚠️ Breaking changes
- Targets [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) and **PHP 8.4+**.
- Distributed with Composer: the Poggit virion files (`.poggit.yml`, `virion.yml`) are removed.
  [await-generator](https://github.com/SOF3/await-generator) is the Composer package `sof3/await-generator`
  (`^3.6.1`) instead of a bundled virion.
- `asleep()` lives in `src/kim/present/awaitsleep/functions.php`, loaded by Composer (`autoload.files`). It used to be defined in
  `AwaitSleep.php` and only existed once the `AwaitSleep` class had been autoloaded.

### 🐛 Fixes
- `asleep()` could not be called before `AwaitSleep` was first used (functions are not autoloaded), see above.
- The scheduler is captured when `sleep()` starts, so `unregister()` or a re-`register()` while a generator is sleeping can no longer
  affect that sleep.
- Documented that sleeps are not resumed when the scheduler cancels its tasks (plugin disabled), and that a tick count of 0 or
  less resumes on the next tick. The README listed the wrong classes (`AwaitCommand`) in its summary.

### 🧪 Tests
- PHPUnit tests (real `TaskScheduler` driven with `mainThreadHeartbeat()`, `Await::f2c`) and GitHub Actions CI on PHP 8.4 / 8.5.
