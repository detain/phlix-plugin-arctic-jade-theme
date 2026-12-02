<?php

declare(strict_types=1);

namespace Phlix\ArcticJade\Tests;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\CoversClass;
use Phlix\ArcticJade\ArcticJadePlugin;
use Phlix\Theming\ThemeTokenAllowlist;

#[CoversClass(ArcticJadePlugin::class)]
final class ArcticJadePluginTest extends TestCase
{
    /**
     * The token names under test are NEVER re-typed here (phlix-themes-023:
     * a hand transcription that matches the host today is drift-prone by
     * construction). `self::tokenAllowlist()` below loads them from the
     * authority itself through the S-themes-13 dev-stub ladder.
     */

    /** Longest accepted token value — the server's MAX_VALUE_LENGTH. */
    private const MAX_VALUE_LENGTH = 128;

    /** Bare colour keywords accepted by the host, compared lowercased. */
    private const HOST_VALUE_KEYWORDS = ['transparent', 'currentcolor'];

    /** `#rgb`, `#rgba`, `#rrggbb`, `#rrggbbaa` — the server's HEX_PATTERN. */
    private const HEX_PATTERN =
        '/^#(?:[0-9A-Fa-f]{3}|[0-9A-Fa-f]{4}|[0-9A-Fa-f]{6}|[0-9A-Fa-f]{8})\z/';

    /** A bare number (`0`, `0.05`, `.5`, `-0.2`) — the server's NUMBER_PATTERN. */
    private const NUMBER_PATTERN = '/^[+-]?(?:[0-9]+(?:\.[0-9]+)?|\.[0-9]+)\z/';

    /** @var list<string>|null Memoised host-authoritative allowlist names. */
    private static ?array $tokenAllowlist = null;

    /** Which door the load came through, for the provenance pin. */
    private static string $tokenAllowlistProvenance = '';

    private ArcticJadePlugin $plugin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->plugin = new ArcticJadePlugin();
    }

    #[Test]
    public function testImplementsLifecycleInterface(): void
    {
        $this->assertInstanceOf(\Phlix\Shared\Plugin\LifecycleInterface::class, $this->plugin);
    }

    #[Test]
    public function testImplementsThemeSourceInterface(): void
    {
        $this->assertInstanceOf(\Phlix\Theming\ThemeSourceInterface::class, $this->plugin);
    }

    #[Test]
    public function testThemeSourceNameReturnsCorrectValue(): void
    {
        $this->assertSame('arctic-jade', $this->plugin->themeSourceName());
        $this->assertSame('arctic-jade', ArcticJadePlugin::SOURCE_NAME);
    }

    #[Test]
    public function testProvidedThemesReturnsExpectedStructure(): void
    {
        $themes = $this->plugin->providedThemes();

        // providedThemes() is typed list<array<array-key, mixed>>; the
        // structural law below is what this test actually pins.
        $this->assertNotEmpty($themes, 'Plugin must provide at least one theme');

        $theme = $themes[0];
        $this->assertSame('arctic-jade', $theme['id']);
        $this->assertSame('Arctic Jade', $theme['name']);
        $this->assertTrue($theme['dark']);
        $this->assertSame('midnight', $theme['extends']);
        $this->assertArrayHasKey('tokens', $theme);
        $this->assertIsArray($theme['tokens']);
    }

    #[Test]
    public function testEveryTokenNameIsOnTheHostAllowlist(): void
    {
        $tokens = $this->tokensOfShippedTheme();
        $allowlist = self::tokenAllowlist();

        foreach ($tokens as $token => $value) {
            $this->assertContains(
                (string) $token,
                $allowlist,
                sprintf(
                    'Token "%s" is not on the host allowlist (loaded via: %s); '
                    . 'ThemeSourceRegistry::register() matches keys against the exact, '
                    . 'case-sensitive set with in_array(..., true), so this name would '
                    . 'hard-fail the whole theme enable.',
                    (string) $token,
                    self::$tokenAllowlistProvenance
                )
            );
        }
    }

    #[Test]
    public function testTheAllowlistIsHostDerivedWithProvenance(): void
    {
        // The transcription cure is only real if the load is honest: the
        // names must come from a named authority door, and what comes out
        // the other side must still look like the host's custom-property
        // vocabulary. (Membership itself is pinned per-token above; the
        // stub-vs-host byte law is pinned inside the load, next door.)
        $allowlist = self::tokenAllowlist();

        $this->assertNotEmpty(
            self::$tokenAllowlistProvenance,
            'The allowlist load must record which authority it used'
        );
        $this->assertContains(
            '--accent',
            $allowlist,
            'Sanity anchor: every host-era allowlist carries --accent; its '
            . 'absence means the resolution loaded the wrong thing entirely.'
        );

        foreach ($allowlist as $name) {
            $this->assertStringStartsWith(
                '--',
                $name,
                'Host token names are CSS custom properties; a name without '
                . 'the -- prefix means the allowlist source is corrupt'
            );
        }
    }

    #[Test]
    public function testAllTokensAreValidCssValues(): void
    {
        $tokens = $this->tokensOfShippedTheme();

        foreach ($tokens as $token => $value) {
            $this->assertIsString($value, "Token {$token} must have a string value");
            $this->assertNotEmpty($value, "Token {$token} must not be empty");
            // Verify NO var() references - all values must be literal CSS values
            $this->assertStringNotContainsString('var(', $value, "Token {$token} must not contain var() references");
            $this->assertStringNotContainsString('url(', $value, "Token {$token} must not contain url() references");
            // The host grammar, not a substring denylist: ThemeTokenValidator
            // fails the ENTIRE enable on any value outside these four narrow
            // productions, so the palette must live inside them. The mirror
            // underneath is the CI fallback; the agreement test binds it to
            // the real validator wherever the host is reachable.
            $this->assertTrue(
                self::hostGrammarAccepts($value),
                sprintf(
                    'Token "%s" value "%s" does not match the host grammar '
                    . '(#hex, rgb()/rgba()/hsl()/hsla() comma/slash-separated numerics, '
                    . 'bare number, transparent, currentColor; <=%d chars).',
                    (string) $token,
                    $value,
                    self::MAX_VALUE_LENGTH
                )
            );
        }
    }

    #[Test]
    public function testGrammarMirrorCarriesTeethOnTheKnownEscapeForms(): void
    {
        // Negative legs pinned against the mirror itself: if the regex is
        // ever loosened, this test reddens before the palette can ship an
        // enable-killing value green (the space-separated rgb() form is the
        // exact value class the weak pre-W-min126 test let through).
        foreach (self::grammarRejections() as $rejected) {
            $this->assertFalse(
                self::hostGrammarAccepts($rejected),
                sprintf('Grammar mirror must reject "%s" exactly as the host does', $rejected)
            );
        }
    }

    #[Test]
    public function testGrammarMirrorAgreesWithTheHostValidatorWhereReachable(): void
    {
        // The value grammar still lives as a local mirror because the host
        // validator is not self-contained (its parse/read paths reference
        // server value classes), so a whole-file stub could not carry the
        // family parity law. What the mirror must never do is drift SILENTLY:
        // wherever the real ThemeTokenValidator is reachable — every estate
        // run, and any server-context checkout — both verdicts are compared
        // value by value, in both directions. On drift this reddens exactly
        // like the table parity pin above.
        $isSafeValue = $this->hostValidatorIsSafeValue();

        if ($isSafeValue === null) {
            $this->markTestSkipped(
                'Host ThemeTokenValidator not reachable from this checkout (isolated CI); '
                . 'the mirror and its known-escape teeth test remain in force here, and '
                . 'estate runs execute this agreement leg every time.'
            );
        }

        $acceptedForms = [
            '#fff',
            '#08070a',
            '#ffffffff',
            'rgb(255, 255, 255)',
            'rgba(120, 190, 255, 0.95)',
            'hsl(180, 50%, 45%)',
            'hsla(180, 50%, 45%, 0.5)',
            '0.05',
            '.5',
            '-0.2',
            'transparent',
            'currentColor',
        ];

        $probes = self::grammarRejections();
        foreach ($this->tokensOfShippedTheme() as $value) {
            if (is_string($value)) {
                $probes[] = $value;
            }
        }
        foreach ($acceptedForms as $accepted) {
            $probes[] = $accepted;
        }

        // Grammar-boundary probes (r1): the fixed accepted/rejected sets above
        // only convict drift that flips a value they ALREADY contain, so the
        // corpus is anchored on the grammar boundaries themselves. The two
        // length probes derive from the mirror's OWN cap constant, which puts
        // a convicting value through the comparison under cap drift in EITHER
        // direction by construction (widened: the MAX_VALUE_LENGTH repeat is
        // too long for the host; narrowed: it becomes the host's boundary the
        // mirror now refuses). The rest sit just outside each accepted window
        // (1- and 2-argument colour functions, 2/5/7-digit hex), catching a
        // loosened argument quantifier or a widened hex alternative.
        foreach (
            [
            str_repeat('0', self::MAX_VALUE_LENGTH),
            str_repeat('0', self::MAX_VALUE_LENGTH - 1),
            'rgb(1,2)',
            'rgb(1)',
            '#ff',
            '#fffff',
            '#fffffff',
            ] as $boundaryProbe
        ) {
            $probes[] = $boundaryProbe;
        }

        foreach ($probes as $probe) {
            $hostVerdict = $isSafeValue($probe);
            $this->assertSame(
                $hostVerdict,
                self::hostGrammarAccepts($probe),
                sprintf(
                    'Grammar mirror and ThemeTokenValidator::isSafeValue() disagree on "%s"',
                    $probe
                )
            );
        }
    }

    #[Test]
    public function testLegacyAliasTokensMatchTheirModernTwins(): void
    {
        // The shipped `--color-*` aliases are explicit literals on purpose
        // (one fewer cascade assumption — see the src comment above them),
        // which means a future palette bump can silently split an alias from
        // its modern twin. This is the CI teeth the review asked for: change
        // `--surface` without `--color-surface` and it reddens here first.
        $tokens = $this->tokensOfShippedTheme();
        $aliasCount = 0;

        foreach ($tokens as $token => $value) {
            $name = (string) $token;

            if (!str_starts_with($name, '--color-')) {
                continue;
            }

            $twin = '--' . substr($name, strlen('--color-'));
            $this->assertArrayHasKey(
                $twin,
                $tokens,
                sprintf('Legacy alias "%s" has no modern twin "%s" in this theme', $name, $twin)
            );
            $this->assertIsString($value, "Token {$name} must have a string value");

            $twinValue = $tokens[$twin];
            $this->assertIsString($twinValue, "Twin {$twin} must have a string value");
            $this->assertSame(
                $twinValue,
                $value,
                sprintf(
                    'Legacy alias "%s" (%s) has split from its modern twin "%s" (%s); '
                    . 'the alias is an explicit literal, so the two must be bumped together.',
                    $name,
                    $value,
                    $twin,
                    $twinValue
                )
            );
            $aliasCount++;
        }

        $this->assertSame(
            5,
            $aliasCount,
            'Theme ships exactly the five --color-* aliases the SPA reads; '
            . 'adding one without its modern twin (or the twin without the alias) '
            . 'breaks the vocabulary the src comment documents.'
        );
    }

    /**
     * The host's token-name allowlist, resolved host-first (S-themes-18).
     *
     * Three doors, in order of authority — the same ladder
     * `tests/bootstrap.php` runs for the contract stubs:
     *
     *  1. an autoloadable `Phlix\Theming\ThemeTokenAllowlist` — a suite run
     *     inside a server checkout; the stub is parity-pinned against the
     *     reflection file name, then the host class answers;
     *  2. a `ThemeTokenAllowlist.php` reachable on disk — the estate-sibling
     *     `phlix-server` clone or this plugin installed under a server's
     *     `var/plugins/` tree. The host file is required directly (so the
     *     NAMES are the host's own) and the dev-stub is comment-stripped
     *     pinned against it — a stale stub fails loud here;
     *  3. this repo's `dev-stubs/ThemeTokenAllowlist.php` — the isolated-CI
     *     door. Honest only because door 2 executes it into shape on every
     *     estate run, the same envelope the family's interface stubs accept.
     *
     * @return list<string>
     */
    private static function tokenAllowlist(): array
    {
        if (self::$tokenAllowlist !== null) {
            return self::$tokenAllowlist;
        }

        $stubFile = dirname(__DIR__) . '/dev-stubs/ThemeTokenAllowlist.php';
        $fqcn = 'Phlix\Theming\ThemeTokenAllowlist';

        if (class_exists($fqcn)) {
            $hostFile = (new \ReflectionClass($fqcn))->getFileName();
            if (is_string($hostFile)) {
                phlixThemeStubAssertParity($stubFile, $hostFile, $fqcn);
            }
            $provenance = 'autoloaded host class';
        } else {
            $diskFile = self::hostThemingFile('ThemeTokenAllowlist.php');

            if ($diskFile !== null) {
                require_once $diskFile;
                phlixThemeStubAssertParity($stubFile, $diskFile, $fqcn);
                $provenance = 'host source at ' . $diskFile;
            } else {
                require_once $stubFile;
                $provenance = 'dev-stub (host not reachable from this checkout)';
            }
        }

        $names = ThemeTokenAllowlist::all();

        self::$tokenAllowlist = $names;
        self::$tokenAllowlistProvenance = $provenance;

        return $names;
    }

    /**
     * A host Theming source file reachable from this checkout, or null.
     * Same candidate shapes as the bootstrap's stub-parity ladder.
     */
    private static function hostThemingFile(string $name): ?string
    {
        $candidates = [
            dirname(__DIR__, 2) . '/phlix-server/src/Theming/' . $name,
            dirname(__DIR__, 4) . '/src/Theming/' . $name,
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * The real `ThemeTokenValidator::isSafeValue()` as a string→bool
     * callable, or null when the host is unreachable (isolated CI).
     *
     * Reflection on a class-string keeps this honest at analysis time: the
     * validator is deliberately NOT stubbed (it is not self-contained, so a
     * code-identical stub is impossible and a subset stub could not carry
     * the family parity law), and phpstan must not be told it exists.
     */
    private function hostValidatorIsSafeValue(): ?callable
    {
        $fqcn = 'Phlix\Theming\ThemeTokenValidator';

        if (!class_exists($fqcn)) {
            $hostFile = self::hostThemingFile('ThemeTokenValidator.php');

            if ($hostFile === null) {
                return null;
            }

            // The host file's imports (InvalidThemeDefinition, TokenTheme)
            // resolve lazily — including it to reach the self-contained
            // isSafeValue() is runtime-safe without the rest of the server.
            require_once $hostFile;
        }

        $method = new \ReflectionMethod($fqcn, 'isSafeValue');

        return static function (string $value) use ($method): bool {
            $verdict = $method->invoke(null, $value);

            if (!is_bool($verdict)) {
                throw new \RuntimeException(
                    'ThemeTokenValidator::isSafeValue() returned a non-boolean verdict'
                );
            }

            return $verdict;
        };
    }

    /**
     * Value forms the host grammar refuses — each one green under the old
     * substring-only test, each one a hard enable-failure in production.
     *
     * @return list<string>
     */
    private static function grammarRejections(): array
    {
        return [
            'rgb(0 229 192 / 12%)',
            '#fff}body{background:url(evil.example)}',
            'var(--bg)',
            'url(x)',
            'calc(1px + 2em)',
            '#12345',
            'rgb(1, 2, 3, 4, 5)',
            str_repeat('0', self::MAX_VALUE_LENGTH + 1),
            'expression(alert(1))',
            'transparent; color: red',
        ];
    }

    /**
     * @return array<array-key, mixed>
     */
    private function tokensOfShippedTheme(): array
    {
        $themes = $this->plugin->providedThemes();
        $theme = $themes[0];
        $tokens = $theme['tokens'];
        $this->assertIsArray($tokens, 'Theme payload must carry a tokens map');

        return $tokens;
    }

    /**
     * Whether a token VALUE satisfies the host grammar.
     *
     * Mirror of `Phlix\Theming\ThemeTokenValidator::isSafeValue()`
     * (phlix-server, src/Theming/ThemeTokenValidator.php) — same four full-
     * string-anchored productions, same \z end anchor (a `$` would accept a
     * trailing newline), same literal-space-only interior whitespace, same
     * 128-char cap, same lowercased keyword set. Kept as a local copy because
     * the validator lives in the server package, not in this plugin's
     * autoload graph; the negative teeth test pins its shape and the
     * agreement test pins it to the host wherever the host is reachable
     * (S-themes-18 — the old silent-drift window is closed).
     */
    private static function hostGrammarAccepts(string $value): bool
    {
        $trimmed = trim($value);

        if ($trimmed === '' || strlen($trimmed) > self::MAX_VALUE_LENGTH) {
            return false;
        }

        if (in_array(strtolower($trimmed), self::HOST_VALUE_KEYWORDS, true)) {
            return true;
        }

        return preg_match(self::HEX_PATTERN, $trimmed) === 1
            || preg_match(self::functionPattern(), $trimmed) === 1
            || preg_match(self::NUMBER_PATTERN, $trimmed) === 1;
    }

    /**
     * The server's FUNCTION_PATTERN assembled from its ARGUMENT production.
     */
    private static function functionPattern(): string
    {
        $argument = '[+-]?(?:[0-9]+(?:\.[0-9]+)?|\.[0-9]+)(?:%|(?i:deg))?';

        return '/^(?i:rgba?|hsla?)\((?:[ ]*)'
            . $argument
            . '(?:(?:[ ]*)[,\/](?:[ ]*)' . $argument . '){2,3}(?:[ ]*)\)\z/';
    }

    #[Test]
    public function testOnEnableDoesNotThrow(): void
    {
        $container = $this->createStub(\Psr\Container\ContainerInterface::class);

        // The contract is the absence of a throw: reaching the next line
        // IS the assertion. addToAssertionCount keeps PHPUnit's risky-test
        // gate satisfied without a tautological assertTrue.
        $this->plugin->onEnable($container);
        $this->addToAssertionCount(1);
    }

    #[Test]
    public function testOnDisableDoesNotThrow(): void
    {
        // No-throw contract, same law as onEnable above.
        $this->plugin->onDisable();
        $this->addToAssertionCount(1);
    }
}
