@props(['titre', 'sousTitre' => null])

<div class="mb-8">
    <h1 class="text-2xl font-bold" style="color: #2b3a39;">{{ $titre }}</h1>
    @if($sousTitre)
        <p class="text-sm mt-0.5" style="color: #685b53;">{{ $sousTitre }}</p>
    @endif
</div>
