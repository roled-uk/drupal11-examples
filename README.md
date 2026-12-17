# Drupal 11 examples

[![CI](https://github.com/roled-uk/drupal11-examples/actions/workflows/ci.yml/badge.svg)](https://github.com/roled-uk/drupal11-examples/actions/workflows/ci.yml) [![Licence: GPL-2.0-or-later](https://img.shields.io/badge/Licence-GPL--2.0--or--later-blue.svg)](LICENSE)

Small, focused modules for developers learning current Drupal practice. Each
example includes teaching comments and tests. The parent module groups the
examples and contains no application code.

## Patterns

- [Object-oriented hooks](modules/drupal11_examples_hooks/README.md): autowired
  hook classes, help text, node title cleaning and a form alteration.
- [Field formatter](modules/drupal11_examples_formatter/README.md): an attribute
  plugin with an injected reading-time service.
- [Configuration form](modules/drupal11_examples_settings/README.md):
  `#config_target`, permission-controlled settings and cacheable output.
- [Member greeting block](modules/drupal11_examples_block/README.md): an
  attribute plugin with an injected account and per-user cache variation.

## Requirements

Use Drupal 11.1 or later and PHP 8.3 or later. Attribute-based hooks require
Drupal 11.1. Only Drupal core modules are needed at runtime. The examples are
licensed under [GPL-2.0-or-later](LICENSE).

## Try the examples

From an existing Drupal project's root, clone this repository into
`web/modules/custom/drupal11_examples`. For a local checkout, substitute its
path below. This repository is not published as a Composer package.

```sh
git clone <repository-url-or-local-path> web/modules/custom/drupal11_examples
drush en drupal11_examples_hooks drupal11_examples_formatter \
  drupal11_examples_settings drupal11_examples_block
```

Each submodule enables its dependencies, including the parent. Enable examples
individually if preferred, for example `drush en drupal11_examples_hooks`.
Follow each example's README to see its behaviour. The hooks example changes
node titles on save, so try it on a development site.

## Run the tests

Use an existing Drupal project with core's development testing dependencies
installed. From that project's root, set a test database and a reachable site
URL, then run all example tests:

```sh
export SIMPLETEST_DB='mysql://test_user:test_password@localhost/drupal_test'
export SIMPLETEST_BASE_URL='http://localhost'
vendor/bin/phpunit -c web/core web/modules/custom/drupal11_examples/modules
```

Use a dedicated test database accessible to PHP. The functional test also needs
a writable browser output directory; configure `BROWSERTEST_OUTPUT_DIRECTORY`
in your environment or core PHPUnit configuration. Tests cover pure services,
kernel integration and one browser workflow. To run one module, replace the
final path with its `tests` directory.

## Check coding standards

With PHP_CodeSniffer and Drupal Coder available in the host project, run:

```sh
vendor/bin/phpcs --standard=Drupal,DrupalPractice \
  --extensions=php,module,inc,install,info,txt,md,yml \
  web/modules/custom/drupal11_examples
```

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md) for setup, test commands and pull request
guidance.

## Security

Report vulnerabilities privately using the instructions in
[SECURITY.md](SECURITY.md).
