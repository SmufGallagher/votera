<?php
if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$sessions = $data['sessions'] ?? [];
$kandidat = $data['kandidat'] ?? [];
$flash = $data['flash'] ?? null;
?>

<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Kelola Kandidat</h2>
        <p class="text-gray-500 mt-1 text-sm font-light">Manajemen data paslon, visi, dan misi.</p>
    </div>
    <button type="button" data-open-modal="createKandidatModal" class="bg-c2 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-c2/90 transition-colors shadow-md flex items-center gap-2 cursor-pointer">
        <i class="bi bi-plus-lg"></i> Tambah Paslon
    </button>
</div>

<?php if ($flash): ?>
    <div class="mb-6 rounded-2xl border px-5 py-4 text-sm font-medium <?= $flash['type'] === 'success' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-red-50 text-red-700 border-red-100' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<?php if (!$sessions): ?>
    <div class="mb-6 rounded-2xl border border-amber-100 bg-amber-50 px-5 py-4 text-sm text-amber-800">
        Belum ada sesi pemilihan. Tambahkan data pada tabel <span class="font-semibold">voting_session</span> terlebih dahulu sebelum membuat kandidat.
    </div>
<?php endif; ?>

<div class="bg-white rounded-3xl shadow-[0_10px_30px_rgba(0,0,0,0.03)] border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100">
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider w-20 text-center">No Urut</th>
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Pasangan Calon</th>
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Sesi</th>
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Slogan</th>
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php if (!$kandidat): ?>
                    <tr>
                        <td colspan="5" class="py-10 px-6 text-center text-sm text-gray-500">Belum ada kandidat.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($kandidat as $row): ?>
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 px-6 text-center">
                            <span class="bg-purple-100 text-c2 font-bold px-3 py-1 rounded-lg text-sm"><?= e(str_pad($row['nomor_urut'], 2, '0', STR_PAD_LEFT)) ?></span>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center shrink-0 border border-gray-200">
                                    <i class="bi bi-person-fill text-gray-400"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900"><?= e($row['nama_ketua']) ?></p>
                                    <p class="text-xs text-gray-500 mt-0.5">&amp; <?= e($row['nama_wakil']) ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-600"><?= e($row['session_title'] ?? 'Sesi tidak ditemukan') ?></td>
                        <td class="py-4 px-6">
                            <p class="text-sm text-gray-600 font-medium italic"><?= $row['slogan'] ? '"' . e($row['slogan']) . '"' : '-' ?></p>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button"
                                    class="js-edit-kandidat w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors"
                                    title="Edit Data"
                                    data-id="<?= e($row['id']) ?>"
                                    data-session-id="<?= e($row['session_id']) ?>"
                                    data-nomor-urut="<?= e($row['nomor_urut']) ?>"
                                    data-nama-ketua="<?= e($row['nama_ketua']) ?>"
                                    data-nama-wakil="<?= e($row['nama_wakil']) ?>"
                                    data-slogan="<?= e($row['slogan']) ?>"
                                    data-visi="<?= e($row['visi']) ?>"
                                    data-misi="<?= e($row['misi']) ?>">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="js-delete-kandidat w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors" title="Hapus Data" data-id="<?= e($row['id']) ?>" data-name="<?= e($row['nama_ketua'] . ' & ' . $row['nama_wakil']) ?>">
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

<div id="createKandidatModal" class="modal fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-2xl rounded-3xl bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
            <h3 class="text-lg font-bold text-gray-900">Tambah Kandidat</h3>
            <button type="button" class="js-close-modal text-gray-400 hover:text-gray-700"><i class="bi bi-x-lg"></i></button>
        </div>
        <form action="<?= BASE_URL ?>/kandidat/store" method="post" class="space-y-4 p-6">
            <?php require __DIR__ . '/form.php'; ?>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" class="js-close-modal rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600">Batal</button>
                <button type="submit" class="rounded-xl bg-c2 px-4 py-2 text-sm font-semibold text-white" <?= !$sessions ? 'disabled' : '' ?>>Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="editKandidatModal" class="modal fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-2xl rounded-3xl bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
            <h3 class="text-lg font-bold text-gray-900">Edit Kandidat</h3>
            <button type="button" class="js-close-modal text-gray-400 hover:text-gray-700"><i class="bi bi-x-lg"></i></button>
        </div>
        <form id="editKandidatForm" action="#" method="post" class="space-y-4 p-6">
            <?php require __DIR__ . '/form.php'; ?>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" class="js-close-modal rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600">Batal</button>
                <button type="submit" class="rounded-xl bg-c2 px-4 py-2 text-sm font-semibold text-white">Update</button>
            </div>
        </form>
    </div>
</div>

<div id="deleteKandidatModal" class="modal fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-md rounded-3xl bg-white shadow-xl">
        <form id="deleteKandidatForm" action="#" method="post" class="p-6">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50 text-red-600">
                <i class="bi bi-trash3 text-xl"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Hapus Kandidat</h3>
            <p class="mt-2 text-sm text-gray-500">Data <span id="deleteKandidatName" class="font-semibold text-gray-700"></span> akan dihapus permanen.</p>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" class="js-close-modal rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600">Batal</button>
                <button type="submit" class="rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white">Hapus</button>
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

    const closeModals = () => {
        document.querySelectorAll('.modal').forEach((modal) => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        });
    };

    document.querySelectorAll('[data-open-modal]').forEach((button) => {
        button.addEventListener('click', () => openModal(button.dataset.openModal));
    });

    document.querySelectorAll('.js-close-modal').forEach((button) => {
        button.addEventListener('click', closeModals);
    });

    document.querySelectorAll('.js-edit-kandidat').forEach((button) => {
        button.addEventListener('click', () => {
            const form = document.getElementById('editKandidatForm');
            form.action = '<?= BASE_URL ?>/kandidat/update/' + button.dataset.id;
            form.querySelector('[name="session_id"]').value = button.dataset.sessionId;
            form.querySelector('[name="nomor_urut"]').value = button.dataset.nomorUrut;
            form.querySelector('[name="nama_ketua"]').value = button.dataset.namaKetua;
            form.querySelector('[name="nama_wakil"]').value = button.dataset.namaWakil;
            form.querySelector('[name="slogan"]').value = button.dataset.slogan;
            form.querySelector('[name="visi"]').value = button.dataset.visi;
            form.querySelector('[name="misi"]').value = button.dataset.misi;
            openModal('editKandidatModal');
        });
    });

    document.querySelectorAll('.js-delete-kandidat').forEach((button) => {
        button.addEventListener('click', () => {
            document.getElementById('deleteKandidatForm').action = '<?= BASE_URL ?>/kandidat/delete/' + button.dataset.id;
            document.getElementById('deleteKandidatName').textContent = button.dataset.name;
            openModal('deleteKandidatModal');
        });
    });
</script>
