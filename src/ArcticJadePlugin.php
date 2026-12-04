<?php

/**
 * Arctic Jade — a crystalline teal ui-theme plugin for Phlix.
 *
 * @copyright 2026 Joe Huss <detain@interserver.net>
 * @license   MIT
 */

declare(strict_types=1);

namespace Phlix\ArcticJade;

use Phlix\Shared\Plugin\LifecycleInterface;
use Phlix\Theming\ThemeSourceInterface;
use Psr\Container\ContainerInterface;

/**
 * Arctic Jade theme plugin — crystalline teal palette on deep ocean-dark surfaces.
 *
 * This theme extends the built-in `midnight` base. The SPA resolves the chain
 * by setting `data-theme="midnight"` and layering these token overrides on top
 * via `el.style.setProperty()`.
 *
 * ## Token philosophy
 *
 * Arctic Jade's accent ramp (`--accent*`) maps the teal spectrum from the
 * bright crystalline `--accent`, through the luminous jade highlight of
 * `--accent-hover`, down to the deep teal `--accent-active`. The surface
 * stack steps from near-black (`--bg`) through layered dark-teal surfaces
 * to glass-morphism layers. Text progresses from bright `--text` to
 * progressively muted tones.
 *
 * All values are literals. The host grammar accepts only hex, rgb/rgba/hsl/hsla
 * with numeric arguments, bare numbers, transparent, or currentColor — no
 * `var()`, `url()`, or any other CSS construct.
 *
 * ## Resident-memory contract
 *
 * {@see providedThemes()} returns a literal array. It is called synchronously
 * on the worker thread during plugin enable, so it must not do I/O, must not
 * sleep, and must not memoise into anything that grows.
 *
 * @package Phlix\ArcticJade
 * @since 1.0.0
 */
final class ArcticJadePlugin implements LifecycleInterface, ThemeSourceInterface
{
    /**
     * Canonical provenance key for this source.
     *
     * The host keys the registry's provenance map on this, so re-enabling
     * REPLACES this plugin's themes instead of duplicating them, and disabling
     * removes exactly these ids. Keep it constant across versions.
     */
    public const SOURCE_NAME = 'arctic-jade';

    /**
     * Nothing to do — the host registers the themes off the `instanceof`.
     *
     * @param ContainerInterface $container The host container (unused).
     */
    public function onEnable(ContainerInterface $container): void
    {
    }

    /**
     * Nothing to do — the host deregisters this source by name on disable.
     */
    public function onDisable(): void
    {
    }

    /**
     * A theme plugin subscribes to no events.
     *
     * @return array<class-string, string|callable> Always empty.
     */
    public function subscribedEvents(): array
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public function themeSourceName(): string
    {
        return self::SOURCE_NAME;
    }

    /**
     * @inheritDoc
     *
     * @return list<array<array-key, mixed>>
     */
    public function providedThemes(): array
    {
        return [
            [
                'id' => 'arctic-jade',
                'name' => 'Arctic Jade',
                'dark' => true,
                // A BUILT-IN base: only the SPA can resolve this chain.
                'extends' => 'midnight',
                'tokens' => [
                    // Accent ramp — crystalline teal / jade.
                    '--accent' => '#00e5c0',
                    '--accent-hover' => '#33edd2',
                    '--accent-active' => '#00b8a0',
                    '--accent-soft' => 'rgba(0, 229, 192, 0.12)',
                    '--accent-ring' => 'rgba(0, 229, 192, 0.55)',
                    '--accent-text' => '#00e5c0',

                    // Background + elevation stack — deep ocean-dark.
                    '--bg' => '#040a09',
                    '--surface' => '#0b1415',
                    '--surface-2' => '#101f21',
                    '--surface-3' => '#162a2d',
                    '--surface-glass' => 'rgba(11, 20, 21, 0.58)',
                    '--surface-glass-strong' => 'rgba(4, 10, 9, 0.82)',

                    // Text ramp — icy whites to muted sea-green.
                    '--text' => '#e5f4f1',
                    '--text-muted' => '#7eb8b3',
                    '--text-subtle' => '#679a95',
                    // Faint ink is AA-bound (>= 4.5:1) on the grounds the
                    // ui paints it onto today: ::placeholder ink on the
                    // --surface-2 command-palette panel (phlix-ui
                    // CommandPalette.vue .phlix-cmdk__input::placeholder)
                    // and empty-state ink on --bg (IndexRail.vue
                    // .index-rail__btn.is-empty). The --surface, opaque
                    // --surface-2 and modal-input grounds (--surface at
                    // 80 percent over --surface-2) are DEFENSIVE pins:
                    // the ui's hint rows there read --text-subtle today
                    // and ui tokens/contrast.test.ts still declares
                    // --text-faint WCAG-exempt, so these pins hold the
                    // floor for the moment that law-sync lands. The old
                    // #2a4543 sat at 1.93 on --bg as a decorative tier
                    // carried over from the midnight base; #6a8b85
                    // clears every asserted ground (5.36 bg / 5.02
                    // surface / 4.55 surface-2 / 4.94 modal composite)
                    // while staying strictly below --text-subtle (ramp
                    // order on --surface-3 still holds). Pinned in
                    // tests/TokenContrastTest.php [S-themes-01 fix1].
                    '--text-faint' => '#6a8b85',
                    '--text-on-accent' => '#001f1a',

                    // Borders — teal-tinted hairlines; boundary law carried by the
                    // contrast twin tests/TokenContrastTest.php [S-themes-22].
                    // Measured on the seven graded grounds, --border sits
                    // 1.02..1.36:1 and --border-strong 1.20..1.60:1 — below WCAG 1.4.11's
                    // 3:1 non-text floor on every ground. phlix-ui paints the
                    // tiers as elevation seams (var(--border) rules,
                    // var(--border-strong) card and menu outlines) while its
                    // src/tokens/contrast.test.ts designates --border* as
                    // decoration; this palette keeps the hairline posture, the
                    // ramp stays strict (subtle < border < strong), and every
                    // sub-floor pair is stated as BOUNDARY_DEBT in the twin —
                    // an owner-gated 3:1 lift of --border-strong reddens that
                    // debt law into positive law the moment it lands.
                    '--border' => '#172c2e',
                    '--border-subtle' => '#0f1f21',
                    '--border-strong' => '#1e3839',

                    // Atmosphere.
                    '--grain-opacity' => '0.035',
                    '--vignette' => 'rgba(0, 0, 0, 0.55)',
                    '--ambient' => 'rgba(0, 229, 192, 0.18)',

                    // Legacy `--color-*` aliases — only the ones the shipped SPA
                    // still reads. colors.css declares each of these as
                    // `var(--modern-token)` inside every theme block, so they
                    // would in principle follow the overrides above through the
                    // cascade; they are set explicitly anyway because that is
                    // one fewer cascade assumption between a plugin author and a
                    // correct render. The full legacy vocabulary is the host
                    // constant \Phlix\Theming\ThemeTokenAllowlist::LEGACY_ALIAS
                    // — 22 names measured at the 2026-10-30 server tip; these 5
                    // are kept, the remaining 17 stay inherited from midnight.
                    // Each literal below is pinned equal to its modern twin by
                    // ArcticJadePluginTest::testLegacyAliasTokensMatchTheirModernTwins,
                    // so a value bump that forgets its alias reddens CI.
                    '--color-bg' => '#040a09',
                    '--color-surface' => '#0b1415',
                    '--color-text' => '#e5f4f1',
                    '--color-text-muted' => '#7eb8b3',
                    '--color-border' => '#172c2e',
                ],
            ],
        ];
    }
}
