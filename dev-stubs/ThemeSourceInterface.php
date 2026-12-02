<?php

/**
 * Dev-only stub of the host server's theme-source contract.
 *
 * @copyright 2026 Joe Huss <detain@interserver.net>
 * @license   MIT
 */

declare(strict_types=1);

namespace Phlix\Theming;

/**
 * Dev-only stub of `Phlix\Theming\ThemeSourceInterface`.
 *
 * Unlike `LifecycleInterface`, this contract does **not** live in
 * `detain/phlix-shared` — it is declared by the host server at
 * `src/Theming/ThemeSourceInterface.php` and is on the classpath only inside a
 * running Phlix server. Composer therefore cannot supply it, so the plugin's
 * own suite and its PHPStan run need this minimal copy; the section below
 * states exactly what compatibility with the host it does and does not claim.
 *
 * `tests/bootstrap.php` loads it only when the real interface is absent, and
 * `phpstan.neon` picks it up through `scanDirectories` (which INTRODUCES a
 * symbol; `stubFiles` would only override one PHPStan can already resolve, and
 * is silently useless for a symbol it cannot find at all).
 *
 * ## What "byte-compatible" means here (S-themes-13 family law)
 *
 *  - Across the family: every theme plugin repo carries EXACTLY these bytes;
 *    this file is md5-identical in all of them.
 *  - Against the host: with comments stripped and whitespace normalized, the
 *    code below is identical to the host server's
 *    `src/Theming/ThemeSourceInterface.php` — namespace, interface name and
 *    every method signature. The host's contract prose (the provenance-key
 *    law, the `themeSourceName()`-vs-`getName()` rationale, the `@since`
 *    tags) deliberately stays in the host file: this stub mirrors code, not
 *    commentary, and commentary is invisible to comment-stripping anyway.
 *  - Enforced: `tests/bootstrap.php` re-runs that comment-stripped
 *    comparison at suite start whenever the host file is reachable (a
 *    server checkout or a sibling `phlix-server` clone) or the real
 *    interface is autoloadable, and throws on drift. A host contract
 *    change can no longer leave ten sibling suites green against a stale
 *    copy.
 *
 * ## Payload shape (host text; `{@see}` links flattened to plain names)
 *
 * `providedThemes()` returns raw arrays, not objects, so a plugin can build
 * them from its own JSON without depending on a host value class:
 *
 * ```php
 * [
 *     'id'      => 'acme-noir',        // lowercase slug, unique, not a reserved built-in id
 *     'name'    => 'Acme Noir',        // 1..64 chars, no control characters
 *     'dark'    => true,               // strictly boolean
 *     'extends' => null,               // optional base theme id
 *     'tokens'  => [                   // keys MUST be on ThemeTokenAllowlist
 *         '--bg'      => '#08070a',
 *         '--surface' => '#12111a',
 *         '--accent'  => 'rgba(120, 190, 255, 0.95)',
 *     ],
 * ]
 * ```
 *
 * Every payload is validated by `ThemeTokenValidator` before it is registered.
 * Validation is fail-closed and all-or-nothing: one bad token rejects the
 * entire source (and, on the enable path, fails the plugin enable) rather than
 * silently dropping a theme.
 *
 * Keep in sync with the host definition if that contract ever changes —
 * the law above makes desync fail loud at the next suite run.
 *
 * @internal Tests/analysis only — never autoloaded into production.
 */
interface ThemeSourceInterface
{
    /**
     * The canonical, stable name of this theme source.
     */
    public function themeSourceName(): string;

    /**
     * The raw theme payloads this source contributes.
     *
     * Must be cheap and non-blocking — the host definition elaborates
     * this in its "Resident-memory contract" section (phlix-server
     * src/Theming/ThemeSourceInterface.php). Return an empty list to
     * contribute nothing (a source that is currently unconfigured,
     * say); that is a valid, leak-free registration.
     *
     * @return list<array<array-key, mixed>> Raw payloads in the shape
     *         documented on this interface; each is validated by the host.
     */
    public function providedThemes(): array;
}
