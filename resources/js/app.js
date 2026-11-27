document.addEventListener('DOMContentLoaded', () => {
    // Mobile navbar toggle
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // AJAX Upvote for Ruang PEKA Aspirations
    document.querySelectorAll('[data-upvote-url]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const url = btn.getAttribute('data-upvote-url');
            const countEl = btn.querySelector('[data-upvote-count]');
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            btn.disabled = true;
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token || '',
                        'Accept': 'application/json',
                    },
                });
                if (res.ok) {
                    const data = await res.json();
                    if (countEl) countEl.textContent = data.upvotes;
                    btn.classList.remove('bg-slate-100', 'text-slate-700');
                    btn.classList.add('bg-amber-400', 'text-slate-950', 'font-bold');
                }
            } catch (e) {
                console.error(e);
            } finally {
                btn.disabled = false;
            }
        });
    });

    // Interactive Modal controls (UMKM Registration)
    const modal = document.getElementById('umkm-modal');
    const openBtns = document.querySelectorAll('[data-open-umkm-modal]');
    const closeBtns = document.querySelectorAll('[data-close-umkm-modal]');
    const programSelect = document.getElementById('modal-program-id');

    openBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!modal) return;
            const progId = btn.getAttribute('data-program-id');
            if (programSelect && progId) {
                programSelect.value = progId;
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    closeBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        });
    });

    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        });
    }

    // Mini Interactive UMKM Digital Readiness Checker
    const checkerChecks = document.querySelectorAll('[data-digital-check]');
    const scoreValueEl = document.getElementById('digital-score-value');
    const scoreBarEl = document.getElementById('digital-score-bar');
    const scoreTitleEl = document.getElementById('digital-score-title');
    const scoreDescEl = document.getElementById('digital-score-desc');

    function updateDigitalScore() {
        if (!checkerChecks.length || !scoreValueEl) return;
        const total = checkerChecks.length;
        const checked = Array.from(checkerChecks).filter((el) => el.checked).length;
        const pct = Math.round((checked / total) * 100);
        scoreValueEl.textContent = `${pct}%`;
        if (scoreBarEl) scoreBarEl.style.width = `${pct}%`;

        if (pct <= 25) {
            scoreTitleEl.textContent = 'Tahap Perintis — Mulai dari PEKA Digitalisasi!';
            scoreDescEl.textContent = 'Yuk ikut bootcamp setup QRIS, katalog WhatsApp, dan pencatatan kas dasar gratis bareng PEKA.';
        } else if (pct <= 75) {
            scoreTitleEl.textContent = 'Siap Tumbuh — Gas ke PEKA Edukasi & Market!';
            scoreDescEl.textContent = 'Fondasimu sudah ada! Saatnya naik kelas dengan branding Gen-Z dan masuk kurasi etalase lokal.';
        } else {
            scoreTitleEl.textContent = 'Siap Ekspansi — Gabung PEKA Connect & Market!';
            scoreDescEl.textContent = 'Usahamu sudah matang secara digital. Hubungkan dengan pembeli komersial & mitra rantai pasok!';
        }
    }

    checkerChecks.forEach((chk) => {
        chk.addEventListener('change', updateDigitalScore);
    });
    updateDigitalScore();
});
