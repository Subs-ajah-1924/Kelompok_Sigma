<div 
    x-show="modals.confirmLogout" 
    class="fixed inset-0 z-modal flex items-center justify-center p-4 bg-black/40 backdrop-blur-3xs" 
    style="display:none;" 
    x-cloak
    role="dialog"
    aria-modal="true"
    aria-labelledby="logout-title">
    <div class="bg-white dark:bg-[#111729] p-3 rounded-2xl shadow-xl w-56 border border-gray-200 dark:border-slate-800 text-center flex flex-col items-center">
        <p id="logout-title" class="text-xs font-bold text-gray-900 dark:text-slate-100 mb-6">Anda yakin ingin keluar?</p>
        <div class="flex gap-2 justify-center">
            <button 
                type="button" 
                @click="modals.confirmLogout = false" 
                class="w-24 px-3 py-1.5 rounded-xl border border-gray-300 dark:border-slate-700 text-xs font-semibold text-gray-700 dark:text-slate-200 hover:bg-gray-100 dark:hover:bg-slate-800 transition-colors">
                No
            </button>
            <form method="POST" action="{{ route('logout') }}" class="w-24">
                @csrf
                <button type="submit" class="w-full px-3 py-1.5 rounded-xl bg-red-600 text-white text-xs font-semibold hover:bg-red-700 transition-colors">
                    Yes
                </button>
            </form>
        </div>
    </div>
</div>
