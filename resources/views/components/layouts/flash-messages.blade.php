@if(session('success'))
    <div 
        x-data="{ show: true }" 
        x-init="setTimeout(() => show = false, 4000)" 
        x-show="show" 
        x-transition:leave="transition ease-in duration-300" 
        x-transition:leave-start="opacity-100" 
        x-transition:leave-end="opacity-0" 
        class="mb-4 rounded-xl bg-tertiary-fixed/30 dark:bg-emerald-900/30 border border-tertiary/30 dark:border-emerald-700 text-tertiary dark:text-emerald-300 px-4 py-3 text-sm" 
        role="alert">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div 
        class="mb-4 rounded-xl bg-error-container dark:bg-rose-900/30 border border-error/30 dark:border-rose-700 text-on-error-container dark:text-rose-300 px-4 py-3 text-sm" 
        role="alert">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div 
        class="mb-4 rounded-xl bg-error-container dark:bg-rose-900/30 border border-error/30 dark:border-rose-700 text-on-error-container dark:text-rose-300 px-4 py-3 text-sm" 
        role="alert">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
