import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const source = readFileSync(new URL('../resources/js/echo.js', import.meta.url), 'utf8')
    .replace(/^import .+ from .+;\r?\n/gm, '')
    .replaceAll('import.meta.env', 'env');

function start(env = {}, fails = false) {
    const calls = [];
    const warnings = [];
    const window = {};
    const context = {
        window, env,
        document: { querySelector: () => ({ getAttribute: () => 'csrf-test' }) },
        Pusher: class {},
        Echo: class {
            constructor(options) {
                calls.push(options);
                if (!options.key || fails) throw new Error('Realtime unavailable');
            }
        },
        console: { warn: (...args) => warnings.push(args) },
    };
    vm.runInNewContext(source, context);
    return { window, calls, warnings };
}

test('a release built without realtime settings does not abort shared UI startup', () => {
    const result = start();
    assert.equal(result.window.Echo, undefined);
    assert.equal(result.calls.length, 0);
});

test('a realtime constructor failure cannot abort menus and account controls', () => {
    const result = start({ VITE_REVERB_APP_KEY: 'public-key', VITE_REVERB_HOST: 'example.test' }, true);
    assert.equal(result.window.Echo, undefined);
    assert.equal(result.warnings.length, 1);
});

test('configured realtime preserves transport and authenticated subscription settings', () => {
    const result = start({ VITE_REVERB_APP_KEY: 'public-key', VITE_REVERB_HOST: 'example.test', VITE_REVERB_SCHEME: 'https' });
    assert.ok(result.window.Echo);
    assert.equal(result.calls[0].wsHost, 'example.test');
    assert.equal(result.calls[0].forceTLS, true);
    assert.equal(result.calls[0].auth.headers['X-CSRF-TOKEN'], 'csrf-test');
    assert.equal(result.calls[0].authEndpoint, '/broadcasting/auth');
});
