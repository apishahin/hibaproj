Hiba Live Audit — Local Remediation Bundle

Overlay this archive at the Laravel project root after making a backup.

Included remediation:
- Public login no longer prints demo admin credentials.
- Production password/quick/OTP/Google login rejects seeded demo identities; existing demo-account web sessions are logged out and invalidated.
- Production seeders skip all demo users/content. Seeded demo users have randomized password hashes.
- Production OTP demo mode is forced off, OTP codes are not returned/rendered, and SMS content is not written to logs when provider setup is missing.
- Demo reset is blocked in production; destructive fresh-schema option removed. This bundle does not require migrations or database operations.
- Browser security headers, consistent homepage/impact counters, responsive mobile profile nav and admin drawer.
- Previous login/onboarding/PWA/navigation work and current production build assets.

Verification: Vite build succeeded; full test suite 369 passed (6117 assertions); git diff --check clean.

NOT deployed. No .env, DB credentials or database are included or modified. An operator must still rotate/disable the exposed production demo account and revoke its existing sessions/tokens using the approved server process. X-Powered-By must be removed at hosting/web-server level. CSP Report-Only, live sitemap/data/clock checks, authenticated workflows and real-device visual review remain. Do not run migration or seed commands during deployment.
