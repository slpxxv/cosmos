# Frontend: Inertia + React

`cosmos.frontend.renderer` = `blade` (default, works without Node) or `react`. The admin panel is always Blade.

```bash
npm run dev                          # Vite; restart after adding a component file or a module
npm run build                        # client and SSR
php artisan inertia:start-ssr        # SSR process (under supervisor on the server, restart after a build)
```

JSON layouts work the same way; a block with `"component": "Vendor_Module::Name"` is drawn by a React component, and its props are `args` (or the block's `getProps()`). A block with only a `template` is rendered on the server as HTML.

- Component: `modules/<Vendor>/<Module>/view/frontend/react/<Name>.tsx`; a theme overrides it with `themes/frontend/<V>/<theme>/<Vendor_Module>/react/<Name>.tsx`.
- Block children: `children` (all) and `slot('alias')`.
- Extending another module's component: `view/frontend/react/extensions.tsx` with `registry.wrap(id, ...)` or `registry.replace(id, ...)` (imported from `@cosmos`).
- Columns of another module's admin grid: `etc/grids.php` → a `GridExtension` class.

Switching the renderer: see [Installation](installation.md#storefront).
