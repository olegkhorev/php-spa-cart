# Security Policy

## Patched Vulnerabilities
The following historical security vulnerabilities have been formally patched and resolved in this repository:

* **CVE-2023-4547** - Reflected Cross-Site Scripting (XSS) via brandid/price filters (FIXED).
* **CVE-2023-4548** - SQL Injection vulnerability via brandid filter (FIXED).

_Legacy vulnerability affecting v1.9.0.3 and earlier; permanently resolved in 2023 and does not affect modern releases._

* **CVE-2024-58304** - Stored Cross-Site Scripting (XSS) via product description (FIXED).
* **EDB-ID-51919** - Stored XSS via admin WYSIWYG editor (FIXED). *Requires authenticated admin privileges; restricted to trusted administrators and isolated from public storefronts. Demo admin area was stored on the same site as customer area.*
* **CVE-2023-43149** - A high-severity CSRF flaw (CVSS score 8.8) that allows a remote attacker to silently inject a root administrative user account into the database (FIXED).

_Requires authenticated admin privileges; does not affect unauthenticated visitors or standard customer storefronts. Demo admin area was stored on the same site as customer area._

* **CVE-2023-43148** - Another CSRF exploit that allows a remote attacker to completely wipe out all accounts on the platform (FIXED).

_Requires authenticated admin privileges; does not affect unauthenticated visitors or standard customer storefronts. Demo admin area was stored on the same site as customer area._

* **VDB-238058** - Reflected Cross-Site Scripting / XSS (FIXED).
* **CVE-2024-6129** - Login/password recovery prompt (**BY DESIGN**). *SPA-Cart intentionally suggests password recovery for registered accounts to streamline customer login.*
* **CVE-2024-6128** - Quantity below 0 (FIXED)

Please ensure you are using the latest main branch of this repository to maintain a secure environment.

Versions 1.9.0.3 and below are vulnerable. Please upgrade to version 2.0.0 where all have been applied.
