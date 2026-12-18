/**
 * Aerondangan frontend progressive enhancement.
 * Everything here is optional: pages stay usable without JavaScript.
 */

import { initWindowManager } from './window-manager.js';

document.documentElement.classList.add('js');

const onReady = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback, { once: true });
    } else {
        callback();
    }
};

const prefersReducedMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* --------------------------------------------------------------------------
 * Start menu / mobile bottom sheet
 * -------------------------------------------------------------------------- */
const initStartMenu = () => {
    const toggle = document.querySelector('[data-start-toggle]');
    const menu = document.querySelector('[data-start-menu]');
    if (!toggle || !menu) {
        return;
    }

    const open = () => {
        menu.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
        const firstLink = menu.querySelector('a, button');
        if (firstLink) {
            firstLink.focus({ preventScroll: true });
        }
    };

    const close = () => {
        menu.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', () => {
        if (menu.hidden) {
            open();
        } else {
            close();
        }
    });

    document.querySelectorAll('[data-start-close]').forEach((element) => {
        element.addEventListener('click', close);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !menu.hidden) {
            close();
            toggle.focus({ preventScroll: true });
            return;
        }

        if (event.key === 'Tab' && !menu.hidden) {
            const focusable = Array.from(menu.querySelectorAll('a[href], button:not([disabled])'));
            if (focusable.length === 0) {
                return;
            }
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && (document.activeElement === first || !menu.contains(document.activeElement))) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && (document.activeElement === last || !menu.contains(document.activeElement))) {
                event.preventDefault();
                first.focus();
            }
        }
    });

    menu.addEventListener('click', (event) => {
        const link = event.target.closest('a');
        if (link) {
            close();
        }
    });
};

/* --------------------------------------------------------------------------
 * Taskbar clock
 * -------------------------------------------------------------------------- */
const initClock = () => {
    const clocks = document.querySelectorAll('[data-clock]');
    if (clocks.length === 0) {
        return;
    }

    const tick = () => {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        clocks.forEach((clock) => {
            clock.textContent = `${hours}:${minutes}`;
        });
    };

    tick();
    window.setInterval(tick, 15000);
};

/* --------------------------------------------------------------------------
 * Copy to clipboard
 * -------------------------------------------------------------------------- */
const copyText = async (text) => {
    if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(text);
        return;
    }

    const helper = document.createElement('textarea');
    helper.value = text;
    helper.setAttribute('readonly', '');
    helper.style.position = 'fixed';
    helper.style.opacity = '0';
    document.body.appendChild(helper);
    helper.select();
    document.execCommand('copy');
    helper.remove();
};

const initCopy = () => {
    document.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-copy]');
        if (!button) {
            return;
        }

        let value = button.getAttribute('data-copy') || '';
        if (!value && button.dataset.copyTarget) {
            const target = document.querySelector(button.dataset.copyTarget);
            value = target ? (target.value || target.textContent || '') : '';
        }

        value = value.trim();
        if (!value) {
            return;
        }

        const label = button.querySelector('[data-copy-label]');
        const original = label ? label.textContent : null;

        try {
            await copyText(value);
            button.classList.add('is-copied');
            if (label) {
                label.textContent = 'Tersalin!';
            }
            window.setTimeout(() => {
                button.classList.remove('is-copied');
                if (label && original !== null) {
                    label.textContent = original;
                }
            }, 1800);
        } catch (error) {
            if (label) {
                label.textContent = 'Gagal menyalin';
                window.setTimeout(() => {
                    label.textContent = original;
                }, 1800);
            }
        }
    });
};

/* --------------------------------------------------------------------------
 * RSVP guest count: disabled (forced to 1) when not attending
 * -------------------------------------------------------------------------- */
const initRsvpGuestCount = () => {
    document.querySelectorAll('[data-rsvp-form]').forEach((form) => {
        const attendance = form.querySelector('[name="attendance"]');
        const guestCount = form.querySelector('[name="guest_count"]');
        if (!attendance || !guestCount) {
            return;
        }

        const sync = () => {
            const notAttending = attendance.value === 'not_attending';
            guestCount.disabled = notAttending;
            if (notAttending) {
                guestCount.dataset.previousValue = guestCount.value || '1';
                guestCount.value = '1';
            } else if (guestCount.dataset.previousValue) {
                guestCount.value = guestCount.dataset.previousValue;
                delete guestCount.dataset.previousValue;
            }
        };

        attendance.addEventListener('change', sync);
        sync();
    });
};

/* --------------------------------------------------------------------------
 * Live countdown widgets: [data-countdown data-until="ISO"] with [data-unit]
 * -------------------------------------------------------------------------- */
const initCountdown = () => {
    const widgets = Array.from(document.querySelectorAll('[data-countdown][data-until]'));
    if (widgets.length === 0) {
        return;
    }

    const pad = (value) => String(value).padStart(2, '0');

    const render = () => {
        const now = Date.now();
        widgets.forEach((widget) => {
            const target = Date.parse(widget.dataset.until);
            if (Number.isNaN(target)) {
                return;
            }

            const diff = Math.max(0, target - now);
            const totalSeconds = Math.floor(diff / 1000);
            const values = {
                days: Math.floor(totalSeconds / 86400),
                hours: Math.floor((totalSeconds % 86400) / 3600),
                minutes: Math.floor((totalSeconds % 3600) / 60),
                seconds: totalSeconds % 60,
            };

            Object.entries(values).forEach(([unit, value]) => {
                const el = widget.querySelector(`[data-unit="${unit}"]`);
                if (el) {
                    el.textContent = unit === 'days' ? String(value) : pad(value);
                }
            });

            const done = widget.querySelector('[data-countdown-done]');
            if (done) {
                done.hidden = diff > 0;
            }
        });
    };

    render();
    window.setInterval(render, 1000);
};

/* --------------------------------------------------------------------------
 * Gallery lightbox
 * -------------------------------------------------------------------------- */
const initLightbox = () => {
    const triggers = Array.from(document.querySelectorAll('[data-lightbox]'));
    if (triggers.length === 0) {
        return;
    }

    const overlay = document.createElement('div');
    overlay.className = 'lightbox';
    overlay.hidden = true;
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-label', 'Galeri foto');
    overlay.innerHTML = `
        <button type="button" class="lightbox-close" aria-label="Tutup galeri">&times;</button>
        <img class="lightbox-img" alt="">
        <p class="lightbox-caption" style="margin-top:.6rem;color:#fff;font-family:var(--font-pixel);font-weight:700;text-align:center;"></p>
    `;
    document.body.appendChild(overlay);

    const image = overlay.querySelector('.lightbox-img');
    const caption = overlay.querySelector('.lightbox-caption');
    const closeButton = overlay.querySelector('.lightbox-close');
    let lastTrigger = null;

    const close = () => {
        overlay.hidden = true;
        document.body.style.overflow = '';
        if (lastTrigger) {
            lastTrigger.focus({ preventScroll: true });
        }
    };

    const open = (trigger) => {
        lastTrigger = trigger;
        image.src = trigger.getAttribute('href') || trigger.dataset.src || '';
        image.alt = trigger.dataset.caption || '';
        caption.textContent = trigger.dataset.caption || '';
        overlay.hidden = false;
        document.body.style.overflow = 'hidden';
        closeButton.focus({ preventScroll: true });
    };

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            open(trigger);
        });
    });

    closeButton.addEventListener('click', close);
    overlay.addEventListener('click', (event) => {
        if (event.target === overlay) {
            close();
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !overlay.hidden) {
            close();
        }
    });
};

/* --------------------------------------------------------------------------
 * On-demand background music (YouTube iframe or audio element)
 * -------------------------------------------------------------------------- */
const initMusic = () => {
    const toggle = document.querySelector('[data-music-toggle]');
    if (!toggle) {
        return;
    }

    const iframe = document.querySelector('[data-music-frame]');
    const audio = document.querySelector('[data-music-audio]');
    let playing = false;
    let frameRequested = false;

    const command = (func) => {
        if (iframe && iframe.contentWindow) {
            iframe.contentWindow.postMessage(
                JSON.stringify({ event: 'command', func, args: [] }),
                '*',
            );
        }
        if (audio) {
            if (func === 'playVideo') {
                audio.play().catch(() => {});
            } else {
                audio.pause();
            }
        }
    };

    // Load the YouTube iframe only on first demand so the first paint stays light.
    const ensureFrame = () => {
        if (!iframe || frameRequested) {
            return;
        }

        frameRequested = true;
        iframe.addEventListener(
            'load',
            () => {
                if (playing) {
                    command('playVideo');
                }
            },
            { once: true },
        );
        if (iframe.dataset.src) {
            iframe.src = iframe.dataset.src;
        }
    };

    const sync = () => {
        toggle.setAttribute('aria-pressed', playing ? 'true' : 'false');
        toggle.classList.toggle('is-playing', playing);
        const label = toggle.querySelector('[data-music-label]');
        if (label) {
            label.textContent = playing ? 'Jeda musik' : 'Putar musik';
        }
    };

    toggle.addEventListener('click', () => {
        playing = !playing;
        if (playing) {
            ensureFrame();
        }
        command(playing ? 'playVideo' : 'pauseVideo');
        sync();
    });

    document.querySelectorAll('[data-music-start]').forEach((starter) => {
        starter.addEventListener('click', () => {
            if (!playing) {
                playing = true;
                ensureFrame();
                command('playVideo');
                sync();
            }
        });
    });

    sync();
};

/* --------------------------------------------------------------------------
 * Tabs (editor)
 * -------------------------------------------------------------------------- */
const initTabs = () => {
    document.querySelectorAll('[data-tabs]').forEach((root) => {
        const buttons = Array.from(root.querySelectorAll('[data-tab-target]'));
        const panels = Array.from(root.querySelectorAll('[data-tab-panel]'));
        if (buttons.length === 0 || panels.length === 0) {
            return;
        }

        const activate = (key, updateHash) => {
            buttons.forEach((button) => {
                const active = button.dataset.tabTarget === key;
                button.setAttribute('aria-selected', active ? 'true' : 'false');
                button.classList.toggle('is-active', active);
                button.tabIndex = active ? 0 : -1;
            });
            panels.forEach((panel) => {
                panel.hidden = panel.dataset.tabPanel !== key;
            });
            if (updateHash) {
                history.replaceState(null, '', `#${key}`);
            }
        };

        buttons.forEach((button, index) => {
            button.addEventListener('click', () => activate(button.dataset.tabTarget, true));
            button.addEventListener('keydown', (event) => {
                if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') {
                    return;
                }
                event.preventDefault();
                const next = (index + (event.key === 'ArrowRight' ? 1 : -1) + buttons.length) % buttons.length;
                buttons[next].focus();
                activate(buttons[next].dataset.tabTarget, true);
            });
        });

        const initial = (window.location.hash || '').replace('#', '');
        const valid = buttons.some((button) => button.dataset.tabTarget === initial);
        activate(valid ? initial : buttons[0].dataset.tabTarget, false);
    });
};

/* --------------------------------------------------------------------------
 * Reveal on scroll
 * -------------------------------------------------------------------------- */
const initReveal = () => {
    const elements = Array.from(document.querySelectorAll('[data-reveal]'));
    if (elements.length === 0) {
        return;
    }

    if (prefersReducedMotion() || typeof IntersectionObserver === 'undefined') {
        elements.forEach((element) => element.classList.add('is-revealed'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px -8% 0px', threshold: 0.05 },
    );

    elements.forEach((element) => observer.observe(element));
};

/* --------------------------------------------------------------------------
 * Template design live preview
 * -------------------------------------------------------------------------- */
const initTemplatePreview = () => {
    const form = document.querySelector('[data-template-form]');
    const preview = form?.querySelector('[data-tpl-preview]');
    if (!form || !preview) {
        return;
    }

    const fontStacks = {
        helvetica: 'Arial, Helvetica, sans-serif',
        segoe: "'Segoe UI', Tahoma, sans-serif",
        grotesk: "'Space Grotesk', 'Segoe UI', sans-serif",
        pixel: "'Pixelify Sans', monospace",
        serif: "'Playfair Display', Georgia, serif",
    };

    const applyPreview = () => {
        form.querySelectorAll('[data-tpl-palette]').forEach((input) => {
            const key = input.dataset.tplPalette;
            preview.style.setProperty(`--pv-${key}`, input.value);
            const label = form.querySelector(`[data-tpl-palette-label="${key}"]`);
            if (label) {
                label.textContent = input.value.toUpperCase();
            }
        });

        const font = form.querySelector('[data-tpl-font]');
        if (font) {
            preview.style.setProperty('--pv-font', fontStacks[font.value] ?? fontStacks.helvetica);
        }

        const glass = form.querySelector('[data-tpl-glass]');
        if (glass) {
            preview.style.setProperty('--pv-glass', String(Math.min(1, Math.max(0, Number(glass.value) || 0))));
        }
    };

    const glassNumber = form.querySelector('[data-tpl-glass]');
    const glassRange = form.querySelector('[data-tpl-glass-range]');

    if (glassNumber && glassRange) {
        glassRange.addEventListener('input', () => {
            glassNumber.value = glassRange.value;
            applyPreview();
        });
        glassNumber.addEventListener('input', () => {
            glassRange.value = glassNumber.value;
            applyPreview();
        });
    }

    form.addEventListener('input', applyPreview);
    form.addEventListener('change', applyPreview);
    applyPreview();
};

/* --------------------------------------------------------------------------
 * Window frame mode: keep _win=1 on links and forms inside iframe windows
 * -------------------------------------------------------------------------- */
const initWindowFrameLinks = () => {
    if (!document.body.classList.contains('win-frame-body')) {
        return;
    }

    document.querySelectorAll('a[href]').forEach((link) => {
        if (link.target === '_blank' || link.hasAttribute('download')) {
            return;
        }

        const rawHref = link.getAttribute('href') || '';
        if (rawHref.startsWith('#')) {
            return;
        }

        try {
            const url = new URL(link.href, window.location.href);

            if (url.origin !== window.location.origin || !/^https?:$/.test(url.protocol)) {
                return;
            }

            url.searchParams.set('_win', '1');
            link.setAttribute('href', url.pathname + url.search + url.hash);
        } catch {
            // Ignore malformed URLs.
        }
    });

    document.querySelectorAll('form').forEach((form) => {
        const method = (form.getAttribute('method') || 'get').toLowerCase();
        const rawAction = form.getAttribute('action');

        if (method === 'get') {
            form.addEventListener('submit', (event) => {
                if (event.defaultPrevented) {
                    return;
                }

                try {
                    const url = new URL(rawAction || window.location.href, window.location.href);

                    if (url.origin !== window.location.origin || !/^https?:$/.test(url.protocol)) {
                        return;
                    }

                    const params = new URLSearchParams();
                    new FormData(form).forEach((value, key) => {
                        if (typeof value === 'string') {
                            params.append(key, value);
                        }
                    });
                    url.search = params.toString();
                    url.searchParams.set('_win', '1');
                    url.hash = '';
                    event.preventDefault();
                    window.location.assign(url.toString());
                } catch {
                    // Let the browser submit natively if the URL cannot be built.
                }
            });

            return;
        }

        if (!rawAction) {
            return;
        }

        try {
            const url = new URL(rawAction, window.location.href);

            if (url.origin !== window.location.origin || !/^https?:$/.test(url.protocol)) {
                return;
            }

            url.searchParams.set('_win', '1');
            form.setAttribute('action', url.pathname + url.search + url.hash);
        } catch {
            // Leave malformed or external actions untouched.
        }
    });
};

onReady(() => {
    initWindowFrameLinks();
    initStartMenu();
    initClock();
    initCopy();
    initRsvpGuestCount();
    initCountdown();
    initLightbox();
    initMusic();
    initTabs();
    initTemplatePreview();
    initReveal();
    initWindowManager();
});
