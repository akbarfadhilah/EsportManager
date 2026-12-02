@extends('layouts.app')

@section('title', $player->nickname_game . ' - Player Profile')
@section('body-class', 'profile-full-bleed')

@section('content')
@php
    $primaryRole = is_array($player->role_utama) ? ($player->role_utama[0] ?? null) : $player->role_utama;
    $backupRoles = is_array($player->role_cadangan) ? $player->role_cadangan : [];
    $playstyles = is_array($player->gaya_permainan) ? $player->gaya_permainan : [];
    $targeting = is_array($player->targeting_urut) ? $player->targeting_urut : [];
    $currentTeam = $player->current_team;
    $teamLabel = $currentTeam['label'];
    $regionName = $player->region?->nama_negara;
    $birthDate = $player->tanggal_lahir?->format('d F Y');
    $age = $player->tanggal_lahir?->age;
    $winrate = (float) $player->winrate;
    $profileCode = str_pad((string) $player->id, 4, '0', STR_PAD_LEFT);
    $clubWords = preg_split('/\s+/', trim(preg_replace('/[^\pL\pN]+/u', ' ', $teamLabel))) ?: [];
    $clubInitials = strtoupper(
        mb_substr($clubWords[0] ?? 'F', 0, 1) . mb_substr($clubWords[1] ?? 'A', 0, 1)
    );
@endphp

<div class="player-profile-page">
    <div class="ppd-breadcrumb">
        <a href="{{ route('players.index') }}">Personnel</a> <span>/</span>
        Profile <span>/</span> <b>{{ $player->nickname_game }}</b>
    </div>

    <section class="ppd-hero">
        <div class="ppd-avatar-wrap">
            @if($player->photo)
                <img src="{{ asset('storage/' . $player->photo) }}" alt="{{ $player->nickname_game }}">
            @else
                <div class="ppd-avatar-initial">{{ strtoupper(mb_substr($player->nickname_game, 0, 1)) }}</div>
            @endif
            <div class="ppd-avatar-label">{{ strtoupper($player->kategori_personel ?? 'Personnel') }}</div>
        </div>

        <div>
            <div class="ppd-eyebrow">Personnel profile · #{{ $profileCode }}</div>
            <div class="ppd-player-name">{{ $player->nickname_game }}</div>
            <div class="ppd-real-name">{{ $player->nama_asli }}@if($regionName) · {{ $regionName }}@endif</div>
            <div class="ppd-meta-line">
                <span>◷ <strong>{{ $birthDate ?? '—' }}</strong></span>
                <span>⌖ <strong>{{ $regionName ?? '—' }}</strong></span>
                <span>♙ <strong>{{ $age ? $age . ' Tahun' : '—' }}</strong></span>
            </div>
            <div class="ppd-club">
                <div class="ppd-club-logo">
                    @if($currentTeam['type'] === 'team' && $player->esportTeam?->logo_esport)
                        <img src="{{ asset('storage/' . $player->esportTeam->logo_esport) }}" alt="Logo {{ $teamLabel }}">
                    @else
                        {{ $clubInitials }}
                    @endif
                </div>
                <div class="ppd-club-info">
                    <small>Current club / status</small>
                    <b>
                        @if($currentTeam['type'] === 'team')
                            <a href="{{ route('teams.show', $currentTeam['param']) }}">{{ $teamLabel }}</a>
                        @elseif($currentTeam['type'] === 'region')
                            <a href="{{ route('regions.index') }}">{{ $teamLabel }}</a>
                        @else
                            {{ $teamLabel }}
                        @endif
                    </b>
                </div>
                <span class="ppd-role-pill">{{ $player->jabatan }}</span>
            </div>
        </div>

        <div class="ppd-hero-value">
            <div>
                <small>IQ PEMAIN</small>
                <div class="ppd-value">{{ $player->iq }}</div>
                <div class="ppd-value-note">Rentang 70–150 · tetap</div>
            </div>
            <div class="ppd-value-group">
                <small>PENGETAHUAN GAME</small>
                <div class="ppd-value">{{ $player->pengetahuan_game }}</div>
                <div class="ppd-value-note">Rentang 60–100 · tetap</div>
            </div>
            <div class="ppd-hero-actions">
                <button type="button" class="ppd-btn" onclick="window.print()">Export profile ↗</button>
                <a href="{{ route('players.edit', $player) }}" class="ppd-btn ppd-primary">Edit player</a>
            </div>
        </div>
    </section>

    <nav class="ppd-tabs" aria-label="Navigasi profil">
        <button type="button" class="ppd-tab active" data-ppd-tab="ppd-overview">Overview</button>
        <button type="button" class="ppd-tab" data-ppd-tab="ppd-matches">Match statistics</button>
        <button type="button" class="ppd-tab" data-ppd-tab="ppd-career">Career &amp; transfer</button>
        <button type="button" class="ppd-tab" data-ppd-tab="ppd-achievements">Achievements</button>
    </nav>

    <main>
        <section class="ppd-panel active" id="ppd-overview">
            <div class="ppd-section-head">
                <h2>Player overview</h2><span>PLAYER INFORMATION</span>
            </div>
            <div class="ppd-grid">
                <article class="ppd-card ppd-overview-card">
                    <h3>About player</h3>
                    <p class="ppd-desc">{{ $player->deskripsi_pemain ?: 'Belum ada biografi.' }}</p>
                </article>

                <article class="ppd-card">
                    <h3>Player information</h3>
                    <div class="ppd-info-grid">
                        <div class="ppd-info-item"><small>Real name</small><b>{{ $player->nama_asli }}</b></div>
                        <div class="ppd-info-item"><small>Nickname</small><b>{{ $player->nickname_game }}</b></div>
                        <div class="ppd-info-item"><small>Birth date</small><b>{{ $birthDate ?? '—' }}</b></div>
                        <div class="ppd-info-item"><small>Region</small><b>{{ $regionName ?? '—' }}</b></div>
                        <div class="ppd-info-item"><small>Main role</small><b>{{ $primaryRole ?? '—' }}</b></div>
                        <div class="ppd-info-item"><small>Backup role 1</small><b>{{ $backupRoles[0] ?? '—' }}</b></div>
                        <div class="ppd-info-item"><small>Backup role 2</small><b>{{ $backupRoles[1] ?? '—' }}</b></div>
                        <div class="ppd-info-item">
                            <small>Current club</small>
                            <b>
                                @if($currentTeam['type'] === 'team')
                                    <a href="{{ route('teams.show', $currentTeam['param']) }}">{{ $teamLabel }}</a>
                                @elseif($currentTeam['type'] === 'region')
                                    <a href="{{ route('regions.index') }}">{{ $teamLabel }}</a>
                                @else
                                    {{ $teamLabel }}
                                @endif
                            </b>
                        </div>
                    </div>
                </article>

                <article class="ppd-card">
                    <h3>Playstyle</h3>
                    <div class="ppd-tags">
                        @forelse($playstyles as $style)
                            <span class="ppd-tag {{ $loop->first ? 'ppd-lime' : '' }}">{{ $style }}</span>
                        @empty
                            <span class="ppd-tag">—</span>
                        @endforelse
                    </div>
                    <h3 class="ppd-subheading">Targeting style</h3>
                    <div class="ppd-tags">
                        @forelse($targeting as $style)
                            <span class="ppd-tag {{ $loop->first ? 'ppd-lime' : '' }}">{{ $style }}</span>
                        @empty
                            <span class="ppd-tag">—</span>
                        @endforelse
                    </div>
                </article>

                <article class="ppd-card">
                    <h3>Performance snapshot</h3>
                    <div class="ppd-role-stack">
                        <div class="ppd-role-row"><span>Match win rate</span><span>{{ number_format($winrate, 1) }}%</span></div>
                        <div class="ppd-bar"><div style="width: {{ max(0, min(100, $winrate)) }}%; background: var(--ppd-lime)"></div></div>
                        <div class="ppd-role-row"><span>IQ pemain</span><span>{{ $player->iq }}</span></div>
                        <div class="ppd-bar"><div style="width: {{ round($player->iq / 150 * 100, 1) }}%; background: var(--ppd-cyan)"></div></div>
                        <div class="ppd-role-row"><span>Pengetahuan game</span><span>{{ $player->pengetahuan_game }}</span></div>
                        <div class="ppd-bar"><div style="width: {{ $player->pengetahuan_game }}%; background: #a99bff"></div></div>
                    </div>
                </article>

                <article class="ppd-card">
                    <h3>Career highlights</h3>
                    @if($mvpCount > 0)
                        <div class="ppd-award">
                            <div><b>Round MVP</b><small>{{ $mvpCount }} kali terpilih sebagai MVP</small></div>
                            <em>INDIVIDUAL</em>
                        </div>
                    @else
                        <p class="ppd-empty">Belum ada penghargaan tercatat.</p>
                    @endif
                </article>
            </div>
        </section>

        <section class="ppd-panel" id="ppd-matches">
            <div class="ppd-section-head">
                <h2>Match statistics</h2><span>SEASON RECORD</span>
            </div>
            <div class="ppd-stats">
                <div class="ppd-stat"><small>Matches played</small><strong>{{ $matchesPlayed }}</strong><em>{{ $roundsWon }} round dimenangkan</em></div>
                <div class="ppd-stat"><small>Win rate</small><strong>{{ number_format($winrate, 1) }}%</strong><em>Player win rate</em></div>
                <div class="ppd-stat"><small>K/D ratio</small><strong>—</strong><em>Belum tersedia</em></div>
                <div class="ppd-stat"><small>Average rating</small><strong>—</strong><em>Belum tersedia</em></div>
            </div>
            <article class="ppd-card">
                <h3>Recent match history</h3>
                <div class="ppd-match-list">
                    @forelse($recentMatches as $match)
                        <div class="ppd-match">
                            <span class="ppd-result {{ $match['result'] === 'win' ? 'ppd-win' : ($match['result'] === 'loss' ? 'ppd-loss' : 'ppd-pending') }}">
                                {{ $match['result'] === 'win' ? 'VICTORY' : ($match['result'] === 'loss' ? 'DEFEAT' : 'PENDING') }}
                            </span>
                            <div class="ppd-match-main">
                                <b>{{ $match['own'] }} vs {{ $match['opponent'] }}</b>
                                <small>{{ $match['tournament'] }} · {{ $match['bo'] }}</small>
                            </div>
                            <div class="ppd-match-score">{{ $match['own_wins'] }} — {{ $match['opp_wins'] }}</div>
                            <div class="ppd-match-date">{{ $match['date'] }}</div>
                        </div>
                    @empty
                        <p class="ppd-empty">Belum ada pertandingan tercatat.</p>
                    @endforelse
                </div>
            </article>
        </section>

        <section class="ppd-panel" id="ppd-career">
            <div class="ppd-section-head">
                <h2>Career &amp; transfer history</h2><span>PLAYER CAREER</span>
            </div>
            <div class="ppd-grid">
                <article class="ppd-card ppd-career-card">
                    <h3>Club transfer timeline</h3>
                    <p class="ppd-empty">Riwayat transfer belum tersedia.</p>
                </article>
                <article class="ppd-card">
                    <h3>Current contract</h3>
                    <div class="ppd-info-grid">
                        <div class="ppd-info-item"><small>Club</small><b>{{ $teamLabel }}</b></div>
                        <div class="ppd-info-item"><small>Status</small><b style="color: var(--ppd-lime)">{{ $currentTeam['type'] === 'free' ? 'Free Agent' : 'Active' }}</b></div>
                        <div class="ppd-info-item"><small>Joined</small><b>—</b></div>
                        <div class="ppd-info-item"><small>Region</small><b>{{ $regionName ?? '—' }}</b></div>
                    </div>
                </article>
            </div>
        </section>

        <section class="ppd-panel" id="ppd-achievements">
            <div class="ppd-section-head">
                <h2>Trophies &amp; achievements</h2><span>HONOURS &amp; AWARDS</span>
            </div>
            <article class="ppd-card ppd-card-spaced">
                <h3>Team trophies</h3>
                <p class="ppd-empty">Belum ada trofi tercatat.</p>
            </article>
            <article class="ppd-card">
                <h3>Individual &amp; team awards</h3>
                @if($mvpCount > 0)
                    <div class="ppd-award">
                        <div><b>Round MVP</b><small>{{ $mvpCount }} kali · Individual</small></div>
                        <em>MVP</em>
                    </div>
                @else
                    <p class="ppd-empty">Belum ada penghargaan tercatat.</p>
                @endif
            </article>
        </section>
    </main>

    <footer class="ppd-footer">
        <span>© {{ date('Y') }} MOBA MANIA WIKI · PERSONNEL DATABASE</span>
        <span>PLAYER PROFILE / ID-{{ $profileCode }}</span>
    </footer>
</div>

<script>
(function () {
    var tabs = document.querySelectorAll('.ppd-tab');
    tabs.forEach(function (button) {
        button.addEventListener('click', function () {
            tabs.forEach(function (tab) { tab.classList.remove('active'); });
            document.querySelectorAll('.ppd-panel').forEach(function (panel) { panel.classList.remove('active'); });
            button.classList.add('active');
            var panel = document.getElementById(button.dataset.ppdTab);
            if (panel) { panel.classList.add('active'); }
        });
    });
})();
</script>
@endsection
