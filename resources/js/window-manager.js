/**
 * Aerondangan desktop window manager (progressive enhancement).
 * Active on authenticated app pages at tablet/desktop width (>= 768px).
 */

const MIN_WIDTH = 320;
const MIN_HEIGHT = 220;
const CASCADE_STEP = 28;
const RESIZE_DIRECTIONS = ['n', 's', 'e', 'w', 'ne', 'nw', 'se', 'sw'];

const clamp = (value, min, max) => Math.min(Math.max(value, min), max);

const svgFrom = (element) => element?.querySelector('svg')?.outerHTML ?? '';

const urlKey = (url) => {
    try {
        const parsed = new URL(url, window.location.origin);
        parsed.searchParams.delete('_win');
        parsed.hash = '';
        const query = parsed.searchParams.toString();

        return parsed.pathname + (query ? `?${query}` : '');
    } catch {
        return url;
    }
};

const withWindowFlag = (url) => {
    try {
        const parsed = new URL(url, window.location.origin);
        parsed.searchParams.set('_win', '1');

        return parsed.origin === window.location.origin
            ? parsed.pathname + parsed.search + parsed.hash
            : parsed.toString();
    } catch {
        return url;
    }
};

const isInternalUrl = (url) => {
    try {
        const parsed = new URL(url, window.location.origin);

        return (
            parsed.origin === window.location.origin &&
            (parsed.protocol === 'http:' || parsed.protocol === 'https:')
        );
    } catch {
        return false;
    }
};

export const initWindowManager = () => {
    try {
        if (window.self !== window.top) {
            return;
        }
    } catch {
        return;
    }

    const stage = document.querySelector('[data-wm-stage]');
    const body = document.body;
    const html = document.documentElement;

    if (!stage || !body || body.dataset.wmEnabled !== '1') {
        return;
    }

    const media = window.matchMedia('(min-width: 768px)');
    let active = false;

    const leaveDesktop = () => {
        if (!active) {
            return;
        }
        active = false;
        html.classList.remove('wm-ready', 'wm-interacting');
        window.location.reload();
    };

    const enterDesktop = () => {
        if (active || !media.matches) {
            return;
        }
        active = true;
        boot();
    };

    const onMediaChange = (event) => {
        if (event.matches) {
            enterDesktop();
        } else {
            leaveDesktop();
        }
    };

    if (typeof media.addEventListener === 'function') {
        media.addEventListener('change', onMediaChange);
    } else if (typeof media.addListener === 'function') {
        media.addListener(onMediaChange);
    }

    if (!media.matches) {
        return;
    }

    enterDesktop();

    function boot() {
        html.classList.add('wm-ready');

        const iconsEl = stage.querySelector('.desktop-icons');
        const taskbarWindows = document.querySelector('[data-taskbar-windows]');
        const menuEl = document.querySelector('[data-start-menu]');
        const quickLink = document.querySelector('.taskbar-quick');
        const mainEl = stage.querySelector('[data-window-main]');

        let windows = [];
        let activeWindow = null;
        let topZ = 10;
        let sequence = 0;
        let cascadeIndex = 0;
        let resizeFrame = 0;
        let lastPointerType = '';

        const titlebarButtonsHtml =
            mainEl?.querySelector('.win-titlebar-buttons')?.innerHTML.trim() ?? '';
        const maxIconHtml =
            mainEl?.querySelector('[data-window-maximize]')?.innerHTML.trim() ?? '';
        const restoreIconHtml =
            document.querySelector('template[data-wm-restore-icon]')?.content?.firstElementChild
                ?.outerHTML ?? maxIconHtml;
        const initialTitle =
            mainEl?.querySelector('[data-window-title]')?.textContent.trim() ?? document.title;
        const initialIconHtml = svgFrom(mainEl?.querySelector('[data-window-icon]'));

        const getWorkArea = () => {
            const rect = stage.getBoundingClientRect();

            return {
                width: Math.max(1, Math.round(rect.width)),
                height: Math.max(1, Math.round(rect.height)),
            };
        };

        const getIconsRight = () => {
            if (!iconsEl) {
                return 12;
            }

            const stageRect = stage.getBoundingClientRect();
            const iconsRect = iconsEl.getBoundingClientRect();

            return iconsRect.width > 0
                ? Math.max(0, Math.round(iconsRect.right - stageRect.left))
                : 12;
        };

        const computeDefaultRect = (index) => {
            const work = getWorkArea();
            const iconsRight = getIconsRight();
            const minWidth = Math.min(MIN_WIDTH, work.width);
            const minHeight = Math.min(MIN_HEIGHT, work.height);
            const leftBound = clamp(iconsRight + 12, 12, Math.max(12, work.width - minWidth - 12));
            const maxWidth = Math.max(minWidth, work.width - leftBound - 12);
            let width = Math.min(940, Math.round(work.width * 0.72), maxWidth);
            width = clamp(width, minWidth, maxWidth);
            const height = clamp(Math.round(work.height * 0.8), minHeight, Math.min(700, work.height));
            const maxLeft = Math.max(0, work.width - width);
            const maxTop = Math.max(0, work.height - height);
            const cascade = index > 0 ? (index % 6) * CASCADE_STEP : 0;

            return {
                left: clamp(leftBound + cascade, 0, maxLeft),
                top: clamp(Math.max(12, Math.round((work.height - height) * 0.35)) + cascade, 0, maxTop),
                width,
                height,
            };
        };

        const applyRect = (win, rect) => {
            const work = getWorkArea();
            const minWidth = Math.min(MIN_WIDTH, work.width);
            const minHeight = Math.min(MIN_HEIGHT, work.height);
            const width = clamp(Math.round(rect.width), minWidth, work.width);
            const height = clamp(Math.round(rect.height), minHeight, work.height);
            const left = clamp(Math.round(rect.left), 0, Math.max(0, work.width - width));
            const top = clamp(Math.round(rect.top), 0, Math.max(0, work.height - height));

            win.rect = { left, top, width, height };

            if (!win.maximized) {
                win.el.style.left = `${left}px`;
                win.el.style.top = `${top}px`;
                win.el.style.width = `${width}px`;
                win.el.style.height = `${height}px`;
            }
        };

        const syncWindowVisual = (win) => {
            win.el.classList.toggle('is-maximized', win.maximized);
            win.el.classList.toggle('is-minimized', win.minimized);

            if (win.maximized) {
                const work = getWorkArea();
                win.el.style.left = '0px';
                win.el.style.top = '0px';
                win.el.style.width = `${work.width}px`;
                win.el.style.height = `${work.height}px`;
            } else if (win.rect) {
                applyRect(win, win.rect);
            }

            const maxButton = win.el.querySelector('[data-window-maximize]');

            if (maxButton) {
                maxButton.innerHTML = win.maximized ? restoreIconHtml : maxIconHtml;
                maxButton.setAttribute(
                    'aria-label',
                    win.maximized ? 'Pulihkan jendela' : 'Maksimalkan jendela',
                );
                maxButton.title = win.maximized ? 'Pulihkan' : 'Maksimalkan';
            }
        };

        const updateWindowTitle = (win, title) => {
            if (!title || win.title === title) {
                return;
            }

            win.title = title;
            win.el.setAttribute('aria-label', title);

            if (win.titleEl) {
                win.titleEl.textContent = title;
            }
            if (win.iframe) {
                win.iframe.title = title;
            }

            syncTaskbar();
        };

        const topmostVisibleWindow = () => {
            const visible = windows
                .filter((win) => !win.minimized)
                .sort((first, second) => (first.z ?? 0) - (second.z ?? 0));

            return visible.length > 0 ? visible[visible.length - 1] : null;
        };

        const ensureTaskButton = (win) => {
            if (win.taskBtn || !taskbarWindows) {
                return;
            }

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'taskbar-item taskbar-window';
            button.dataset.windowId = String(win.id);

            const icon = document.createElement('span');
            icon.className = 'taskbar-window-icon';
            const title = document.createElement('span');
            title.className = 'taskbar-window-title';
            button.append(icon, title);

            button.addEventListener('click', () => {
                if (!windows.includes(win)) {
                    return;
                }

                if (win.minimized) {
                    focusWindow(win);
                } else if (activeWindow === win) {
                    minimizeWindow(win);
                } else {
                    focusWindow(win);
                }
            });

            win.taskBtn = button;
            taskbarWindows.appendChild(button);
        };

        const syncTaskbar = () => {
            if (!taskbarWindows) {
                return;
            }

            windows.forEach((win) => {
                ensureTaskButton(win);

                if (!win.taskBtn) {
                    return;
                }

                const isActive = activeWindow === win && !win.minimized;
                win.taskBtn.classList.toggle('is-active', isActive);
                win.taskBtn.classList.toggle('is-minimized', win.minimized);
                win.taskBtn.setAttribute('aria-pressed', win.minimized ? 'false' : 'true');
                win.taskBtn.title = win.title;
                win.taskBtn.setAttribute(
                    'aria-label',
                    `${win.title}${win.minimized ? ' (diminimize)' : ''}`,
                );

                const iconEl = win.taskBtn.querySelector('.taskbar-window-icon');
                const titleEl = win.taskBtn.querySelector('.taskbar-window-title');

                if (iconEl && win.taskBtn.dataset.icon !== win.iconHtml) {
                    iconEl.innerHTML = win.iconHtml;
                    win.taskBtn.dataset.icon = win.iconHtml;
                }
                if (titleEl) {
                    titleEl.textContent = win.title;
                }
            });

            Array.from(taskbarWindows.children).forEach((child) => {
                if (!windows.some((win) => win.taskBtn === child)) {
                    child.remove();
                }
            });
        };

        const revealTaskButton = (win) => {
            if (!taskbarWindows || !win?.taskBtn) {
                return;
            }

            const containerRect = taskbarWindows.getBoundingClientRect();
            const buttonRect = win.taskBtn.getBoundingClientRect();

            if (containerRect.width <= 0) {
                return;
            }

            if (buttonRect.left < containerRect.left) {
                taskbarWindows.scrollLeft -= containerRect.left - buttonRect.left + 8;
            } else if (buttonRect.right > containerRect.right) {
                taskbarWindows.scrollLeft += buttonRect.right - containerRect.right + 8;
            }
        };

        const focusWindow = (win) => {
            if (!win || !windows.includes(win)) {
                return;
            }

            if (win.minimized) {
                win.minimized = false;
                win.el.classList.remove('is-minimized');
                win.el.removeAttribute('aria-hidden');
                win.el.inert = false;
            }

            topZ += 1;
            win.z = topZ;
            win.el.style.zIndex = String(win.z);
            activeWindow = win;

            windows.forEach((item) => {
                item.el.classList.toggle('is-active', item === win);
            });

            syncTaskbar();
            revealTaskButton(win);
        };

        const minimizeWindow = (win) => {
            if (!win || win.minimized) {
                return;
            }

            const hadFocus = win.el.contains(document.activeElement);

            win.minimized = true;
            win.el.classList.add('is-minimized');
            win.el.setAttribute('aria-hidden', 'true');
            win.el.inert = true;

            if (activeWindow === win) {
                const next = topmostVisibleWindow();
                activeWindow = next;

                windows.forEach((item) => {
                    item.el.classList.toggle('is-active', item === next);
                });
            }

            syncTaskbar();
            revealTaskButton(win);

            if (hadFocus) {
                win.taskBtn?.focus({ preventScroll: true });
            }
        };

        const closeWindow = (win) => {
            if (!win) {
                return;
            }

            const wasActive = activeWindow === win;
            const hadFocus = win.el.contains(document.activeElement);

            if (win.taskBtn) {
                win.taskBtn.remove();
                win.taskBtn = null;
            }
            if (win.el?.parentNode) {
                win.el.parentNode.removeChild(win.el);
            }

            windows = windows.filter((item) => item !== win);

            if (win.iframe) {
                try {
                    win.iframe.src = 'about:blank';
                } catch {
                    // Ignore frames that are already detached.
                }
            }

            if (wasActive) {
                const next = topmostVisibleWindow();
                activeWindow = next;

                windows.forEach((item) => {
                    item.el.classList.toggle('is-active', item === next);
                });

                if (next) {
                    topZ += 1;
                    next.z = topZ;
                    next.el.style.zIndex = String(next.z);
                }
            }

            syncTaskbar();

            if (hadFocus) {
                const fallback = activeWindow?.taskBtn ?? document.querySelector('[data-start-toggle]');
                fallback?.focus({ preventScroll: true });
            }
        };

        const toggleMaximize = (win) => {
            if (!win || win.minimized) {
                return;
            }

            win.maximized = !win.maximized;
            syncWindowVisual(win);
            focusWindow(win);
        };

        const startPointerInteraction = (event, cursor, onMove) => {
            if (event.pointerType === 'mouse' && event.button !== 0) {
                return;
            }

            const captureTarget = event.currentTarget;

            event.preventDefault();

            try {
                captureTarget.setPointerCapture?.(event.pointerId);
            } catch {
                // Pointer capture is a convenience, not a requirement.
            }

            html.classList.add('wm-interacting');

            if (cursor) {
                html.style.cursor = cursor;
            }

            const pointerId = event.pointerId;
            const move = (moveEvent) => {
                if (pointerId !== undefined && moveEvent.pointerId !== undefined && moveEvent.pointerId !== pointerId) {
                    return;
                }
                onMove(moveEvent);
            };
            const finish = () => {
                window.removeEventListener('pointermove', move);
                window.removeEventListener('pointerup', finish);
                window.removeEventListener('pointercancel', finish);
                html.classList.remove('wm-interacting');
                html.style.cursor = '';
            };

            window.addEventListener('pointermove', move);
            window.addEventListener('pointerup', finish);
            window.addEventListener('pointercancel', finish);
        };

        const beginDrag = (win, event) => {
            if (!active || win.maximized || !win.rect) {
                return;
            }

            const startX = event.clientX;
            const startY = event.clientY;
            const startRect = { ...win.rect };
            let moved = false;

            startPointerInteraction(event, 'grabbing', (moveEvent) => {
                const dx = moveEvent.clientX - startX;
                const dy = moveEvent.clientY - startY;

                if (!moved && Math.abs(dx) < 3 && Math.abs(dy) < 3) {
                    return;
                }

                moved = true;
                applyRect(win, {
                    left: startRect.left + dx,
                    top: startRect.top + dy,
                    width: startRect.width,
                    height: startRect.height,
                });
            });
        };

        const beginResize = (win, direction, event) => {
            if (!active || win.maximized || !win.rect) {
                return;
            }

            const startX = event.clientX;
            const startY = event.clientY;
            const startRect = { ...win.rect };
            const cursors = {
                n: 'ns-resize',
                s: 'ns-resize',
                e: 'ew-resize',
                w: 'ew-resize',
                ne: 'nesw-resize',
                sw: 'nesw-resize',
                nw: 'nwse-resize',
                se: 'nwse-resize',
            };

            startPointerInteraction(event, cursors[direction] ?? 'default', (moveEvent) => {
                const work = getWorkArea();
                const minWidth = Math.min(MIN_WIDTH, work.width);
                const minHeight = Math.min(MIN_HEIGHT, work.height);
                const dx = moveEvent.clientX - startX;
                const dy = moveEvent.clientY - startY;
                let left = startRect.left;
                let top = startRect.top;
                let right = startRect.left + startRect.width;
                let bottom = startRect.top + startRect.height;

                if (direction.includes('e')) {
                    right = clamp(
                        startRect.left + startRect.width + dx,
                        left + minWidth,
                        work.width,
                    );
                }
                if (direction.includes('s')) {
                    bottom = clamp(
                        startRect.top + startRect.height + dy,
                        top + minHeight,
                        work.height,
                    );
                }
                if (direction.includes('w')) {
                    left = clamp(startRect.left + dx, 0, right - minWidth);
                }
                if (direction.includes('n')) {
                    top = clamp(startRect.top + dy, 0, bottom - minHeight);
                }

                applyRect(win, {
                    left,
                    top,
                    width: right - left,
                    height: bottom - top,
                });
            });
        };

        const addResizeHandles = (win) => {
            RESIZE_DIRECTIONS.forEach((direction) => {
                const handle = document.createElement('span');
                handle.className = `wm-resize-handle wm-resize-${direction}`;
                handle.dataset.resize = direction;
                handle.setAttribute('aria-hidden', 'true');
                win.el.appendChild(handle);
            });
        };

        const wireWindow = (win) => {
            const titlebar = win.el.querySelector('.win-titlebar');

            titlebar?.addEventListener('pointerdown', (event) => {
                if (event.target.closest('button, a, input, select, textarea')) {
                    return;
                }
                beginDrag(win, event);
            });

            titlebar?.addEventListener('dblclick', (event) => {
                if (event.target.closest('button, a, input, select, textarea')) {
                    return;
                }
                toggleMaximize(win);
            });

            win.el.querySelector('[data-window-minimize]')?.addEventListener('click', () => {
                minimizeWindow(win);
            });
            win.el.querySelector('[data-window-maximize]')?.addEventListener('click', () => {
                toggleMaximize(win);
            });
            win.el.querySelector('[data-window-close]')?.addEventListener('click', () => {
                closeWindow(win);
            });

            win.el.addEventListener(
                'pointerdown',
                () => {
                    if (active) {
                        focusWindow(win);
                    }
                },
                true,
            );

            win.el.querySelectorAll('[data-resize]').forEach((handle) => {
                handle.addEventListener('pointerdown', (event) => {
                    beginResize(win, handle.dataset.resize, event);
                });
            });
        };

        const handleFrameLoad = (win) => {
            if (!windows.includes(win) || !win.iframe) {
                return;
            }

            const iframe = win.iframe;

            try {
                if (!iframe.contentWindow || iframe.contentWindow.location.href === 'about:blank') {
                    return;
                }
            } catch {
                // Continue: cross-origin frames still deserve to be shown.
            }

            try {
                const doc = iframe.contentDocument;
                const frameWindow = iframe.contentWindow;

                if (doc) {
                    const meta = doc.querySelector('[data-window-meta]');
                    const nextTitle = meta?.dataset.windowTitle?.trim();

                    if (nextTitle) {
                        updateWindowTitle(win, nextTitle);
                    }

                    const iconSvg = doc.querySelector('[data-window-icon-ref] svg');

                    if (iconSvg) {
                        win.iconHtml = iconSvg.outerHTML;

                        if (win.iconEl) {
                            win.iconEl.innerHTML = win.iconHtml;
                        }
                    }

                    if (frameWindow) {
                        win.key = urlKey(frameWindow.location.href);
                    }

                    doc.addEventListener(
                        'pointerdown',
                        () => {
                            if (active && windows.includes(win)) {
                                focusWindow(win);
                            }
                        },
                        true,
                    );
                }
            } catch {
                // Cross-origin navigation: keep the existing title and icon.
            }

            iframe.style.visibility = 'visible';

            if (win.loadingEl) {
                win.loadingEl.remove();
                win.loadingEl = null;
            }

            if (win.isInitialFallback) {
                win.bodyEl.classList.add('has-frame');
                win.bodyEl.querySelectorAll('.wm-inline-fallback').forEach((node) => node.remove());
                win.isInitialFallback = false;
            }

            syncTaskbar();
        };

        const loadFrame = (win, url) => {
            const iframe = document.createElement('iframe');
            iframe.className = 'wm-frame';
            iframe.title = win.title;
            iframe.style.visibility = 'hidden';
            iframe.addEventListener('load', () => handleFrameLoad(win));
            iframe.src = withWindowFlag(url);
            win.iframe = iframe;
            win.bodyEl.appendChild(iframe);
        };

        const buildExtraWindow = (url, title, iconHtml) => {
            const el = document.createElement('article');
            el.className = 'win-window wm-window wm-extra';
            el.setAttribute('role', 'dialog');
            el.setAttribute('aria-label', title);
            el.innerHTML = `
                <div class="win-titlebar" data-window-drag>
                    <span class="wm-title-icon" data-window-icon></span>
                    <p class="win-title" data-window-title></p>
                    <div class="win-titlebar-buttons">${titlebarButtonsHtml}</div>
                </div>
                <div class="win-body wm-window-body has-frame" data-window-body>
                    <div class="wm-frame-loading" aria-hidden="true">Memuat jendela&hellip;</div>
                </div>
            `;

            const win = {
                id: ++sequence,
                key: urlKey(url),
                el,
                bodyEl: el.querySelector('[data-window-body]'),
                titleEl: el.querySelector('[data-window-title]'),
                iconEl: el.querySelector('[data-window-icon]'),
                iframe: null,
                loadingEl: el.querySelector('.wm-frame-loading'),
                title,
                iconHtml: iconHtml || initialIconHtml,
                minimized: false,
                maximized: false,
                rect: null,
                z: 0,
                taskBtn: null,
                isInitialFallback: false,
            };

            win.titleEl.textContent = title;
            win.iconEl.innerHTML = win.iconHtml;
            el.dataset.windowId = String(win.id);

            return win;
        };

        const registerInitialWindow = () => {
            if (!mainEl) {
                return;
            }

            const win = {
                id: ++sequence,
                key: urlKey(window.location.href),
                el: mainEl,
                bodyEl: mainEl.querySelector('[data-window-body]'),
                titleEl: mainEl.querySelector('[data-window-title]'),
                iconEl: mainEl.querySelector('[data-window-icon]'),
                iframe: null,
                loadingEl: null,
                title: initialTitle,
                iconHtml: initialIconHtml,
                minimized: false,
                maximized: false,
                rect: null,
                z: 0,
                taskBtn: null,
                isInitialFallback: true,
            };

            mainEl.classList.add('wm-window');
            mainEl.dataset.windowId = String(win.id);
            addResizeHandles(win);
            windows.push(win);
            wireWindow(win);
            applyRect(win, computeDefaultRect(0));
            ensureTaskButton(win);
            focusWindow(win);

            const fallback = document.createElement('div');
            fallback.className = 'wm-inline-fallback';

            while (win.bodyEl.firstChild) {
                fallback.appendChild(win.bodyEl.firstChild);
            }

            win.bodyEl.appendChild(fallback);
            loadFrame(win, window.location.href);
        };

        const openWindow = (url, title, iconHtml) => {
            if (!active) {
                window.location.href = url;
                return null;
            }

            if (!isInternalUrl(url)) {
                window.open(url, '_blank', 'noopener');
                return null;
            }

            const key = urlKey(url);
            const existing = windows.find((win) => win.key === key);

            if (existing) {
                focusWindow(existing);
                return existing;
            }

            const win = buildExtraWindow(url, title, iconHtml);
            windows.push(win);
            stage.appendChild(win.el);
            cascadeIndex += 1;
            applyRect(win, computeDefaultRect(cascadeIndex));
            addResizeHandles(win);
            wireWindow(win);
            ensureTaskButton(win);
            focusWindow(win);
            loadFrame(win, url);

            return win;
        };

        const selectIcon = (link) => {
            if (!iconsEl) {
                return;
            }

            iconsEl.querySelectorAll('.desktop-shortcut.is-selected').forEach((item) => {
                if (item !== link) {
                    item.classList.remove('is-selected');
                }
            });

            link.classList.add('is-selected');
        };

        const linkTitle = (link) => {
            const raw =
                link.dataset.windowTitle ||
                link.getAttribute('aria-label') ||
                link.textContent ||
                'Jendela';

            return raw.trim().replace(/\s+/g, ' ') || 'Jendela';
        };

        const linkIconHtml = (link) => svgFrom(link) || initialIconHtml;

        const openWindowFromLink = (link) => {
            const href = link.getAttribute('href');

            if (!href) {
                return;
            }

            openWindow(href, linkTitle(link), linkIconHtml(link));
        };

        const isModifiedClick = (event) =>
            event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0;

        const wireDesktopIcon = (link) => {
            const href = link.getAttribute('href');

            if (!href || !isInternalUrl(href)) {
                return;
            }

            link.addEventListener('pointerdown', (event) => {
                lastPointerType = event.pointerType || 'mouse';
            });

            link.addEventListener('click', (event) => {
                if (!active || isModifiedClick(event)) {
                    return;
                }

                event.preventDefault();
                selectIcon(link);

                const touch = lastPointerType === 'touch' || lastPointerType === 'pen';

                if (event.detail === 0 || touch) {
                    openWindowFromLink(link);
                }
            });

            link.addEventListener('dblclick', (event) => {
                if (!active || isModifiedClick(event)) {
                    return;
                }

                event.preventDefault();
                openWindowFromLink(link);
            });
        };

        const wireMenuLink = (link) => {
            const href = link.getAttribute('href');

            if (!href || !isInternalUrl(href) || link.target === '_blank' || link.hasAttribute('download')) {
                return;
            }

            link.addEventListener('click', (event) => {
                if (!active || isModifiedClick(event)) {
                    return;
                }

                event.preventDefault();
                openWindowFromLink(link);
            });
        };

        if (iconsEl) {
            const seenIconKeys = new Set();

            iconsEl.querySelectorAll('a[href]').forEach((link) => {
                const href = link.getAttribute('href');

                if (!href) {
                    return;
                }

                const key = urlKey(href);

                if (seenIconKeys.has(key)) {
                    link.remove();
                    return;
                }

                seenIconKeys.add(key);
                wireDesktopIcon(link);
            });
        }

        menuEl?.querySelectorAll('a[href]').forEach(wireMenuLink);
        if (quickLink) {
            wireMenuLink(quickLink);
        }

        stage.addEventListener('pointerdown', (event) => {
            if (event.target.closest('.wm-window, .desktop-icons a')) {
                return;
            }

            iconsEl?.querySelectorAll('.desktop-shortcut.is-selected').forEach((item) => {
                item.classList.remove('is-selected');
            });
        });

        const handleViewportChange = () => {
            if (resizeFrame) {
                cancelAnimationFrame(resizeFrame);
            }

            resizeFrame = requestAnimationFrame(() => {
                resizeFrame = 0;

                windows.forEach((win) => {
                    if (win.maximized) {
                        syncWindowVisual(win);
                    } else if (win.rect) {
                        applyRect(win, win.rect);
                    }
                });
            });
        };

        window.addEventListener('resize', handleViewportChange);

        taskbarWindows?.addEventListener(
            'wheel',
            (event) => {
                if (
                    Math.abs(event.deltaY) > Math.abs(event.deltaX) &&
                    taskbarWindows.scrollWidth > taskbarWindows.clientWidth
                ) {
                    taskbarWindows.scrollLeft += event.deltaY;
                    event.preventDefault();
                }
            },
            { passive: false },
        );

        registerInitialWindow();
    }
};
