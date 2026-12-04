# Arctic Jade Theme for Phlix

A crystalline teal UI theme for Phlix with deep ocean-dark surfaces and luminous jade accents.

## Overview

Arctic Jade is a dark theme that extends the built-in `midnight` base. It features a crystalline teal accent palette on deep ocean-dark surfaces, creating a distinctive visual experience with luminous jade highlights.

## Theme Details

- **Theme ID:** arctic-jade
- **Name:** Arctic Jade
- **Extends:** midnight
- **Type:** `ui-theme`
- **Dark Mode:** Yes

## Color Palette

### Accent Colors

| Token | Value | Description |
|-------|-------|-------------|
| `--accent` | `#00e5c0` | Primary crystalline teal |
| `--accent-hover` | `#33edd2` | Luminous jade hover state |
| `--accent-active` | `#00b8a0` | Active/pressed state |
| `--accent-soft` | `rgba(0, 229, 192, 0.12)` | Soft accent for backgrounds |
| `--accent-ring` | `rgba(0, 229, 192, 0.55)` | Focus ring color |
| `--accent-text` | `#00e5c0` | Accent color as foreground text/icon (AA on all surfaces) |

### Background & Surface

| Token | Value | Description |
|-------|-------|-------------|
| `--bg` | `#040a09` | Page background (near black) |
| `--surface` | `#0b1415` | Primary surface |
| `--surface-2` | `#101f21` | Elevated surface |
| `--surface-3` | `#162a2d` | Higher elevation surface |
| `--surface-glass` | `rgba(11, 20, 21, 0.58)` | Glass-morphism base surface |
| `--surface-glass-strong` | `rgba(4, 10, 9, 0.82)` | Strong glass-morphism effect |

### Text Colors

| Token | Value | Description |
|-------|-------|-------------|
| `--text` | `#e5f4f1` | Primary text (icy white) |
| `--text-muted` | `#7eb8b3` | Muted text |
| `--text-subtle` | `#679a95` | Subtle text — placeholders/hints (AA on all surfaces) |
| `--text-faint` | `#6a8b85` | Hint/placeholder ink - AA-bound on painted grounds (5.36:1 on --bg) |
| `--text-on-accent` | `#001f1a` | Text on accent color |

### Borders

| Token | Value | Description |
|-------|-------|-------------|
| `--border` | `#172c2e` | Default border |
| `--border-subtle` | `#0f1f21` | Subtle border |
| `--border-strong` | `#1e3839` | Strong/emphasized border |

### Boundary contrast posture [S-themes-22]

Measured against the seven graded surfaces
`tests/TokenContrastTest.php` grades (the elevation stack, both composited
glass layers, and the input fill), the graded boundary tiers are
`--border` `#172c2e` at 1.02..1.36:1 and `--border-strong` `#1e3839` at 1.20..1.60:1;
`--border-subtle` `#0f1f21` is inner-separator decoration, pinned only by
the luminance-ramp law. These are decorative hairlines — below WCAG
1.4.11's 3:1 non-text floor on every ground — and deliberately so until
the owner rules on a boundary lift; no shipped hex moves here.

Where the host paints it: phlix-ui sets `var(--border)` panel and control
rules and `var(--border-strong)` card and menu outlines (68
`var(--border-strong)` seats across 49 files, measured at phlix-ui
f07d5abb23f6, e.g. `MediaCard.vue`,
`UserMenu.vue`, `AuthCard.vue`), while its static contrast lock
`src/tokens/contrast.test.ts` designates `--border*` decorative and grades
no boundary ratio. The theme-side twin carries the duty: every sub-floor
pair is pinned as measured `BOUNDARY_DEBT`, and a `--border-strong` lift
that clears 3:1 reddens that debt law, forcing each row's retirement into
positive law. The luminance ramp subtle < border < strong stays strict
either way.

### Atmosphere Effects

| Token | Value | Description |
|-------|-------|-------------|
| `--grain-opacity` | `0.035` | Film grain overlay opacity |
| `--vignette` | `rgba(0, 0, 0, 0.55)` | Vignette effect color |
| `--ambient` | `rgba(0, 229, 192, 0.18)` | Ambient glow color |

### Legacy Color Aliases

| Token | Value |
|-------|-------|
| `--color-bg` | `#040a09` |
| `--color-surface` | `#0b1415` |
| `--color-text` | `#e5f4f1` |
| `--color-text-muted` | `#7eb8b3` |
| `--color-border` | `#172c2e` |

## Installation

This package is **not published to Packagist** (its
`repo.packagist.org/p2/detain/phlix-plugin-arctic-jade-theme.json` metadata
endpoint answers 404, verified 2026-10-29), so a plain

```bash
composer require detain/phlix-plugin-arctic-jade-theme
```

resolves nothing — and it was never the install route anyway: the Phlix server
does not scan Composer's `vendor/` for plugins. The plugin loader stages
plugins under the server's `var/plugins/` from digest-pinned sources and
verifies the bytes before extracting anything (remote sources without a pin are
refused by design, not by accident).

The supported route is the official plugin catalog — this repo is listed in
[`detain/phlix-plugins`](https://github.com/detain/phlix-plugins) with a pinned
`ref` + `artifactSha256`:

1. Log in as an admin user.
2. Open **Admin → Plugins** (`/app/admin/plugins`).
3. Find **Arctic Jade Theme** in the catalog and press **Install**.

**CLI** — from the `phlix-server` install directory, pass the **repository
URL**, not the plugin name (the URL is what gets rewritten to the pinned
`archive/<tag>.tar.gz`; the server supplies the catalog pin itself):

```bash
php bin/phlix plugin:install https://github.com/detain/phlix-plugin-arctic-jade-theme
```

Both the catalog click and the repo-URL form above work against any server
build that contains the vetted codeload hop (phlix-server commit `45922861`,
landed 2026-11-05): GitHub answers every `github.com/…/archive/<tag>.tar.gz`
request with a `302` hop to `codeload.github.com`, and the installer now
follows exactly one such hop when its `Location` is the canonical codeload
URL for the same owner and repo — no port, userinfo, query, or fragment. The
hop is a second, terminal leg under every unchanged gate, so the
`artifactSha256` pin is still verified against the bytes that arrive.

> **Dated history, verified 2026-10-29 against the then-current server:**
> before the codeload hop shipped, the installer's SSRF gate refused any
> response chain containing a `3xx`, so every GitHub-sourced install failed
> with `HTTP redirects are not allowed`. Server builds older than 2026-11-05
> still behave this way; the note is kept as history for older reports.

For an offline install — or while iterating on a local fork with no catalog
entry yet — a local archive over `file://` stays valid on every server
version: it is exempt from the redirect gate, and from the pin requirement,
because the bytes are already operator-local:

```bash
# from one directory above your checkout of this repo:
tar czf /tmp/phlix-plugin-arctic-jade-theme.tar.gz \
    --exclude='*/vendor' --exclude='*/.git' phlix-plugin-arctic-jade-theme
php bin/phlix plugin:install file:///tmp/phlix-plugin-arctic-jade-theme.tar.gz
```

(Or paste `file:///tmp/phlix-plugin-arctic-jade-theme.tar.gz` into the
admin **Install from URL** panel.)

Installing is only half the job — see **After installing** below.

## After installing: enable, then select

**Installing this plugin changes nothing on its own.** The install step only
stages the code under `var/plugins/`. Two further steps follow, and each one is
a deliberate gate rather than a bug — this is the estate's install ≠ enable law
(documented for the whole family in the
[`phlix-plugin-sample-theme`](https://github.com/detain/phlix-plugin-sample-theme)
README):

1. **An admin enables it.** Enabling is what registers the theme: the loader's
   `enable()` hands this plugin's entry class to the theme registry precisely
   because it implements `Phlix\Theming\ThemeSourceInterface`. Flip the plugin's
   switch in **Admin → Plugins**, or from the `phlix-server` install directory:

   ```bash
   php bin/phlix plugin:enable phlix-plugin-arctic-jade-theme
   ```

2. **Each member selects it.** An enabled theme is *offered*, never *forced*.
   Every member who wants the look picks **Arctic Jade** in their own theme
   settings; members who chose something else keep what they had.

Disabling the plugin deregisters the theme ids it contributed.

## Requirements

- PHP >= 8.3
- Phlix >= 0.44.0

## Development

```bash
# Install dependencies
composer install

# Run PHPStan static analysis (level 9 over src/ and tests/; scans dev-stubs/)
composer phpstan

# Run PHP CodeSniffer (PSR-12 across src/, tests/, dev-stubs/, scripts/)
composer phpcs

# Run PHPUnit tests
./vendor/bin/phpunit
```

Tests live in `tests/` and load `tests/bootstrap.php`, which registers the
`dev-stubs/` interfaces only when the host contracts are not already present.

CI (`.github/workflows/test.yml`) runs the same checks on PHP `8.3` and `8.4`,
uploading coverage to Codacy from the `8.3` leg:

```bash
vendor/bin/phpunit --colors=always
vendor/bin/phpstan analyse -c phpstan.neon --no-progress
vendor/bin/phpcs --standard=phpcs.xml
```

## License

MIT License - see [LICENSE](LICENSE) for details.

## Author

Joe Huss <detain@interserver.net>
