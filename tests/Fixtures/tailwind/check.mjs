/*
 * Tailwind CLI smoke check for the package stylesheet.
 *
 * Builds two fixtures with the local @tailwindcss/cli:
 *   1. input.css           — imports tailwindcss, then ui.css, then scans a probe.
 *      Expects token utilities (bg-ui-primary) and package component rules.
 *   2. input-no-source.css — imports tailwindcss with source(none), then ui.css.
 *      Proves the token-driven component rules survive even when the host
 *      scanner sees nothing.
 */

import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { mkdirSync, readFileSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const here = dirname(fileURLToPath(import.meta.url));
const root = resolve(here, '../../..');
const outDir = resolve(root, 'build/tailwind');

const cli = resolve(root, 'node_modules/@tailwindcss/cli/dist/index.mjs');

function build(input, output) {
    const result = spawnSync(
        process.execPath,
        [cli, '-i', input, '-o', output],
        { cwd: root, encoding: 'utf8' },
    );

    if (result.status !== 0) {
        throw new Error(`Tailwind build failed for ${input}\n${result.stderr || result.stdout}`);
    }

    return readFileSync(output, 'utf8');
}

mkdirSync(outDir, { recursive: true });

const withSource = build(resolve(here, 'input.css'), resolve(outDir, 'with-source.css'));

assert.match(withSource, /\.bg-ui-primary\b/, 'bg-ui-primary should be emitted with a source');
assert.match(withSource, /\.text-ui-primary-foreground\b/, 'text-ui-primary-foreground should be emitted');
assert.match(withSource, /\.inline-flex\b/, 'inline-flex should be emitted');
assert.match(withSource, /ui-focus-ring/, 'component rules from ui.css should be emitted');

const noSource = build(resolve(here, 'input-no-source.css'), resolve(outDir, 'no-source.css'));

assert.match(noSource, /ui-focus-ring/, 'component rules should survive without a source');
assert.match(noSource, /--ui-primary:/, 'token declarations should survive without a source');

console.log('with-source:    bg-ui-primary emitted:', /\.bg-ui-primary\b/.test(withSource));
console.log('with-source:    inline-flex emitted:   ', /\.inline-flex\b/.test(withSource));
console.log('no-source:      ui-focus-ring emitted: ', /ui-focus-ring/.test(noSource));
console.log('no-source:      bg-ui-primary emitted: ', /\.bg-ui-primary\b/.test(noSource));
console.log('css:check passed');
