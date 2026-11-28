@php
    $fmt = fn ($x) => $x === null ? '—' : number_format(\App\Services\MoyenneService::tronque($x), 2, ',', ' ');
    $pct = $bulletin['credits_total'] > 0
        ? min(100, round($bulletin['credits_valides'] * 100 / $bulletin['credits_total']))
        : 0;
@endphp

<section class="card annonce-card mb-3" aria-labelledby="bulletin-titre">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            <h2 id="bulletin-titre" class="h5 mb-0">Bulletin du semestre {{ $bulletin['semestre'] }}</h2>

            @switch($bulletin['decision'])
                @case('valide')
                    <span class="badge text-bg-success">Semestre validé</span> @break
                @case('enjambement')
                    <span class="badge text-bg-warning">Passage avec enjambement</span> @break
                @case('ajourne')
                    <span class="badge text-bg-danger">Ajourné</span> @break
                @default
                    <span class="badge text-bg-secondary">Résultat provisoire</span>
            @endswitch
        </div>

        <p class="mb-1">
            Moyenne :
            <strong>{{ $fmt($bulletin['moyenne']) }} / 20</strong>
            @if ($bulletin['provisoire']) <span class="text-muted small">(provisoire)</span> @endif
        </p>

        <p class="mb-1 small text-muted">
            {{ $bulletin['credits_valides'] }} / {{ $bulletin['credits_total'] }} crédits d’UE validés
            (au moins 80 % pour passer)
        </p>
        <div class="progress mb-3" role="progressbar" aria-label="Crédits validés"
             aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100" style="height:10px">
            <div class="progress-bar" style="width: {{ $pct }}%"></div>
        </div>

        <ul class="list-unstyled mb-0">
            @foreach ($bulletin['ues'] as $ligne)
                <li class="border-top py-2">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <strong>{{ $ligne['ue']->code }}</strong> · {{ $ligne['ue']->intitule }}
                            <span class="text-muted small">({{ $ligne['ue']->credits }} crédits)</span>
                        </div>
                        <div class="text-nowrap">
                            {{ $fmt($ligne['moyenne']) }}
                            @if (! $ligne['complete'])
                                <span class="badge text-bg-secondary">En cours</span>
                            @elseif ($ligne['validee'])
                                <span class="badge text-bg-success">Validée</span>
                            @else
                                <span class="badge text-bg-danger">Non validée</span>
                            @endif
                        </div>
                    </div>

                    @if (count($ligne['ecus']) > 1)
                        <details class="small text-muted mt-1">
                            <summary>Détail des matières</summary>
                            <ul class="mb-0 mt-1">
                                @foreach ($ligne['ecus'] as $e)
                                    <li>
                                        {{ $e['ecu']->intitule }} :
                                        {{ $fmt($e['moyenne']) }}
                                        @if (! $e['complete']) (notes publiées : {{ rtrim(rtrim(number_format($e['pct_note'], 2, ',', ''), '0'), ',') }} %) @endif
                                    </li>
                                @endforeach
                            </ul>
                        </details>
                    @endif
                </li>
            @endforeach
        </ul>

        @if ($bulletin['provisoire'])
            <p class="small text-muted mt-3 mb-0">
                Le résultat sera définitif quand toutes les matières auront été évaluées et publiées.
            </p>
        @endif
    </div>
</section>