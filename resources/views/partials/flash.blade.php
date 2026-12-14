@if (session('success'))
    <div class="mb-6 flex items-start gap-3 rounded-2xl border-2 border-[#bcd9c3] bg-[#edf8ef] px-5 py-4 text-lg font-semibold text-[#285c3c]" role="status">
        <span class="grid h-8 w-8 flex-none place-items-center rounded-full bg-[#2f6655] text-white" aria-hidden="true">✓</span>
        <span class="pt-0.5">{{ session('success') }}</span>
    </div>
@endif
@if ($errors->any())
    <div class="mb-6 flex items-start gap-3 rounded-2xl border-2 border-[#e9c4b9] bg-[#fff3ef] px-5 py-4 text-[#8d3b2c]" role="alert">
        <span class="grid h-8 w-8 flex-none place-items-center rounded-full bg-[#b75d45] font-bold text-white" aria-hidden="true">!</span>
        <div>
            <strong class="text-lg">Falta algo por revisar:</strong>
            <ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    </div>
@endif
