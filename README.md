<h1 align="center">Cosmos</h1>

<p align="center">
<img src="https://img.shields.io/badge/PHP-8.4-777BB4" alt="PHP 8.4">
<img src="https://img.shields.io/badge/Laravel-13-FF2D20" alt="Laravel 13">
<a href="LICENSE.md"><img src="https://img.shields.io/badge/license-MIT-green" alt="MIT License"></a>
</p>

## About Cosmos

Cosmos is a ready-made skeleton for modular Laravel applications: create a project, run it, and add further features (CMS, customers) with Composer. The core lives in [slpxxv/cosmos-framework](https://github.com/slpxxv/cosmos-framework). It includes:

- [DDD-style modules](docs/modules.md), also as Composer packages,
- [JSON layouts and themes with inheritance](docs/layouts.md),
- [an admin panel](docs/admin.md) with users and ACL,
- [system settings](docs/settings.md),
- [an optional React storefront with SSR](docs/frontend.md),
- [full page cache with segmentation](docs/cache.md),
- [friendly URLs and SEO](docs/seo.md),
- [a media library](docs/media.md), [e-mails](docs/email.md) and [scheduled tasks](docs/schedule.md).

## Quick Start

Requirements: PHP 8.4, Composer, Node 20+ (only for React), SQLite or another database supported by Laravel.

```bash
composer create-project slpxxv/cosmos myapp && cd myapp
php artisan cosmos:admin:create you@example.com
php artisan serve       # admin panel: /admin
```

## Documentation

The full documentation is in the [docs](docs/README.md) directory. Start with [installation and deployment](docs/installation.md).

## Agentic Development

Project conventions for coding agents (Claude Code and others) are described in [AGENTS.md](AGENTS.md).

## Contributing

Run `composer check` before submitting a change. Describe new extension points in [docs](docs/README.md).

## Security Vulnerabilities

Report vulnerabilities privately to the repository owner. The security mechanisms are described in [docs/security.md](docs/security.md).

## License

Cosmos is open-sourced software licensed under the [MIT license](LICENSE.md).
