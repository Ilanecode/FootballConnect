@extends('layouts.app')

@section('title', 'Tableau de bord Admin — Football Connect')
@section('page-title', 'Tableau de bord Admin')

@section('content')

{{-- Header --}}
<div class="mb-8 flex items-center justify-between flex-wrap gap-4">
    <div>
        <h1 class="font-display font-extrabold tracking-tight text-[32px] leading-tight text-ink mb-1">
            Tableau de bord
        </h1>
        <p class="text-sm text-ink-soft font-medium">
            Vue d'ensemble de la plateforme
        </p>
    </div>

    <div class="flex items-center gap-4">
        <div class="flex items-center gap-3">
            @if(auth()->user()->avatar)
                <img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="Admin" class="w-10 h-10 rounded-full border border-card-border object-cover">
            @else
                <div class="w-10 h-10 rounded-full bg-sidebar border border-card-border flex items-center justify-center font-bold text-ink font-mono text-sm">AD</div>
            @endif
            <div class="hidden sm:block">
                <div class="text-sm font-bold text-ink leading-tight">{{ auth()->user()->name }}</div>
                <div class="text-xs text-ink-soft">Admin FC</div>
            </div>
        </div>
    </div>
</div>

@php
    // Dernière valeur du mois en cours pour les tendances (déjà calculée par le contrôleur)
    $playersThisMonth = end($inscriptionsChart['players']) ?: 0;
    $recruitersThisMonth = end($inscriptionsChart['recruiters']) ?: 0;
@endphp

{{-- 4 KPIs --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    {{-- Joueurs inscrits --}}
    <div class="bg-card border border-card-border rounded-2xl p-5 shadow-[0_4px_24px_rgba(16,36,26,0.06)] hover:border-accent/50 transition-colors">
        <div class="text-sm font-mono uppercase tracking-[0.08em] text-ink-soft mb-3">Joueurs inscrits</div>
        <div class="font-display font-extrabold text-[42px] leading-none text-ink mb-2">{{ number_format($stats['total_players'], 0, ',', ' ') }}</div>
        <div class="text-sm font-medium text-accent flex items-center gap-1">
            @if($playersThisMonth > 0)
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M5 15l7-7 7 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                +{{ $playersThisMonth }} ce mois-ci
            @else
                Total
            @endif
        </div>
    </div>

    {{-- Recruteurs --}}
    <div class="bg-card border border-card-border rounded-2xl p-5 shadow-[0_4px_24px_rgba(16,36,26,0.06)] hover:border-brand-blue/50 transition-colors">
        <div class="text-sm font-mono uppercase tracking-[0.08em] text-ink-soft mb-3">Recruteurs</div>
        <div class="font-display font-extrabold text-[42px] leading-none text-ink mb-2">{{ number_format($stats['total_recruiters'], 0, ',', ' ') }}</div>
        <div class="text-sm font-medium text-brand-blue flex items-center gap-1">
            @if($recruitersThisMonth > 0)
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M5 15l7-7 7 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                +{{ $recruitersThisMonth }} ce mois-ci
            @else
                Total
            @endif
        </div>
    </div>

    {{-- Clubs --}}
    <div class="bg-card border border-card-border rounded-2xl p-5 shadow-[0_4px_24px_rgba(16,36,26,0.06)] hover:border-brand-orange/50 transition-colors">
        <div class="text-sm font-mono uppercase tracking-[0.08em] text-ink-soft mb-3">Clubs & Fédérations</div>
        <div class="font-display font-extrabold text-[42px] leading-none text-ink mb-2">{{ number_format($stats['total_clubs'], 0, ',', ' ') }}</div>
        <div class="text-sm font-medium text-accent flex items-center gap-1">
            Total
        </div>
    </div>

    {{-- Abonnements actifs --}}
    <div class="bg-card border border-card-border rounded-2xl p-5 shadow-[0_4px_24px_rgba(16,36,26,0.06)] hover:border-accent/50 transition-colors">
        <div class="text-sm font-mono uppercase tracking-[0.08em] text-ink-soft mb-3">Abonnements actifs</div>
        <div class="font-display font-extrabold text-[42px] leading-none text-ink mb-2">{{ number_format($stats['active_premium_players'], 0, ',', ' ') }}</div>
        <div class="text-sm font-medium text-accent flex items-center gap-1">
            Joueurs Premium
        </div>
    </div>
</div>

{{-- Charts Grid --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8 items-stretch">

    {{-- Inscriptions Chart --}}
    <div class="bg-card border border-card-border rounded-2xl p-6 shadow-[0_4px_24px_rgba(16,36,26,0.06)] flex flex-col min-h-[420px]">
        <h3 class="font-display font-semibold text-lg text-ink mb-2">Inscriptions</h3>
        <p class="text-sm text-ink-soft mb-6">Évolution des inscriptions</p>

        <div class="relative flex-1 min-h-[250px] w-full">
            {{-- We use chart.js here --}}
            <canvas id="inscriptionsChart"></canvas>
        </div>

        <div class="flex items-center justify-center gap-6 mt-4">
            <div class="flex items-center gap-2">
                <div class="w-3 h-3 rounded-full bg-brand-blue"></div>
                <span class="text-sm text-ink-soft">Joueurs</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-3 h-3 rounded-full bg-accent"></div>
                <span class="text-sm text-ink-soft">Recruteurs</span>
            </div>
        </div>
    </div>

    {{-- Répartition par pays Chart --}}
    <div class="bg-card border border-card-border rounded-2xl p-6 shadow-[0_4px_24px_rgba(16,36,26,0.06)] flex flex-col min-h-[420px]">
        <h3 class="font-display font-semibold text-lg text-ink mb-2">Répartition par pays</h3>

        <div class="flex-1 flex flex-col sm:flex-row items-center justify-center gap-8">
            @if($countriesChart['has_data'])
                <div class="relative w-48 h-48">
                    <canvas id="countriesChart"></canvas>
                    {{-- Inner text --}}
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                        <span class="font-display font-extrabold text-2xl text-ink" id="totalPlayersCount">{{ number_format($countriesChart['total'], 0, ',', ' ') }}</span>
                        <span class="text-xs text-ink-soft uppercase">Total</span>
                    </div>
                </div>

                <div class="flex flex-col gap-3 w-full sm:w-auto" id="countriesLegend">
                    {{-- Legend is populated by JS --}}
                </div>
            @else
                <div class="flex flex-col items-center gap-2 text-ink-soft py-8">
                    <span class="text-sm">Pas encore de données de répartition par pays</span>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Script for Charts --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Shared chart options for dark premium theme
        Chart.defaults.color = '#8B949E';
        Chart.defaults.font.family = "'Poppins', sans-serif";

        // Data passed from PHP
        const inscriptionsChartData = @json($inscriptionsChart);
        const countriesChartData = @json($countriesChart);

        // Calcule un maximum d'axe Y "propre" à partir des vraies données,
        // au lieu de laisser Chart.js arrondir automatiquement à 5.
        const allValues = [...inscriptionsChartData.players, ...inscriptionsChartData.recruiters];
        const dataMax = Math.max(1, ...allValues);
        // On ajoute un peu de marge au-dessus du pic (+1), arrondi à l'entier supérieur
        const yAxisMax = dataMax + 1;

        // Inscriptions Line Chart
        const ctxInscriptions = document.getElementById('inscriptionsChart').getContext('2d');
        new Chart(ctxInscriptions, {
            type: 'line',
            data: {
                labels: inscriptionsChartData.labels,
                datasets: [
                    {
                        label: 'Joueurs',
                        data: inscriptionsChartData.players,
                        borderColor: '#58A6FF', // brand-blue
                        backgroundColor: 'rgba(88, 166, 255, 0.1)',
                        borderWidth: 2,
                        pointBackgroundColor: '#58A6FF',
                        pointBorderColor: '#1C2128', // card bg
                        pointRadius: 4,
                        tension: 0.4
                    },
                    {
                        label: 'Recruteurs',
                        data: inscriptionsChartData.recruiters,
                        borderColor: '#39D353', // accent
                        backgroundColor: 'rgba(57, 211, 83, 0.1)',
                        borderWidth: 2,
                        pointBackgroundColor: '#39D353',
                        pointBorderColor: '#1C2128',
                        pointRadius: 4,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#161B22',
                        titleColor: '#E6EDF3',
                        bodyColor: '#E6EDF3',
                        borderColor: '#30363D',
                        borderWidth: 1,
                        padding: 10,
                        displayColors: true
                    }
                },
                scales: {
                    x: {
                        grid: { display: false, drawBorder: false }
                    },
                    y: {
                        grid: {
                            color: '#30363D',
                            drawBorder: false,
                            borderDash: [5, 5]
                        },
                        beginAtZero: true,
                        max: yAxisMax,
                        ticks: {
                            stepSize: 1,
                            precision: 0
                        }
                    }
                }
            }
        });

        // Countries Doughnut Chart — uniquement si de vraies données existent
        if (countriesChartData.has_data) {
            const colors = [
                '#39D353', // accent
                '#58A6FF', // brand-blue
                '#E8A146', // brand-orange
                '#F85149', // red
                '#30363D'  // card-border
            ];

            const ctxCountries = document.getElementById('countriesChart').getContext('2d');
            new Chart(ctxCountries, {
                type: 'doughnut',
                data: {
                    labels: countriesChartData.labels,
                    datasets: [{
                        data: countriesChartData.data,
                        backgroundColor: colors,
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '75%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#161B22',
                            titleColor: '#E6EDF3',
                            bodyColor: '#E6EDF3',
                            borderColor: '#30363D',
                            borderWidth: 1,
                            padding: 10
                        }
                    }
                }
            });

            // Populate custom legend for countries
            const legendContainer = document.getElementById('countriesLegend');
            let legendHTML = '';
            countriesChartData.labels.forEach((label, index) => {
                const val = countriesChartData.data[index];
                const pct = Math.round((val / countriesChartData.total) * 100) + '%';
                const color = colors[index % colors.length];

                legendHTML += `
                    <div class="flex items-center justify-between gap-8">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full" style="background-color: ${color}"></div>
                            <span class="text-sm text-ink font-medium">${label}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-ink-soft">${val}</span>
                            <span class="text-sm font-mono text-ink-soft bg-sidebar px-1 rounded">${pct}</span>
                        </div>
                    </div>
                `;
            });
            legendContainer.innerHTML = legendHTML;
        }
    });
</script>

@endsection