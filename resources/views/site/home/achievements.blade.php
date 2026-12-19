{{-- 8. PRESTASI MAHASISWA --}}
@if ($achievements->isNotEmpty())
    <section class="bg-gradient-to-b from-accent-50 to-white py-20 lg:py-24">
        <div class="container-site">
            <x-section-heading eyebrow="Kemahasiswaan" title="Prestasi Mahasiswa" :link="route('achievements.index')" />
            <div class="grid gap-6 md:grid-cols-3">
                @foreach ($achievements as $achievement)
                    @include('site.achievements._card')
                @endforeach
            </div>
        </div>
    </section>
@endif
