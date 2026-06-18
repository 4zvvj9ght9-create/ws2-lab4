@if (session('success'))
    <div x-data="{ visible: true }" x-show="visible" x-transition
         class="mb-6 flex items-start gap-3 rounded-xl px-5 py-4 shadow-sm"
         style="background-color: rgba(74,186,148,0.12); border: 1px solid rgba(74,186,148,0.4);">
        <svg class="mt-0.5 w-5 h-5 flex-shrink-0" fill="none" stroke="#4aba94" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-sm font-medium flex-1" style="color: #2b3a39;">{{ session('success') }}</p>
        <button onclick="this.closest('div[x-data]').style.display='none'"
                class="opacity-50 hover:opacity-100 transition" style="color: #2b3a39;">
            ✕
        </button>
    </div>
@endif

@if (session('error'))
    <div class="mb-6 flex items-start gap-3 rounded-xl px-5 py-4 shadow-sm"
         style="background-color: rgba(208,84,45,0.1); border: 1px solid rgba(208,84,45,0.4);">
        <svg class="mt-0.5 w-5 h-5 flex-shrink-0" fill="none" stroke="#d0542d" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-sm font-medium flex-1" style="color: #2b3a39;">{{ session('error') }}</p>
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 rounded-xl px-5 py-4 shadow-sm"
         style="background-color: rgba(208,84,45,0.1); border: 1px solid rgba(208,84,45,0.4);">
        <p class="text-sm font-bold mb-2" style="color: #d0542d;">Veuillez corriger les erreurs suivantes :</p>
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li class="text-sm" style="color: #2b3a39;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
