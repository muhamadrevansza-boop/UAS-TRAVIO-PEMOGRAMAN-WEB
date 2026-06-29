/* ===== PROFILE JS ===== */

(function () {
    'use strict';

    /* ---------- Edit Profile ---------- */
    const editBtn    = document.getElementById('editProfileBtn');
    const saveBtn    = document.getElementById('saveProfileBtn');
    const cancelBtn  = document.getElementById('cancelEditBtn');
    const saveRow    = document.getElementById('saveRow');

    const fields = ['name', 'email', 'phone', 'address'];

    function toggleEdit(editing) {
        fields.forEach(f => {
            document.getElementById('view-' + f)?.classList.toggle('d-none', editing);
            document.getElementById('input-' + f)?.classList.toggle('d-none', !editing);
        });
        saveRow.classList.toggle('d-none', !editing);
        editBtn.classList.toggle('d-none', editing);
    }

    editBtn?.addEventListener('click', () => toggleEdit(true));

    cancelBtn?.addEventListener('click', () => toggleEdit(false));

    saveBtn?.addEventListener('click', () => {
        fields.forEach(f => {
            const view  = document.getElementById('view-' + f);
            const input = document.getElementById('input-' + f);
            if (view && input) view.textContent = input.value;
        });
        const nameEl = document.getElementById('displayName');
        const nameInput = document.getElementById('input-name');
        if (nameEl && nameInput) nameEl.textContent = nameInput.value;
        toggleEdit(false);
        showToast('Profile updated successfully!', 'success');
    });

    /* ---------- Avatar Upload ---------- */
    document.getElementById('avatarInput')?.addEventListener('change', function () {
        if (!this.files[0]) return;
        const reader = new FileReader();
        reader.onload = e => document.getElementById('profileAvatar').src = e.target.result;
        reader.readAsDataURL(this.files[0]);
    });

    /* ---------- Add Card ---------- */
    window.addCard = function () {
        const num = document.getElementById('newCardNum').value.trim().replace(/\s/g,'');
        const exp = document.getElementById('newCardExp').value.trim();
        const cvv = document.getElementById('newCardCvv').value.trim();

        if (num.length < 16 || !exp || cvv.length < 3) {
            showToast('Please fill all card fields correctly.', 'danger');
            return;
        }

        const last4 = num.slice(-4);
        const container = document.getElementById('cardsContainer');
        const cardEl = document.createElement('div');
        cardEl.className = 'col-12';
        cardEl.innerHTML = `
            <div class="credit-card-display" style="background:linear-gradient(135deg,#4776e6,#8e54e9)">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-white text-xs mb-1 opacity-7">Credit Card</p>
                        <p class="text-white fw-bold mb-0">**** **** **** ${last4}</p>
                    </div>
                    <img src="../dist/img/credit/mastercard.png" alt="MC" height="22">
                </div>
                <div class="d-flex justify-content-between align-items-end mt-3">
                    <div>
                        <p class="text-white text-xs mb-0 opacity-7">Card Holder</p>
                        <p class="text-white fw-semibold mb-0 text-sm">NEW CARD</p>
                    </div>
                    <div class="text-end">
                        <p class="text-white text-xs mb-0 opacity-7">Expires</p>
                        <p class="text-white fw-semibold mb-0 text-sm">${exp}</p>
                    </div>
                </div>
            </div>`;
        container.appendChild(cardEl);

        document.getElementById('newCardNum').value = '';
        document.getElementById('newCardExp').value = '';
        document.getElementById('newCardCvv').value = '';
        document.getElementById('addCardModal').classList.add('d-none');
        showToast('Card added successfully!', 'success');
    };

    /* ---------- Toast Helper ---------- */
    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.style.cssText = `
            position:fixed;bottom:24px;right:24px;z-index:9999;
            background:${type === 'success' ? '#344767' : '#f44335'};
            color:#fff;padding:12px 20px;border-radius:8px;
            font-size:13px;font-weight:500;box-shadow:0 4px 20px rgba(0,0,0,.25);
            animation:slideIn .3s ease;`;
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }

    /* ---------- Animate Points ---------- */
    function animateCount(el, target, duration = 1200) {
        let start = 0;
        const step = target / (duration / 16);
        const timer = setInterval(() => {
            start = Math.min(start + step, target);
            el.textContent = Math.round(start).toLocaleString();
            if (start >= target) clearInterval(timer);
        }, 16);
    }
    const pointsEl = document.getElementById('pointsDisplay');
    if (pointsEl) animateCount(pointsEl, 0);

})();
