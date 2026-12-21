---
name: release
description: Publish a new version of the slpxxv/cosmos skeleton. Use only when the user asks to release or tag a version.
---

# Release

1. Clean tree on `main`, up to date with `origin/main`.
2. `composer check`, `composer validate --strict` and `npm run build` pass.
3. `composer.json` requires a tagged `slpxxv/cosmos-framework` version, and `composer create-project` from this tree works. The core is released in its own repository, first.
4. Choose the number: fix = patch, new feature = minor. A removed class, renamed block or changed signature = major.
5. Show the user the version and the commits since the last tag, and ask for confirmation.
6. `git tag vX.Y.Z && git push origin main vX.Y.Z`. A pushed tag is never moved.
