<header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-40 flex items-center justify-between px-6 md:ml-64 transition-all duration-300">
    <div class="flex items-center space-x-4">
        <button id="menu-btn" class="text-slate-500 hover:text-slate-700 md:hidden focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
        <h2 class="text-base font-semibold text-slate-800 sidebar-text transition-opacity duration-300">Selamat Datang, <?= esc(session()->get('name') ?? '') ?></h2>
    </div>
    
    <div class="flex items-center space-x-3">
        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span> Online
        </span>
    </div>
</header>