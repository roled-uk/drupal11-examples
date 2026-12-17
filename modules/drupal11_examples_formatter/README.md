# Reading time formatter

Enable `drupal11_examples_formatter`. On a content type's Manage display page,
choose 'Reading time' for a text or long string field. Enable core's Field UI
module if those administration screens are unavailable. The formatter replaces
the displayed field value with an estimate such as '2 minutes read'.

`src/ReadingTime.php` strips HTML, decodes entities, counts runs of Unicode
letters or digits and rounds up to whole minutes, with a minimum of one.
Tags separate words, so adjacent paragraphs do not run together. This is an
estimate, not a language-specific word segmentation algorithm.

`drupal11_examples_formatter.services.yml` supplies the reading speed through
the `drupal11_examples_formatter.words_per_minute` parameter (200 by default).
The formatter has no per-field reading-speed setting.

Look at `src/Plugin/Field/FieldFormatter/ReadingTimeFormatter.php` for the
`#[FieldFormatter]` definition and `ContainerFactoryPluginInterface::create()`
factory. It supports `text`, `text_long`, `text_with_summary` and `string_long`,
estimating each item's full value independently of its summary or text format.

The unit test covers HTML, empty input, Unicode, rounding and invalid speeds.
The kernel test discovers the plugin, injects the configured service and renders
the formatter on a saved node body.
