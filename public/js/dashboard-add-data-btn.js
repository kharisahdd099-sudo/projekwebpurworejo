(function () {
    const HARI_LIST = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const BULAN_LIST = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    function isLeftOfHeader(el, pageHeader) {
        if (!pageHeader || !el) return false;
        const headerRect = pageHeader.getBoundingClientRect();
        const elRect = el.getBoundingClientRect();
        return elRect.top >= headerRect.bottom - 4 && elRect.left < headerRect.right;
    }

    function cleanupLeftDuplicates(pageHeader) {
        document.querySelectorAll('button, a').forEach(function (el) {
            if (el.id === 'globalAddDataBtn') return;
            const txt = (el.textContent || '').replace(/\s+/g, ' ').trim().toLowerCase();
            if ((txt === '+ tambah data' || txt === 'tambah data') && isLeftOfHeader(el, pageHeader)) {
                el.remove();
            }
        });
    }

    function getModuleTitle() {
        const titleEl = document.querySelector('.page-title-box h1');
        const raw = titleEl ? titleEl.textContent.replace(/\s+/g, ' ').trim() : '';
        if (!raw) return 'Tambah Data Dashboard';

        const words = raw.toLowerCase().split(' ').map(function (w) {
            return w.charAt(0).toUpperCase() + w.slice(1);
        });
        const formatted = words.join(' ');
        if (formatted.toLowerCase().startsWith('data ')) {
            return 'Tambah ' + formatted;
        }
        return 'Tambah ' + formatted;
    }

    function ensureModalExists() {
        if (document.getElementById('globalAddDataModalBackdrop')) return;

        const style = document.createElement('style');
        style.id = 'globalAddDataModalStyle';
        style.textContent = `
            @keyframes modalBackdropIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            @keyframes modalBoxIn {
                from {
                    opacity: 0;
                    transform: translateY(16px) scale(0.96);
                }
                to {
                    opacity: 1;
                    transform: translateY(0) scale(1);
                }
            }
            @keyframes dateBannerPulse {
                0% { transform: scale(0.985); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.22); }
                100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(37, 99, 235, 0); }
            }

            .global-modal-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.45);
                display: none;
                align-items: center;
                justify-content: center;
                padding: 16px;
                z-index: 9999;
                backdrop-filter: blur(2px);
            }
            .global-modal-backdrop.open {
                display: flex;
                animation: modalBackdropIn 0.22s ease forwards;
            }
            .global-modal-backdrop.closing {
                display: flex;
                opacity: 0;
                transition: opacity 0.18s ease;
            }
            .global-modal-box {
                width: 100%;
                max-width: 560px;
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 14px;
                box-shadow: 0 24px 55px rgba(15, 23, 42, 0.24);
                overflow: hidden;
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
            .global-modal-backdrop.open .global-modal-box {
                animation: modalBoxIn 0.28s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }
            .global-modal-backdrop.closing .global-modal-box {
                opacity: 0;
                transform: translateY(10px) scale(0.97);
                transition: all 0.18s ease;
            }

            .global-modal-header {
                padding: 18px 24px;
                border-bottom: 1px solid #e2e8f0;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }
            .global-modal-title-wrap {
                display: flex;
                align-items: center;
                gap: 10px;
            }
            .global-modal-title-icon {
                color: #2563eb;
                font-size: 16px;
            }
            .global-modal-title {
                font-size: 16px;
                font-weight: 700;
                color: #1e293b;
                letter-spacing: -0.2px;
            }
            .global-modal-close {
                background: transparent;
                border: none;
                color: #64748b;
                font-size: 18px;
                cursor: pointer;
                padding: 6px 8px;
                border-radius: 8px;
                transition: all 0.2s ease;
            }
            .global-modal-close:hover {
                background: #f1f5f9;
                color: #0f172a;
                transform: rotate(90deg);
            }

            .global-modal-body {
                padding: 20px 24px 22px;
                display: flex;
                flex-direction: column;
                gap: 16px;
            }

            .global-date-banner {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 12px 16px;
                background: #eff6ff;
                border: 1px solid #bfdbfe;
                border-radius: 10px;
                color: #1d4ed8;
                font-size: 14px;
                font-weight: 600;
            }
            .global-date-banner.pulse {
                animation: dateBannerPulse 0.32s ease;
            }

            .global-grid-2 {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 14px 16px;
            }
            .global-form-group {
                display: flex;
                flex-direction: column;
                gap: 7px;
            }
            .global-form-label {
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 0.6px;
                text-transform: uppercase;
                color: #475569;
            }
            .global-form-select,
            .global-form-input {
                width: 100%;
                height: 42px;
                padding: 0 12px;
                border: 1px solid #cbd5e1;
                border-radius: 9px;
                font-family: inherit;
                font-size: 14px;
                font-weight: 500;
                color: #1e293b;
                background: #ffffff;
                transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
            }
            .global-form-select:focus,
            .global-form-input:focus {
                outline: none;
                border-color: #2563eb;
                box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
            }

            .global-section-heading {
                font-size: 11.5px;
                font-weight: 700;
                letter-spacing: 0.6px;
                text-transform: uppercase;
                color: #475569;
                margin-top: 2px;
            }
            .global-grid-3 {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 12px;
            }
            .status-label-verified {
                color: #2563eb;
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 0.5px;
                text-transform: uppercase;
            }
            .status-label-waiting {
                color: #d97706;
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 0.5px;
                text-transform: uppercase;
            }
            .status-label-revision {
                color: #16a34a;
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 0.5px;
                text-transform: uppercase;
            }

            .global-modal-footer {
                padding: 16px 24px;
                border-top: 1px solid #e2e8f0;
                background: #ffffff;
                display: flex;
                justify-content: flex-end;
                gap: 10px;
            }
            .btn-modal-cancel {
                height: 38px;
                padding: 0 18px;
                border: 1px solid #cbd5e1;
                background: #ffffff;
                color: #334155;
                border-radius: 9px;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.2s ease;
            }
            .btn-modal-cancel:hover {
                background: #f8fafc;
                border-color: #94a3b8;
            }
            .btn-modal-submit {
                height: 38px;
                padding: 0 20px;
                border: none;
                background: #1d4ed8;
                color: #ffffff;
                border-radius: 9px;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                box-shadow: 0 4px 12px rgba(29, 78, 216, 0.25);
                transition: all 0.2s ease;
            }
            .btn-modal-submit:hover {
                background: #1e40af;
                transform: translateY(-1px);
            }
            .btn-modal-submit:active {
                transform: translateY(0) scale(0.98);
            }

            .global-toast-msg {
                position: fixed;
                bottom: 22px;
                right: 22px;
                background: #0f172a;
                color: #ffffff;
                padding: 12px 18px;
                border-radius: 10px;
                font-size: 13px;
                font-weight: 500;
                box-shadow: 0 12px 28px rgba(15, 23, 42, 0.25);
                z-index: 10000;
                opacity: 0;
                transform: translateY(12px);
                transition: all 0.26s cubic-bezier(0.16, 1, 0.3, 1);
                pointer-events: none;
            }
            .global-toast-msg.show {
                opacity: 1;
                transform: translateY(0);
            }

            @media (max-width: 560px) {
                .global-grid-2,
                .global-grid-3 {
                    grid-template-columns: 1fr;
                }
            }
        `;
        document.head.appendChild(style);

        const tanggalOptions = Array.from({ length: 31 }, function (_, idx) {
            const d = idx + 1;
            return '<option value="' + d + '"' + (d === 1 ? ' selected' : '') + '>' + d + '</option>';
        }).join('');

        const backdrop = document.createElement('div');
        backdrop.id = 'globalAddDataModalBackdrop';
        backdrop.className = 'global-modal-backdrop';
        backdrop.innerHTML = `
            <div class="global-modal-box" role="dialog" aria-modal="true" aria-labelledby="globalModalTitle">
                <div class="global-modal-header">
                    <div class="global-modal-title-wrap">
                        <i class="fa-regular fa-calendar-plus global-modal-title-icon"></i>
                        <div class="global-modal-title" id="globalModalTitle">Tambah Data Keuangan Daerah</div>
                    </div>
                    <button type="button" class="global-modal-close" id="globalModalCloseBtn" aria-label="Tutup">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <form id="globalAddDataForm">
                    <div class="global-modal-body">
                        <div class="global-date-banner" id="globalDateBanner">
                            <i class="fa-regular fa-calendar-check"></i>
                            <span id="globalDateBannerText">Selasa, 1 Desember 2026</span>
                        </div>

                        <div class="global-grid-2">
                            <div class="global-form-group">
                                <label class="global-form-label" for="globalHariSelect">HARI</label>
                                <select class="global-form-select" id="globalHariSelect" name="hari">
                                    <option value="Senin">Senin</option>
                                    <option value="Selasa" selected>Selasa</option>
                                    <option value="Rabu">Rabu</option>
                                    <option value="Kamis">Kamis</option>
                                    <option value="Jumat">Jumat</option>
                                    <option value="Sabtu">Sabtu</option>
                                    <option value="Minggu">Minggu</option>
                                </select>
                            </div>
                            <div class="global-form-group">
                                <label class="global-form-label" for="globalTanggalSelect">TANGGAL</label>
                                <select class="global-form-select" id="globalTanggalSelect" name="tanggal">
                                    ${tanggalOptions}
                                </select>
                            </div>
                            <div class="global-form-group">
                                <label class="global-form-label" for="globalBulanSelect">BULAN</label>
                                <select class="global-form-select" id="globalBulanSelect" name="bulan">
                                    <option value="Januari">Januari</option>
                                    <option value="Februari">Februari</option>
                                    <option value="Maret">Maret</option>
                                    <option value="April">April</option>
                                    <option value="Mei">Mei</option>
                                    <option value="Juni">Juni</option>
                                    <option value="Juli">Juli</option>
                                    <option value="Agustus">Agustus</option>
                                    <option value="September">September</option>
                                    <option value="Oktober">Oktober</option>
                                    <option value="November">November</option>
                                    <option value="Desember" selected>Desember</option>
                                </select>
                            </div>
                            <div class="global-form-group">
                                <label class="global-form-label" for="globalTahunSelect">TAHUN</label>
                                <select class="global-form-select" id="globalTahunSelect" name="tahun">
                                    <option value="2025">2025</option>
                                    <option value="2026" selected>2026</option>
                                    <option value="2027">2027</option>
                                </select>
                            </div>
                        </div>

                        <div class="global-section-heading">INPUT DATA SPJ (SURAT PERTANGGUNG JAWABAN)</div>

                        <div class="global-grid-3">
                            <div class="global-form-group">
                                <label class="status-label-verified" for="globalVerifiedInput">SUDAH VERIFIKASI</label>
                                <input type="number" class="global-form-input" id="globalVerifiedInput" name="sudah_verifikasi" min="0" step="1" value="36" required>
                            </div>
                            <div class="global-form-group">
                                <label class="status-label-waiting" for="globalWaitingInput">MENUNGGU</label>
                                <input type="number" class="global-form-input" id="globalWaitingInput" name="menunggu" min="0" step="1" value="9" required>
                            </div>
                            <div class="global-form-group">
                                <label class="status-label-revision" for="globalRevisionInput">PERBAIKAN</label>
                                <input type="number" class="global-form-input" id="globalRevisionInput" name="perbaikan" min="0" step="1" value="2" required>
                            </div>
                        </div>
                    </div>

                    <div class="global-modal-footer">
                        <button type="button" class="btn-modal-cancel" id="globalModalCancelBtn">Batal</button>
                        <button type="submit" class="btn-modal-submit">Simpan Data</button>
                    </div>
                </form>
            </div>
        `;
        document.body.appendChild(backdrop);

        const toast = document.createElement('div');
        toast.id = 'globalToastMsg';
        toast.className = 'global-toast-msg';
        document.body.appendChild(toast);

        const hariSelect = document.getElementById('globalHariSelect');
        const tanggalSelect = document.getElementById('globalTanggalSelect');
        const bulanSelect = document.getElementById('globalBulanSelect');
        const tahunSelect = document.getElementById('globalTahunSelect');
        const bannerEl = document.getElementById('globalDateBanner');
        const bannerTextEl = document.getElementById('globalDateBannerText');

        function updateBannerDate(animate) {
            bannerTextEl.textContent =
                hariSelect.value + ', ' +
                tanggalSelect.value + ' ' +
                bulanSelect.value + ' ' +
                tahunSelect.value;

            if (animate) {
                bannerEl.classList.remove('pulse');
                void bannerEl.offsetWidth;
                bannerEl.classList.add('pulse');
            }
        }

        [hariSelect, tanggalSelect, bulanSelect, tahunSelect].forEach(function (sel) {
            sel.addEventListener('change', function () {
                updateBannerDate(true);
            });
        });

        function closeModal() {
            if (!backdrop.classList.contains('open') || backdrop.classList.contains('closing')) return;
            backdrop.classList.add('closing');
            setTimeout(function () {
                backdrop.classList.remove('open', 'closing');
            }, 180);
        }

        function openModal() {
            document.getElementById('globalModalTitle').textContent = getModuleTitle();
            updateBannerDate(false);
            backdrop.classList.remove('closing');
            backdrop.classList.add('open');
            setTimeout(function () {
                hariSelect.focus();
            }, 60);
        }

        document.getElementById('globalModalCloseBtn').addEventListener('click', closeModal);
        document.getElementById('globalModalCancelBtn').addEventListener('click', closeModal);
        backdrop.addEventListener('click', function (e) {
            if (e.target === backdrop) closeModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && backdrop.classList.contains('open')) closeModal();
        });

        document.getElementById('globalAddDataForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const payload = {
                tanggal_label: bannerTextEl.textContent,
                hari: hariSelect.value,
                tanggal: parseInt(tanggalSelect.value, 10),
                bulan: bulanSelect.value,
                tahun: parseInt(tahunSelect.value, 10),
                sudah_verifikasi: parseInt(document.getElementById('globalVerifiedInput').value || '0', 10),
                menunggu: parseInt(document.getElementById('globalWaitingInput').value || '0', 10),
                perbaikan: parseInt(document.getElementById('globalRevisionInput').value || '0', 10)
            };

            document.dispatchEvent(new CustomEvent('dashboard:data-saved', {
                detail: payload
            }));

            closeModal();

            toast.textContent = 'Data (' + payload.tanggal_label + ') berhasil disimpan!';
            toast.classList.add('show');
            setTimeout(function () {
                toast.classList.remove('show');
            }, 2600);
        });

        window.__openGlobalAddDataModal = openModal;
    }

    function injectAddDataButton() {
        ensureModalExists();

        const pageHeader = document.querySelector('.page-header');
        const targetContainer =
            (pageHeader && pageHeader.parentElement) ||
            document.querySelector('.content-area') ||
            document.querySelector('main.content-area') ||
            document.querySelector('main') ||
            document.querySelector('.main-wrapper');

        if (!targetContainer) return false;

        cleanupLeftDuplicates(pageHeader);

        if (document.getElementById('globalAddDataBtn')) return true;

        if (!document.getElementById('globalAddDataBtnStyle')) {
            const style = document.createElement('style');
            style.id = 'globalAddDataBtnStyle';
            style.textContent = `
                .global-header-row {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    flex-wrap: wrap;
                    gap: 16px;
                    margin-bottom: 22px;
                    width: 100%;
                }
                .global-header-row .page-header {
                    margin-bottom: 0 !important;
                }
                .btn-global-add-data {
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                    height: 38px;
                    padding: 0 16px;
                    margin-left: auto;
                    background: #1d4ed8;
                    border: none;
                    border-radius: 8px;
                    font-family: 'Plus Jakarta Sans', sans-serif;
                    font-size: 13px;
                    font-weight: 600;
                    color: #ffffff;
                    cursor: pointer;
                    box-shadow: 0 2px 8px rgba(29, 78, 216, 0.25);
                    transition: all 0.2s ease;
                    flex-shrink: 0;
                    text-decoration: none;
                }
                .btn-global-add-data:hover {
                    background: #1e40af;
                    transform: translateY(-1px);
                }
            `;
            document.head.appendChild(style);
        }

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.id = 'globalAddDataBtn';
        btn.className = 'btn-global-add-data';
        btn.innerHTML = '<i class="fa-solid fa-plus"></i><span>Tambah Data</span>';

        if (pageHeader && pageHeader.parentNode) {
            let wrapper = pageHeader.parentElement.classList.contains('global-header-row')
                ? pageHeader.parentElement
                : null;

            if (!wrapper) {
                wrapper = document.createElement('div');
                wrapper.className = 'global-header-row';
                pageHeader.parentNode.insertBefore(wrapper, pageHeader);
                wrapper.appendChild(pageHeader);
            }
            wrapper.appendChild(btn);
        } else {
            let wrapper = targetContainer.querySelector('.global-header-row');
            if (!wrapper) {
                wrapper = document.createElement('div');
                wrapper.className = 'global-header-row';
                targetContainer.prepend(wrapper);
            }
            wrapper.appendChild(btn);
        }

        btn.addEventListener('click', function () {
            if (typeof window.__openGlobalAddDataModal === 'function') {
                window.__openGlobalAddDataModal();
            }
        });

        return true;
    }

    function init() {
        injectAddDataButton();

        const observer = new MutationObserver(function () {
            injectAddDataButton();
        });

        observer.observe(document.documentElement || document.body, {
            childList: true,
            subtree: true
        });

        window.addEventListener('load', function () {
            injectAddDataButton();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
