
document.addEventListener('DOMContentLoaded', () => {
    const employee = document.getElementById('employee');
    const employeeSearch = document.getElementById('employeeSearch');
    const employeeList = document.getElementById('employeeList');

    const attendanceActions = document.getElementById('attendanceActions');
    const attendanceAlert = document.getElementById('attendanceAlert');
    const attendanceAlertTitle = document.getElementById('attendanceAlertTitle');
    const attendanceAlertDetail = document.getElementById('attendanceAlertDetail');
    const closeAttendanceAlert = document.getElementById('closeAttendanceAlert');
    const btnMasuk = document.getElementById('btnMasuk');
    const btnPulang = document.getElementById('btnPulang');
    const filterForm = document.getElementById('filterForm');
    let selectedOption = null;

    function hideAttendanceAlert() {
        if (!attendanceAlert) return;
        attendanceAlert.classList.add('hidden');
        attendanceAlert.classList.remove('flex');
    }

    function showAttendanceAlert(variant, title, detail = '') {
        if (!attendanceAlert || !attendanceAlertTitle || !attendanceAlertDetail) return;

        const isSuccess = variant === 'success';
        attendanceAlert.classList.remove(
            'hidden',
            'border-emerald-200',
            'bg-emerald-50',
            'text-emerald-800',
            'border-red-200',
            'bg-red-50',
            'text-red-800'
        );
        attendanceAlert.classList.add('flex');

        if (isSuccess) {
            attendanceAlert.classList.add('border-emerald-200', 'bg-emerald-50', 'text-emerald-800');
        } else {
            attendanceAlert.classList.add('border-red-200', 'bg-red-50', 'text-red-800');
        }

        attendanceAlertTitle.textContent = title;

        if (detail) {
            attendanceAlertDetail.textContent = detail;
            attendanceAlertDetail.classList.remove('hidden');
        } else {
            attendanceAlertDetail.textContent = '';
            attendanceAlertDetail.classList.add('hidden');
        }
    }

    if (closeAttendanceAlert) {
        closeAttendanceAlert.addEventListener('click', hideAttendanceAlert);
    }

    const savedAlert = sessionStorage.getItem('attendanceAlert');
    if (savedAlert) {
        sessionStorage.removeItem('attendanceAlert');
        try {
            const parsed = JSON.parse(savedAlert);
            showAttendanceAlert(parsed.variant, parsed.title, parsed.detail);
        } catch {
            // Abaikan jika data tersimpan tidak valid
        }
    }

    function updateAttendanceButtons() {
        if (!btnMasuk || !btnPulang) return;

        if (!selectedOption) {
            btnMasuk.disabled = false;
            btnPulang.disabled = true;
            return;
        }

        const hasMasuk = selectedOption.dataset.hasMasuk === '1';
        const hasPulang = selectedOption.dataset.hasPulang === '1';

        btnMasuk.disabled = hasMasuk;
        btnPulang.disabled = !hasMasuk || hasPulang;
    }

    updateAttendanceButtons();

    // =====================================
    // PENCARIAN KARYAWAN (AUTOCOMPLETE)
    // =====================================

    if (employeeSearch && employeeList && employee) {
        const employeeOptions = employeeList.querySelectorAll('.employee-option');

        employeeSearch.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();

            // Reset pilihan sebelumnya
            employee.value = '';
            selectedOption = null;
            updateAttendanceButtons();

            employeeList.classList.remove('hidden');

            let found = 0;

            employeeOptions.forEach(option => {
                const name = option.dataset.name.toLowerCase();
                const site = option.dataset.site.toLowerCase();
                const id = option.dataset.id.toLowerCase();

                const match =
                    name.includes(keyword) ||
                    site.includes(keyword) ||
                    id.includes(keyword);

                option.classList.toggle('hidden', !match);

                if (match) found++;
            });

            let emptyMessage = employeeList.querySelector('.empty-message');

            if (found === 0) {
                if (!emptyMessage) {
                    emptyMessage = document.createElement('p');
                    emptyMessage.className =
                        'empty-message px-4 py-3 text-sm text-slate-500';

                    emptyMessage.textContent = 'Karyawan tidak ditemukan';

                    employeeList.appendChild(emptyMessage);
                }
            } else if (emptyMessage) {
                emptyMessage.remove();
            }
        });

        // Memilih karyawan dari hasil pencarian
        employeeOptions.forEach(option => {
            option.addEventListener('click', function () {
                employee.value = this.dataset.id;
                employeeSearch.value = this.dataset.name;
                selectedOption = this;
                updateAttendanceButtons();

                employeeList.classList.add('hidden');
            });
        });

        // Menutup dropdown ketika klik di luar
        document.addEventListener('click', function (event) {
            if (
                !employeeSearch.contains(event.target) &&
                !employeeList.contains(event.target)
            ) {
                employeeList.classList.add('hidden');
            }
        });
    }

    // =====================================
    // PROSES ABSENSI
    // =====================================

    async function attendance(type) {
        if (!employee?.value) {
            showAttendanceAlert('error', 'Silakan pilih karyawan terlebih dahulu.');
            return;
        }

        hideAttendanceAlert();
        btnMasuk.disabled = true;
        btnPulang.disabled = true;

        try {
            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content');

            const storeUrl = attendanceActions?.dataset.storeUrl;

            const response = await fetch(storeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    id_karyawan: employee.value,
                    type: type,
                }),
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                showAttendanceAlert('error', result.message || 'Gagal mencatat absensi.');
                return;
            }

            if (selectedOption) {
                if (type === 'masuk') {
                    selectedOption.dataset.hasMasuk = '1';
                } else if (type === 'pulang') {
                    selectedOption.dataset.hasPulang = '1';
                }
            }

            sessionStorage.setItem(
                    'attendanceAlert',
                    JSON.stringify({
                        variant: 'success',
                        title: result.message,
                        detail: `${result.data.name} • Site ${result.data.site} • ${result.data.time}`,
                    })
                );

            window.location.reload();
        } catch (error) {
            showAttendanceAlert('error', 'Terjadi kesalahan koneksi ke server.');
        } finally {
            updateAttendanceButtons();
        }
    }

    // =====================================
    // VALIDASI FILTER
    // =====================================

    function validateFilter() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;

        if (startDate && endDate && startDate > endDate) {
            alert('Tanggal mulai tidak boleh melebihi tanggal selesai.');
            return false;
        }

        return true;
    }

    // =====================================
    // EVENT LISTENERS
    // =====================================

    if (btnMasuk) {
        btnMasuk.addEventListener('click', () => attendance('masuk'));
    }

    if (btnPulang) {
        btnPulang.addEventListener('click', () => attendance('pulang'));
    }

    if (filterForm) {
        filterForm.addEventListener('submit', (event) => {
            if (!validateFilter()) {
                event.preventDefault();
            }
        });
    }
});
