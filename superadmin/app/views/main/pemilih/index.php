<?php
if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$pemilih = $data['pemilih'] ?? [];
$keyword = $data['keyword'] ?? '';
$flash = $data['flash'] ?? null;
?>

<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Daftar Pemilih</h2>
        <p class="text-gray-500 mt-1 text-sm font-light">Kelola data siswa yang berhak memberikan suara.</p>
    </div>
    <div class="flex gap-3 w-full md:w-auto">
        <form action="<?= BASE_URL ?>/pemilih" method="get" class="relative w-full md:w-64">
            <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input type="text" name="q" value="<?= e($keyword) ?>" placeholder="Cari NIS/Nama..." class="w-full bg-white border border-gray-200 rounded-xl py-2 pl-10 pr-4 text-sm focus:outline-none focus:border-c2 focus:ring-1 focus:ring-c2">
        </form>
        <button type="button" data-open-modal="createPemilihModal" class="bg-c2 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-c2/90 transition-colors shadow-md shrink-0 cursor-pointer">
            <i class="bi bi-plus-lg"></i> Tambah
        </button>
    </div>
</div>

<?php if ($flash): ?>
    <div class="mb-6 rounded-2xl border px-5 py-4 text-sm font-medium <?= $flash['type'] === 'success' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-red-50 text-red-700 border-red-100' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<div class="bg-white rounded-3xl shadow-[0_10px_30px_rgba(0,0,0,0.03)] border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100">
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">ID / NIS</th>
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status Voting</th>
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody id="pemilih-table-body" class="divide-y divide-gray-50">
                <?php if (!$pemilih): ?>
                    <tr>
                        <td colspan="4" class="py-10 px-6 text-center text-sm text-gray-500">Data pemilih belum tersedia.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($pemilih as $row): ?>
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 px-6 text-sm font-medium text-gray-900"><?= e($row['nis']) ?></td>
                        <td class="py-4 px-6 text-sm text-gray-700"><?= e($row['nama']) ?></td>
                        <td class="py-4 px-6">
                            <?php if ((int) $row['sudah_memilih'] === 1): ?>
                                <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-md text-xs font-semibold flex items-center gap-1.5 w-max">
                                    <i class="bi bi-check-circle-fill"></i> Sudah Memilih
                                </span>
                            <?php else: ?>
                                <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-md text-xs font-semibold flex items-center gap-1.5 w-max">
                                    <i class="bi bi-hourglass-split"></i> Belum Memilih
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button"
                                    class="js-edit-pemilih w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors"
                                    title="Edit Data"
                                    data-id="<?= e($row['id']) ?>"
                                    data-nis="<?= e($row['nis']) ?>"
                                    data-nama="<?= e($row['nama']) ?>"
                                    data-sudah-memilih="<?= e($row['sudah_memilih']) ?>">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="js-delete-pemilih w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors" title="Hapus Data" data-id="<?= e($row['id']) ?>" data-name="<?= e($row['nama']) ?>">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="createPemilihModal" class="modal fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-lg rounded-3xl bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
            <h3 class="text-lg font-bold text-gray-900">Tambah Pemilih</h3>
            <button type="button" class="js-close-modal text-gray-400 hover:text-gray-700"><i class="bi bi-x-lg"></i></button>
        </div>
        <form action="<?= BASE_URL ?>/pemilih/store" method="post" class="space-y-4 p-6">
            <?php require __DIR__ . '/form.php'; ?>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" class="js-close-modal rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600">Batal</button>
                <button type="submit" class="rounded-xl bg-c2 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="editPemilihModal" class="modal fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-lg rounded-3xl bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
            <h3 class="text-lg font-bold text-gray-900">Edit Pemilih</h3>
            <button type="button" class="js-close-modal text-gray-400 hover:text-gray-700"><i class="bi bi-x-lg"></i></button>
        </div>
        <form id="editPemilihForm" action="#" method="post" class="space-y-4 p-6">
            <?php require __DIR__ . '/form.php'; ?>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" class="js-close-modal rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600">Batal</button>
                <button type="submit" class="rounded-xl bg-c2 px-4 py-2 text-sm font-semibold text-white">Update</button>
            </div>
        </form>
    </div>
</div>

<div id="deletePemilihModal" class="modal fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-md rounded-3xl bg-white shadow-xl">
        <form id="deletePemilihForm" action="#" method="post" class="p-6">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50 text-red-600">
                <i class="bi bi-trash3 text-xl"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Hapus Pemilih</h3>
            <p class="mt-2 text-sm text-gray-500">Data <span id="deletePemilihName" class="font-semibold text-gray-700"></span> akan dihapus permanen.</p>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" class="js-close-modal rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600">Batal</button>
                <button type="submit" class="rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white">Hapus</button>
            </div>
        </form>
    </div>
</div>

<script>
    // 1. Fungsi untuk membuka modal (Tetap sama)
    const openModal = (id) => {
        const modal = document.getElementById(id);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    // 2. Gunakan EVENT DELEGATION untuk semua tombol
    document.addEventListener('click', (e) => {
        // Logika Tombol Open Modal
        const openBtn = e.target.closest('[data-open-modal]');
        if (openBtn) openModal(openBtn.dataset.openModal);

        // Logika Tutup Modal
        if (e.target.closest('.js-close-modal')) {
            document.querySelectorAll('.modal').forEach(m => { m.classList.add('hidden'); m.classList.remove('flex'); });
        }

        // Logika Edit
        const editBtn = e.target.closest('.js-edit-pemilih');
        if (editBtn) {
            const form = document.getElementById('editPemilihForm');
            form.action = '<?= BASE_URL ?>/pemilih/update/' + editBtn.dataset.id;
            form.querySelector('[name="nis"]').value = editBtn.dataset.nis;
            form.querySelector('[name="nama"]').value = editBtn.dataset.nama;
            form.querySelector('[name="sudah_memilih"]').checked = editBtn.dataset.sudahMemilih === '1';
            openModal('editPemilihModal');
        }

        // Logika Delete
        const delBtn = e.target.closest('.js-delete-pemilih');
        if (delBtn) {
            document.getElementById('deletePemilihForm').action = '<?= BASE_URL ?>/pemilih/delete/' + delBtn.dataset.id;
            document.getElementById('deletePemilihName').textContent = delBtn.dataset.name;
            openModal('deletePemilihModal');
        }
    });

    const source = new EventSource("<?= BASE_URL; ?>/pemilih/stream");

    source.onmessage = function(event) {
        const data = JSON.parse(event.data);
        const tbody = document.getElementById('pemilih-table-body');
        
        tbody.innerHTML = data.map(row => `
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="py-4 px-6 text-sm font-medium text-gray-900">${row.nis}</td>
                <td class="py-4 px-6 text-sm text-gray-700">${row.nama}</td>
                <td class="py-4 px-6">
                    ${parseInt(row.sudah_memilih) === 1 ? 
                        '<span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-md text-xs font-semibold flex items-center gap-1.5 w-max"><i class="bi bi-check-circle-fill"></i> Sudah Memilih</span>' : 
                        '<span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-md text-xs font-semibold flex items-center gap-1.5 w-max"><i class="bi bi-hourglass-split"></i> Belum Memilih</span>'
                    }
                </td>
                <td class="py-4 px-6 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <button type="button" class="js-edit-pemilih w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors" 
                            data-id="${row.id}" data-nis="${row.nis}" data-nama="${row.nama}" data-sudah-memilih="${row.sudah_memilih}">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button type="button" class="js-delete-pemilih w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors" 
                            data-id="${row.id}" data-name="${row.nama}">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    };
</script>
