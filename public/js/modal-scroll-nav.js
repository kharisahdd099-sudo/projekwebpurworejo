document.addEventListener("DOMContentLoaded", function () {
    const modules = [
        "/pengguna",
        "/kategori",
        "/subkategori",
        "/konten",
        "/promotor",
        "/admin"
    ];

    const rawPath = window.location.pathname.replace(/\/+$/, "").toLowerCase();
    const editMatch = rawPath.match(/^\/(pengguna|kategori|subkategori|konten|promotor|admin)\/([^/]+)\/edit$/i);
    const isEditPage = Boolean(editMatch);

    const currentModule = editMatch ? "/" + editMatch[1].toLowerCase() : rawPath;
    const currentRecordId = editMatch ? editMatch[2] : null;
    const currentIndex = modules.indexOf(currentModule);

    function isVisible(el) {
        if (!el) return false;
        const style = window.getComputedStyle(el);
        if (style.display === "none" || style.visibility === "hidden" || parseFloat(style.opacity) === 0) {
            return false;
        }
        const rect = el.getBoundingClientRect();
        return rect.width > 80 && rect.height > 80;
    }

    function getOpenModal() {
        const selectors = [
            "#modalTambahPengguna.modal-aktif",
            "#modalTambahKategori.modal-aktif",
            "#modalTambahSubkategori.modal-aktif",
            "#modalTambahKonten.modal-aktif",
            "#modalTambahPromotor.modal-aktif",
            "#modalTambahAdmin.modal-aktif",
            '[id^="modalTambah"].modal-aktif',
            '[id*="modalTambah"].modal-aktif',
            ".modal-aktif",
            "#modalTambahPengguna",
            "#modalTambahKategori",
            '[id^="modalTambah"]',
            '[id*="modalTambah"]',
            ".modal.show",
            ".modal.active",
            ".modal.open",
            ".modal"
        ];
        for (const sel of selectors) {
            const items = document.querySelectorAll(sel);
            for (const el of items) {
                if (isVisible(el)) {
                    return el;
                }
            }
        }
        return null;
    }

    function activateModalElement(modalEl) {
        if (!modalEl) return;
        if (modalEl.parentElement !== document.body) {
            document.body.appendChild(modalEl);
        }
        modalEl.classList.add("modal-aktif", "show", "active", "open");
        modalEl.setAttribute("aria-hidden", "false");
        modalEl.style.display = "flex";
        modalEl.style.opacity = "1";
        modalEl.style.visibility = "visible";
    }

    function tryOpenModalByModule() {
        const modName = currentModule.replace(/^\//, "");
        const capMod = modName.charAt(0).toUpperCase() + modName.slice(1);
        const fnNames = [
            `bukaModal${capMod}`,
            "bukaModalKategori",
            "bukaModalTambah",
            "bukaModalSubkategori",
            "bukaModalKonten",
            "bukaModalPromotor",
            "bukaModalAdmin",
            "bukaModal"
        ];

        for (const fnName of fnNames) {
            if (typeof window[fnName] === "function") {
                try {
                    window[fnName]();
                    if (getOpenModal()) return true;
                } catch (_) {}
            }
        }

        const btnSelectors = [
            '[onclick*="bukaModalKategori"]',
            '[onclick*="bukaModalTambah"]',
            '[onclick*="bukaModal"]',
            '[onclick*="tambah"]',
            '[onclick*="Tambah"]',
            '[data-bs-target*="tambah"]',
            '[data-target*="tambah"]',
            '[class*="btn-tambah"]'
        ];
        for (const sel of btnSelectors) {
            const btn = document.querySelector(sel);
            if (btn) {
                btn.click();
                if (getOpenModal()) return true;
            }
        }

        const modalEl = document.querySelector(
            `#modalTambah${capMod}, #modalTambahKategori, #modalTambahPengguna, [id^="modalTambah"], [id*="modalTambah"], [class*="modal-"][class*="-overlay"]`
        );
        if (modalEl) {
            activateModalElement(modalEl);
            return true;
        }
        return false;
    }

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get("open") === "tambah") {
        let attempts = 0;
        const openerTimer = setInterval(() => {
            attempts++;
            const opened = tryOpenModalByModule();
            if (opened || attempts >= 10) {
                clearInterval(openerTimer);
            }
        }, 120);
    }

    async function findFirstEditUrlOnModule(targetModule) {
        try {
            const res = await fetch(targetModule, { credentials: "same-origin" });
            if (!res.ok) return null;
            const html = await res.text();
            const doc = new DOMParser().parseFromString(html, "text/html");
            const editLink = doc.querySelector('a[href*="/edit"]');
            if (editLink) {
                const href = editLink.getAttribute("href");
                if (href) return new URL(href, window.location.origin).pathname;
            }
        } catch (_) {}
        return null;
    }

    async function navigateEditModule(targetModule) {
        if (currentRecordId) {
            const directEditUrl = `${targetModule}/${currentRecordId}/edit`;
            try {
                const res = await fetch(directEditUrl, { method: "GET", credentials: "same-origin" });
                if (res.ok && !res.redirected) {
                    window.location.href = directEditUrl;
                    return;
                }
            } catch (_) {}
        }

        const firstEditUrl = await findFirstEditUrlOnModule(targetModule);
        window.location.href = firstEditUrl || (currentRecordId ? `${targetModule}/${currentRecordId}/edit` : targetModule);
    }

    function checkEdgeForElement(el) {
        const hasScroll = el.scrollHeight > el.clientHeight + 4;
        if (!hasScroll) return { atTop: true, atBottom: true };
        return {
            atTop: el.scrollTop <= 4,
            atBottom: el.scrollTop + el.clientHeight >= el.scrollHeight - 8
        };
    }

    function getScrollMetrics(modal) {
        if (modal) {
            const box = modal.querySelector(
                '[class*="modal-"][class*="-body"], [class*="modal"][class*="body"], .modal-body, [class*="modal-"][class*="-box"], [class*="modal"][class*="content"], .modal-content'
            ) || modal;
            return checkEdgeForElement(box);
        }

        const docEl = document.scrollingElement || document.documentElement;
        const winHasScroll = docEl.scrollHeight > window.innerHeight + 4;
        let atTop = !winHasScroll || window.scrollY <= 4;
        let atBottom = !winHasScroll || (window.scrollY + window.innerHeight >= docEl.scrollHeight - 8);

        const allEls = document.querySelectorAll("div, section, main, article, aside");
        for (const el of allEls) {
            if (el.scrollHeight > el.clientHeight + 20) {
                const style = window.getComputedStyle(el);
                if (style.overflowY === "auto" || style.overflowY === "scroll" || style.overflow === "auto" || style.overflow === "scroll") {
                    const edge = checkEdgeForElement(el);
                    if (!edge.atTop) atTop = false;
                    if (!edge.atBottom) atBottom = false;
                }
            }
        }

        return { atTop, atBottom };
    }

    let isRedirecting = false;
    let wheelAccumulator = 0;

    window.addEventListener("wheel", function (e) {
        if (isRedirecting || currentIndex === -1) return;

        const tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : "";
        if (tag === "select") return;

        const modal = getOpenModal();
        if (!modal && !isEditPage) return;

        const { atTop, atBottom } = getScrollMetrics(modal);

        if (e.deltaY > 0 && atBottom && currentIndex < modules.length - 1) {
            wheelAccumulator += e.deltaY;
            if (wheelAccumulator >= 60) {
                isRedirecting = true;
                const nextMod = modules[currentIndex + 1];
                if (isEditPage) {
                    navigateEditModule(nextMod);
                } else {
                    window.location.href = `${nextMod}?open=tambah`;
                }
            }
        } else if (e.deltaY < 0 && atTop && currentIndex > 0) {
            wheelAccumulator += e.deltaY;
            if (wheelAccumulator <= -60) {
                isRedirecting = true;
                const prevMod = modules[currentIndex - 1];
                if (isEditPage) {
                    navigateEditModule(prevMod);
                } else {
                    window.location.href = `${prevMod}?open=tambah`;
                }
            }
        } else if ((e.deltaY > 0 && !atBottom) || (e.deltaY < 0 && !atTop)) {
            wheelAccumulator = 0;
        }
    }, { passive: true, capture: true });
});
