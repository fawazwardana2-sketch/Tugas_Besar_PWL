import '@fontsource-variable/inter/index.css';

document.querySelectorAll('.theme-toggle').forEach(button => {
    button.addEventListener('click', () => {
        const night = document.documentElement.classList.toggle('night');
        localStorage.theme = night ? 'night' : 'day';
    });
});

document.addEventListener('submit', event => {
    if (event.defaultPrevented) return;
    if (event.target.getAttribute('aria-busy')) return event.preventDefault();
    event.target.setAttribute('aria-busy', 'true');
});
window.addEventListener('pageshow', () => {
    document.querySelectorAll('form[aria-busy]').forEach(form => form.removeAttribute('aria-busy'));
});

const trend = document.querySelector('#trend');
if (trend) {
    const values = JSON.parse(trend.dataset.values);
    import('chart.js/auto').then(({default: Chart}) => new Chart(trend, {
        type: 'bar',
        data: {
            labels: Object.keys(values),
            datasets: [{ label: 'Pengajuan', data: Object.values(values), backgroundColor: '#2563eb', borderRadius: 6 }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    }));
}

const qr = document.querySelector('[data-qr]');
if (qr) import('qrcode').then(({default: QRCode}) => QRCode.toCanvas(qr, qr.dataset.qr, {width: 112}));

document.querySelector('#excel')?.addEventListener('click', async function () {
    this.disabled = true;
    try {
        const {default: writeExcelFile} = await import('write-excel-file/browser');
        const data = Array.from(document.querySelector('#report').rows, (row, i) =>
            Array.from(row.cells, (cell, j) => {
                const text = cell.innerText.trim();
                const numeric = i && [3,8,9,10].includes(j) && /^\d+$/.test(text);
                return {value: numeric ? Number(text) : text, ...(i ? {} : {fontWeight:'bold'})};
            })
        );
        await writeExcelFile(data, {columns: data[0].map(() => ({width: 21}))}).toFile('EquipLend.xlsx');
    } catch (error) {
        console.error(error);
        alert('Ekspor gagal. Muat ulang laporan dan coba lagi.');
    } finally {
        this.disabled = false;
    }
});

// Dialog bawaan browser menjaga fokus di dalam dialog dan mendukung tombol Escape.
document.querySelectorAll('[data-loan-dialog]').forEach(button => {
    const dialog = document.getElementById(button.dataset.loanDialog);
    const form = dialog.querySelector('form');
    const reason = form.elements.alasan;

    button.addEventListener('click', () => {
        form.reset();
        reason?.setCustomValidity('');
        dialog.showModal();
    });
    dialog.querySelector('[data-close-loan]').addEventListener('click', () => dialog.close());
    reason?.addEventListener('input', () => {
        reason.setCustomValidity(reason.value.trim() ? '' : 'Tuliskan alasan terlebih dahulu.');
    });
});
