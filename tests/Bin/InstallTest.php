<?php

declare(strict_types=1);

namespace AKlump\Drupal\PHPUnit\Integration\Bin;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Runs bin/install.php as a user would, with a stand-in for Composer.
 */
final class InstallTest extends TestCase {

  private const EXTENSION_CLASS = 'AKlump\Drupal\PHPUnit\Integration\Runner\Extension\DynamicConfig';

  private const MODULE_SRC = '../web/modules/custom/my_module/src';

  /**
   * The temporary Drupal app root.
   */
  private string $appRoot;

  /**
   * Provides the parts of phpunit.xml.dist that vary by Drupal version.
   *
   * @return array[]
   *   Each has the PHPUnit version, the varying XML, the expected extension
   *   element name and the XPath to the coverage directories.
   */
  public static function dataForTestConfiguresPhpunitXmlProvider(): array {
    $listeners = '<listeners><listener class="\Drupal\Tests\Listeners\DrupalListener"></listener></listeners>';

    return [
      'Drupal 9' => [
        '9.6.20',
        $listeners . '<filter><whitelist><directory>./lib</directory><exclude><directory>./modules/*/tests</directory></exclude><directory>../modules</directory></whitelist></filter>',
        'extension',
        '/phpunit/filter/whitelist//directory',
      ],
      'Drupal 10' => [
        '9.6.20',
        $listeners . '<coverage><include><directory>./lib</directory></include><exclude><directory suffix=".api.php">./lib/**</directory></exclude></coverage>',
        'extension',
        '/phpunit/coverage//directory',
      ],
      'Drupal 11' => [
        '11.5.2',
        '<extensions><bootstrap class="Drupal\TestTools\Extension\Dump\DebugDump"/></extensions><source ignoreSuppressionOfDeprecations="true"><include><directory>./lib</directory></include><exclude><directory>./modules/*/tests</directory></exclude></source>',
        'bootstrap',
        '/phpunit/source//directory',
      ],
    ];
  }

  #[DataProvider('dataForTestConfiguresPhpunitXmlProvider')]
  public function testConfiguresPhpunitXml(string $phpunit_version, string $xml, string $extension_tag, string $coverage_xpath): void {
    $this->createDrupal($phpunit_version, "<testsuites><testsuite name=\"unit\"><directory>tests</directory></testsuite></testsuites>$xml");

    [$status, $output] = $this->runInstaller();

    $this->assertSame(0, $status, $output);
    $config = simplexml_load_file($this->appRoot . '/tests_phpunit/phpunit.xml');
    $this->assertNotFalse($config);
    $this->assertCount(1, $config->xpath('/phpunit/extensions'));
    $this->assertCount(1, $config->xpath(sprintf('/phpunit/extensions/%s[@class="%s"]', $extension_tag, self::EXTENSION_CLASS)));
    $this->assertSame([self::MODULE_SRC], array_map('strval', $config->xpath($coverage_xpath)));
  }

  public function testFailsWhenTheExtensionCannotBeAdded(): void {
    $this->createDrupal('9.6.20', '<php></php>');

    [$status, $output] = $this->runInstaller();

    $this->assertSame(1, $status, $output);
    $this->assertStringContainsString('INSTALLATION FAILED', $output);
    $this->assertStringNotContainsString('✅', $output);
  }

  public function testFailsWhenThePhpunitVersionIsUnknown(): void {
    $this->createDrupal('8.5.0', '<testsuites><testsuite name="unit"/></testsuites>');

    [$status, $output] = $this->runInstaller();

    $this->assertSame(1, $status, $output);
    $this->assertStringContainsString('INSTALLATION FAILED', $output);
  }

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    $this->appRoot = sys_get_temp_dir() . '/' . uniqid('install_test_', TRUE);
    mkdir($this->appRoot, 0755, TRUE);
    $this->appRoot = realpath($this->appRoot);
  }

  /**
   * {@inheritdoc}
   */
  protected function tearDown(): void {
    exec('rm -rf ' . escapeshellarg($this->appRoot));
  }

  /**
   * Create a minimal Drupal app and a stand-in for Composer.
   *
   * @param string $phpunit_version
   *   The PHPUnit version that Composer appears to install.
   * @param string $xml
   *   The contents of the phpunit element in core's phpunit.xml.dist.
   */
  private function createDrupal(string $phpunit_version, string $xml): void {
    mkdir($this->appRoot . '/web/core', 0755, TRUE);
    file_put_contents($this->appRoot . '/web/core/phpunit.xml.dist', "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<phpunit bootstrap=\"tests/bootstrap.php\">$xml</phpunit>\n");

    // An existing runner is kept, so nothing is downloaded.
    mkdir($this->appRoot . '/bin');
    touch($this->appRoot . '/bin/run-phpunit-tests.sh');

    mkdir($this->appRoot . '/fake_path');
    $composer = $this->appRoot . '/fake_path/composer';
    file_put_contents($composer, <<<EOD
    #!/usr/bin/env bash
    if [[ "\$1" == "require" ]]; then
      mkdir -p vendor/bin
      printf '#!/usr/bin/env bash\\necho "PHPUnit $phpunit_version by Sebastian Bergmann and contributors."\\n' > vendor/bin/phpunit
      chmod +x vendor/bin/phpunit
    fi
    EOD
    );
    chmod($composer, 0755);
  }

  /**
   * Run the installer in the app root.
   *
   * @return array
   *   The exit code, then the combined output.
   */
  private function runInstaller(): array {
    $command = sprintf('cd %s && PATH=%s:"$PATH" %s %s 2>&1',
      escapeshellarg($this->appRoot),
      escapeshellarg($this->appRoot . '/fake_path'),
      escapeshellarg(PHP_BINARY),
      escapeshellarg(dirname(__DIR__, 2) . '/bin/install.php')
    );
    exec($command, $output, $status);

    return [$status, implode("\n", $output)];
  }

}
