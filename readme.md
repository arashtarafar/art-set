# Studio Kit

A reusable WordPress plugin for client sites. Each site's look lives in its own block theme; this plugin carries behaviour that repeats from client to client.

Requires WordPress 7.0+ and PHP 8.1+. No Composer or build step is needed at runtime, so it deploys as plain files.

## Modules

Modules are listed in `includes/Plugin.php`. A site can switch any of them off with the `studio_kit_modules` filter.

### Organisation (`includes/Org/`)

**Settings > Organisation** stores the organisation's legal name, short name, organisation number, address, city, email, phone, bankgiro and Swish. Add or remove fields per client with the `studio_kit_org_fields` filter.

Any paragraph, heading or button can show a field through the `studio-kit/org` block bindings source:

```html
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"studio-kit/org","args":{"key":"org_number"}}}}} -->
<p>Organisationsnummer kompletteras</p>
<!-- /wp:paragraph -->
```

While a field is empty, the block's own text shows, both in the editor and on the site. Bound blocks are read-only in the editor, because values are edited in one place. Editors can also bind a block from the block inspector's Attributes panel.

### Blocks (`includes/Blocks/`, `src/blocks/`)

Custom blocks go in `src/blocks/<name>/` with a `block.json`. `npm install && npm run build` compiles them to `build/` and writes `build/blocks-manifest.php`, which the plugin registers in one call. See `src/blocks/README.md`. No blocks yet: core blocks cover the current sites.

### Database (`includes/Database/`)

Versioned custom tables. Add a migration class with a `VERSION` constant and an `up( $prefix, $charset )` method returning `CREATE TABLE` SQL, list it in `Migrator::MIGRATIONS`, and it runs once on activation or the next admin page load. Uninstalling keeps custom tables on purpose.

## Roadmap

1. Motion extension: entrance animations as a block setting, CSS first, GSAP where needed, off under `prefers-reduced-motion`.
2. `donate` block: Stripe Checkout without WooCommerce, a webhook endpoint, and a donations table.
3. `contact-form` block, once a recipient and GDPR handling are agreed.

## Deploy

Upload to `wp-content/plugins/studio-kit/` over SFTP (include `build/` once there are blocks), activate, then purge the page cache.
