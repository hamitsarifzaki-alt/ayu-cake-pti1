/* Validasi pendaftaran di browser sebelum mengirim formulir. */
(function () {
    "use strict";

    const form = document.querySelector("#register-form");

    if (!form) return;

    const nama = form.querySelector("#register-name");
    const email = form.querySelector("#register-email");
    const telepon = form.querySelector("#register-phone");
    const password = form.querySelector("#register-password");
    const konfirmasi = form.querySelector("#register-confirm");
    const tombol = form.querySelector("#register-submit");
    const pesan = form.querySelector("#register-feedback");

    /* Periksa format nama pelanggan. */
    function periksaNama() {
        nama.setCustomValidity(
            [...nama.value.trim()].length >= 3 && [...nama.value.trim()].length <= 50
                && /^\p{L}+(?: +\p{L}+)*$/u.test(nama.value.trim())
                ? ""
                : "Nama lengkap harus berisi 3–50 karakter, hanya huruf dan spasi."
        );
    }

    /* Periksa format nomor telepon. */
    function periksaTelepon() {
        const nilai = telepon.value.trim();

        const nomorValid = /^(?:08[0-9]{8,13}|628[0-9]{7,12})$/.test(nilai);

        telepon.setCustomValidity(
            nomorValid
                ? ""
                : "Nomor telepon harus berisi 10–15 angka dan diawali 08 atau 628."
        );
    }

    /* Cocokkan kata sandi dengan isian konfirmasi. */
    function periksaPassword() {
        password.setCustomValidity(
            password.value.length < 8 || password.value.length > 72 || password.value.trim() === ""
                ? "Kata sandi harus berisi 8–72 karakter."
                : ""
        );

        konfirmasi.setCustomValidity(
            konfirmasi.value !== password.value
                ? "Konfirmasi kata sandi harus sama dengan kata sandi."
                : ""
        );
    }

    // Validasi ditangani melalui JavaScript agar pesan dapat disesuaikan.
    // reportValidity() tetap menampilkan petunjuk bawaan browser.
    form.noValidate = true;

    /* Jalankan validasi pendaftaran sebelum kirim. */
    form.addEventListener("submit", function (event) {
        event.preventDefault();

        nama.value = nama.value.trim();
        email.value = email.value.trim();
        telepon.value = telepon.value.trim();

        periksaNama();
        periksaTelepon();
        periksaPassword();

        if (!form.reportValidity()) return;

        tombol.disabled = true;
        tombol.textContent = 'Membuat akun...';
        HTMLFormElement.prototype.submit.call(form);
    });

    nama.addEventListener("input", periksaNama);
    telepon.addEventListener("input", periksaTelepon);
    password.addEventListener("input", periksaPassword);
    konfirmasi.addEventListener("input", periksaPassword);

    form.addEventListener("input", function () {
        pesan.hidden = true;
    });

    window.addEventListener('pageshow', () => {
        if (tombol.textContent.includes('...')) {
            tombol.disabled = false;
            tombol.textContent = 'Daftar';
        }
    });
})();
