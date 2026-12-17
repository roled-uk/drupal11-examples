# Member greeting block

Enable `drupal11_examples_block`, then place 'Member greeting' through the
Block layout page at `/admin/structure/block`. Anonymous visitors see an
invitation to log in; authenticated visitors see their display name.

Look at `src/Plugin/Block/MemberGreetingBlock.php`. The `#[Block]` attribute
registers the plugin. Its container factory injects `current_user` instead of
looking up services during rendering. The `@name` translation placeholder
escapes the display name.

The render array declares the `user` cache context, because the greeting varies
by account rather than merely by role or login status. `getCacheContexts()`
also exposes that variation before the block is built. A user cache tag
invalidates the greeting when the account's display name changes.

The kernel test discovers and renders the plugin for an anonymous account and
a saved named account, checking the text, escaping and cache metadata.
