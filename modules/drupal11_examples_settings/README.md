# Configuration form and controller

Enable `drupal11_examples_settings` and grant 'Administer Drupal 11 examples'
to the role that should manage the example. Visit
`/admin/config/development/drupal11-examples`, also linked under Configuration
> Development, to change the public message. Anyone can view the result at
`/drupal11-examples/message`.

Look at `src/Form/ExampleSettingsForm.php`. The textarea's `#config_target`
identifies a configuration object and property. `ConfigFormBase` loads the
default and saves the submitted value; there is no custom submit handler.
`config/install` provides the initial value and `config/schema` describes it.

`src/Controller/MessageController.php` receives its configuration factory by
dependency injection. It uses `#plain_text` for safe output and adds the
configuration object's cache metadata, so editing the setting invalidates
cached output. The routing and permission YAML files protect the settings
form independently of the public message route.

The single functional test method checks anonymous denial, an authorised save
and the public result. It warms the anonymous page cache before the save and
checks the changed output after logout, also exercising cache invalidation.
