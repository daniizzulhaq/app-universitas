<a href="{{ route('programs.show', $program) }}" class="program-card group">
    <div class="program-card-top"><span class="program-symbol">@svg('heroicon-o-academic-cap', 'size-6')</span><span class="program-degree">{{ $program->degree }} · {{ \App\Models\StudyProgram::DEGREES[$program->degree] ?? '' }}</span></div>
    <h3>{{ $program->name }}</h3>
    <p>{{ $program->excerpt ?: 'Jelajahi kurikulum, profil lulusan, dan peluang karier program studi ini.' }}</p>
    <div class="program-card-bottom"><span>@svg('heroicon-o-check-badge', 'size-4') Akreditasi <strong>{{ $program->accreditation ?: '—' }}</strong></span><span class="round-arrow">@svg('heroicon-m-arrow-up-right', 'size-5')</span></div>
</a>
