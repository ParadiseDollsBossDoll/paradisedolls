import test from 'node:test';
import assert from 'node:assert/strict';
import { initHomepageMotion } from '../resources/js/homepage-motion.js';

function fixture({ reduced = false, mobile = false } = {}) {
    const listeners = new Map();
    const media = { matches: reduced, addEventListener: (_, fn) => listeners.set('preference', fn), removeEventListener: () => {} };
    const targets = Array.from({ length: 8 }, (_, index) => ({
        dataset: { homeMotion: 'stack', homeOrder: String(index) },
        calls: [],
        contains: (node) => node === index,
        animate(frames, options) {
            const animation = { canceled: false, cancel() { this.canceled = true; }, addEventListener() {} };
            this.calls.push({ frames, options, animation });
            return animation;
        },
    }));
    const root = {
        ownerDocument: { activeElement: null },
        querySelectorAll: () => targets,
        addEventListener: (name, fn) => listeners.set(name, fn),
        removeEventListener: () => {},
    };
    let observer;
    const view = {
        matchMedia: (query) => query.includes('reduced-motion') ? media : { matches: mobile },
        IntersectionObserver: class {
            observed = new Set();
            constructor(callback, options) {
                this.callback = (entries) => callback(entries.map((entry) => ({ intersectionRatio: 1, ...entry })));
                this.options = options;
                observer = this;
            }
            observe(target) { this.observed.add(target); }
            unobserve(target) { this.observed.delete(target); }
            disconnect() { this.observed.clear(); }
        },
    };
    return { root, view, targets, listeners, media, observer: () => observer };
}

test('scroll entries animate once, with bounded stagger and no permanent style changes', () => {
    const f = fixture();
    initHomepageMotion(f.root, f.view);
    const observer = f.observer();
    observer.callback([{ target: f.targets[0], isIntersecting: false }]);
    assert.equal(f.targets[0].calls.length, 0);
    const entries = f.targets.map((target) => ({ target, isIntersecting: true }));
    observer.callback(entries);
    observer.callback(entries);
    assert.ok(f.targets.every((target) => target.calls.length === 1));
    assert.ok(f.targets[1].calls[0].options.delay > f.targets[0].calls[0].options.delay);
    assert.ok(f.targets[7].calls[0].options.delay <= 440);
    assert.equal(f.targets[0].calls[0].options.fill, 'backwards');
    assert.equal(observer.observed.size, 0);
    assert.equal(f.targets[0].style, undefined);
});

test('reduced motion or unavailable APIs leave content untouched', () => {
    const f = fixture({ reduced: true });
    initHomepageMotion(f.root, f.view);
    assert.equal(f.observer(), undefined);
    initHomepageMotion(f.root, {});
    initHomepageMotion(null, f.view);
    assert.ok(f.targets.every((target) => target.calls.length === 0));
});

test('a barely visible card waits until enough of it has entered the inset viewport', () => {
    const f = fixture();
    initHomepageMotion(f.root, f.view);
    const observer = f.observer();
    const target = f.targets[0];
    observer.callback([{ target, isIntersecting: true, intersectionRatio: 0.01 }]);
    assert.equal(target.calls.length, 0);
    assert.ok(observer.observed.has(target));
    observer.callback([{ target, isIntersecting: true, intersectionRatio: 0.25 }]);
    assert.equal(target.calls.length, 1);
    assert.match(observer.options.rootMargin, /-\d+px/);
});

test('switching to reduced motion cancels active effects and stops future reveals', () => {
    const f = fixture();
    initHomepageMotion(f.root, f.view);
    f.observer().callback([{ target: f.targets[0], isIntersecting: true }]);
    f.media.matches = true;
    f.listeners.get('preference')({ matches: true });
    assert.equal(f.targets[0].calls[0].animation.canceled, true);
    f.observer().callback([{ target: f.targets[1], isIntersecting: true }]);
    assert.equal(f.targets[1].calls.length, 0);
});

test('keyboard focus reveals the focused card immediately', () => {
    const f = fixture();
    initHomepageMotion(f.root, f.view);
    f.observer().callback([{ target: f.targets[0], isIntersecting: true }]);
    f.listeners.get('focusin')({ target: 0 });
    assert.equal(f.targets[0].calls[0].animation.canceled, true);
});

test('mobile uses shorter movement and a tightly bounded sequence', () => {
    const desktop = fixture();
    const mobile = fixture({ mobile: true });
    for (const f of [desktop, mobile]) {
        initHomepageMotion(f.root, f.view);
        f.observer().callback([{ target: f.targets[7], isIntersecting: true }]);
    }
    assert.ok(mobile.targets[7].calls[0].options.delay <= 90);
    assert.ok(mobile.targets[7].calls[0].options.duration < desktop.targets[7].calls[0].options.duration);
});

test('text, images and cards glide into their natural layout without permanent transforms', () => {
    const f = fixture();
    f.targets[0].dataset.homeMotion = 'glide';
    f.targets[1].dataset.homeMotion = 'image';
    initHomepageMotion(f.root, f.view);
    f.observer().callback(f.targets.slice(0, 3).map((target) => ({ target, isIntersecting: true })));

    assert.match(f.targets[0].calls[0].frames[0].transform, /translateX\(-/);
    assert.match(f.targets[1].calls[0].frames[0].transform, /translateX\(/);
    assert.match(f.targets[2].calls[0].frames[0].transform, /translateY\(/);
    for (const target of f.targets.slice(0, 3)) {
        const { frames, options } = target.calls[0];
        assert.equal(frames.at(-1).transform, 'none');
        assert.equal(frames.at(-1).opacity, 1);
        assert.equal(options.fill, 'backwards');
        assert.ok(options.duration >= 1000);
    }
});

test('a failed animation leaves other cards working and cleanup cancels active effects', () => {
    const f = fixture();
    f.targets[0].animate = () => { throw new Error('Unsupported animation'); };
    const stop = initHomepageMotion(f.root, f.view);
    f.observer().callback(f.targets.map((target) => ({ target, isIntersecting: true })));
    assert.equal(f.targets[1].calls.length, 1);
    stop();
    assert.equal(f.targets[1].calls[0].animation.canceled, true);
});
