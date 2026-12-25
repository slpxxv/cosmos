# Skeleton development

Notes for work on `slpxxv/cosmos` itself. `.claude/` is not part of new projects.

## Code graph

A code graph lives in `graphify-out/` (not committed). For "how does X connect to Y" or "what uses X":

```bash
graphify query "how is the full page cache invalidated"
graphify explain "CacheManager"
graphify path "UrlRewriter" "CachePage"
graphify update .        # after code changes; local, no tokens. Creates the graph when missing
```

The graph covers PHP and TypeScript symbols, not the arrays in `etc/*.php`, layout JSON or Blade templates: search those with `grep`.

## Skills

- `extend-cosmos`: add a module, admin screen, setting, e-mail, scheduled task, cached page…
- `release`: publish a version.
