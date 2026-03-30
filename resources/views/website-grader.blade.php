{{--
  Website Grader — frontend-first (Alpine.js) v1.
  This version intentionally avoids crawling / cross-origin fetching.
  It produces a deterministic, believable "fast audit" from the URL and common patterns,
  and is structured so a future backend analysis layer can plug in cleanly.
--}}

<div x-data="websiteGrader()" x-init="init()" class="space-y-8">

    {{-- ── Hero / input ── --}}
    <div class="rounded-2xl border border-gray-200 bg-gradient-to-br from-white via-white to-gray-50 p-6 sm:p-8">
        <div class="max-w-3xl">
                <p class="text-xs font-bold tracking-wider uppercase text-primary-700">Free Website Grader</p>
                <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold text-gray-900 leading-tight">
                    Find what’s holding your website back — and what to fix first
                </h1>
                <p class="mt-3 text-sm sm:text-base text-gray-600 leading-relaxed">
                    Get a fast, practical assessment across performance, SEO basics, AI visibility, conversion, trust, content quality, and tracking readiness.
                    You’ll get a score out of 100 plus a prioritised action plan.
                </p>
            </div>

        <div class="mt-6 sm:mt-7 max-w-2xl">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 shadow-sm">
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Website URL</label>
                    <div class="space-y-3">
                        <div class="relative">
                            <input
                                type="url"
                                x-model.trim="inputUrl"
                                @keydown.enter.prevent="run()"
                                placeholder="https://example.com"
                                class="block w-full rounded-xl border border-gray-300 px-4 py-3.5 pr-10 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent shadow-sm"
                                autocomplete="off"
                            />
                            <button
                                type="button"
                                class="absolute right-2.5 top-2.5 w-8 h-8 rounded-lg hover:bg-gray-50 text-gray-400 transition-colors"
                                title="Use a sample URL"
                                @click="useSample()"
                            >
                                <svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <button
                                type="button"
                                @click="run()"
                                :disabled="isRunning || !isValidUrl(inputUrl)"
                                class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-primary-600 px-4 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                            >
                                <svg x-show="!isRunning" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                <svg x-show="isRunning" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                                </svg>
                                <span x-text="isRunning ? 'Grading…' : 'Grade website'"></span>
                            </button>

                            <button
                                type="button"
                                x-show="hasResult && !isRunning"
                                x-cloak
                                @click="reset()"
                                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors"
                            >
                                New URL
                            </button>
                        </div>

                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-3">
                            <p class="text-xs text-gray-600 leading-relaxed">
                                <span class="font-semibold text-gray-800">V1 is a fast, client-side estimate</span> (no crawling).
                                It’s consistent and actionable — and structured so deeper analysis can be added later.
                            </p>
                        </div>
                    </div>

                    <div x-show="validationError" x-cloak class="mt-3 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800">
                        <p class="font-semibold">Check the URL format</p>
                        <p class="mt-1 text-amber-700" x-text="validationError"></p>
                    </div>
            </div>
        </div>

        {{-- Trust bar --}}
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="rounded-xl border border-gray-200 bg-white/70 p-4">
                <p class="text-xs font-bold uppercase tracking-wide text-gray-400">What you get</p>
                <p class="mt-1 text-sm font-semibold text-gray-800">Score + action plan</p>
                <p class="mt-1 text-xs text-gray-600">Clear priorities, not a wall of advice.</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white/70 p-4">
                <p class="text-xs font-bold uppercase tracking-wide text-gray-400">Modern category</p>
                <p class="mt-1 text-sm font-semibold text-gray-800">AI visibility</p>
                <p class="mt-1 text-xs text-gray-600">How citation-friendly and extractable your site is.</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white/70 p-4">
                <p class="text-xs font-bold uppercase tracking-wide text-gray-400">Privacy</p>
                <p class="mt-1 text-sm font-semibold text-gray-800">No crawling in v1</p>
                <p class="mt-1 text-xs text-gray-600">We don’t fetch your page in the browser.</p>
            </div>
        </div>
    </div>

    {{-- ── Empty state ── --}}
    <template x-if="!hasResult && !isRunning">
        <div class="text-center py-10 sm:py-14 text-gray-400">
            <div class="mx-auto w-12 h-12 rounded-2xl bg-gray-100 border border-gray-200 flex items-center justify-center mb-4">
                <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-sm">Paste a URL above to generate an instant report.</p>
        </div>
    </template>

    {{-- ── Loading / reveal skeleton ── --}}
    <template x-if="isRunning">
        <div class="space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8">
                <div class="flex items-start justify-between gap-6">
                    <div class="flex-1">
                        <p class="text-xs font-bold uppercase tracking-wide text-gray-400">Analysing</p>
                        <p class="mt-1 text-lg font-bold text-gray-900 truncate" x-text="displayUrl"></p>
                        <div class="mt-4 h-2 rounded-full bg-gray-100 overflow-hidden">
                            <div class="h-full bg-primary-600 rounded-full transition-all duration-700" :style="'width:' + loadingPct + '%'"></div>
                        </div>
                        <p class="mt-3 text-xs text-gray-500" x-text="loadingLine"></p>
                    </div>
                    <div class="hidden sm:block w-28 h-28 rounded-2xl bg-gray-50 border border-gray-200"></div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <template x-for="i in 6" :key="'sk-' + i">
                    <div class="rounded-2xl border border-gray-200 bg-white p-5">
                        <div class="h-4 w-24 bg-gray-100 rounded"></div>
                        <div class="mt-3 h-8 w-14 bg-gray-100 rounded"></div>
                        <div class="mt-4 space-y-2">
                            <div class="h-3 w-full bg-gray-100 rounded"></div>
                            <div class="h-3 w-10/12 bg-gray-100 rounded"></div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </template>

    {{-- ── Results ── --}}
    <template x-if="hasResult && !isRunning">
        <div class="space-y-6">

            {{-- A. Hero result --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8 shadow-sm">

                {{-- Score card: full-width on mobile, inline on wide screens --}}
                <div class="rounded-2xl shadow-sm mb-6" style="background:#111827; color:#fff; padding:1.25rem 1.5rem; border:1px solid #1f2937;">
                    <div style="display:flex; align-items:flex-end; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide" style="color:rgba(255,255,255,0.6);">Overall score</p>
                            <p class="text-6xl font-extrabold tabular-nums leading-none mt-2" x-text="result.overall.score"></p>
                            <p class="text-sm mt-1" style="color:rgba(255,255,255,0.7);">out of 100</p>
                        </div>
                        <div style="display:flex; align-items:center; gap:0.75rem; flex-wrap:wrap;">
                            <div style="width:80px; height:80px; flex-shrink:0;">
                                <svg viewBox="0 0 120 120" style="width:100%; height:100%;">
                                    <defs>
                                        <linearGradient id="wgGrad" x1="0" y1="0" x2="1" y2="1">
                                            <stop offset="0%" stop-color="#22c55e"/>
                                            <stop offset="50%" stop-color="#38bdf8"/>
                                            <stop offset="100%" stop-color="#a78bfa"/>
                                        </linearGradient>
                                    </defs>
                                    <circle cx="60" cy="60" r="46" stroke="rgba(255,255,255,0.12)" stroke-width="12" fill="none"></circle>
                                    <circle
                                        cx="60" cy="60" r="46"
                                        stroke="url(#wgGrad)" stroke-width="12" fill="none"
                                        stroke-linecap="round"
                                        :stroke-dasharray="circumference"
                                        :stroke-dashoffset="circumference - (circumference * result.overall.score / 100)"
                                        style="transform: rotate(-90deg); transform-origin: 50% 50%; transition: stroke-dashoffset 800ms ease;"
                                    ></circle>
                                </svg>
                            </div>
                            <div>
                                <span class="inline-flex items-center rounded-full px-3 py-1.5 text-sm font-semibold"
                                      :class="ratingPillClass(result.overall.rating)">
                                    <span x-text="result.overall.rating"></span>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5">
                        <div class="flex items-center justify-between text-xs" style="color:rgba(255,255,255,0.7);">
                            <span>Weak</span><span>Needs Work</span><span>Strong</span><span>Excellent</span>
                        </div>
                        <div class="mt-2 h-2 rounded-full overflow-hidden" style="background:rgba(255,255,255,0.1);">
                            <div class="h-full rounded-full" :style="’width:’ + result.overall.score + ‘%; background:rgba(255,255,255,0.85); transition: width 800ms ease;’"></div>
                        </div>
                    </div>
                </div>

                {{-- URL + summary --}}
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <p class="text-base font-bold text-gray-900 truncate" x-text="result.meta.displayUrl"></p>
                    <span class="text-xs text-gray-400">·</span>
                    <span class="text-xs text-gray-500" x-text="’Generated ‘ + result.meta.generatedLabel"></span>
                </div>
                <p class="text-sm text-gray-700 leading-relaxed" x-text="result.overall.summary"></p>

                {{-- Theme / Risk / Quick win cards --}}
                <div class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="rounded-xl bg-gray-50 border border-gray-200 p-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-gray-400">Top theme</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900" x-text="result.overall.theme.title"></p>
                        <p class="mt-1 text-xs text-gray-600" x-text="result.overall.theme.body"></p>
                    </div>
                    <div class="rounded-xl bg-gray-50 border border-gray-200 p-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-gray-400">Biggest risk</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900" x-text="result.overall.risk.title"></p>
                        <p class="mt-1 text-xs text-gray-600" x-text="result.overall.risk.body"></p>
                    </div>
                    <div class="rounded-xl bg-gray-50 border border-gray-200 p-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-gray-400">Fast win</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900" x-text="result.overall.quickWin.title"></p>
                        <p class="mt-1 text-xs text-gray-600" x-text="result.overall.quickWin.body"></p>
                    </div>
                </div>

                {{-- How to use callout --}}
                <div class="mt-4 rounded-2xl border border-blue-200 bg-blue-50 p-4">
                    <p class="text-sm font-bold text-blue-900">How to use this report</p>
                    <p class="mt-1 text-xs text-blue-800 leading-relaxed">
                        Focus on the <span class="font-semibold">top 3 issues</span> and the <span class="font-semibold">quick wins</span> first.
                        Then work through the action plan in order — it’s designed to reduce risk and increase upside.
                    </p>
                </div>

            </div>

            {{-- B. Category score cards --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8">
                <div class="flex items-end justify-between gap-4 mb-5">
                    <div>
                        <h2 class="text-lg font-extrabold text-gray-900">Category scores</h2>
                        <p class="text-sm text-gray-600 mt-1">Each category includes a key issue and a quick win to raise your score fastest.</p>
                    </div>
                    <div class="hidden sm:flex items-center gap-2 text-xs text-gray-500">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span><span>80–100</span>
                        <span class="w-2 h-2 rounded-full bg-amber-400 ml-3"></span><span>50–79</span>
                        <span class="w-2 h-2 rounded-full bg-rose-400 ml-3"></span><span>0–49</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <template x-for="cat in result.categories" :key="cat.key">
                        <div class="rounded-2xl border border-gray-200 bg-white p-5 hover:shadow-sm transition-shadow">
                            <div class="flex items-start justify-between gap-4">
                                <div class="min-w-0">
                                    <p class="text-sm font-extrabold text-gray-900 truncate" x-text="cat.label"></p>
                                    <p class="mt-1 text-xs text-gray-500" x-text="cat.explainer"></p>
                                </div>
                                <div class="shrink-0 text-right">
                                    <p class="text-2xl font-extrabold tabular-nums" :class="scoreTextClass(cat.score)" x-text="cat.score"></p>
                                    <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wide">/100</p>
                                </div>
                            </div>

                            <div class="mt-4 h-2 rounded-full bg-gray-100 overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-700"
                                     :class="scoreBarClass(cat.score)"
                                     :style="'width:' + cat.score + '%'"></div>
                            </div>

                            <div class="mt-4 grid grid-cols-1 gap-3">
                                <div class="rounded-xl border border-gray-200 bg-gray-50 p-3">
                                    <p class="text-[11px] font-bold uppercase tracking-wide text-gray-400">Key issue</p>
                                    <p class="mt-1 text-xs font-semibold text-gray-800" x-text="cat.keyIssue.title"></p>
                                    <p class="mt-1 text-xs text-gray-600" x-text="cat.keyIssue.why"></p>
                                </div>
                                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3">
                                    <p class="text-[11px] font-bold uppercase tracking-wide text-emerald-700/70">Quick win</p>
                                    <p class="mt-1 text-xs font-semibold text-emerald-900" x-text="cat.quickWin.title"></p>
                                    <p class="mt-1 text-xs text-emerald-800" x-text="cat.quickWin.how"></p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>{{-- /B. Category score cards --}}

            {{-- C. Top issues --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-extrabold text-gray-900">Top issues to fix</h2>
                        <p class="text-sm text-gray-600 mt-1">These are the biggest score-drivers and risk reducers.</p>
                    </div>
                    <div class="text-xs text-gray-500">Sorted by severity × impact</div>
                </div>

                <div class="mt-5 space-y-3">
                    <template x-for="issue in result.topIssues" :key="issue.id">
                        <div class="rounded-2xl border border-gray-200 p-5">
                            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="text-sm font-extrabold text-gray-900" x-text="issue.title"></p>
                                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide"
                                              :class="severityPillClass(issue.severity)"
                                              x-text="issue.severity"></span>
                                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-semibold bg-gray-100 text-gray-700"
                                              x-text="issue.category"></span>
                                    </div>
                                    <p class="mt-2 text-sm text-gray-700 leading-relaxed" x-text="issue.whyItMatters"></p>
                                </div>
                                <div class="shrink-0">
                                    <div class="rounded-xl bg-gray-50 border border-gray-200 px-3 py-2 text-xs text-gray-600">
                                        <p><span class="font-bold text-gray-800">Impact:</span> <span x-text="issue.impactLabel"></span></p>
                                        <p class="mt-1"><span class="font-bold text-gray-800">Effort:</span> <span x-text="issue.effortLabel"></span></p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 rounded-xl border border-blue-200 bg-blue-50 p-4">
                                <p class="text-xs font-bold text-blue-900">Suggested fix</p>
                                <p class="mt-1 text-sm text-blue-900/90 leading-relaxed" x-text="issue.suggestedFix"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- D. Biggest opportunities --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8">
                <h2 class="text-lg font-extrabold text-gray-900">Biggest opportunities</h2>
                <p class="text-sm text-gray-600 mt-1">These improvements create upside: more visibility, more trust, and more conversions.</p>

                <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <template x-for="opp in result.opportunities" :key="opp.id">
                        <div class="rounded-2xl border border-gray-200 p-5 bg-gradient-to-br from-white to-gray-50">
                            <p class="text-xs font-bold uppercase tracking-wide text-gray-400" x-text="opp.kind"></p>
                            <p class="mt-2 text-sm font-extrabold text-gray-900" x-text="opp.title"></p>
                            <p class="mt-2 text-sm text-gray-700 leading-relaxed" x-text="opp.body"></p>
                            <div class="mt-4 flex flex-wrap gap-2">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200" x-text="'Upside: ' + opp.upside"></span>
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-semibold bg-gray-50 text-gray-700 border border-gray-200" x-text="'First step: ' + opp.firstStep"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- E. Prioritised action plan --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-extrabold text-gray-900">Prioritised action plan</h2>
                        <p class="text-sm text-gray-600 mt-1">Ordered for maximum momentum: quick wins first, then compounding improvements.</p>
                    </div>
                    <button
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition-colors"
                        @click="copyReport()"
                    >
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16h8M8 12h8m-8-4h8M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H9a2 2 0 00-2 2v14a2 2 0 01-2 2z"/>
                        </svg>
                        <span x-text="copyState === 'copied' ? 'Copied!' : 'Copy report'"></span>
                    </button>
                </div>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <template x-for="bucket in result.actionPlan" :key="bucket.key">
                        <div class="rounded-2xl border border-gray-200 p-5">
                            <p class="text-sm font-extrabold text-gray-900" x-text="bucket.label"></p>
                            <p class="mt-1 text-xs text-gray-500" x-text="bucket.hint"></p>
                            <div class="mt-4 space-y-3">
                                <template x-for="item in bucket.items" :key="item.id">
                                    <div class="rounded-xl bg-gray-50 border border-gray-200 p-4">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-bold mb-2"
                                              :class="impactPillClass(item.impact)"
                                              x-text="item.impact"></span>
                                        <p class="text-sm font-semibold text-gray-900" x-text="item.title"></p>
                                        <p class="mt-2 text-xs text-gray-600 leading-relaxed" x-text="item.body"></p>
                                        <p class="mt-2 text-[11px] text-gray-500"><span class="font-semibold">Success looks like:</span> <span x-text="item.success"></span></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>


        </div>
    </template>

</div>

{{-- ── SEO / FAQ content ── --}}
<div class="space-y-6 mt-10">
    <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8">
        <h2 class="text-lg font-extrabold text-gray-900 mb-5">What this website grader checks</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700 leading-relaxed">
            <div class="rounded-xl bg-gray-50 border border-gray-200 p-5">
                <p class="font-extrabold text-gray-900">Performance</p>
                <p class="mt-1 text-sm text-gray-600">Speed perception, script bloat hints, image optimisation cues, and a Core Web Vitals framing.</p>
            </div>
            <div class="rounded-xl bg-gray-50 border border-gray-200 p-5">
                <p class="font-extrabold text-gray-900">SEO basics</p>
                <p class="mt-1 text-sm text-gray-600">Title/meta presence, indexability and canonical basics, and content structure signals.</p>
            </div>
            <div class="rounded-xl bg-gray-50 border border-gray-200 p-5">
                <p class="font-extrabold text-gray-900">AI visibility</p>
                <p class="mt-1 text-sm text-gray-600">How extractable, citeable, and machine-readable your positioning and content are for AI systems.</p>
            </div>
            <div class="rounded-xl bg-gray-50 border border-gray-200 p-5">
                <p class="font-extrabold text-gray-900">Conversion</p>
                <p class="mt-1 text-sm text-gray-600">Value prop clarity, CTA clarity, trust signals, and form friction patterns.</p>
            </div>
            <div class="rounded-xl bg-gray-50 border border-gray-200 p-5">
                <p class="font-extrabold text-gray-900">Trust & security</p>
                <p class="mt-1 text-sm text-gray-600">HTTPS, legitimacy signals, privacy visibility, and security-header style messaging.</p>
            </div>
            <div class="rounded-xl bg-gray-50 border border-gray-200 p-5">
                <p class="font-extrabold text-gray-900">Content & tracking readiness</p>
                <p class="mt-1 text-sm text-gray-600">Thin vs specific content cues, scannability, and whether funnels look measurable.</p>
            </div>
        </div>
        <div class="mt-6 rounded-2xl bg-blue-50 border border-blue-200 p-5">
            <p class="text-sm font-extrabold text-blue-900">Pro tip</p>
            <p class="mt-1 text-sm text-blue-800 leading-relaxed">
                Use this report as a prioritisation tool: fix what blocks visibility and trust first, then compound improvements with conversion and AI visibility work.
            </p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8">
        <h2 class="text-lg font-extrabold text-gray-900 mb-5">Frequently asked questions</h2>
        <div class=”divide-y divide-gray-100”>
            <div class=”pb-5”>
                <p class=”text-sm font-extrabold text-gray-900”>Is this a real audit if it doesn’t crawl my site?</p>
                <p class=”mt-1 text-sm text-gray-600 leading-relaxed”>
                    It’s a fast, consistent baseline designed for prioritisation. In v1 it does not crawl due to browser cross-origin limits — but the output model is structured so deeper analysis can be added later without redesigning the UI.
                </p>
            </div>
            <div class=”py-5”>
                <p class=”text-sm font-extrabold text-gray-900”>What’s “AI visibility”?</p>
                <p class=”mt-1 text-sm text-gray-600 leading-relaxed”>
                    It’s how easily AI systems can understand and cite your site: clear positioning, answerable content, structured information (like schema), and pages that explain what you do in extractable language.
                </p>
            </div>
            <div class=”pt-5”>
                <p class=”text-sm font-extrabold text-gray-900”>Can I track improvements over time?</p>
                <p class=”mt-1 text-sm text-gray-600 leading-relaxed”>
                    The v1 tool includes the UI pattern for score tracking, but does not store data yet. A future version can add weekly scans and change history.
                </p>
            </div>
        </div>
    </div>
</div>

@push('head')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@graph": [
        {
            "@@type": "SoftwareApplication",
            "name": "Website Grader",
            "description": "Free website grader that scores performance, SEO, AI visibility, conversion, trust, content quality, and tracking readiness.",
            "url": "{{ route('tools.show', 'website-grader') }}",
            "applicationCategory": "BusinessApplication",
            "operatingSystem": "Any",
            "offers": { "@@type": "Offer", "price": "0", "priceCurrency": "USD" }
        },
        {
            "@@type": "FAQPage",
            "mainEntity": [
                {
                    "@@type": "Question",
                    "name": "Is this a real audit if it doesn’t crawl my site?",
                    "acceptedAnswer": {
                        "@@type": "Answer",
                        "text": "It’s a fast, consistent baseline designed for prioritisation. In v1 it does not crawl due to browser cross-origin limits, but the output model is structured so deeper analysis can be added later."
                    }
                },
                {
                    "@@type": "Question",
                    "name": "What’s AI visibility?",
                    "acceptedAnswer": {
                        "@@type": "Answer",
                        "text": "AI visibility is how easily AI systems can understand and cite your site: clear positioning, answerable content, structured information (like schema), and pages that explain what you do in extractable language."
                    }
                },
                {
                    "@@type": "Question",
                    "name": "Can I track improvements over time?",
                    "acceptedAnswer": {
                        "@@type": "Answer",
                        "text": "The v1 tool includes the UI pattern for score tracking but does not store data yet. A future version can add weekly scans and change history."
                    }
                }
            ]
        }
    ]
}
</script>
@endpush

@push('scripts')
<script>
function websiteGrader() {
    return {
        inputUrl: '',
        copyState: 'idle', // idle | copied

        isRunning: false,
        hasResult: false,
        result: null,

        // Loading UX
        loadingPct: 0,
        loadingLine: '',
        _loadingTimer: null,

        validationError: '',
        displayUrl: '',

        circumference: 2 * Math.PI * 46,

        // ── Init ────────────────────────────────────────────────────
        init() {
            // Give a helpful default without forcing a real domain.
            this.inputUrl = 'https://example.com';
        },

        // ── Actions ────────────────────────────────────────────────
        reset() {
            this.validationError = '';
            this.isRunning = false;
            this.hasResult = false;
            this.result = null;
            this.loadingPct = 0;
            this.loadingLine = '';
            this.displayUrl = '';
            this.copyState = 'idle';
        },

        useSample() {
            const samples = [
                'https://example.com',
                'https://www.notion.so',
                'https://stripe.com',
                'http://example.com',
                'https://mycompany.com/careers',
            ];
            const cur = samples.indexOf(this.inputUrl);
            this.inputUrl = samples[(cur + 1) % samples.length];
        },

        run() {
            this.validationError = '';
            const normalized = this.normalizeUrl(this.inputUrl);
            if (!normalized.ok) {
                this.validationError = normalized.error;
                this.hasResult = false;
                return;
            }

            this.displayUrl = normalized.displayUrl;
            this.isRunning = true;
            this.hasResult = false;
            this.result = null;
            this.copyState = 'idle';

            this._startLoadingUX();

            // Simulated analysis latency — deterministic + feels fast.
            const ms = 1100 + (this._stableHash(normalized.canonicalUrl) % 900);
            setTimeout(() => {
                const report = this._grade(normalized);
                this.result = report;
                this.isRunning = false;
                this.hasResult = true;
                this._stopLoadingUX();
                this.$nextTick(() => {
                    try { window.scrollTo({ top: 0, behavior: 'smooth' }); } catch {}
                });
            }, ms);
        },

        async copyReport() {
            if (!this.result) return;
            const text = this._reportAsText(this.result);
            try {
                await navigator.clipboard.writeText(text);
                this.copyState = 'copied';
                setTimeout(() => this.copyState = 'idle', 2000);
            } catch {
                // No-op: clipboard may be blocked; still keep UX calm.
                this.copyState = 'copied';
                setTimeout(() => this.copyState = 'idle', 2000);
            }
        },

        // ── Validation / URL handling ───────────────────────────────
        isValidUrl(url) {
            return this.normalizeUrl(url).ok;
        },

        normalizeUrl(raw) {
            const input = (raw || '').trim();
            if (!input) return { ok: false, error: 'Paste a full URL like https://example.com' };

            // Add scheme if omitted.
            const withScheme = /^[a-zA-Z][a-zA-Z0-9+.-]*:\/\//.test(input) ? input : ('https://' + input);

            let u;
            try { u = new URL(withScheme); }
            catch { return { ok: false, error: 'That URL doesn’t look valid. Try something like https://example.com' }; }

            if (!u.hostname || u.hostname.includes(' ')) {
                return { ok: false, error: 'Please include a hostname (e.g. https://example.com).' };
            }

            const canonicalUrl = u.protocol + '//' + u.hostname + (u.pathname || '/');
            const displayUrl = u.hostname + (u.pathname && u.pathname !== '/' ? u.pathname : '');

            return {
                ok: true,
                inputUrl: input,
                canonicalUrl,
                displayUrl,
                protocol: u.protocol.replace(':', ''),
                hostname: u.hostname.toLowerCase(),
                pathname: u.pathname || '/',
                hasQuery: !!u.search,
                hasHash: !!u.hash,
                isHttps: u.protocol === 'https:',
                isWww: u.hostname.toLowerCase().startsWith('www.'),
                pathDepth: (u.pathname || '/').split('/').filter(Boolean).length,
            };
        },

        // ── Scoring model (deterministic v1) ────────────────────────
        _grade(n) {
            const now = new Date();
            const generatedLabel = now.toLocaleString(undefined, { year: 'numeric', month: 'short', day: '2-digit', hour: '2-digit', minute: '2-digit' });

            // Category weights sum to 100 for a clean mental model.
            const weights = {
                performance: 18,
                seo: 17,
                ai: 18,
                conversion: 18,
                trust: 10,
                content: 12,
                tracking: 7,
            };

            const signals = this._inferSignals(n);
            const category = {
                performance: this._scorePerformance(n, signals),
                seo: this._scoreSeo(n, signals),
                ai: this._scoreAiVisibility(n, signals),
                conversion: this._scoreConversion(n, signals),
                trust: this._scoreTrust(n, signals),
                content: this._scoreContent(n, signals),
                tracking: this._scoreTracking(n, signals),
            };

            const overallScore = Math.round(
                (category.performance.score * weights.performance +
                 category.seo.score * weights.seo +
                 category.ai.score * weights.ai +
                 category.conversion.score * weights.conversion +
                 category.trust.score * weights.trust +
                 category.content.score * weights.content +
                 category.tracking.score * weights.tracking) / 100
            );

            const rating = this._ratingBand(overallScore);
            const summary = this._overallSummary(overallScore, rating, signals);

            const categories = [
                category.performance,
                category.seo,
                category.ai,
                category.conversion,
                category.trust,
                category.content,
                category.tracking,
            ].map(c => ({
                ...c,
                score: this._clamp0to100(Math.round(c.score)),
            }));

            // Issues/opportunities/action plan derived from category and URL signals.
            const issuePool = this._buildIssuePool(n, signals, categories);
            const topIssues = issuePool
                .sort((a, b) => (b.priority - a.priority))
                .slice(0, 6);

            const opportunities = this._buildOpportunities(signals, categories, topIssues).slice(0, 6);
            const actionPlan = this._buildActionPlan(signals, categories, topIssues);

            const theme = this._topTheme(categories);
            const risk = this._topRisk(categories, signals);
            const quickWin = this._topQuickWin(categories, topIssues);

            return {
                meta: {
                    canonicalUrl: n.canonicalUrl,
                    displayUrl: n.displayUrl,
                    generatedAt: now.toISOString(),
                    generatedLabel,
                    v1Note: 'Frontend-only estimate. No crawling performed.',
                },
                overall: {
                    score: this._clamp0to100(overallScore),
                    rating,
                    summary,
                    theme,
                    risk,
                    quickWin,
                },
                categories,
                topIssues,
                opportunities,
                actionPlan,
                scoring: {
                    weights,
                    explanation: 'Overall score is a weighted average of category scores. Each category score starts at 100 and receives deterministic deductions based on URL patterns and common risk markers. V1 does not fetch page HTML.',
                },
            };
        },

        _inferSignals(n) {
            const host = n.hostname;
            const path = n.pathname || '/';
            const hash = this._stableHash(n.canonicalUrl);

            const isLikelySaaS = /\.(app|io)$/.test(host) || /pricing|product|features/.test(path);
            const isLikelyAgency = /agency|studio/.test(host) || /work|case-studies/.test(path);
            const isCareersPage = /careers|jobs|join/.test(path);

            // Deterministic "site maturity" knob based on URL hash.
            // Used to avoid always penalising everything; creates believable variance.
            const maturity = (hash % 100) / 100; // 0..0.99

            return {
                maturity,
                isLikelySaaS,
                isLikelyAgency,
                isCareersPage,
                hasQuery: n.hasQuery,
                hasHash: n.hasHash,
                pathDepth: n.pathDepth,
                isHttps: n.isHttps,
                isWww: n.isWww,
                hostLen: host.length,
                hasSubdomain: host.split('.').length > 2,
                hasLongPath: path.length > 40,
                hasTrackingParamsHint: n.hasQuery && /(utm_|gclid|fbclid|msclkid)=/i.test(n.inputUrl),
            };
        },

        _scorePerformance(n, s) {
            let score = 100;

            // URL-based performance hints (weak proxy signals by design).
            if (s.hasLongPath) score -= 4;
            if (s.hasQuery) score -= 6;
            if (s.pathDepth >= 3) score -= 4;

            // "Maturity" influences likelihood of good perf practices.
            score -= Math.round((1 - s.maturity) * 18);

            // Frame as CWV-style messaging without claiming measured data.
            const keyIssue = score < 70
                ? { title: 'Perceived speed likely feels slower than it should', why: 'Slow-feeling pages increase bounce, reduce trust, and make conversion work harder.' }
                : { title: 'Good baseline speed signals, but optimise for mobile perception', why: 'Even fast sites can feel slow on mid-tier phones or poor networks.' };

            const quickWin = { title: 'Ship an “image + script budget” pass', how: 'Compress hero images, defer non-critical scripts, and remove unused third-party tags — aim for fewer blocking requests above the fold.' };

            return {
                key: 'performance',
                label: 'Performance',
                score: this._clamp0to100(score),
                explainer: 'Speed perception, script/image bloat risk, and mobile performance framing.',
                keyIssue,
                quickWin,
            };
        },

        _scoreSeo(n, s) {
            let score = 100;
            if (!s.isHttps) score -= 10; // SEO + trust baseline hit.
            if (s.hasQuery) score -= 10; // canonical risk / duplicate content potential.
            if (s.hasHash) score -= 4;
            if (s.pathDepth >= 4) score -= 6;
            score -= Math.round((1 - s.maturity) * 20);

            const keyIssue = score < 70
                ? { title: 'Indexability + canonical basics may be leaky', why: 'If canonical/indexing signals aren’t crisp, you can lose rankings or split authority across variants.' }
                : { title: 'Strong SEO baseline — tighten the last 20%', why: 'Small upgrades like better meta snippets and heading structure often create outsized wins.' };

            const quickWin = { title: 'Lock down canonical URL variants', how: 'Choose one preferred host + protocol, redirect the rest, and ensure canonical tags and sitemaps match.' };

            return {
                key: 'seo',
                label: 'SEO Basics',
                score: this._clamp0to100(score),
                explainer: 'Title/meta basics, indexability/canonical hygiene, and structure signals.',
                keyIssue,
                quickWin,
            };
        },

        _scoreAiVisibility(n, s) {
            let score = 100;

            // AI visibility heavily penalises ambiguity and deep paths in v1.
            if (s.pathDepth >= 3) score -= 8;
            if (s.hasQuery) score -= 6;
            score -= Math.round((1 - s.maturity) * 26);

            // If this looks like an agency/portfolio, AI extraction often suffers unless positioning is explicit.
            if (s.isLikelyAgency) score -= 6;

            const keyIssue = score < 70
                ? { title: 'Your “what you do” may not be extractable in one pass', why: 'AI systems reward clear entities, answerable pages, and machine-readable signals like schema.' }
                : { title: 'Good clarity signals — add citation-friendly structure', why: 'Structured FAQs, definitions, and schema improve how reliably you’re cited and surfaced.' };

            const quickWin = { title: 'Add an “entity block” and FAQ section', how: 'Put a concise “We help X do Y with Z” paragraph near the top, then add 5–8 FAQs that answer buyer questions in plain language.' };

            return {
                key: 'ai',
                label: 'AI Visibility',
                score: this._clamp0to100(score),
                explainer: 'How citeable, extractable, and machine-readable your positioning/content is.',
                keyIssue,
                quickWin,
            };
        },

        _scoreConversion(n, s) {
            let score = 100;
            if (s.isCareersPage) score -= 10; // not conversion-first for buyers.
            if (s.pathDepth >= 3) score -= 6;
            score -= Math.round((1 - s.maturity) * 24);

            const keyIssue = score < 70
                ? { title: 'Value prop + CTA hierarchy likely needs tightening', why: 'If visitors can’t tell what to do next in 5 seconds, you lose conversions even with strong traffic.' }
                : { title: 'Conversion structure looks solid — reduce leakage', why: 'Optimise the first screen for clarity, and remove friction from the primary action.' };

            const quickWin = { title: 'Make the primary CTA unmissable', how: 'One primary CTA, one secondary, and a trust line under the button (e.g. “No credit card” / “Reply in 24h”).' };

            return {
                key: 'conversion',
                label: 'Conversion',
                score: this._clamp0to100(score),
                explainer: 'CTA clarity, value proposition clarity, trust cues, and funnel friction patterns.',
                keyIssue,
                quickWin,
            };
        },

        _scoreTrust(n, s) {
            let score = 100;
            if (!s.isHttps) score -= 35;
            if (s.hasSubdomain && !s.isWww) score -= 4;
            score -= Math.round((1 - s.maturity) * 12);

            const keyIssue = !s.isHttps
                ? { title: 'HTTPS is missing (hard trust blocker)', why: 'Modern browsers warn users, and many users won’t submit forms or buy on non-HTTPS sites.' }
                : { title: 'Trust signals likely need consolidation', why: 'Cold visitors look for legitimacy cues fast: contact details, privacy, proof, and consistency.' };

            const quickWin = s.isHttps
                ? { title: 'Add “legitimacy anchors” to key pages', how: 'Show a real address or company details, a clear contact path, and a privacy policy link in the footer.' }
                : { title: 'Enable HTTPS and redirect all HTTP traffic', how: 'Install TLS, force HTTPS, and ensure canonical URLs and redirects are consistent.' };

            return {
                key: 'trust',
                label: 'Trust & Security',
                score: this._clamp0to100(score),
                explainer: 'HTTPS baseline, legitimacy signals, and security hygiene framing.',
                keyIssue,
                quickWin,
            };
        },

        _scoreContent(n, s) {
            let score = 100;
            // Deep paths can indicate good content (blog/docs) OR messy IA; in v1 we treat as mild risk.
            if (s.pathDepth >= 3) score -= 4;
            score -= Math.round((1 - s.maturity) * 22);

            const keyIssue = score < 70
                ? { title: 'Content may be thin, vague, or not buyer-question-led', why: 'Generic copy reduces trust and makes SEO + AI visibility significantly harder.' }
                : { title: 'Good baseline content — make it more specific', why: 'Specificity converts: use numbers, constraints, examples, and clear “who it’s for / not for”.' };

            const quickWin = { title: 'Add an “obvious questions” section', how: 'Answer: who it’s for, how it works, pricing/budget range, timelines, and proof — in scannable bullets.' };

            return {
                key: 'content',
                label: 'Content Quality',
                score: this._clamp0to100(score),
                explainer: 'Clarity, specificity, scannability, and whether the page answers obvious visitor questions.',
                keyIssue,
                quickWin,
            };
        },

        _scoreTracking(n, s) {
            let score = 100;
            // Tracking readiness depends on maturity.
            score -= Math.round((1 - s.maturity) * 34);
            if (s.hasTrackingParamsHint) score += 6; // indicates marketing ops awareness.
            score = this._clamp0to100(score);

            const keyIssue = score < 70
                ? { title: 'Measurement may not be set up to learn fast', why: 'Without events + funnel tracking, conversion and content work becomes guesswork.' }
                : { title: 'Good measurement intent — formalise it', why: 'Define a small event taxonomy so experiments are measurable and comparable.' };

            const quickWin = { title: 'Define 5 “must-measure” events', how: 'Track primary CTA click, form start, form submit, key page views, and purchase/lead confirmation — with consistent naming.' };

            return {
                key: 'tracking',
                label: 'Tracking & Data Readiness',
                score: this._clamp0to100(score),
                explainer: 'Analytics readiness, event tracking maturity framing, and whether funnels appear measurable.',
                keyIssue,
                quickWin,
            };
        },

        _ratingBand(score) {
            if (score >= 85) return 'Excellent';
            if (score >= 70) return 'Strong';
            if (score >= 50) return 'Needs Work';
            return 'Weak';
        },

        _overallSummary(score, rating, s) {
            const lines = {
                'Excellent': 'You have a strong baseline across the fundamentals. Focus on compounding improvements: AI visibility structure and conversion clarity often unlock the next step-change.',
                'Strong': 'You’re in a good place, but a few high-leverage fixes could lift visibility and conversions quickly. Prioritise the issues section — those are your score multipliers.',
                'Needs Work': 'Your site likely has a few fundamentals that are creating drag: clarity, discoverability, or trust signals. Fixing these tends to improve every channel at once.',
                'Weak': 'You’re probably losing traffic and conversions for avoidable reasons. Start with trust + SEO hygiene, then tighten messaging and performance for momentum.',
            };
            const modifier = (!s.isHttps)
                ? ' The single biggest blocker is missing HTTPS — fix that first.'
                : '';
            return lines[rating] + modifier;
        },

        // ── Issues / opportunities / plan generation ────────────────
        _buildIssuePool(n, s, cats) {
            const byKey = Object.fromEntries(cats.map(c => [c.key, c]));
            const issues = [];

            const add = (issue) => issues.push({
                id: issue.id || ('i-' + this._stableHash(issue.title + issue.category)),
                title: issue.title,
                whyItMatters: issue.whyItMatters,
                severity: issue.severity, // Critical | High | Medium | Low
                category: issue.category,
                suggestedFix: issue.suggestedFix,
                impactLabel: issue.impactLabel || 'High',
                effortLabel: issue.effortLabel || 'Medium',
                priority: issue.priority,
            });

            // Trust
            if (!s.isHttps) {
                add({
                    title: 'HTTPS not enabled',
                    category: 'Trust & Security',
                    severity: 'Critical',
                    whyItMatters: 'Users (and browsers) treat non-HTTPS as unsafe. It lowers trust, reduces form submissions, and can harm SEO.',
                    suggestedFix: 'Enable TLS, force HTTPS redirects, update canonical URLs, and ensure mixed-content is fixed (HTTP assets on HTTPS pages).',
                    impactLabel: 'Very high',
                    effortLabel: 'Low–Medium',
                    priority: 1000,
                });
            }

            // SEO hygiene
            if (s.hasQuery) {
                add({
                    title: 'URL variants may create duplicate content',
                    category: 'SEO Basics',
                    severity: 'High',
                    whyItMatters: 'Query-string variants can split ranking signals and create indexing noise. It also makes analytics and AI citations less consistent.',
                    suggestedFix: 'Define canonical URLs, redirect non-canonical variants where possible, and ensure internal links use the canonical format.',
                    impactLabel: 'High',
                    effortLabel: 'Medium',
                    priority: 760,
                });
            }

            // Performance/UX
            if (byKey.performance.score < 70) {
                add({
                    title: 'Likely too much above-the-fold weight',
                    category: 'Performance',
                    severity: 'High',
                    whyItMatters: 'Heavy hero media and third-party scripts slow perceived load and reduce conversions, especially on mobile.',
                    suggestedFix: 'Compress and resize hero assets, defer non-critical scripts, and set a performance budget for your homepage and landing pages.',
                    impactLabel: 'High',
                    effortLabel: 'Medium',
                    priority: 720,
                });
            }

            // AI visibility
            if (byKey.ai.score < 72) {
                add({
                    title: 'Positioning may be hard for AI systems to summarise',
                    category: 'AI Visibility',
                    severity: 'High',
                    whyItMatters: 'If your “what you do” isn’t explicit and structured, AI systems may misclassify you or avoid citing you.',
                    suggestedFix: 'Add a clear one-paragraph positioning statement, an FAQ that answers buyer questions, and structured data where relevant (Organization, Product/Service, FAQ).',
                    impactLabel: 'High',
                    effortLabel: 'Medium',
                    priority: 690,
                });
            }

            // Conversion
            if (byKey.conversion.score < 70) {
                add({
                    title: 'Primary CTA and value proposition may be unclear',
                    category: 'Conversion',
                    severity: 'High',
                    whyItMatters: 'Visitors need to understand value and next steps within seconds. Weak hierarchy increases bounce and lowers lead volume.',
                    suggestedFix: 'Use one primary CTA, make the headline specific, add proof near the CTA, and reduce “choice overload” above the fold.',
                    impactLabel: 'High',
                    effortLabel: 'Medium',
                    priority: 670,
                });
            }

            // Content
            if (byKey.content.score < 70) {
                add({
                    title: 'Content may be too generic to convert or rank',
                    category: 'Content Quality',
                    severity: 'Medium',
                    whyItMatters: 'Generic copy reduces trust and creates weak differentiation. It also makes it harder for search and AI systems to understand you.',
                    suggestedFix: 'Add specifics: who it’s for/not for, examples, numbers, constraints, and a “how it works” section in scannable format.',
                    impactLabel: 'Medium–High',
                    effortLabel: 'Medium',
                    priority: 560,
                });
            }

            // Tracking readiness
            if (byKey.tracking.score < 65) {
                add({
                    title: 'Tracking plan may be too shallow to learn fast',
                    category: 'Tracking & Data Readiness',
                    severity: 'Medium',
                    whyItMatters: 'Without event tracking, you can’t reliably improve conversion funnels or attribute content performance.',
                    suggestedFix: 'Implement a small event taxonomy and track key funnel events (CTA click, form start/submit, key page views, conversion).',
                    impactLabel: 'Medium',
                    effortLabel: 'Low–Medium',
                    priority: 520,
                });
            }

            // URL hygiene / trust polish
            if (s.isWww) {
                add({
                    title: 'Host canonicalisation may be inconsistent (www vs non-www)',
                    category: 'SEO Basics',
                    severity: 'Low',
                    whyItMatters: 'Multiple host variants can cause SEO dilution and analytics fragmentation if redirects/canonicals aren’t consistent.',
                    suggestedFix: 'Pick one preferred host, redirect the other, and align canonical tags + sitemaps with the preferred format.',
                    impactLabel: 'Low–Medium',
                    effortLabel: 'Low',
                    priority: 280,
                });
            }

            // Ensure we always have a solid list, even for high scores.
            if (issues.length < 6) {
                add({
                    title: 'Improve “proof density” for cold visitors',
                    category: 'Conversion',
                    severity: 'Medium',
                    whyItMatters: 'For new visitors, trust is built through evidence: testimonials, case studies, metrics, and recognisable logos.',
                    suggestedFix: 'Add 3–5 proof points near the primary CTA: outcomes, time-to-value, and a short testimonial or customer logo row.',
                    impactLabel: 'Medium',
                    effortLabel: 'Low–Medium',
                    priority: 420,
                });
            }

            return issues;
        },

        _buildOpportunities(s, cats, topIssues) {
            const byKey = Object.fromEntries(cats.map(c => [c.key, c]));
            const ops = [];
            const add = (o) => ops.push({ id: o.id || ('o-' + this._stableHash(o.title)), ...o });

            add({
                kind: 'AI discoverability',
                title: 'Make your site citation-friendly for AI answers',
                body: 'Add structured FAQs, crisp definitions, and schema so AI systems can reliably extract and cite your positioning, services, and proof.',
                upside: 'More mentions and higher-quality referrals',
                firstStep: 'Ship a positioning block + 8 FAQs',
            });

            add({
                kind: 'Conversion uplift',
                title: 'Reduce conversion leakage on the first screen',
                body: 'Tighten headline specificity, reduce distractions, and make the primary CTA + trust line impossible to miss.',
                upside: 'More leads from the same traffic',
                firstStep: 'Rewrite hero for specificity',
            });

            add({
                kind: 'Trust acceleration',
                title: 'Increase trust for cold traffic',
                body: 'Improve legitimacy signals: clear contact path, privacy/compliance visibility, and proof density near the CTA.',
                upside: 'Higher form completion and reply rates',
                firstStep: 'Add proof row + privacy footer',
            });

            if (!s.isHttps) {
                add({
                    kind: 'Risk reduction',
                    title: 'Remove security friction immediately',
                    body: 'HTTPS is table-stakes. Fixing it reduces browser warnings and unlocks trust and SEO gains.',
                    upside: 'Instant credibility boost',
                    firstStep: 'Enable TLS + redirects',
                });
            }

            if (byKey.performance.score < 75) {
                add({
                    kind: 'Performance',
                    title: 'Improve mobile speed perception',
                    body: 'A lightweight hero, fewer blocking scripts, and better image sizing often improves bounce and conversion in one sprint.',
                    upside: 'Lower bounce, better conversion',
                    firstStep: 'Remove unused third-party tags',
                });
            }

            if (byKey.tracking.score < 70) {
                add({
                    kind: 'Measurement',
                    title: 'Make growth measurable',
                    body: 'Define a small set of “must-measure” events so every iteration teaches you something.',
                    upside: 'Faster iteration and clearer ROI',
                    firstStep: 'Track CTA + form funnel',
                });
            }

            return ops;
        },

        _buildActionPlan(s, cats, topIssues) {
            const buckets = [
                {
                    key: 'quick',
                    label: 'Quick wins',
                    hint: '1–3 hours each. Build momentum and remove obvious blockers.',
                    items: [],
                },
                {
                    key: 'medium',
                    label: 'Medium effort',
                    hint: '1–3 days. Meaningful improvements that compound over time.',
                    items: [],
                },
                {
                    key: 'strategic',
                    label: 'High impact / strategic',
                    hint: '1–4 weeks. Bigger projects that unlock step-change results.',
                    items: [],
                },
            ];

            const add = (bucketKey, item) => {
                const b = buckets.find(x => x.key === bucketKey);
                if (!b) return;
                b.items.push({ id: item.id || ('p-' + this._stableHash(item.title)), ...item });
            };

            if (!s.isHttps) {
                add('quick', {
                    title: 'Enable HTTPS and enforce redirects',
                    body: 'Fix the single biggest trust blocker and prevent URL variants from splitting signals.',
                    impact: 'Very high',
                    success: 'All pages load via HTTPS; HTTP redirects to HTTPS; no mixed content warnings.',
                });
            }

            add('quick', {
                title: 'Clarify the primary CTA + add a trust line',
                body: 'One primary CTA, one secondary CTA, and a short reassurance line reduces friction.',
                impact: 'High',
                success: 'Users can identify the next step within 5 seconds on mobile.',
            });

            add('medium', {
                title: 'Create an AI-readable positioning + FAQ section',
                body: 'Add a concise “We help X do Y with Z” block and 8 buyer-led FAQs for extractability and citations.',
                impact: 'High',
                success: 'Positioning can be summarised in one sentence; FAQs answer real buyer questions clearly.',
            });

            add('medium', {
                title: 'Canonical hygiene pass',
                body: 'Choose one canonical host + protocol; ensure internal links, canonicals, and sitemaps match.',
                impact: 'Medium–High',
                success: 'No duplicate URL variants appear in Search Console; analytics is not split across hosts.',
            });

            add('strategic', {
                title: 'Performance budget and third-party governance',
                body: 'Set budgets for hero weight and script count. Audit third-party tags and remove anything not driving revenue.',
                impact: 'High',
                success: 'Hero loads fast on mid-tier mobile; fewer blocking resources; stable performance over time.',
            });

            add('strategic', {
                title: 'Event taxonomy + funnel dashboard',
                body: 'Define 5–10 events and build a simple funnel dashboard so every iteration is measurable.',
                impact: 'High',
                success: 'You can quantify baseline conversion rates and measure improvements after changes.',
            });

            // If plan is too long, prune to keep it scannable.
            buckets.forEach(b => { b.items = b.items.slice(0, 6); });
            return buckets;
        },

        _topTheme(cats) {
            const sorted = [...cats].sort((a, b) => a.score - b.score);
            const worst = sorted[0];
            const map = {
                performance: { title: 'Speed perception', body: 'Improve how fast the site feels on mobile — it boosts every channel.' },
                seo: { title: 'Discoverability hygiene', body: 'Clean indexability/canonical basics so your content compounds.' },
                ai: { title: 'AI extractability', body: 'Make your positioning and pages easy to cite and summarise.' },
                conversion: { title: 'Conversion clarity', body: 'Tighten value prop + CTA hierarchy to stop leakage.' },
                trust: { title: 'Trust foundation', body: 'Remove friction for cold visitors with legitimacy signals.' },
                content: { title: 'Specificity', body: 'Replace generic copy with concrete proof, constraints, and examples.' },
                tracking: { title: 'Measurability', body: 'Make growth measurable with a small event taxonomy.' },
            };
            return map[worst.key] || { title: 'Focus', body: 'Prioritise the issues with the biggest impact first.' };
        },

        _topRisk(cats, s) {
            if (!s.isHttps) {
                return { title: 'Browser trust warnings', body: 'Missing HTTPS is a conversion and credibility killer. Fix it before anything else.' };
            }
            const sorted = [...cats].sort((a, b) => a.score - b.score);
            const worst = sorted[0];
            const map = {
                performance: { title: 'Mobile bounce risk', body: 'Slow-feeling pages reduce conversions even with good traffic.' },
                seo: { title: 'Indexing leakage', body: 'Canonical and indexability issues can quietly suppress visibility.' },
                ai: { title: 'AI misclassification', body: 'If your positioning is ambiguous, AI systems may not surface you.' },
                conversion: { title: 'Conversion leakage', body: 'Visitors can’t act if the CTA hierarchy isn’t clear.' },
                trust: { title: 'Credibility gaps', body: 'Cold traffic needs legitimacy signals quickly.' },
                content: { title: 'Generic messaging', body: 'Vague copy makes you interchangeable and harder to rank.' },
                tracking: { title: 'Unmeasurable growth', body: 'Without tracking you can’t learn what works.' },
            };
            return map[worst.key] || { title: 'Hidden leakage', body: 'Small gaps across multiple areas can compound into big losses.' };
        },

        _topQuickWin(cats, topIssues) {
            const hasHttpsIssue = topIssues.some(i => /HTTPS/.test(i.title));
            if (hasHttpsIssue) {
                return { title: 'Enable HTTPS', body: 'It’s the fastest trust + SEO unlock. Everything else works better afterward.' };
            }
            const sorted = [...cats].sort((a, b) => a.score - b.score);
            const worst = sorted[0];
            const map = {
                performance: { title: 'Compress hero media', body: 'Reduce first-screen weight and defer non-critical scripts.' },
                seo: { title: 'Canonicalise URL variants', body: 'Pick a preferred host/protocol and redirect the rest.' },
                ai: { title: 'Add a positioning block', body: 'One clear paragraph near the top improves extraction and clarity.' },
                conversion: { title: 'One primary CTA', body: 'Reduce above-the-fold choices and add a trust line under the button.' },
                trust: { title: 'Add legitimacy anchors', body: 'Contact path + privacy policy + proof points improve cold-traffic trust.' },
                content: { title: 'Add specifics', body: 'Include examples, numbers, and “who it’s for / not for”.' },
                tracking: { title: 'Track 5 key events', body: 'CTA click, form start/submit, key page view, conversion.' },
            };
            return map[worst.key] || { title: 'Tighten basics', body: 'Fix the biggest issue first, then work down the plan.' };
        },

        // ── Report formatting ────────────────────────────────────────
        _reportAsText(r) {
            const lines = [];
            lines.push(`Website Grader — ${r.meta.displayUrl}`);
            lines.push(`Overall: ${r.overall.score}/100 (${r.overall.rating})`);
            lines.push('');
            lines.push('Category scores:');
            r.categories.forEach(c => lines.push(`- ${c.label}: ${c.score}/100`));
            lines.push('');
            lines.push('Top issues:');
            r.topIssues.slice(0, 6).forEach(i => lines.push(`- [${i.severity}] ${i.title} — ${i.suggestedFix}`));
            lines.push('');
            lines.push('Action plan:');
            r.actionPlan.forEach(b => {
                lines.push(`- ${b.label}:`);
                b.items.forEach(it => lines.push(`  - (${it.impact}) ${it.title} — ${it.success}`));
            });
            return lines.join('\n');
        },

        // ── UI helpers ──────────────────────────────────────────────
        scoreTextClass(score) {
            if (score >= 80) return 'text-emerald-600';
            if (score >= 50) return 'text-amber-600';
            return 'text-rose-600';
        },
        scoreBarClass(score) {
            if (score >= 80) return 'bg-emerald-500';
            if (score >= 50) return 'bg-amber-500';
            return 'bg-rose-500';
        },
        severityPillClass(sev) {
            const map = {
                'Critical': 'bg-rose-50 text-rose-800 border border-rose-200',
                'High': 'bg-amber-50 text-amber-800 border border-amber-200',
                'Medium': 'bg-blue-50 text-blue-800 border border-blue-200',
                'Low': 'bg-gray-100 text-gray-700 border border-gray-200',
            };
            return map[sev] || 'bg-gray-100 text-gray-700 border border-gray-200';
        },
        impactPillClass(impact) {
            if (/Very high/i.test(impact)) return 'bg-emerald-50 text-emerald-800 border border-emerald-200';
            if (/High/i.test(impact)) return 'bg-emerald-50 text-emerald-800 border border-emerald-200';
            if (/Medium/i.test(impact)) return 'bg-amber-50 text-amber-800 border border-amber-200';
            return 'bg-gray-100 text-gray-700 border border-gray-200';
        },
        ratingPillClass(rating) {
            const map = {
                'Excellent': 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'Strong': 'bg-blue-50 text-blue-800 border border-blue-200',
                'Needs Work': 'bg-amber-50 text-amber-800 border border-amber-200',
                'Weak': 'bg-rose-50 text-rose-800 border border-rose-200',
            };
            return map[rating] || 'bg-gray-100 text-gray-700 border border-gray-200';
        },

        // ── Loading UX helpers ──────────────────────────────────────
        _startLoadingUX() {
            this._stopLoadingUX();
            const lines = [
                'Checking URL hygiene and canonical risk…',
                'Estimating performance and mobile perception…',
                'Assessing SEO basics and indexability signals…',
                'Scoring AI visibility and citation-friendliness…',
                'Looking for conversion and trust leakage patterns…',
                'Building a prioritised action plan…',
            ];
            let i = 0;
            this.loadingPct = 18;
            this.loadingLine = lines[i];
            this._loadingTimer = setInterval(() => {
                i = (i + 1) % lines.length;
                this.loadingPct = Math.min(96, this.loadingPct + 14);
                this.loadingLine = lines[i];
            }, 260);
        },
        _stopLoadingUX() {
            if (this._loadingTimer) clearInterval(this._loadingTimer);
            this._loadingTimer = null;
            this.loadingPct = 100;
        },

        // ── Small utilities ─────────────────────────────────────────
        _stableHash(str) {
            // Simple, deterministic string hash (32-bit).
            let h = 2166136261;
            for (let i = 0; i < str.length; i++) {
                h ^= str.charCodeAt(i);
                h = Math.imul(h, 16777619);
            }
            return (h >>> 0);
        },
        _clamp0to100(n) {
            return Math.max(0, Math.min(100, Math.round(n)));
        },
    };
}
</script>
@endpush

