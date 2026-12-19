<section class="programs-section section-space" x-data="{ degree: 'all' }">
    <div class="container-site">
        <x-section-heading eyebrow="TEMUKAN ARAHMU" title="Satu pilihan. Banyak kemungkinan." description="Temukan program studi yang sejalan dengan minat, potensi, dan masa depan yang kamu impikan." :link="route('programs.index')" linkLabel="Semua program studi" />
        @if ($programs->isNotEmpty())
            <div class="program-tabs" role="group" aria-label="Filter jenjang program studi">
                <button type="button" @click="degree = 'all'" :class="{ 'is-active': degree === 'all' }" :aria-pressed="degree === 'all'">Semua Program <span>{{ $programs->count() }}</span></button>
                @foreach ($programs->pluck('degree')->unique() as $degree)
                    <button type="button" @click="degree = @js($degree)" :class="{ 'is-active': degree === @js($degree) }" :aria-pressed="degree === @js($degree)">{{ \App\Models\StudyProgram::DEGREES[$degree] ?? $degree }} <span>{{ $degree }}</span></button>
                @endforeach
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($programs as $program)
                    <div x-show="degree === 'all' || degree === @js($program->degree)" x-transition.opacity class="flex">@include('site.programs._card')</div>
                @endforeach
            </div>
        @else
            <x-empty-state icon="academic-cap" title="Program studi belum ditambahkan" />
        @endif
        <div class="programs-help">Belum yakin dengan pilihanmu? <a href="{{ route('contact') }}">Bicarakan dengan tim kami @svg('heroicon-m-arrow-right', 'size-4')</a></div>
    </div>
</section>
