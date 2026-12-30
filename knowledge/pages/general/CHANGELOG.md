<!--
id: changelog
tags: ''
-->

# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [9.3.3] - 2026-12-30

### Changed

- The install instructions no longer include copying _init/phpunit.xml.dist_ over the generated _phpunit.xml_; the installer now configures that file correctly on Drupal 9 and 10.
- The update instructions now compare your _phpunit.xml_ with Drupal core's _phpunit.xml.dist_, which the installer copies.

## [9.3.2] - 2026-12-30

### Changed

- The runner, _bin/run-phpunit-tests.sh_, now has a single source: [this gist](https://gist.github.com/aklump/eac56a62214cd3924c497ade2ee9b9e0). To update yours, replace everything outside its configuration block with the latest version, and keep your own paths in that block.
- The documentation now installs 9.x with the installer script.
- The documented directories for Unit and Integration tests are now `tests/src/Unit/` and `tests/src/Integration/`, so Drupal core's own test runner can discover the unit tests. Existing directories keep working.

### Removed

- _init/run-phpunit-tests.sh_; get the runner from the gist.

### Fixed

- The runner now returns PHPUnit's exit code. It returned 0 even when tests failed, so CI and scripts could not tell. `composer update` does not change your copy of the runner, so you must update it to get this fix.

## [9.3.1] - 2026-10-21

### Added

- _init/run-phpunit-tests.sh_ now flushes the autoload map cache automatically when a module is added, removed, moved or re-symlinked, instead of failing with `Class "..." not found` until `--flush` is run. It compares directory mtimes to the cache file using bash builtins only (no added run time), so only _modules_, _themes_, _profiles_ and their direct subdirectories (e.g. _contrib_, _custom_) are watched; a module nested deeper still needs `--flush`. Copy the new block into your copy of the runner.

### Fixed

- `createEntityMock()` and `createUserMock()` no longer trigger PHP 8.2 "Creation of dynamic property" deprecations when exposing fields as properties on the mocked entity.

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

