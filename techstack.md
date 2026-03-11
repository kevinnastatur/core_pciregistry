Tech Stack & Changelog (Rangkuman)

### Tech Stack Core Baru

| Component | Source (`auto`) | New (`pci_registry`) |
|---|---|---|
| Laravel | 11.x | **12.54.1** |
| PHP | ^8.1 | **^8.2** (target 8.3) |
| Jetstream | 5.x | **5.x** (Inertia) |
| Inertia Vue | `@inertiajs/inertia-vue3` v0.5 | **`@inertiajs/vue3` v2** |
| Vue | 3.x | **3.x** |
| Vite | 6.x | **7.3** |
| Tailwind CSS | 4.x | **4.x** (via `@tailwindcss/vite`) |
| DB | MySQL | MySQL |

### Changelog — 6 Approved Refactors

| # | Refactor | Status |
|---|---|---|
| 1 | **Encryption**: replaced hardcoded AES key with `Crypt::encryptString()`/`Crypt::decryptString()` | Done |
| 2 | **Inertia package**: upgraded from deprecated `@inertiajs/inertia-vue3` to `@inertiajs/vue3` v2 | Done (fresh scaffold) |
| 3 | **API token guard**: removed deprecated `api` guard with `token` driver | Done (L12 default doesn't include it) |
| 4 | **Global lodash**: removed `window._ = lodash` from bootstrap.js | Done (L12 scaffold doesn't include it) |
| 5 | **hak_akses column**: changed from `longText` to proper `json()` column type | Done |
| 6 | **HasAccess null safety**: added `$user?->role?->hak_akses` null-safe checks | Done |