<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <label class="block">
        <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Sesi Pemilihan</span>
        <select name="session_id" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2">
            <option value="">Pilih sesi</option>
            <?php foreach ($sessions as $session): ?>
                <option value="<?= e($session['id']) ?>"><?= e($session['title']) ?> (<?= e($session['status']) ?>)</option>
            <?php endforeach; ?>
        </select>
    </label>
    <label class="block">
        <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Nomor Urut</span>
        <input type="number" name="nomor_urut" min="1" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2">
    </label>
    <label class="block">
        <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Ketua</span>
        <input type="text" name="nama_ketua" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2">
    </label>
    <label class="block">
        <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Wakil</span>
        <input type="text" name="nama_wakil" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2">
    </label>
</div>

<label class="block mt-4">
    <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Slogan Paslon</span>
    <input type="text" name="slogan" maxlength="255" placeholder="Contoh: Bersama Kita Maju, Bersama Kita Bisa" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2">
</label>

<label class="block mt-4">
    <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Visi</span>
    <textarea name="visi" required rows="3" placeholder="Tulis visi utama paslon di sini..." class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2"></textarea>
</label>

<label class="block mt-4">
    <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Misi Strategis</span>
    <span class="text-[11px] text-gray-400 block mb-1 font-light">*Gunakan tombol Enter (baris baru) untuk memisahkan setiap poin misi.</span>
    <textarea name="misi" required rows="5" placeholder="Misi ke-1&#10;Misi ke-2&#10;Misi ke-3" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2"></textarea>
</label>