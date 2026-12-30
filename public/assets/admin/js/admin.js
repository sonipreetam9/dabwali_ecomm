document.addEventListener('DOMContentLoaded', function () {
    // 1. Mobile Sidebar Drawer Toggle
    const sidebar = document.getElementById('admSidebar');
    const backdrop = document.getElementById('admSidebarBackdrop');
    const openBtn = document.getElementById('admOpenSidebar');
    const closeBtn = document.getElementById('admCloseSidebar');

    function closeSidebar() {
        sidebar?.classList.remove('show');
        backdrop?.classList.remove('show');
    }

    openBtn?.addEventListener('click', function () {
        sidebar?.classList.add('show');
        backdrop?.classList.add('show');
    });

    closeBtn?.addEventListener('click', closeSidebar);
    backdrop?.addEventListener('click', closeSidebar);

    // 2. Auto Slug Generator (Category / Product Create)
    const slugSource = document.querySelector('.js-slug-source');
    const slugTarget = document.querySelector('.js-slug-target');
    if (slugSource && slugTarget) {
        let userEditedSlug = false;
        slugTarget.addEventListener('input', () => { userEditedSlug = slugTarget.value.trim().length > 0; });

        slugSource.addEventListener('input', function () {
            if (userEditedSlug) return;
            slugTarget.value = this.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        });
    }

    // 3. Auto Build Packing Label (e.g. 5 + kg => "5 kg")
    const weightVal = document.querySelector('.js-weight-val');
    const weightUnit = document.querySelector('.js-weight-unit');
    const packingLabel = document.querySelector('.js-packing-label');

    function syncPackingLabel() {
        if (!weightVal || !weightUnit || !packingLabel) return;
        const v = weightVal.value.trim();
        const u = weightUnit.value;
        if (v) {
            const cleanNum = parseFloat(v);
            packingLabel.value = (isNaN(cleanNum) ? v : cleanNum) + ' ' + u;
        }
    }

    weightVal?.addEventListener('input', syncPackingLabel);
    weightUnit?.addEventListener('change', syncPackingLabel);

    // 4. Single Image Upload Live Preview
    document.querySelectorAll('.js-single-preview').forEach(function (input) {
        input.addEventListener('change', function () {
            const target = document.querySelector(this.dataset.preview);
            if (target && this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = e => { target.src = e.target.result; };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });

    // 5. Multiple Slider Images Live Preview
    document.querySelectorAll('.js-multi-preview').forEach(function (input) {
        input.addEventListener('change', function () {
            const wrap = document.querySelector(this.dataset.preview);
            if (!wrap) return;
            wrap.innerHTML = '';
            Array.from(this.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = e => {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.width = '68px';
                    img.style.height = '68px';
                    img.style.objectFit = 'cover';
                    img.className = 'rounded-2 border';
                    wrap.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        });
    });

    // 6. Password Show/Hide Toggle on Admin Login
    document.querySelectorAll('.js-toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const input = document.querySelector(this.dataset.target);
            if (!input) return;
            const isPass = input.type === 'password';
            input.type = isPass ? 'text' : 'password';
            this.innerHTML = isPass ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        });
    });
});
