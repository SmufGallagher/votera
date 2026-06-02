<?php
if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$perolehan  = $data['perolehan'] ?? [];
$totalSuara = $data['total_suara'] ?? 0;
$golput     = $data['golput'] ?? 0;
$flash      = $data['flash'] ?? null;
?>

<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Data Suara</h2>
        <p class="text-gray-500 mt-1 text-sm font-light">Perolehan suara per kandidat secara real-time.</p>
    </div>
    <button type="button" data-open-modal="resetModal"
        class="bg-red-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-red-700 transition-colors shadow-md shrink-0 cursor-pointer">
        <i class="bi bi-arrow-counterclockwise"></i> Reset Suara
    </button>
</div>

<?php if ($flash): ?>
    <div class="mb-6 rounded-2xl border px-5 py-4 text-sm font-medium <?= $flash['type'] === 'success' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-red-50 text-red-700 border-red-100' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <i class="bi bi-check2-all text-lg"></i>
        </div>
        <div>
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Total Suara Sah</p>
            <p id="stat-total" class="text-2xl font-bold text-gray-900"><?= e($totalSuara) ?></p>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <i class="bi bi-person-dash text-lg"></i>
        </div>
        <div>
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Golput / Belum</p>
            <p id="stat-golput" class="text-2xl font-bold text-gray-900"><?= e($golput) ?></p>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-c2/10 text-c2 flex items-center justify-center">
            <i class="bi bi-flag text-lg"></i>
        </div>
        <div>
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Kandidat</p>
            <p id="stat-kandidat" class="text-2xl font-bold text-gray-900"><?= count($perolehan) ?></p>
        </div>
    </div>
</div>

<div class="bg-white rounded-3xl shadow-[0_10px_30px_rgba(0,0,0,0.03)] border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100">
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Kandidat</th>
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Sesi</th>
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Perolehan</th>
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody id="suara-table-body" class="divide-y divide-gray-50">
                <?php if (!$perolehan): ?>
                    <tr><td colspan="5" class="py-10 px-6 text-center text-sm text-gray-500">Belum ada data suara.</td></tr>
                <?php endif; ?>
                <?php foreach ($perolehan as $row): ?>
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 px-6 text-sm font-bold text-gray-900"><?= sprintf('%02d', e($row['nomor_urut'])) ?></td>
                        <td class="py-4 px-6">
                            <p class="text-sm font-semibold text-gray-900"><?= e($row['nama_ketua']) ?></p>
                            <p class="text-xs text-gray-400 mt-0.5"><?= e($row['nama_wakil']) ?></p>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-500"><?= e($row['session_title'] ?? '-') ?></td>
                        <td class="py-4 px-6 w-64">
                            <div class="flex items-center gap-3">
                                <div class="flex-1 bg-gray-100 rounded-full h-2">
                                    <div class="bg-c2 h-2 rounded-full transition-all duration-500" style="width: <?= e($row['persentase']) ?>%"></div>
                                </div>
                                <span class="text-sm font-semibold text-gray-700 w-20 text-right">
                                    <?= e($row['jumlah_suara']) ?> (<?= e($row['persentase']) ?>%)
                                </span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <button type="button"
                                class="js-delete-suara w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors ml-auto"
                                data-id="<?= e($row['id']) ?>" data-name="<?= e($row['nama_ketua']) ?>">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Delete -->
<div id="deleteSuaraModal" class="modal fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-md rounded-3xl bg-white shadow-xl">
        <form id="deleteSuaraForm" action="#" method="post" class="p-6">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50 text-red-600">
                <i class="bi bi-trash3 text-xl"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Hapus Suara Kandidat</h3>
            <p class="mt-2 text-sm text-gray-500">Seluruh suara untuk <span id="deleteSuaraName" class="font-semibold text-gray-700"></span> akan dihapus permanen.</p>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" class="js-close-modal rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600">Batal</button>
                <button type="submit" class="rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white">Hapus</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Reset -->
<div id="resetModal" class="modal fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-md rounded-3xl bg-white shadow-xl">
        <form action="<?= BASE_URL ?>/suara/reset" method="post" class="p-6">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50 text-red-600">
                <i class="bi bi-arrow-counterclockwise text-xl"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Reset Semua Suara</h3>
            <p class="mt-2 text-sm text-gray-500">Seluruh data suara akan dihapus dan status pemilih direset ke belum memilih. Tindakan ini tidak dapat dibatalkan.</p>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" class="js-close-modal rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600">Batal</button>
                <button type="submit" class="rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white">Ya, Reset!</button>
            </div>
        </form>
    </div>
</div>

<script>
const openModal = (id) => {
    const modal = document.getElementById(id);
    modal.classList.remove('hidden');
    modal.classList.add('flex');
};

document.addEventListener('click', (e) => {
    const openBtn = e.target.closest('[data-open-modal]');
    if (openBtn) openModal(openBtn.dataset.openModal);

    if (e.target.closest('.js-close-modal')) {
        document.querySelectorAll('.modal').forEach(m => {
            m.classList.add('hidden');
            m.classList.remove('flex');
        });
    }

    const delBtn = e.target.closest('.js-delete-suara');
    if (delBtn) {
        document.getElementById('deleteSuaraForm').action = '<?= BASE_URL ?>/suara/delete/' + delBtn.dataset.id;
        document.getElementById('deleteSuaraName').textContent = delBtn.dataset.name;
        openModal('deleteSuaraModal');
    }
});

const source = new EventSource("<?= BASE_URL ?>/suara/stream");

source.onmessage = function(event) {
    const data = JSON.parse(event.data);

    document.getElementById('stat-total').innerText = data.total_suara;
    document.getElementById('stat-golput').innerText = data.golput;
    document.getElementById('stat-kandidat').innerText = data.perolehan.length;

    const tbody = document.getElementById('suara-table-body');

    if (!data.perolehan.length) {
        tbody.innerHTML = '<tr><td colspan="5" class="py-10 px-6 text-center text-sm text-gray-500">Belum ada data suara.</td></tr>';
        return;
    }

    tbody.innerHTML = data.perolehan.map(row => `
        <tr class="hover:bg-gray-50/50 transition-colors">
            <td class="py-4 px-6 text-sm font-bold text-gray-900">${String(row.nomor_urut).padStart(2,'0')}</td>
            <td class="py-4 px-6">
                <p class="text-sm font-semibold text-gray-900">${row.nama_ketua}</p>
                <p class="text-xs text-gray-400 mt-0.5">${row.nama_wakil}</p>
            </td>
            <td class="py-4 px-6 text-sm text-gray-500">${row.session_title ?? '-'}</td>
            <td class="py-4 px-6 w-64">
                <div class="flex items-center gap-3">
                    <div class="flex-1 bg-gray-100 rounded-full h-2">
                        <div class="bg-c2 h-2 rounded-full transition-all duration-500" style="width: ${row.persentase}%"></div>
                    </div>
                    <span class="text-sm font-semibold text-gray-700 w-20 text-right">
                        ${row.jumlah_suara} (${row.persentase}%)
                    </span>
                </div>
            </td>
            <td class="py-4 px-6 text-right">
                <button type="button"
                    class="js-delete-suara w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors ml-auto"
                    data-id="${row.id}" data-name="${row.nama_ketua}">
                    <i class="bi bi-trash3"></i>
                </button>
            </td>
        </tr>
    `).join('');
};

source.onerror = function() {
    console.error("SSE terputus, reconnect...");
    source.close();
    setTimeout(() => location.reload(), 3000);
};
</script>