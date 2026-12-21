# Custom blocks

One folder per block, each with a `block.json` (`"name": "studio-kit/<name>"`, `"category": "studio-kit"`).

```
npx @wordpress/create-block@latest --no-plugin --namespace studio-kit --target-dir src/blocks/<name> <name>
npm run build
```

`npm run build` writes `build/<name>/` and `build/blocks-manifest.php`, which `includes/Blocks/Registry.php` loads.

Rules for blocks in this kit:

- Only build a block when core blocks, a pattern or a block style cannot do the job.
- Mark editable attributes with `"role": "content"` so the block works inside content-only patterns.
- Prefer dynamic blocks (`render.php`) so markup can change without block validation errors in saved content.
- Planned: `donate` (Stripe Checkout, no WooCommerce) and `contact-form` (once a recipient and GDPR handling are agreed).
