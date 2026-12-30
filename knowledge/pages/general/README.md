<!--
id: readme
tags: ''
-->

# drupal-phpunit-integration

> PHPUnit tests for Drupal custom code that needs Drupal classes, without writing a full kernel test.

![Hero image](../../images/drupal-phpunit-integration.jpg)

## Summary

Drupal's own test types sit at two extremes: `UnitTestCase` still pulls in Drupal's test base classes, and kernel and functional tests need a database and a bootstrapped site. Much custom module code falls in between: it uses Drupal interfaces and classes, but its logic can be tested with plain PHPUnit and a few mocks. This package gives that code a home. It installs a separate PHPUnit project in `tests_phpunit/` next to your Drupal site, autoloads Drupal core and your modules' `autoload-dev` namespaces from a cache that is built once and reused, and gives you a runner script, `bin/run-phpunit-tests.sh`, that points PHPUnit at the right configuration from anywhere in the project. When your tests do need Drupal's database, it fills in `SIMPLETEST_DB` and `SIMPLETEST_BASE_URL` for you from your environment, Lando or Drush.

## Quick Start

From the root of a Composer-based Drupal project (the directory that contains `web/core`):

### Drupal 11+

```shell
curl -sSL https://raw.githubusercontent.com/aklump/drupal-phpunit-integration/main/bin/install.php | php
```

### Older Drupal

```shell
curl -sSL https://raw.githubusercontent.com/aklump/drupal-phpunit-integration/main/bin/install.php \
  | DRUPAL_PHPUNIT_INTEGRATION_VERSION='^9' \
    php
```

The installer creates `tests_phpunit/`, requires this package into it, adds `drupal/core-dev` to your project if it is missing, copies Drupal core's `phpunit.xml.dist` to `tests_phpunit/phpunit.xml` and downloads the [runner](https://gist.github.com/aklump/eac56a62214cd3924c497ade2ee9b9e0) to `bin/run-phpunit-tests.sh`. It ends with:

```text
## Final step
Run the tests with:
bin/run-phpunit-tests.sh --flush

Installation completed successfully!
```

Point the test suite at your module (see [Configuration](#configuration)), then run your tests. Use `--flush` the first time so the autoload cache is built:

```shell
bin/run-phpunit-tests.sh --flush
```

## Requirements

- A Composer-based Drupal site whose webroot is `web/`; the installer stops with a failure banner (`Drupal not found at web/core`) otherwise, unless you set `DRUPAL_PHPUNIT_INTEGRATION_DRUPAL_CORE`.
- `drupal/core-dev` at the same major and minor version as `drupal/core`. The installer tries to add it for you.
- Composer, and a PHP version supported by PHPUnit 10.5 or 11, which this package requires. For PHPUnit 9, install the 9.x line (see below).

## Installation

### Installer script

The Quick Start command is the supported install. It refuses to run if the install path already exists. Three settings are optional environment variables. Set them on the `php` side of the pipe, not before `curl`:

| Variable                                  | Default         | Meaning                                                                      |
|-------------------------------------------|-----------------|------------------------------------------------------------------------------|
| `DRUPAL_PHPUNIT_INTEGRATION_VERSION`      | `dev-main`      | The Composer constraint for this package, e.g. `^9` for PHPUnit 9            |
| `DRUPAL_PHPUNIT_INTEGRATION_INSTALL_PATH` | `tests_phpunit` | Where to install; absolute, or relative to the directory you run it from     |
| `DRUPAL_PHPUNIT_INTEGRATION_DRUPAL_CORE`  | `web/core`      | Where Drupal core is; absolute, or relative to the directory you run it from |

For example, to install the 9.x line into `qa/phpunit` on a site whose webroot is `docroot/`:

```shell
curl -sSL https://raw.githubusercontent.com/aklump/drupal-phpunit-integration/main/bin/install.php \
  | DRUPAL_PHPUNIT_INTEGRATION_VERSION='^9' \
    DRUPAL_PHPUNIT_INTEGRATION_INSTALL_PATH=qa/phpunit \
    DRUPAL_PHPUNIT_INTEGRATION_DRUPAL_CORE=docroot/core \
    php
```

The generated `phpunit.xml` and `bin/run-phpunit-tests.sh` are pointed at the locations you choose. The rest of this documentation assumes the defaults.

### Installing 9.x (PHPUnit 9)

Set `DRUPAL_PHPUNIT_INTEGRATION_VERSION` to the 9.x line, as in the example above. The installer always runs the current `bin/install.php` from `main`, so the result is the same as a normal install.

```shell
curl -sSL https://raw.githubusercontent.com/aklump/drupal-phpunit-integration/main/bin/install.php \
  | DRUPAL_PHPUNIT_INTEGRATION_VERSION='^9' \
    php
```

### Should `tests_phpunit/composer.lock` be committed?

That is up to you, but committing it keeps your test dependencies stable when they are reinstalled.

### Updating

```bash
cd tests_phpunit
composer update
```

This only updates `tests_phpunit/vendor/`, so your `phpunit.xml`, runner and support classes are not touched. Compare your `phpunit.xml` with Drupal core's from time to time and cherry-pick what you need:

```bash
cd tests_phpunit
diff ../web/core/phpunit.xml.dist phpunit.xml
```

## Configuration

### Test suites and source paths

The installer writes placeholder paths for a module named `my_module` into `tests_phpunit/phpunit.xml`. Open it and replace the `<testsuites>` directories and the `<source><include>` directory (`<coverage><include>` on Drupal 10, `<filter><whitelist>` on Drupal 9) with your real paths, relative to `tests_phpunit/`. It is convenient to list your modules' unit tests here as well, so both kinds run together:

```xml

<testsuites>
    <testsuite name="unit">
        <directory>../web/modules/custom/alpha/tests/src/Unit/</directory>
    </testsuite>
    <testsuite name="integration">
        <directory>../web/modules/custom/alpha/tests/src/Integration/</directory>
    </testsuite>
</testsuites>
```

Use `tests/src/Unit/` and `tests/src/Integration/`, not `tests/Unit/`/`tests/Integration/` — the extra `src/` segment is required for `tests/src/Unit/` to also be discovered by Drupal core's own conventional test runner (`vendor/bin/phpunit -c web/core`, drupal.org's GitLab CI) with zero configuration, the same way a Kernel or Functional test already is. See [The Conventional Way, Then This Package's Way](@conventional_vs_this_way) for why that one path segment matters.

### The runner

`bin/run-phpunit-tests.sh` comes from [this gist](https://gist.github.com/aklump/eac56a62214cd3924c497ade2ee9b9e0), which is its only source; this package has no copy of its own. Change only the configuration block at the top. To update the runner, replace everything outside that block with the latest version from the gist.

The configuration block has:

- `PROJECT_ROOT`, `INSTALL_PATH`, `CONFIG`, `VENDOR_PATH` and `DRUPAL_ROOT`: paths, absolute or relative to the script.
- `PHP_BIN`: the PHP to use. If it doesn't exist, the `php` on your `PATH` is used. To use another for one run, set `PHP`, e.g. `PHP=/path/to/php bin/run-phpunit-tests.sh`.
- `CODE_COVERAGE`: set to `true` to always generate coverage.
- `PHPUNIT_ARGS`: PHPUnit arguments to use on every run.

### Database and base URL

Kernel and functional tests need `SIMPLETEST_DB`. The `DynamicConfig` extension sets it at bootstrap, using the first of these that has a value:

1. `SIMPLETEST_DB`, if you already set it in `phpunit.xml` or your environment.
2. `DATABASE_URL__<BRANCH>`, where `<BRANCH>` is the upper-cased name of the git branch checked out in the Drupal root.
3. `DATABASE_URL`.
4. The database of the current Lando app, using its internal connection inside Lando and its external connection from the host.
5. The output of `drush sql:connect`.

`SIMPLETEST_BASE_URL` works the same way: your own value first, then Lando, then Drush's site URI. `BROWSERTEST_OUTPUT_DIRECTORY` defaults to `tests_phpunit/test_output/`. If no database can be found, the run stops with instructions for setting `SIMPLETEST_DB`, for example `mysql://username:password@localhost/databasename`.

## Usage

### Running tests

```shell
# Everything in phpunit.xml
bin/run-phpunit-tests.sh

# Rebuild the autoload cache first, e.g. after adding a module or namespace
bin/run-phpunit-tests.sh --flush

# One test class
bin/run-phpunit-tests.sh --filter=FooTest

# One file; paths relative to the project root work
bin/run-phpunit-tests.sh web/modules/custom/alpha/tests/src/Integration/FooTest.php

# HTML coverage report in tests_phpunit/reports (needs Xdebug or PCOV)
bin/run-phpunit-tests.sh --coverage
```

Any argument the runner does not handle is passed to PHPUnit. `-c` and `--configuration` are ignored on purpose: the runner always uses `tests_phpunit/phpunit.xml`, so relative paths resolve the same way every time. The autoload cache is built on the first run and reused after that; `autoload-dev` paths are only scanned during `--flush`, so flush when a class is reported as not found.

### Unit tests versus integration tests

```
web/modules/custom
└── alpha
    ├── src
    │   └── Foo.php
    └── tests
        └── src
            ├── Integration
            │   └── FooTest.php
            └── Unit
                └── FooTest.php
```

Both live under `tests/src/`, the same root Drupal core itself uses for `Kernel`/`Functional` — never under a bare `tests/Unit/` or `tests/Integration/`, which core's own test runner would never look inside. `tests/src/Unit/FooTest.php` has no Drupal dependencies; it is plain PHPUnit and can run on its own, including through `vendor/bin/phpunit -c web/core --testsuite=unit` with no trace of this package at all. `tests/src/Integration/FooTest.php` uses Drupal classes, so it has to run through `bin/run-phpunit-tests.sh`, which loads them; "integration" isn't a suite core defines, so this one only ever runs through this package regardless of its directory. Use the `Drupal\Tests\alpha\Unit` and `Drupal\Tests\alpha\Integration` namespaces:

```php
namespace Drupal\Tests\alpha\Integration;

class FooTest extends \PHPUnit\Framework\TestCase {
```

and declare them in the module's `composer.json` so the runner can autoload them:

```json
{
  "autoload": {
    "psr-4": {
      "Drupal\\alpha\\": "src"
    }
  },
  "autoload-dev": {
    "psr-4": {
      "Drupal\\Tests\\alpha\\": "./tests/src/"
    }
  }
}
```

### Mocking entities

`MockDrupalEntityTrait` builds entity mocks whose fields behave like the real thing. Fields are keyed by name; each holds a list of items, and a scalar value sets the entity ID:

```php
use AKlump\Drupal\PHPUnit\Integration\Framework\MockObject\MockDrupalEntityTrait;
use Drupal\node\NodeInterface;

final class FooTest extends \PHPUnit\Framework\TestCase {

  use MockDrupalEntityTrait;

  public function testTitle() {
    $node = $this->createEntityMock('node', 'page', [
      'nid' => 9,
      'title' => [['value' => 'Somewhere Over the Rainbow']],
    ], '', NodeInterface::class);

    $this->assertSame('9', $node->id());
    $this->assertSame('Somewhere Over the Rainbow', $node->getTitle());
    $this->assertSame('Somewhere Over the Rainbow', $node->get('title')->first()->value);
  }
}
```

An item can hold another mocked entity (`'field_account' => [$account]`), which is then reachable through `->get('entity')->getTarget()->getEntity()`. `createUserMock($fields)` is a shortcut for a mocked `UserInterface`. To make any mock iterable, use `MakeMockIterable`:

```php
(new MakeMockIterable())($mock, ['lorem', 'ipsum']);
```

### Your own test support classes

`tests_phpunit/src/` is autoloaded under the `AKlump\Drupal\PHPUnit\Integration` namespace. Put shared traits and helpers there.

## License

[GPL-2.0](../../../LICENSE)
