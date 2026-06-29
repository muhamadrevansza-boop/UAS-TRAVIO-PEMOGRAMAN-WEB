/* ===== DESTINATION JS ===== */

(function () {
    'use strict';

    let activeCategory = 'All';

    /* ---------- Category Filter ---------- */
    window.filterCategory = function (btn) {
        document.querySelectorAll('.category-tab').forEach(b => b.classList.remove('active-tab'));
        btn.classList.add('active-tab');
        activeCategory = btn.dataset.cat;
        applyFilters();
    };

    /* ---------- Search ---------- */
    document.getElementById('destSearch')?.addEventListener('input', applyFilters);

    function applyFilters() {
        const search  = (document.getElementById('destSearch')?.value || '').toLowerCase();
        const cards   = document.querySelectorAll('.dest-card-wrap');
        let   visible = 0;

        cards.forEach(c => {
            const name     = c.dataset.name;
            const country  = c.dataset.country;
            const category = c.dataset.category;

            const matchSearch   = !search || name.includes(search) || country.includes(search);
            const matchCategory = activeCategory === 'All' || category === activeCategory;

            const show = matchSearch && matchCategory;
            c.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        document.getElementById('noResults').classList.toggle('d-none', visible > 0);
    }

    /* ---------- Detail Modal ---------- */
    window.openDetail = function (d) {
        const flagSrc = d.flag.startsWith('../') ? d.flag : `../dist/img/icons/flags/icon/${d.flag}`;
        const imgSrc  = `../dist/img/${d.img}`;

        document.getElementById('destModalBody').innerHTML = `
            <div class="row g-4">
                <div class="col-md-6">
                    <img src="${imgSrc}" alt="${d.name}" class="dest-modal-img">
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <img src="${flagSrc}" alt="flag" height="18">
                        <span class="text-xs text-secondary">${d.country}</span>
                        <span class="badge bg-gradient-info ms-auto">${d.category}</span>
                    </div>
                    <h4 class="fw-bold mb-1">${d.name}</h4>
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-star-fill text-warning me-1"></i>
                        <span class="fw-bold me-2">${d.rating}</span>
                        <span class="text-xs text-secondary">/ 5.0 rating</span>
                    </div>
                    <p class="text-sm text-secondary mb-3">${d.desc}</p>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="detail-info-chip">
                                <p class="text-xs text-secondary mb-0">Duration</p>
                                <p class="fw-semibold mb-0">${d.duration}</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="detail-info-chip">
                                <p class="text-xs text-secondary mb-0">Best Season</p>
                                <p class="fw-semibold mb-0">${d.best_season}</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="detail-info-chip">
                                <p class="text-xs text-secondary mb-0">Package Includes</p>
                                <p class="fw-semibold mb-0 text-xs">✈️ Airfare &nbsp;🏨 Hotel &nbsp;🍳 Breakfast &nbsp;🚌 Transfer</p>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-xs text-secondary mb-0">Starting from</p>
                            <h4 class="fw-bold text-dark mb-0">$${Number(d.price).toLocaleString()}<span class="text-sm text-secondary"> / person</span></h4>
                        </div>
                        <a href="booking.php" class="btn bg-gradient-dark px-4">Book Now</a>
                    </div>
                </div>
            </div>`;

        new bootstrap.Modal(document.getElementById('destModal')).show();
    };

})();
