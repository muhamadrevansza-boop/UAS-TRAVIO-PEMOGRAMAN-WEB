/* ===== BOOKING JS ===== */

(function () {
    'use strict';

    let currentPkgId   = null;
    let currentPkgName = null;
    let currentPrice   = 0;
    let bookings       = [];

    /* ---------- Modal ---------- */
    window.openBookingModal = function (id, name, price) {
        currentPkgId   = id;
        currentPkgName = name;
        currentPrice   = price;

        document.getElementById('modalPackageName').textContent = name;
        document.getElementById('modalBasePrice').textContent   = '$' + price.toLocaleString() + ' / person';
        document.getElementById('bookingGuests').value          = '1';
        document.getElementById('bookingDate').value            = '';
        document.getElementById('bookingName').value            = '';
        document.getElementById('bookingNote').value            = '';
        updateTotal();

        const modal = new bootstrap.Modal(document.getElementById('bookingModal'));
        modal.show();
    };

    window.updateTotal = function () {
        const guests = parseInt(document.getElementById('bookingGuests').value) || 1;
        const total  = currentPrice * guests;
        document.getElementById('modalTotal').textContent = '$' + total.toLocaleString();
    };

    window.confirmBooking = function () {
        const name   = document.getElementById('bookingName').value.trim();
        const date   = document.getElementById('bookingDate').value;
        const guests = parseInt(document.getElementById('bookingGuests').value);

        if (!name) { showToast('Please enter your name.', 'danger'); return; }
        if (!date) { showToast('Please select a travel date.', 'danger'); return; }

        const booking = {
            id:      'TRV-' + Date.now().toString().slice(-6),
            package: currentPkgName,
            name,
            date,
            guests,
            total:   currentPrice * guests,
            status:  'Confirmed',
        };
        bookings.push(booking);
        renderBookingsTable();

        bootstrap.Modal.getInstance(document.getElementById('bookingModal')).hide();
        showToast('Booking confirmed! ID: ' + booking.id, 'success');
    };

    /* ---------- Render Table ---------- */
    function renderBookingsTable() {
        const tbody = document.getElementById('bookingsTableBody');
        const count = document.getElementById('bookingCount');
        count.textContent = bookings.length + ' booking' + (bookings.length !== 1 ? 's' : '');

        if (!bookings.length) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-center text-xs text-secondary py-4">
                <i class="material-symbols-rounded d-block mb-2" style="font-size:32px;color:#ccc">luggage</i>
                No bookings yet.</td></tr>`;
            return;
        }

        tbody.innerHTML = bookings.map(b => `
            <tr>
                <td><p class="text-sm fw-bold mb-0">${b.package}</p><p class="text-xs text-secondary mb-0">${b.id}</p></td>
                <td><p class="text-sm mb-0">${formatDate(b.date)}</p></td>
                <td><p class="text-sm mb-0">${b.guests} guest${b.guests > 1 ? 's' : ''}</p></td>
                <td><p class="text-sm fw-bold mb-0">$${b.total.toLocaleString()}</p></td>
                <td><span class="badge bg-gradient-success">${b.status}</span></td>
                <td><button class="btn btn-link text-danger p-0 text-xs" onclick="cancelBooking('${b.id}')">Cancel</button></td>
            </tr>`).join('');
    }

    window.cancelBooking = function (id) {
        bookings = bookings.map(b => b.id === id ? { ...b, status: 'Cancelled' } : b);
        renderBookingsTable();
        showToast('Booking ' + id + ' has been cancelled.', 'info');
    };

    /* ---------- Filter & Sort ---------- */
    function applyFilters() {
        const search  = document.getElementById('searchInput').value.toLowerCase();
        const sort    = document.getElementById('sortSelect').value;
        const country = document.getElementById('countryFilter').value.toLowerCase();

        let cards = Array.from(document.querySelectorAll('.package-card-wrap'));

        cards.forEach(c => {
            const name = c.dataset.name;
            const loc  = c.dataset.location.toLowerCase();
            const matchSearch  = !search || name.includes(search) || loc.includes(search);
            const matchCountry = !country || loc.includes(country.toLowerCase());
            c.style.display = (matchSearch && matchCountry) ? '' : 'none';
        });

        const container = document.getElementById('packagesContainer');
        const visible   = cards.filter(c => c.style.display !== 'none');

        visible.sort((a, b) => {
            if (sort === 'price-asc')  return +a.dataset.price - +b.dataset.price;
            if (sort === 'price-desc') return +b.dataset.price - +a.dataset.price;
            if (sort === 'days-asc')   return +a.dataset.days  - +b.dataset.days;
            if (sort === 'rating')     return +b.dataset.rating - +a.dataset.rating;
            return 0;
        });
        visible.forEach(c => container.appendChild(c));
    }

    document.getElementById('searchInput')?.addEventListener('input', applyFilters);
    document.getElementById('sortSelect')?.addEventListener('change', applyFilters);
    document.getElementById('countryFilter')?.addEventListener('change', applyFilters);
    document.getElementById('clearFilters')?.addEventListener('click', () => {
        document.getElementById('searchInput').value    = '';
        document.getElementById('sortSelect').value     = 'default';
        document.getElementById('countryFilter').value  = '';
        applyFilters();
    });

    /* ---------- Helpers ---------- */
    function formatDate(dateStr) {
        const d = new Date(dateStr);
        return d.toLocaleDateString('id-ID', { day:'numeric', month:'short', year:'numeric' });
    }

    function showToast(message, type = 'success') {
        const colors = { success: '#344767', danger: '#f44335', info: '#1A73E8' };
        const toast  = document.createElement('div');
        toast.style.cssText = `position:fixed;bottom:24px;right:24px;z-index:9999;
            background:${colors[type] || colors.success};color:#fff;
            padding:12px 20px;border-radius:8px;font-size:13px;font-weight:500;
            box-shadow:0 4px 20px rgba(0,0,0,.25)`;
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3500);
    }

})();
