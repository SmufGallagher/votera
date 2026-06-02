<?php
if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$sessions = $data['sessions'] ?? [];
$flash = $data['flash'] ?? null;
?>

<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Kelola Sesi Pemilihan</h2>
        <p class="text-gray-500 mt-1 text-sm font-light">Manajemen fase, penjadwalan, dan kontrol status jalannya voting.</p>
    </div>
    <button type="button" data-open-modal="createSessionModal" class="bg-c2 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-c2/90 transition-colors shadow-md flex items-center gap-2 cursor-pointer">
        <i class="bi bi-plus-lg"></i> Tambah Sesi
    </button>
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
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Sesi Pemilihan</th>
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Waktu Mulai / Selesai</th>
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center w-32">Status</th>
                    <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php if (!$sessions): ?>
                    <tr>
                        <td colspan="4" class="py-10 px-6 text-center text-sm text-gray-500">Belum ada sesi pemilihan yang dibuat.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($sessions as $row): ?>
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center shrink-0 border border-gray-200">
                                    <i class="bi bi-collection-play-fill text-gray-400"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900"><?= e($row['title']) ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-600">
                            <div class="flex flex-col gap-1">
                                <span class="flex items-center gap-1.5 text-xs text-slate-700">
                                    <i class="bi bi-calendar-check text-emerald-600"></i> <?= e(date('d M Y, H:i', strtotime($row['starts_at']))) ?>
                                </span>
                                <span class="flex items-center gap-1.5 text-xs text-slate-500">
                                    <i class="bi bi-calendar-x text-red-500"></i> <?= e(date('d M Y, H:i', strtotime($row['ends_at']))) ?>
                                </span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <?php if ($row['status'] === 'aktif'): ?>
                                <span class="inline-flex items-center gap-1 bg-emerald-100 text-emerald-800 font-bold px-2.5 py-1 rounded-full text-xs uppercase tracking-wider">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Aktif
                                </span>
                            <?php elseif ($row['status'] === 'selesai'): ?>
                                <span class="inline-flex items-center gap-1 bg-purple-100 text-purple-800 font-bold px-2.5 py-1 rounded-full text-xs uppercase tracking-wider">
                                    Selesai
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-500 font-medium px-2.5 py-1 rounded-full text-xs uppercase tracking-wider">
                                    Persiapan
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button"
                                    class="js-edit-session w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors shadow-sm cursor-pointer"
                                    title="Edit Sesi"
                                    data-id="<?= e($row['id']) ?>"
                                    data-title="<?= e($row['title']) ?>"
                                    data-starts-at="<?= e(date('Y-m-d\TH:i', strtotime($row['starts_at']))) ?>"
                                    data-ends-at="<?= e(date('Y-m-d\TH:i', strtotime($row['ends_at']))) ?>"
                                    data-status="<?= e($row['status']) ?>">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" 
                                    class="js-delete-session w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors shadow-sm cursor-pointer" 
                                    title="Hapus Sesi" 
                                    data-id="<?= e($row['id']) ?>" 
                                    data-title="<?= e($row['title']) ?>">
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

<div id="createSessionModal" class="modal fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-xl rounded-3xl bg-white shadow-xl flex flex-col max-h-[85vh] overflow-hidden">
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 shrink-0">
            <h3 class="text-lg font-bold text-gray-900">Tambah Sesi Pemilihan</h3>
            <button type="button" class="js-close-modal text-gray-400 hover:text-gray-700 cursor-pointer"><i class="bi bi-x-lg"></i></button>
        </div>
        <form action="<?= BASE_URL ?>/votingsession/store" method="post" class="flex flex-col flex-1 overflow-hidden">
            <div class="space-y-4 p-6 overflow-y-auto flex-1">
                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Sesi Pemilihan</span>
                    <input type="text" name="title" required maxlength="150" placeholder="Contoh: Pemilihan Ketua OSIS 2026" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2">
                </label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Waktu Mulai</span>
                        <input type="datetime-local" name="starts_at" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2">
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Waktu Selesai</span>
                        <input type="datetime-local" name="ends_at" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2">
                    </label>
                </div>
                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Status Awal Sesi</span>
                    <select name="status" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2">
                        <option value="persiapan">Persiapan</option>
                        <option value="aktif">Aktif</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </label>
            </div>
            <div class="flex justify-end gap-3 px-6 py-4 border-t border-gray-50 shrink-0 bg-gray-50/50 rounded-b-3xl">
                <button type="button" class="js-close-modal rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600 cursor-pointer">Batal</button>
                <button type="submit" class="rounded-xl bg-c2 px-4 py-2 text-sm font-semibold text-white cursor-pointer">Simpan Sesi</button>
            </div>
        </form>
    </div>
</div>

<div id="editSessionModal" class="modal fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-xl rounded-3xl bg-white shadow-xl flex flex-col max-h-[85vh] overflow-hidden">
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 shrink-0">
            <h3 class="text-lg font-bold text-gray-900">Edit Sesi Pemilihan</h3>
            <button type="button" class="js-close-modal text-gray-400 hover:text-gray-700 cursor-pointer"><i class="bi bi-x-lg"></i></button>
        </div>
        <form id="editSessionForm" action="#" method="post" class="flex flex-col flex-1 overflow-hidden">
            <div class="space-y-4 p-6 overflow-y-auto flex-1">
                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Sesi Pemilihan</span>
                    <input type="text" name="title" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2">
                </label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Waktu Mulai</span>
                        <input type="datetime-local" name="starts_at" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2">
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Waktu Selesai</span>
                        <input type="datetime-local" name="ends_at" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2">
                    </label>
                </div>
                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Status Sesi</span>
                    <select name="status" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2">
                        <option value="persiapan">Persiapan</option>
                        <option value="aktif">Aktif</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </label>
            </div>
            <div class="flex justify-end gap-3 px-6 py-4 border-t border-gray-50 shrink-0 bg-gray-50/50 rounded-b-3xl">
                <button type="button" class="js-close-modal rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600 cursor-pointer">Batal</button>
                <button type="submit" class="rounded-xl bg-c2 px-4 py-2 text-sm font-semibold text-white cursor-pointer">Update Sesi</button>
            </div>
        </form>
    </div>
</div>

<div id="deleteSessionModal" class="modal fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-md rounded-3xl bg-white shadow-xl">
        <form id="deleteSessionForm" action="#" method="post" class="p-6">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50 text-red-600">
                <i class="bi bi-trash3 text-xl"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Hapus Sesi Pemilihan</h3>
            <p class="mt-2 text-sm text-gray-500">Sesi <span id="deleteSessionTitle" class="font-semibold text-gray-700"></span> beserta data relasi kandidat/suara di dalamnya akan terhapus secara permanen.</p>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" class="js-close-modal rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600 cursor-pointer">Batal</button>
                <button type="submit" class="rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white cursor-pointer">Hapus</button>
            </div>
        </form>
    </div>
</div>

<script>
    const openModal = (id) => {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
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

    document.querySelectorAll('.js-edit-session').forEach((button) => {
        button.addEventListener('click', () => {
            const form = document.getElementById('editSessionForm');
            if (!form) return;

            form.action = '<?= BASE_URL ?>/votingsession/update/' + button.dataset.id;
            
            const inputTitle = form.querySelector('[name="title"]');
            const inputStarts = form.querySelector('[name="starts_at"]');
            const inputEnds = form.querySelector('[name="ends_at"]');
            const inputStatus = form.querySelector('[name="status"]');

            if (inputTitle) inputTitle.value = button.dataset.title ?? '';
            if (inputStarts) inputStarts.value = button.dataset.startsAt ?? '';
            if (inputEnds) inputEnds.value = button.dataset.endsAt ?? '';
            if (inputStatus) inputStatus.value = button.dataset.status ?? '';
            
            openModal('editSessionModal');
        });
    });

    document.querySelectorAll('.js-delete-session').forEach((button) => {
        button.addEventListener('click', () => {
            const form = document.getElementById('deleteSessionForm');
            const titleSpan = document.getElementById('deleteSessionTitle');
            
            if (form) form.action = '<?= BASE_URL ?>/votingsession/delete/' + button.dataset.id;
            if (titleSpan) titleSpan.textContent = button.dataset.title;
            
            openModal('deleteSessionModal');
        });
    });

    window.addEventListener('click', (e) => {
        document.querySelectorAll('.modal').forEach((modal) => {
            if (e.target === modal) closeModals();
        });
    });
</script>