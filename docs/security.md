# Security

- An administrator cannot grant, change or remove access broader than their own.
- Changing a password ends the other sessions and invalidates "remember me".
- Login: attempt limits per account+IP and per IP.
- Responses get `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, a basic CSP, and over HTTPS also HSTS. Frames: `COSMOS_FRAME_OPTIONS` (`SAMEORIGIN` by default, `DENY`).
