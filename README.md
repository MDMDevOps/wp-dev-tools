# MWF WordPress development tools

Run the installed `vendor/bin/wp-dev-tools` binary from the WordPress checkout.
The checkout contains the wp-env configuration and any local development settings.

In a WordPress checkout, install the package as a development dependency and
set `config.allow-plugins.mwf/wp-dev-tools` and `extra.mwf-wp-bootstrap` to
`true` in the root Composer manifest. The plugin calls `wp-dev-tools bootstrap`
after install or update, copying the shared `.wp-env.json` and creating a
local `.htaccess` when missing. Use `--no-plugins` to skip plugin execution.
Interactive setup asks for the site URL to use for missing uploaded images.
An empty answer or a non-interactive install uses local permalink rules
without an image redirect. Existing files are preserved.

Run `wp-env start` from the checkout after setup. Use `wp-dev-tools wp core version`
from the checkout to check the running installation.

Run `wp-dev-tools configure-ssh` to save staging settings without connecting.
SSH and pull also prompt for missing settings when run in a terminal. Enter
the SSH username, hostname, and remote WordPress root (the directory containing
`wp-admin`). Use an absolute or SSH-home-relative path without spaces.
The commands derive `wp-content` from that root.

Settings are saved to the checkout's untracked, shell-compatible `.env`, as shown
in `client.env.example`. Existing unrelated settings are preserved. SSH uses
your normal SSH authentication. Preview a transfer with
`wp-dev-tools pull uploads --dry-run`. Pull skips existing files and leaves ownership
and permissions under local control. Use the client's WP Migrate DB procedure
for migrations.
