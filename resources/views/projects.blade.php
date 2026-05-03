@extends('layouts.main')

@section('content')
<main class="relative z-10 pt-48 pb-20 px-6 md:px-20 min-h-screen">
    <div class="max-w-7xl mx-auto">
        <div class="mb-20 reveal">
            <a href="{{ url('/') }}" class="group inline-flex items-center gap-2 text-sm font-bold uppercase tracking-widest text-blue-700 mb-10 hover:gap-4 transition-all">
                <span>←</span> Back to Home
            </a>
            <h1 class="text-6xl md:text-8xl font-black uppercase tracking-tighter leading-none mb-6">Archives</h1>
        </div>

        <div class="reveal border-4 border-slate-900 dark:border-white rounded-[2rem] overflow-hidden bg-white/40 dark:bg-slate-900/40 backdrop-blur-md shadow-xl">
            <div class="hidden md:grid grid-cols-12 bg-slate-900 dark:bg-white text-white dark:text-black px-10 py-6 text-[10px] font-black uppercase tracking-[0.3em]">
                <div class="col-span-2">Year / Context</div>
                <div class="col-span-7">Project Title</div>
                <div class="col-span-3 text-right">Repository</div>
            </div>

            <div class="divide-y-2 divide-slate-100 dark:divide-slate-800">
                @foreach($projects as $project)
                <div class="grid grid-cols-1 md:grid-cols-12 px-10 py-10 items-center group hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-all">
                    <div class="col-span-2 text-sm font-black text-slate-400 italic mb-4 md:mb-0">2026.Q2</div>
                    <div class="col-span-7">
                        <h3 class="text-2xl md:text-3xl font-black uppercase group-hover:text-blue-700 transition-colors tracking-tighter mb-2">{{ $project->title }}</h3>
                        <span class="text-[9px] font-black px-4 py-1.5 bg-blue-50 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 rounded-full uppercase tracking-widest">
                            {{ $project->tech_stack }}
                        </span>
                    </div>
                    <div class="col-span-3 text-right">
                        <a href="{{ $project->github_link }}" target="_blank" class="text-[10px] font-black uppercase tracking-widest border-b-2 border-slate-900 dark:border-white pb-1 hover:border-blue-700 transition-all">Github ↗</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</main>
@endsection