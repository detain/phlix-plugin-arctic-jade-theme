<?php

/**
 * Test bootstrap for the plugin PHPUnit suite.
 *
 * @copyright 2026 Joe Huss <detain@interserver.net>
 * @license   MIT
 */

declare(strict_types=1);

/**
 * Test bootstrap for the plugin's own PHPUnit suite.
 *
 * A theme plugin's runtime depends on TWO host contracts:
 *
 *  - `Phlix\Shared\Plugin\LifecycleInterface` — published in
 *    `detain/phlix-shared`, so `composer install` normally supplies it.
 *  - `Phlix\Theming\ThemeSourceInterface` — declared by the SERVER, in no
 *    Composer package at all. Nothing but a running Phlix server can supply it.
 *
 * In an installed plugin (`var/plugins/<package-dir>/`) both are on the
 * host's classpath. Tested in isolation from this repo, the second one
 * never is — hence the stubs, each registered only when the real contract is
 * absent, so a run inside a server checkout still exercises the real thing.
 *
 * S-themes-13 family law: this bootstrap and both `dev-stubs/*.php` files
 * are byte-identical across every theme plugin repo. Whenever the real host
 * contract IS available — Composer-supplied `phlix-shared`, a server
 * checkout, or a sibling `phlix-server` clone — the comment-stripped parity
 * check at the bottom of this file pins the stub against it and fails loud
 * on drift, so a host contract change cannot leave sibling suites green
 * against a stale copy.
 */

// phpcs:disable PSR1.Files.SideEffects
// A test bootstrap is definition plus wiring by design: the parity-law
// helpers below are declared here and applied at load time. The alternative
// (side effects only) would mean re-deriving the helpers at each of the
// three call sites, which the family cannot pin across repos.
require __DIR__ . '/../vendor/autoload.php';

/**
 * Executable code of a contract file with comments stripped and whitespace
 * normalized.
 *
 * Two contract files match under this transform exactly when their code is
 * identical — the family's precise meaning of "byte-compatible" stubs: the
 * prose may diverge (stub preamble vs host commentary), the code may not.
 *
 * @param string $file Path to a PHP file declaring one host contract.
 *
 * @return string The normalized code, or '' when the file cannot be read.
 */
function phlixThemeStubNormalizedCode(string $file): string
{
    if (!is_file($file)) {
        return '';
    }
    $out = '';
    foreach (token_get_all((string) file_get_contents($file)) as $token) {
        if (is_array($token)) {
            if ($token[0] === T_COMMENT || $token[0] === T_DOC_COMMENT) {
                continue;
            }
            $out .= $token[0] === T_WHITESPACE ? ' ' : $token[1];
        } else {
            $out .= $token;
        }
    }
    $out = (string) preg_replace('/\s+/', ' ', $out);
    return trim((string) preg_replace('/\s*([();,])\s*/', '$1', $out));
}

/**
 * Fail loud when a dev-stub is no longer comment-stripped-identical to the
 * real host contract it stands in for.
 *
 * @param string $stubFile  Path to this repo's dev-stub copy.
 * @param string $hostFile  Path to the authoritative host definition.
 * @param string $fqcn      Contract name for the error message.
 *
 * @return void
 */
function phlixThemeStubAssertParity(
    string $stubFile,
    string $hostFile,
    string $fqcn
): void {
    $stubCode = phlixThemeStubNormalizedCode($stubFile);
    $hostCode = phlixThemeStubNormalizedCode($hostFile);
    if ($stubCode === '' || $hostCode === '') {
        // Unreadable file: nothing was pinned, but this is the only place
        // silence is honest — report it rather than pretend a pass.
        fwrite(
            STDERR,
            "phlix dev-stub law: could not read '$stubFile' or "
                . "'$hostFile'; parity check skipped.\n"
        );
        return;
    }
    if ($stubCode !== $hostCode) {
        throw new RuntimeException(
            "Dev-stub drift: $stubFile is no longer byte-compatible "
                . "(comments stripped) with the host contract $fqcn in "
                . "$hostFile. Re-port the stub from the host definition "
                . 'and re-sync every theme plugin repo in the family '
                . '(S-themes-13 law).'
        );
    }
}

$phlixThemeStubDir = dirname(__DIR__) . '/dev-stubs';

if (interface_exists(\Phlix\Shared\Plugin\LifecycleInterface::class)) {
    $phlixThemeHostFile = (new ReflectionClass(
        \Phlix\Shared\Plugin\LifecycleInterface::class
    ))->getFileName();
    if (is_string($phlixThemeHostFile)) {
        phlixThemeStubAssertParity(
            $phlixThemeStubDir . '/LifecycleInterface.php',
            $phlixThemeHostFile,
            'Phlix\Shared\Plugin\LifecycleInterface'
        );
    }
} else {
    require $phlixThemeStubDir . '/LifecycleInterface.php';
}

if (interface_exists(\Phlix\Theming\ThemeSourceInterface::class)) {
    $phlixThemeHostFile = (new ReflectionClass(
        \Phlix\Theming\ThemeSourceInterface::class
    ))->getFileName();
    if (is_string($phlixThemeHostFile)) {
        phlixThemeStubAssertParity(
            $phlixThemeStubDir . '/ThemeSourceInterface.php',
            $phlixThemeHostFile,
            'Phlix\Theming\ThemeSourceInterface'
        );
    }
} else {
    require $phlixThemeStubDir . '/ThemeSourceInterface.php';
    // The server contract is not autoloadable from a plugin's own vendor.
    // When a host definition is reachable on disk — a sibling
    // `phlix-server` checkout (estate layout) or this plugin installed
    // under a server's `var/plugins/` tree — pin the stub against it.
    $phlixThemeHostCandidates = [
        dirname(__DIR__, 2) . '/phlix-server/src/Theming/ThemeSourceInterface.php',
        dirname(__DIR__, 4) . '/src/Theming/ThemeSourceInterface.php',
    ];
    foreach ($phlixThemeHostCandidates as $phlixThemeCandidate) {
        if (is_file($phlixThemeCandidate)) {
            phlixThemeStubAssertParity(
                $phlixThemeStubDir . '/ThemeSourceInterface.php',
                $phlixThemeCandidate,
                'Phlix\Theming\ThemeSourceInterface'
            );
            break;
        }
    }
}
