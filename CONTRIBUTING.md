# Contributing

Keep pull requests small, tested and clearly described. Explain the behaviour
being changed and how you checked it. Preserve the examples' teaching comments
and focused scope. Follow the Drupal and DrupalPractice coding standards, use
UK spelling, and include tests for changed behaviour.

## Set up

Use PHP 8.3 with Composer 2 and the gd, pdo_sqlite and sqlite3 extensions.
From a directory containing this checkout as `module/`, build a separate Drupal
11 project, as CI does:

```sh
composer create-project drupal/recommended-project:^11 drupal --no-interaction
cd drupal
composer config allow-plugins.phpstan/extension-installer true
composer config allow-plugins.dealerdirect/phpcodesniffer-composer-installer true
composer config allow-plugins.tbachert/spi true
composer config allow-plugins.php-http/discovery true
composer require --dev drupal/core-dev:^11 --no-interaction -W
mkdir -p web/modules/custom
ln -s "$(cd ../module && pwd)" web/modules/custom/drupal11_examples
mkdir -p web/sites/simpletest/browser_output
```

These shell commands target Linux or a compatible environment. For manual
exploration, follow the module-enabling instructions in [README.md](README.md).

## Check and test

Run from `drupal/`:

```sh
vendor/bin/phpcs --standard=Drupal,DrupalPractice --extensions=php,module,inc,install,info,yml web/modules/custom/drupal11_examples
php -S 127.0.0.1:8080 -t web web/.ht.router.php &
export SIMPLETEST_DB='sqlite://localhost//tmp/drupal-test.sqlite'
export SIMPLETEST_BASE_URL='http://127.0.0.1:8080'
export BROWSERTEST_OUTPUT_DIRECTORY='/tmp'
export SYMFONY_DEPRECATIONS_HELPER='disabled'
vendor/bin/phpunit -c web/core/phpunit.xml.dist web/modules/custom/drupal11_examples
```

Use a dedicated test database and writable output directories. The suite covers
Unit, Kernel and Functional tests; Functional tests need the server running.
CI runs these checks on pushes to `master` and pull requests.

Report vulnerabilities privately as described in [SECURITY.md](SECURITY.md).
