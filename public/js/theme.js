// public/js/theme.js
// Theme toggler: persists "dark" | "light" in localStorage and sets html[data-theme]

document.addEventListener('DOMContentLoaded', function () {
    const storageKey = 'theme';         // stored values: "dark" | "light"
    const attrName = 'data-theme';
    const darkValue = 'dark';
    const lightValue = 'light';
    const preferDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    const btn = document.getElementById('theme-toggle');

    function safeGetStorage(key) {
        try { return localStorage.getItem(key); } catch (e) { return null; }
    }
    function safeSetStorage(key, value) {
        try { localStorage.setItem(key, value); } catch (e) { /* ignore */ }
    }
    function safeRemoveStorage(key) {
        try { localStorage.removeItem(key); } catch (e) { /* ignore */ }
    }

    function applyTheme(value) {
        // value expected: "dark" | "light" | null
        if (value === darkValue) {
            // set explicit dark so user choice overrides system pref
            document.documentElement.setAttribute(attrName, darkValue);
            safeSetStorage(storageKey, darkValue);
            if (btn) btn.setAttribute('aria-pressed', 'true');
        } else if (value === lightValue) {
            // set explicit light so user choice overrides system pref
            document.documentElement.setAttribute(attrName, lightValue);
            safeSetStorage(storageKey, lightValue);
            if (btn) btn.setAttribute('aria-pressed', 'false');
        } else {
            // follow system preference (remove explicit attribute and stored choice)
            document.documentElement.removeAttribute(attrName);
            safeRemoveStorage(storageKey);
            if (btn) btn.setAttribute('aria-pressed', 'false');
        }
        updateButtonLabel();
    }

    function updateButtonLabel() {
        if (!btn) return;
        const current = document.documentElement.getAttribute(attrName);
        let label;
        if (current === darkValue || (current === null && preferDark)) label = 'Switch to light';
        else if (current === lightValue || (current === null && !preferDark)) label = 'Switch to dark';
        btn.textContent = label + ' theme';
    }

    // initial startup:
    const saved = safeGetStorage(storageKey);
    if (saved === darkValue || saved === lightValue) applyTheme(saved);
    else applyTheme(preferDark ? darkValue : lightValue); // no saved value -> follow system

    // Toggle behavior: toggle between dark <-> light (explicit)
    if (btn) {
        btn.addEventListener('click', function () {
            const current = document.documentElement.getAttribute(attrName);
            const next = (current === darkValue) ? lightValue : darkValue;
            applyTheme(next);
        });
    }

    // Listen for system preference changes: if user hasn't explicitly chosen, follow system
    if (window.matchMedia) {
        const mq = window.matchMedia('(prefers-color-scheme: dark)');
        mq.addEventListener('change', function () {
            const savedNow = safeGetStorage(storageKey);
            if (!savedNow) {
                applyTheme(mq.matches ? darkValue : lightValue);
            }
        });
    }
});
