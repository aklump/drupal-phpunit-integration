<!--
id: readme
tags: ''
-->

# Drupal PHPUnit Integration Testing Framework

![Hero image](../../images/hero.jpg)

## How to Install

This is the 9.x line, for PHPUnit 9. Run the installer in the directory above _web_. It installs this package in a directory called _tests\_phpunit_ and downloads the [runner](https://gist.github.com/aklump/eac56a62214cd3924c497ade2ee9b9e0) to _bin/run-phpunit-tests.sh_.

```shell
curl -sSL https://raw.githubusercontent.com/aklump/drupal-phpunit-integration/main/bin/install.php \
  | DRUPAL_PHPUNIT_INTEGRATION_VERSION='^9' \
    php
```

Then replace the generated _phpunit.xml_ with the one from this package. The installer copies Drupal core's file, which on Drupal 9 and 10 does not load the extension that sets `SIMPLETEST_DB` and `SIMPLETEST_BASE_URL`.

```shell
cp tests_phpunit/vendor/aklump/drupal-phpunit-integration/init/phpunit.xml.dist tests_phpunit/phpunit.xml
```

## Test Class Namespace & File Structure

**Before continuing please read the section _Difference Between Integration Tests and Unit Tests_ so you create the tests appropriately.**

Create your first integration test class:

```
web/modules/custom
└── alpha
    └── tests
        └── src
            └── Integration
                └── FooTest.php
```

_FooTest.php_

```php
namespace Drupal\Tests\alpha\Integration;

class FooTest extends \PHPUnit\Framework\TestCase {
```

Ensure your module's _web/modules/custom/composer.json_ has the proper autoloading configuration:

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

## Config File

Now open _tests_phpunit/phpunit.xml_ and add one or more integration test directories:

```xml
<testsuites>
  <testsuite name="integration">
    <directory>../web/modules/custom/alpha/tests/src/Integration/</directory>
    <directory>../web/modules/custom/bravo/tests/src/Integration/</directory>
    <directory>../web/modules/custom/charlie/tests/src/Integration/</directory>
  </testsuite>
</testsuites>
```

## Run Your Tests

1. `cd` into the directory above web root.
2. Run tests with `bin/run-phpunit-tests.sh`

The first time the tests are run, a cache is built that speeds up subsequent
runs. To flush these caches, add the `--flush` parameter,
e.g. `bin/run-phpunit-tests.sh --flush`.

## Built-in Test Support Classes

Have a look in the following directories:

* _tests_phpunit/vendor/aklump/drupal-phpunit-integration/src/Framework/MockObject_

## Custom Test Support Classes

* The directory _tests_phpunit/src/_ is namespaced to `AKlump\Drupal\PHPUnit\Integration`
* Place shared traits and other test support in _src/_ using said namespace.

## Difference Between Integration Tests and Unit Tests

```
web/modules/custom
└── alpha
    ├── bin
    │   └── run_unit_tests.sh
    ├── src
    │   └── Foo.php
    └── tests
        └── src
            ├── Integration
            │   └── FooTest.php
            └── Unit
                ├── FooTest.php
                └── phpunit.xml
```

Given the above module file structure, you can see two directories in _tests/src_.  _tests/src/Unit/FooTest.php_ can be run using _alpha/bin/run_unit_tests.sh_ and has no Drupal dependencies. Therefore it's straight-up PHPUnit stuff. On the other hand,  _tests/src/Integration/FooTest.php_ cannot be run in the same manner as it has Drupal class dependencies, hence it "integrates" with Drupal. For that you must use _bin/run-phpunit-tests.sh_.

**Use `namespace Drupal\Tests\alpha\Unit;` for unit test classes.**

Unit tests are only mentioned here to distinguish the difference. This package concerns itself with Integration tests, with one caveat: it is convenient to add the _Unit_ directory to  _tests_phpunit/phpunit.xml_ so that Unit tests are run at the same time as the Integration tests. This is a good idea and encouraged. In our example, it will look like this.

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

## What About _tests\_integration/composer.lock_?

It's up to you, but it seems like a good idea to source code commit this file as it will provide more stability to your app for tests passing if you have to reinstall dependencies.

## How to Update this Package

To get the newest version of _aklump/drupal-phpunit-integration_:

```bash
cd tests_phpunit
composer update
```

**This will only update the _vendor/_ directory so your changes and files
in _tests_phpunit_ are not affected.**

The runner, _bin/run-phpunit-tests.sh_, comes from [this gist](https://gist.github.com/aklump/eac56a62214cd3924c497ade2ee9b9e0), which is its only source. To update yours, replace everything outside its configuration block with the latest version.

You may want to diff _phpunit.xml_ from time to time and cherry pick as necessary:

```bash
cd tests_phpunit
diff vendor/aklump/drupal-phpunit-integration/init/phpunit.xml.dist phpunit.xml
```
