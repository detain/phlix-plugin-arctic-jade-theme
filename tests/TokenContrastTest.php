<?php

declare(strict_types=1);

namespace Phlix\ArcticJade\Tests;

use Phlix\ArcticJade\ArcticJadePlugin;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * Contrast contract law for the shipped token palette.
 *
 * This file is the unified family template [S-themes-08]: one canonical law
 * set instantiated identically across all eleven theme repos (with each
 * repo's own palette and review-lineage extras appended below). The former
 * "ported from the family reference" provenance cohort comments were untrue —
 * each file had in fact drifted into four faint-law generations and two ring
 * shapes — so the truth is stated instead: the templates below ARE the family
 * law, generated from the arctic-shape canonical body per the plan.
 *
 * The token contract assigns each role a WCAG floor, measured on the grounds
 * it is actually painted on:
 *
 *  - `--accent-text` is the accent color AS foreground text/icon — it must
 *    reach AA (>= 4.5:1) on every ground. The ink-on-fill role is
 *    `--text-on-accent`, pinned against `--accent`.
 *  - `--text-subtle` carries form placeholders and hints (ui Input.vue
 *    `::placeholder`, Combobox, CommandPalette, labels/metadata) — body-text
 *    tier, so it must reach AA (>= 4.5:1) on every ground too.
 *  - `--text-faint` is the dimmest hint/placeholder tier; it is AA-bound and
 *    asserted against the full graded+composited ground set, and it must stay
 *    strictly dimmer than `--text-subtle` or the tiers collapse into one.
 *    Where this palette's faint ink does not clear AA raw on a ground in the
 *    set, the pair is listed in STATED_NOT_PINNED below. The listing is never
 *    a claim that nothing renders it: a row is either a ground the ui does
 *    not paint that ink on, or the PAINTED command-palette placeholder pair
 *    (--text-faint on --surface-2, rendered by phlix-ui
 *    src/components/CommandPalette.vue) carried knowingly sub-AA at an
 *    owner-frozen value pending the owner-side token lift. Either class pins
 *    its measured sub-floor ratio as an exclusion, so a future value lift
 *    that makes it pass REDDENS the exclusion test and forces the carve-out
 *    to be retired instead of silently kept.
 *  - The body ramp (`--text`, `--text-muted`) and the accent ramp used as
 *    foreground (`--accent`, `--accent-hover`, `--accent-active`) hold AA on
 *    every shipped ground — every ink the theme itself ships, asserted as
 *    luminance math rather than transcribed ratios.
 *  - `--accent-ring` is the sole desktop focus cue (the ui paints it as
 *    `box-shadow: 0 0 0 Npx var(--accent-ring)` after `outline: none`).
 *    Composited on every ground it is painted on, it must reach the 3:1 WCAG
 *    1.4.11 non-text minimum against its own ground; the full adjacency
 *    matrix below binds it against every adjacent ground.
 *
 * Boundary roles carry their own law [S-themes-22]. WCAG 1.4.11 asks 3:1
 * for UI-component boundaries, but phlix-ui src/tokens/contrast.test.ts
 * designates `--border*` decorative and grades no boundary ratio — this
 * twin carries the duty. Every sub-3:1 pair of `--border` /
 * `--border-strong` against the seven grounds is pinned MEASURED in
 * BOUNDARY_DEBT below: the hairline posture is stated debt, tripwired to
 * 0.02 like the text carve-outs above, so an owner-ruled value lift that
 * clears 3:1 REDDENS the debt law and retires the row into positive law
 * instead of letting the carve-out outlive its reason. Boundary pairs that
 * do clear 3:1 (a high-contrast variant's tiers, where the palette ships
 * one) bind as positive law through the same test. `--border-subtle` is
 * inner-separator decoration: excluded from the ratio law, pinned by the
 * luminance-ramp law (subtle < border < strong) so the tiers never
 * collapse into one another.
 *
 * The seven grounds are the raw elevation stack (--bg, --surface,
 * --surface-2, --surface-3), the two glass layers composited source-over the
 * page background (a raw token hex is not what the eye sees — the browser
 * composites `--surface-glass` and `--surface-glass-strong` over `--bg`), and
 * the input fill: `--surface` at 80% alpha composited over the page
 * background, the translucent auth/overlay control surface.
 *
 * Third authorities, named for reconciliation [S-themes-08]: the CSS-side
 * contract lives in phlix-tokens src/css/colors.css and the web-side twin of
 * these laws lives in phlix-ui src/tokens/contrast.test.ts — this file is the
 * PHP-side reconciliation twin; a law moved here should move there too.

 * Values are parsed from providedThemes() so the law follows the palette;
 * it is not a duplicated constant table. The WCAG 1.4.3 math is recomputed
 * here from the hexes themselves — no external fixture to drift.
 */
#[CoversClass(ArcticJadePlugin::class)]
final class TokenContrastTest extends TestCase
{
    /** WCAG 1.4.3 AA floor for normal-size text. */
    private const AA_TEXT_RATIO = 4.5;

    /** WCAG 1.4.11 floor for the focus-indicator boundary against its ground. */
    private const NON_TEXT_RATIO = 3.0;

    /** The ui paints the translucent input at this alpha over its backdrop. */
    private const INPUT_SURFACE_ALPHA = 0.8;

    /**
     * Raw shipped token counts per theme id — the payload census.
     *
     * @var array<string, int>
     */
    private const TOKEN_COUNTS = [
        'arctic-jade' => 28,
    ];

    /**
     * theme id => ground => ink => measured ratio. Every pair here is a
     * documented, pinned, DELIBERATE gap: the ink does not clear AA raw on
     * that ground at the shipped values. These rows are NOT all unreachable
     * pairs: the command-palette placeholder ink (--text-faint on
     * --surface-2) IS painted today by phlix-ui
     * src/components/CommandPalette.vue and is carried here KNOWINGLY
     * SUB-AA at an owner-frozen value — debt pending the owner-side token
     * lift, marked inline where a palette ships it. The remaining rows are
     * grounds the ui does not paint that ink on.
     * testStatedNotPinnedExclusionsRemainBelowTheFloor reddens the moment
     * the arithmetic changes so the carve-out must be re-decided.
     *
     * @var array<string, array<string, array<string, float>>>
     */
    private const STATED_NOT_PINNED = [
        'arctic-jade' => [
            '--surface-3' => ['--text-faint' => 4.02],
        ],
    ];

    /** Inks swept against every ground by the body-ink law. */
    private const BODY_AND_ACCENT_INKS = ['--text', '--text-muted', '--accent', '--accent-hover', '--accent-active'];

    /**
     * Boundary roles swept against every ground by the boundary law.
     */
    private const BOUNDARY_ROLES = ['--border', '--border-strong'];

    /**
     * theme id => ground => boundary role => measured ratio. Every pair
     * here is the shipped hairline posture: a deliberate, documented gap
     * below the WCAG 1.4.11 non-text floor, pending the owner ruling on a
     * `--border-strong` lift [S-themes-22]. Rows are measured from the
     * shipped hexes and tripwired; a lift that clears 3:1 reddens the
     * boundary law and forces each row's retirement into positive law.
     *
     * @var array<string, array<string, array<string, float>>>
     */
    private const BOUNDARY_DEBT = [
        'arctic-jade' => [
            '--bg' => ['--border' => 1.36, '--border-strong' => 1.60],
            '--surface' => ['--border' => 1.28, '--border-strong' => 1.49],
            '--surface-2' => ['--border' => 1.16, '--border-strong' => 1.35],
            '--surface-3' => ['--border' => 1.02, '--border-strong' => 1.20],
            '--surface-glass on --bg' => ['--border' => 1.32, '--border-strong' => 1.54],
            '--surface-glass-strong on --bg' => ['--border' => 1.36, '--border-strong' => 1.60],
            'input fill on --bg' => ['--border' => 1.30, '--border-strong' => 1.52],
        ],
    ];


    #[Test]
    public function testTheShippedTokenCountsAreExactlyWhatThePayloadShips(): void
    {
        $raw = [];
        foreach ((new ArcticJadePlugin())->providedThemes() as $theme) {
            $id = $theme['id'] ?? null;
            $this->assertIsString($id);
            $tokens = $theme['tokens'] ?? null;
            $this->assertIsArray($tokens);
            $this->assertArrayHasKey($id, self::TOKEN_COUNTS);
            $this->assertCount(
                self::TOKEN_COUNTS[$id],
                $tokens,
                sprintf('Theme %s shipped a different raw token count', $id)
            );
            $raw[$id] = true;
        }

        $this->assertCount(count(self::TOKEN_COUNTS), $raw);
    }

    #[Test]
    public function testAccentTextMeetsAaAsForegroundOnEveryGround(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            $ink = $tokens['--accent-text'];
            foreach ($this->grounds($tokens) as $name => $ground) {
                $ratio = $this->contrastRatio($ink, $ground);
                $this->assertGreaterThanOrEqual(
                    self::AA_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        'Theme %s: --accent-text %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                        $id,
                        $ink,
                        $name,
                        $ground,
                        $ratio
                    )
                );
            }
        }
    }

    #[Test]
    public function testTextSubtleMeetsAaAsBodyTierOnEveryGround(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            $ink = $tokens['--text-subtle'];
            foreach ($this->grounds($tokens) as $name => $ground) {
                if ($this->isStatedNotPinned($id, $name, '--text-subtle')) {
                    continue;
                }

                $ratio = $this->contrastRatio($ink, $ground);
                $this->assertGreaterThanOrEqual(
                    self::AA_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        'Theme %s: --text-subtle %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                        $id,
                        $ink,
                        $name,
                        $ground,
                        $ratio
                    )
                );
            }
        }
    }

    #[Test]
    public function testTextFaintMeetsAaOnEveryGradedAndCompositedGround(): void
    {
        // The unified faint law [S-themes-08]: hint/placeholder ink is
        // AA-bound against the full graded+composited ground set; skipped
        // rows sit in STATED_NOT_PINNED — never-painted grounds, or the
        // painted placeholder pair held knowingly sub-AA at frozen values.
        foreach ($this->themeTokens() as $id => $tokens) {
            $ink = $tokens['--text-faint'];
            foreach ($this->grounds($tokens) as $name => $ground) {
                if ($this->isStatedNotPinned($id, $name, '--text-faint')) {
                    continue;
                }

                $ratio = $this->contrastRatio($ink, $ground);
                $this->assertGreaterThanOrEqual(
                    self::AA_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        'Theme %s: --text-faint %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                        $id,
                        $ink,
                        $name,
                        $ground,
                        $ratio
                    )
                );
            }
        }
    }

    #[Test]
    public function testTextFaintStaysStrictlyDimmerThanSubtleOnEveryGround(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            foreach ($this->grounds($tokens) as $name => $ground) {
                $faint = $this->contrastRatio($tokens['--text-faint'], $ground);
                $subtle = $this->contrastRatio($tokens['--text-subtle'], $ground);
                $this->assertLessThan(
                    $subtle,
                    $faint,
                    sprintf(
                        'Theme %s: --text-faint must stay strictly less prominent than --text-subtle on %s — the cure'
                            . ' must lift, not flatten',
                        $id,
                        $name
                    )
                );
            }
        }
    }

    #[Test]
    public function testTextOnAccentMeetsAaAsInkOnTheAccentFill(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            $ink = $tokens['--text-on-accent'];
            $fill = $tokens['--accent'];
            $ratio = $this->contrastRatio($ink, $fill);
            $this->assertGreaterThanOrEqual(
                self::AA_TEXT_RATIO,
                $ratio,
                sprintf(
                    'Theme %s: --text-on-accent %s on --accent fill %s is %.2f:1 — below the 4.5:1 AA floor',
                    $id,
                    $ink,
                    $fill,
                    $ratio
                )
            );
        }
    }

    #[Test]
    public function testBodyAndAccentInksMeetAaOnEveryGround(): void
    {
        // Completes the contrast law beyond the role-swap trio: every ink the
        // theme itself ships must clear AA text on every ground it is painted
        // on — the whole contrast table asserted as luminance math rather
        // than transcribed ratios. --text-faint's own AA law lives in the
        // dedicated faint test above: it is hint/placeholder ink the ui
        // paints, not a decorative tier.
        foreach ($this->themeTokens() as $id => $tokens) {
            foreach ($this->grounds($tokens) as $name => $ground) {
                foreach (self::BODY_AND_ACCENT_INKS as $inkKey) {
                    if ($this->isStatedNotPinned($id, $name, $inkKey)) {
                        continue;
                    }

                    $ink = $tokens[$inkKey];
                    $ratio = $this->contrastRatio($ink, $ground);
                    $this->assertGreaterThanOrEqual(
                        self::AA_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            'Theme %s: %s %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                            $id,
                            $inkKey,
                            $ink,
                            $name,
                            $ground,
                            $ratio
                        )
                    );
                }
            }
        }
    }

    #[Test]
    public function testStatedNotPinnedExclusionsRemainBelowTheFloor(): void
    {
        // Anti-vacuity guard [S-themes-08]: every carved-out pair must still
        // measure below the AA floor AND still match the documented ratio.
        // A value lift that would make the pair pass must go through this
        // test failing, forcing the exclusion to be deleted and the pair
        // bound as law — carve-outs cannot quietly outlive their reason.
        foreach (self::STATED_NOT_PINNED as $id => $byGround) {
            $tokens = $this->themeTokens()[$id];
            foreach ($byGround as $name => $byInk) {
                foreach ($byInk as $inkKey => $documentedRatio) {
                    $ground = $this->grounds($tokens)[$name];
                    $ratio = $this->contrastRatio($tokens[$inkKey], $ground);
                    $this->assertLessThan(
                        self::AA_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            'Theme %s: the stated-not-pinned exclusion %s on %s now measures'
                            . ' %.2f:1 — it clears AA, so bind it as law and delete the carve-out',
                            $id,
                            $inkKey,
                            $name,
                            $ratio
                        )
                    );
                    $this->assertEqualsWithDelta(
                        $documentedRatio,
                        $ratio,
                        0.02,
                        sprintf(
                            'Theme %s: the documented ratio for %s on %s drifted from %.2f',
                            $id,
                            $inkKey,
                            $name,
                            $documentedRatio
                        )
                    );
                }
            }
        }
    }

    #[Test]
    public function testAccentRingMeetsNonTextMinimumOnEveryPaintedGround(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            $ring = $this->parseRgba($tokens['--accent-ring']);
            foreach ($this->grounds($tokens) as $name => $ground) {
                $painted = $this->toHex($this->compositeOver($ring, $this->parseHex($ground)));
                $ratio = $this->contrastRatio($painted, $ground);
                $this->assertGreaterThanOrEqual(
                    self::NON_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        'Theme %s: --accent-ring %s painted on %s composites to %s — %.2f:1 against its ground is'
                            . ' below the 3:1 non-text floor',
                        $id,
                        $tokens['--accent-ring'],
                        $name,
                        $painted,
                        $ratio
                    )
                );
            }
        }
    }

    #[Test]
    public function testAccentRingMeetsNonTextMinimumUnderEveryAdjacency(): void
    {
        // The full adjacency matrix [S-themes-08]: the focus cue can be
        // painted on any ground while its neighbour is any other ground, so
        // every painted state must clear the 3:1 non-text floor against
        // every adjacent ground — composited, as painted.
        foreach ($this->themeTokens() as $id => $tokens) {
            $ring = $this->parseRgba($tokens['--accent-ring']);
            $rgb = [];
            foreach ($this->grounds($tokens) as $name => $hex) {
                $rgb[$name] = $this->parseHex($hex);
            }

            foreach ($rgb as $name => $ground) {
                $painted = $this->compositeOver($ring, $ground);
                foreach ($rgb as $adjacentName => $adjacent) {
                    $ratio = $this->contrastRatioRgb($painted, $adjacent);
                    $this->assertGreaterThanOrEqual(
                        self::NON_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            'Theme %s: --accent-ring %s painted on %s is %.2f:1 against adjacent %s — below the 3:1'
                                . ' non-text floor',
                            $id,
                            $tokens['--accent-ring'],
                            $name,
                            $ratio,
                            $adjacentName
                        )
                    );
                }
            }
        }
    }

    #[Test]
    public function testBorderRolesMeetNonTextContrastUnlessStatedAsHairlineDebt(): void
    {
        // Boundary law [S-themes-22]: the 3:1 non-text floor either holds
        // or the pair is pinned as stated hairline debt. Both branches
        // assert, so the law cannot go vacuous if a palette re-ramps.
        foreach ($this->themeTokens() as $id => $tokens) {
            foreach ($this->grounds($tokens) as $name => $ground) {
                foreach (self::BOUNDARY_ROLES as $role) {
                    $ratio = $this->contrastRatio($tokens[$role], $ground);
                    $documented = self::BOUNDARY_DEBT[$id][$name][$role] ?? null;
                    if ($documented !== null) {
                        $this->assertLessThan(
                            self::NON_TEXT_RATIO,
                            $ratio,
                            sprintf(
                                'Theme %s: the stated hairline debt %s on %s now measures'
                                . ' %.2f:1 — it clears the 3:1 non-text floor, so delete the'
                                . ' BOUNDARY_DEBT row and let the positive law bind',
                                $id,
                                $role,
                                $name,
                                $ratio
                            )
                        );
                        $this->assertEqualsWithDelta(
                            $documented,
                            $ratio,
                            0.02,
                            sprintf(
                                'Theme %s: the documented hairline ratio for %s on %s drifted from %.2f',
                                $id,
                                $role,
                                $name,
                                $documented
                            )
                        );

                        continue;
                    }

                    $this->assertGreaterThanOrEqual(
                        self::NON_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            'Theme %s: %s %s on %s (%s) is %.2f:1 — below '
                            . 'the 3:1 non-text floor and not stated as debt',
                            $id,
                            $role,
                            $tokens[$role],
                            $name,
                            $ground,
                            $ratio
                        )
                    );
                }
            }
        }
    }

    #[Test]
    public function testTheBorderTiersFormAStrictLuminanceRamp(): void
    {
        // Tier-collapse guard: a re-ramp that dims --border-strong below
        // --border, or --border below --border-subtle, silences the
        // emphasis scale, so the ORDER is law even while the ratios are
        // stated debt [S-themes-22].
        foreach ($this->themeTokens() as $id => $tokens) {
            $subtle = $this->relativeLuminance($this->parseHex($tokens['--border-subtle']));
            $border = $this->relativeLuminance($this->parseHex($tokens['--border']));
            $strong = $this->relativeLuminance($this->parseHex($tokens['--border-strong']));
            $this->assertLessThan(
                $border,
                $subtle,
                sprintf(
                    'Theme %s: --border-subtle %s is not dimmer than --border %s',
                    $id,
                    $tokens['--border-subtle'],
                    $tokens['--border']
                )
            );
            $this->assertLessThan(
                $strong,
                $border,
                sprintf(
                    'Theme %s: --border %s is not dimmer than --border-strong %s',
                    $id,
                    $tokens['--border'],
                    $tokens['--border-strong']
                )
            );
        }
    }

    #[Test]
    public function testColorBorderMirrorsTheBorderRole(): void
    {
        // The legacy --color-border alias must keep carrying the live
        // hairline hex, so any host still reading the old name gets the
        // exact value the boundary law grades [S-themes-22].
        foreach ($this->themeTokens() as $id => $tokens) {
            $this->assertSame(
                $tokens['--border'],
                $tokens['--color-border'],
                sprintf(
                    'Theme %s: --color-border %s no longer mirrors --border %s',
                    $id,
                    $tokens['--color-border'],
                    $tokens['--border']
                )
            );
        }
    }

    /**
     * Effective tokens per theme id: the raw payload with its in-payload
     * extends chain merged (later themes override their base).
     *
     * @return array<string, array<string, string>>
     */
    private function themeTokens(): array
    {
        $raw = [];
        $parents = [];
        foreach ((new ArcticJadePlugin())->providedThemes() as $theme) {
            $id = $theme['id'] ?? null;
            $this->assertIsString($id);
            $tokens = $theme['tokens'] ?? null;
            $this->assertIsArray($tokens);
            $clean = [];
            foreach ($tokens as $key => $value) {
                $this->assertIsString($key);
                $this->assertIsString($value);
                $clean[$key] = $value;
            }

            $raw[$id] = $clean;
            $extends = $theme['extends'] ?? null;
            if ($extends !== null) {
                $this->assertIsString($extends);
            }

            $parents[$id] = $extends;
        }

        $effective = [];
        foreach ($raw as $id => $tokens) {
            $parent = $parents[$id];
            if ($parent !== null && isset($raw[$parent])) {
                $tokens = array_merge($raw[$parent], $tokens);
            }

            $effective[$id] = $tokens;
        }

        return $effective;
    }

    /**
     * The seven grounds a token's ratio is measured against, as hex: the raw
     * elevation stack, both glass layers source-over the page background, and
     * the 80% input fill over the page background. Translucent layers are
     * composited exactly as the browser paints them.
     *
     * @param array<string, string> $tokens
     * @return array<string, string>
     */
    private function grounds(array $tokens): array
    {
        $bg = $this->parseHex($tokens['--bg']);
        $surface = $this->parseHex($tokens['--surface']);

        return [
            '--bg' => $tokens['--bg'],
            '--surface' => $tokens['--surface'],
            '--surface-2' => $tokens['--surface-2'],
            '--surface-3' => $tokens['--surface-3'],
            '--surface-glass on --bg' => $this->toHex(
                $this->compositeOver($this->parseRgba($tokens['--surface-glass']), $bg)
            ),
            '--surface-glass-strong on --bg' => $this->toHex(
                $this->compositeOver($this->parseRgba($tokens['--surface-glass-strong']), $bg)
            ),
            'input fill on --bg' => $this->toHex(
                $this->compositeOver([$surface[0], $surface[1], $surface[2], self::INPUT_SURFACE_ALPHA], $bg)
            ),
        ];
    }

    private function isStatedNotPinned(string $id, string $ground, string $inkKey): bool
    {
        return isset(self::STATED_NOT_PINNED[$id][$ground][$inkKey]);
    }

    /**
     * @param array{int, int, int} $rgb
     */
    private function relativeLuminance(array $rgb): float
    {
        $channels = [];
        foreach ($rgb as $channel) {
            $srgb = $channel / 255;
            $channels[] = $srgb <= 0.04045
                ? $srgb / 12.92
                : ((($srgb + 0.055) / 1.055) ** 2.4);
        }

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }

    private function contrastRatio(string $hexA, string $hexB): float
    {
        return $this->contrastRatioRgb($this->parseHex($hexA), $this->parseHex($hexB));
    }

    /**
     * @param array{int, int, int} $rgbA
     * @param array{int, int, int} $rgbB
     */
    private function contrastRatioRgb(array $rgbA, array $rgbB): float
    {
        $luminanceA = $this->relativeLuminance($rgbA);
        $luminanceB = $this->relativeLuminance($rgbB);
        $brighter = max($luminanceA, $luminanceB);
        $darker = min($luminanceA, $luminanceB);

        return ($brighter + 0.05) / ($darker + 0.05);
    }

    /**
     * source-over composite of an rgba layer onto an opaque ground.
     *
     * @param array{int, int, int, float} $rgba
     * @param array{int, int, int} $ground
     * @return array{int, int, int}
     */
    private function compositeOver(array $rgba, array $ground): array
    {
        $out = [];
        for ($i = 0; $i < 3; $i++) {
            $out[] = (int) round($rgba[3] * $rgba[$i] + (1 - $rgba[3]) * $ground[$i]);
        }

        /** @var array{int, int, int} $out */
        return $out;
    }

    /**
     * @return array{int, int, int, float}
     */
    private function parseRgba(string $value): array
    {
        $matches = [];
        if (preg_match('/^rgba\((\d{1,3}), (\d{1,3}), (\d{1,3}), (0?\.\d+|1|0)\)$/', $value, $matches) !== 1) {
            throw new RuntimeException("Contrast law expects literal rgba(r, g, b, a), got '$value'");
        }

        return [(int) $matches[1], (int) $matches[2], (int) $matches[3], (float) $matches[4]];
    }

    /**
     * @param array{int, int, int} $rgb
     */
    private function toHex(array $rgb): string
    {
        return sprintf('#%02x%02x%02x', $rgb[0], $rgb[1], $rgb[2]);
    }

    /**
     * @return array{int, int, int}
     */
    private function parseHex(string $hex): array
    {
        $matches = [];
        if (preg_match('/^#([0-9a-fA-F]{2})([0-9a-fA-F]{2})([0-9a-fA-F]{2})$/', $hex, $matches) !== 1) {
            throw new RuntimeException("Contrast law expects literal #rrggbb, got '$hex'");
        }

        return [(int) hexdec($matches[1]), (int) hexdec($matches[2]), (int) hexdec($matches[3])];
    }
}
