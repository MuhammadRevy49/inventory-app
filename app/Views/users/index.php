<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Data Pengguna</h1>
            <p class="text-sm text-slate-500">Daftar pemasok barang untuk inventori Anda.</p>
        </div>
        <?php if (canAccessS()): ?>
            <a href="/users/create" class="inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-xl shadow-sm shadow-indigo-100 transition-all">+ Tambah Pengguna</a>
        <?php endif; ?>
    </div>

    <!-- Success Message -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="p-4 bg-emerald-50 border border-emerald-100 rounded-2xl text-sm font-medium text-emerald-600">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <!-- Table Container -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <!-- Search Bar -->
            <form action="<?= base_url('users') ?>" method="get" class="w-full max-w-md flex items-center gap-2">
                <div class="relative flex-1">
                    <input 
                        type="text" 
                        name="search" 
                        value="<?= esc(request()->getGet('search') ?? '') ?>"
                        placeholder="Cari Pengguna..." 
                        class="w-full pl-10 pr-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all"
                    >
                    <div class="absolute left-3.5 top-2.5 text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <?php if (request()->getGet('search')): ?>
                        <a href="<?= base_url('users') ?>" title="Reset pencarian" class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    <?php endif; ?>
                </div>
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-xl shadow-sm shadow-indigo-100 transition-all shrink-0">
                    Cari
                </button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse overflow-auto whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                        <th class="py-3 px-6">Nama Pengguna</th>
                        <th class="py-3 px-6">Email</th>
                        <th class="py-3 px-6">Password</th>
                        <th class="py-3 px-6">Role</th>
                        <?php if (canAccessSG()): ?>
                        <th class="py-3 px-6 text-right">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php if (!empty($users) && is_array($users)): ?>
                        <?php foreach ($users as $s): ?>
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-4 px-6 font-medium text-slate-800"><?= esc($s['name']) ?></td>
                            <td class="py-4 px-6 text-slate-600"><?= esc($s['email']) ?></td>
                            <td class="py-4 px-6 text-slate-400 font-mono tracking-widest">••••••••</td>
                            <td class="py-4 px-6 text-slate-600 max-w-[200px] truncate"><?= esc($s['role']) ?></td>
                            <?php if (canAccessSG()): ?>
                            <td class="py-4 px-6 text-right space-x-2">
                                <a href="<?= base_url('users/edit/' . $s['id']) ?>" class="text-indigo-600 hover:text-indigo-900 font-medium">Edit</a>
                                <form action="<?= base_url('users/delete/' . $s['id']) ?>" method="post" class="inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="text-rose-600 hover:text-rose-900 font-medium ml-2" onclick="return confirm('Yakin ingin menghapus Pengguna ini?')">Hapus</button>
                                </form>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="py-12 text-center text-slate-400">Belum ada data Pengguna.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>