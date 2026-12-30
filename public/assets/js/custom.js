document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // ---------------------------------------------------------
    // 1. Cart Quantity Increase / Decrease via AJAX
    // ---------------------------------------------------------
    document.querySelectorAll('.js-cart-qty-btn').forEach(function (btn) {
        btn.addEventListener('click', async function () {
            const url = this.dataset.url;
            const action = this.dataset.action;
            const row = this.closest('.eco-cart-row');
            const qtyInput = row.querySelector('.js-cart-qty-val');
            const subtotalEl = row.querySelector('.js-item-subtotal');

            // Prevent unnecessary call if already at 1 and clicking decrease
            if (action === 'decrease' && parseInt(qtyInput.value, 10) <= 1) {
                return;
            }

            this.disabled = true;

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ action: action })
                });

                const data = await response.json();

                if (data.status) {
                    qtyInput.value = data.quantity;
                    if (subtotalEl) subtotalEl.textContent = data.item_subtotal;

                    const grandTotalEl = document.getElementById('jsGrandTotal');
                    const totalMrpEl = document.getElementById('jsTotalMrp');
                    const totalSavingsEl = document.getElementById('jsTotalSavings');

                    if (grandTotalEl) grandTotalEl.textContent = data.grand_total;
                    if (totalMrpEl) totalMrpEl.textContent = data.total_mrp;
                    if (totalSavingsEl) totalSavingsEl.textContent = data.total_savings;

                    document.querySelectorAll('.js-cart-count').forEach(el => {
                        el.textContent = data.cart_count;
                    });
                }
            } catch (err) {
                console.error('Cart update error:', err);
            } finally {
                this.disabled = false;
            }
        });
    });

    // ---------------------------------------------------------
    // 2. Product Details Page Quantity +/- Selector
    // ---------------------------------------------------------
    const detailMinus = document.querySelector('.js-detail-qty-minus');
    const detailPlus = document.querySelector('.js-detail-qty-plus');
    const detailInput = document.querySelector('.js-detail-qty-input');

    if (detailMinus && detailPlus && detailInput) {
        detailMinus.addEventListener('click', () => {
            const val = parseInt(detailInput.value, 10) || 1;
            if (val > 1) detailInput.value = val - 1;
        });

        detailPlus.addEventListener('click', () => {
            const val = parseInt(detailInput.value, 10) || 1;
            if (val < 50) detailInput.value = val + 1;
        });
    }

    // ---------------------------------------------------------
    // 3. Product Details Multi-Image Slider Thumbnail Sync
    // ---------------------------------------------------------
    const sliderEl = document.getElementById('ecoProductSlider');
    const thumbBtns = document.querySelectorAll('.js-slider-thumb');

    if (sliderEl && thumbBtns.length) {
        sliderEl.addEventListener('slid.bs.carousel', function (event) {
            thumbBtns.forEach((btn, idx) => {
                btn.classList.toggle('active', idx === event.to);
            });
        });
    }

    // ---------------------------------------------------------
    // 4. Live Search Auto-Suggestions in Desktop Header
    // ---------------------------------------------------------
    const searchInput = document.querySelector('.js-live-search');
    const dropdown = document.querySelector('.js-search-dropdown');
    let searchTimer = null;

    if (searchInput && dropdown) {
        searchInput.addEventListener('input', function () {
            const q = this.value.trim();
            const suggestUrl = this.dataset.suggestUrl;

            clearTimeout(searchTimer);

            if (q.length < 2) {
                dropdown.classList.add('d-none');
                dropdown.innerHTML = '';
                return;
            }

            searchTimer = setTimeout(async () => {
                try {
                    const res = await fetch(`${suggestUrl}?q=${encodeURIComponent(q)}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const items = await res.json();

                    if (!items.length) {
                        dropdown.innerHTML = '<div class="p-3 small text-muted text-center">No matching products found.</div>';
                        dropdown.classList.remove('d-none');
                        return;
                    }

                    dropdown.innerHTML = items.map(item => `
                        <a href="${item.url}" class="eco-suggest-item">
                            <img src="${item.image}" alt="${item.name}">
                            <div class="flex-grow-1">
                                <div class="fw-semibold small">${item.name}</div>
                                <div class="text-muted" style="font-size: 0.78rem;">${item.packing}</div>
                            </div>
                            <div class="fw-bold text-success small">₹${item.price}</div>
                        </a>
                    `).join('');

                    dropdown.classList.remove('d-none');
                } catch (err) {
                    console.error('Search suggestion error:', err);
                }
            }, 250);
        });

        document.addEventListener('click', function (e) {
            if (!searchInput.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('d-none');
            }
        });
    }
});
