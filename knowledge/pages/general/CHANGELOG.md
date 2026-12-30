<!--
id: changelog
tags: ''
-->

# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [10.2.5] - 2026-12-30

### Fixed

- On Drupal 9 and 10 the installer did not add the `DynamicConfig` extension to `phpunit.xml`, so `SIMPLETEST_DB` and `SIMPLETEST_BASE_URL` were not set. If you installed on one of these, add `<extensions><extension class="AKlump\Drupal\PHPUnit\Integration\Runner\Extension\DynamicConfig"/></extensions>` above `<testsuites>` in your `phpunit.xml`.
- On Drupal 9 and 10 the installer left Drupal core's coverage paths in `phpunit.xml`. It now writes the `my_module` placeholder, as it does on Drupal 11.
- The installer now stops with the failure banner if it cannot configure `phpunit.xml`. It used to report success.

## [10.2.4] - 2026-12-30

### Changed

- The runner, _bin/run-phpunit-tests.sh_, now has a single source: [this gist](https://gist.github.com/aklump/eac56a62214cd3924c497ade2ee9b9e0). The installer downloads it from there. To update yours, replace everything outside its configuration block with the latest version.

### Fixed

- The runner now returns PHPUnit's exit code. It returned 0 even when tests failed, so CI and scripts could not tell.

## [10.2.2] - 2026-10-21

### Changed

- **Breaking:** the documented directory for Unit and Integration tests is now `tests/src/Unit/` and `tests/src/Integration/`, not `tests/Unit/` and `tests/Integration/`. The `src/` segment matters: Drupal core's own test runner (`vendor/bin/phpunit -c web/core`, drupal.org's GitLab CI) discovers `tests/src/Unit/` automatically, with no bootstrap and no trace of this package, the same way it already discovers Kernel and Functional tests — the old path was invisible to it for no technical reason. Existing projects should move their `tests/Unit/` and `tests/Integration/` directories (and the matching `autoload-dev` PSR-4 path and `<testsuite><directory>` entries in `phpunit.xml`) to `tests/src/Unit/` and `tests/src/Integration/`.
- _init/run-phpunit-tests.sh_ now flushes the autoload map cache automatically when a module is added, removed, moved or re-symlinked, instead of failing with `Class "..." not found` until `--flush` is run. It compares directory mtimes to the cache file using bash builtins only (no added run time), so only _modules_, _themes_, _profiles_ and their direct subdirectories (e.g. _contrib_, _custom_) are watched; a module nested deeper still needs `--flush`. Copy the new block into your copy of the runner.

## [10.2.1] - 2026-10-04

### Added

- `DRUPAL_PHPUNIT_INTEGRATION_VERSION='^9'` now installs the 9.x line.
- The install path and the Drupal core path are configurable with `DRUPAL_PHPUNIT_INTEGRATION_INSTALL_PATH` and `DRUPAL_PHPUNIT_INTEGRATION_DRUPAL_CORE`; the generated `phpunit.xml` and runner follow them.

### Changed

- **Breaking:** install with `curl -sSL https://raw.githubusercontent.com/aklump/drupal-phpunit-integration/main/bin/install.php | php` (was `install.sh | bash`).
- All installer logic now lives in `bin/install.php`, which bootstraps `tests_phpunit/`, requires the package and configures it. `bin/install.sh` is removed.
- PHPUnit 11 is now configured the same way as PHPUnit 10.

### Fixed

- The installer resolved the default `@dev` version to the `9.x-dev` branch, which has no `bin/install.php`, and then failed without making the failure obvious. The default is now `dev-main`.
- The installer now stops with a prominent failure banner and fix instructions on every error.
- The installer wrote literal `\n` characters into `tests_phpunit/.gitignore` and called an undefined `error_exit`.
- The installer exited with "Runner script not found" at its last step because it looked for `init/run_*.sh` and the runner is `init/run-phpunit-tests.sh`.

## [10.0.0] - 2025-11-27

### Changed

- Bumped version to match the PhpUnit version supported, e.g. 10.
- Simplified the installation process considerably

## [9.0.0] - 2025-11-27

### Changed

- Bumped version to match the PhpUnit version supported, e.g. 9.

## [0.0.23] - 2025-10-10

### Added

- Ability to use `-c` on CLI to point to a different config file.
- Support for `getTitle` method when creating entity mocks using \Drupal\node\NodeInterface.

### Fixed

- Ability to run self tests with _self.xml_ config file.

## [0.0.21] - 2025-03-27

### Added

- Better handling of environment variables

### Changed

- Language change "integration_tests" to "phpunit_tests" in several places

## [0.0.18] - 2024-04-27

### Changed

- autoload-dev is now only scanned during --flush

### Fixed

- An issue with some autoload-dev paths not being found.

## [0.0.15] - 2024-02-14

### Changed

- init/run-phpunit-tests.sh; you should cherry pick these changes on update.

### Fixed

- An issue that wouldn't pass more than one arg to PhpUnit in file: init/run-phpunit-tests.sh was

## [0.0.1] - 2023-10-28

### Added

- lorem

### Changed

- Namespace changed from `\AKlump\Drupal\PHPUnit\Integration\` to `AKlump\Drupal\PHPUnit\Integration\`

### Deprecated

- lorem

### Removed

- lorem

### Fixed

- lorem

### Security

- lorem

