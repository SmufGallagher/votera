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
<label class="block">
    <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Slogan</span>
    <input type="text" name="slogan" maxlength="255" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2">
</label>
<label class="block">
    <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Visi</span>
    <input type="text" name="visi" maxlength="255" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2">
</label>
<label class="block">
    <span class="mb-1 block text-xs font-semibold text-gray-500 uppercase tracking-wider">Misi</span>
    <textarea name="misi" rows="4" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-c2 focus:outline-none focus:ring-1 focus:ring-c2"></textarea>
</label>
