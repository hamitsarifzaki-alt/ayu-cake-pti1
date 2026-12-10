/* Interaksi rekening bank, perubahan formulir, dan pratinjau logo. */
(() => {
    'use strict';
    let selectedBank;
    const initialize = () => {
        const form = document.getElementById('sa-store-form');
        if (!form) return;
        const initial = JSON.parse(document.getElementById('sa-store-initial').textContent);
        const save = form.querySelector('[data-store-save]');
        const cancel = form.querySelector('[data-store-cancel]');
        const initialValue = control => control.name.replaceAll(']', '').split('[').reduce((value, key) => value?.[key], initial);
        const picker = form.querySelector('[data-store-bank-select]');
        /* Tampilkan formulir rekening bank yang dipilih. */
        const showBank = code => {
            picker.value = code;
            selectedBank = picker.value;
            form.querySelectorAll('[data-store-bank]').forEach(bank => {
                bank.hidden = bank.dataset.storeBank !== selectedBank;
            });
        };
        showBank(selectedBank ?? picker.value);
        picker.addEventListener('change', () => showBank(picker.value));
        const normalize = value => String(value ?? '').replace(/\r\n/g, '\n').trim();
        const dirty = () => [...form.elements].some(control => {
            if (!control.name || control.type === 'hidden' || control.type === 'submit') return false;
            if (control.type === 'file') return control.files.length > 0;
            const original = initialValue(control);
            return normalize(control.value) !== normalize(original);
        });
        /* Wajibkan pasangan nomor rekening dan nama pemilik bila terisi. */
        const update = () => {
            form.querySelectorAll('[data-store-bank]').forEach(bank => {
                const number = bank.querySelector('[data-bank-number]');
                const owner = bank.querySelector('[data-bank-owner]');
                const used = Boolean(number.value.trim() || owner.value.trim());
                number.required = owner.required = used;
            });
            save.disabled = form.dataset.storeLocked === 'true' || !dirty();
            cancel.disabled = save.disabled;
        };
        cancel.addEventListener('click', () => {
            if (cancel.disabled) return;
            for (const control of form.elements) {
                if (!control.name || ['hidden', 'submit', 'button'].includes(control.type)) continue;
                if (control.type === 'file') {
                    control.value = '';
                    control.dispatchEvent(new Event('change', {bubbles: true}));
                } else control.value = initialValue(control) ?? '';
            }
            form.querySelectorAll('.sa-store-error').forEach(error => error.remove());
            update();
        });
        form.addEventListener('input', update);
        form.addEventListener('change', update);
        form.noValidate = true;
        form.addEventListener('submit', event => {
            if (!dirty() || form.dataset.storeLocked === 'true') { event.preventDefault(); return; }
            const invalid = [...form.elements].find(control => control.willValidate && !control.validity.valid);
            if (invalid) {
                event.preventDefault();
                const bank = invalid.closest('[data-store-bank]');
                if (bank) showBank(bank.dataset.storeBank);
                invalid.reportValidity();
            }
        });
        update();
        if (form.querySelector('.sa-store-error')) {
            const invalidBank = [...form.querySelectorAll('[data-store-bank]')]
                .find(bank => [...bank.querySelectorAll('input')].some(input => !input.validity.valid));
            if (invalidBank) showBank(invalidBank.dataset.storeBank);
        }

        const logo = document.getElementById('sa-store-logo');
        const image = document.getElementById('sa-store-logo-preview');
        const status = document.getElementById('sa-store-logo-status');
        const originalSrc = image.getAttribute('src');
        let objectUrl;
        /* Lepas URL sementara untuk pratinjau logo. */
        const releasePreview = () => {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = undefined;
            }
        };
        logo.addEventListener('change', () => {
            releasePreview();
            const file = logo.files[0];
            if (!file) {
                image.src = originalSrc;
                status.textContent = '';
            } else if (!['image/png', 'image/jpeg'].includes(file.type) || file.size > 2 * 1024 * 1024) {
                logo.value = '';
                image.src = originalSrc;
                status.textContent = 'Pilih PNG atau JPG maksimal 2 MB.';
            } else {
                objectUrl = URL.createObjectURL(file);
                image.src = objectUrl;
                status.textContent = `${file.name} — belum disimpan.`;
            }
            update();
        });
        return releasePreview;
    };
    if (typeof window !== 'undefined' && window.AyuUI) window.AyuUI.register('superadmin-profil-toko', initialize);
    else initialize();
})();
