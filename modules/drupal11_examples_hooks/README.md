# Object-oriented hooks

Enable `drupal11_examples_hooks`, then create or edit a node with extra spaces
in its title. Saving trims the title and collapses whitespace, including tabs
and line breaks. The title field explains this behaviour. Enable core's Help
module to see the example's help page at
`/admin/help/drupal11_examples_hooks`.

Look at `src/Hook/ExampleHooks.php`: Drupal 11.1 discovers classes in `src/Hook`
and registers them as autowired services. Each `#[Hook]` names the procedural
hook it replaces; no `.module` file or explicit hook service definition is
needed. The constructor receives the title cleaner and translation service.

`src/TitleCleaner.php` contains the pure cleaning rule. Its class-name service
ID in `drupal11_examples_hooks.services.yml` lets autowiring resolve it.
The unit test covers whitespace cases; the kernel test saves and reloads a
node to exercise discovery, injection and the presave hook together.
