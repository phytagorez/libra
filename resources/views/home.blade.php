@extends('layouts.main')

@section('content')
<main>
    <section id="home" class="min-h-screen flex flex-col md:flex-row items-center justify-between px-6 md:px-20 pt-20 gap-10">
        <div class="flex-1 reveal">
            <h1 class="text-[12vw] md:text-[8vw] font-black leading-[0.8] tracking-tighter uppercase mb-8">
                U m a r<br><span class="text-blue-700">R e z a q</span>
            </h1>
            <p class="text-xl md:text-2xl font-medium text-slate-500 italic max-w-xl">
                Full Stack Developer & Network Engineer specializing in building efficient, scalable, and secure digital infrastructures.
            </p>
        </div>
        <div class="flex-none reveal">
            <div class="relative w-72 h-72 md:w-96 md:h-96 rounded-full overflow-hidden border-8 border-white dark:border-slate-800 shadow-2xl">
                <img src="https://github.com/phytagorez.png" alt="Umar Rezaq" class="w-full h-full object-cover">
            </div>
        </div>
    </section>

    <section id="about" class="py-32 px-6 md:px-20 section-boundary">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <div class="reveal">
                <h2 class="text-4xl md:text-5xl font-black uppercase mb-10 tracking-tight">About Me</h2>
                <div class="text-slate-600 dark:text-slate-400 text-lg md:text-xl leading-relaxed space-y-6">
                    <p>Information Technology Student at Universitas Jember.</p>
                    <p>Focused on bridging software engineering with low-level network architecture to create high-performance systems.</p>
                </div>
            </div>
               <div class="reveal h-auto min-h-[400px] overflow-hidden rounded-3xl border-2 border-slate-200 dark:border-slate-800 shadow-2xl relative font-mono p-8 bg-slate-950 text-blue-300">
    <div class="flex gap-2 mb-8">
        <div class="w-3 h-3 rounded-full bg-red-500"></div>
        <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
        <div class="w-3 h-3 rounded-full bg-green-500"></div>
    </div>

    <div class="space-y-6 text-base md:text-lg">
        <div>
            <p class="text-white"><span class="text-green-400">ejak@unej:~$</span> whoami</p>
            <p class="text-blue-200 ml-4">Umar Rezaq — [Full stack developer & network engineering]</p>
        </div>

        <div>
            <p class="text-white"><span class="text-green-400">ejak@:~$</span> system --status</p>
            <ul class="ml-4 space-y-1 text-slate-400">
                <li><span class="text-blue-500 font-bold">EDUCATION:</span> S1 Information Technology</li>
                <li><span class="text-blue-500 font-bold">GPA_INDEX:</span> private</li>
            </ul>
        </div>

        <div>
            <p class="text-white"><span class="text-green-400">ejak@:~$</span> focus --list</p>
            <p class="text-slate-400 ml-4">Network Infrastructure & Software Architecture.</p>
        </div>

        <div>
            <p class="text-white"><span class="text-green-400">ejak@:~$</span> ls projects/</p>
            <div class="ml-4 grid grid-cols-2 gap-2 text-blue-400 font-bold">
                <span>> empty</span>
            </div>
        </div>

        <div class="mt-8 flex items-center">
            <span class="text-green-400">ejak@:~$</span>
            <span class="ml-3 w-3 h-6 bg-blue-600 animate-pulse"></span>
        </div>
    </div>
</div>
    </section>

    <section id="skill" class="py-32 px-6 md:px-20 section-boundary">
        <h2 class="text-4xl md:text-5xl font-black uppercase mb-16 tracking-tight">Skills</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 reveal">
            @php 
                $skills = [
                    ['title' => 'Programming', 'icons' => [['python', '3776AB'], ['csharp', '512BD4'], ['php', '777BB4']]],
                    ['title' => 'Networking', 'icons' => [['cisco', '1BA0D7'], ['gns3', '2563eb', 'text']]],
                    ['title' => 'Infrastructure', 'icons' => [['postgresql', '4169E1'], ['docker', '2496ED']]]
                ];
            @endphp
            @foreach($skills as $s)
            <div class="bg-white dark:bg-slate-900/50 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-lg hover:border-blue-600 transition-all">
                <h4 class="font-bold mb-8 text-sm text-blue-700 uppercase tracking-widest border-b pb-2">{{ $s['title'] }}</h4>
                <div class="space-y-6">
                    @foreach($s['icons'] as $icon)
                    <div class="flex items-center gap-4 group">
                        @if(count($icon) > 2 && $icon[2] == 'text')
                            <div class="w-6 h-6 bg-blue-700 text-white flex items-center justify-center font-black rounded-sm text-[9px]">G</div>
                        @else
                            <img src="https://cdn.simpleicons.org/{{ $icon[0] }}/{{ $icon[1] }}" class="w-6 h-6 group-hover:scale-110 transition-transform">
                        @endif
                        <span class="text-lg font-bold uppercase">{{ $icon[0] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <section id="project" class="py-32 px-6 md:px-20 section-boundary">
        <div class="flex justify-between items-end mb-16">
            <h2 class="text-4xl md:text-5xl font-black uppercase tracking-tight">Project</h2>
            <a href="{{ route('projects.index') }}" class="text-sm font-bold border-b-2 border-slate-900 dark:border-white pb-1 hover:text-blue-700 transition-all uppercase tracking-widest">Archive ↗</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            @foreach($featuredProjects as $project)
            <div class="reveal group bg-white dark:bg-slate-900/40 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 hover:border-blue-700 transition-all shadow-xl">
                <div class="aspect-video bg-slate-50 dark:bg-slate-950 rounded-2xl overflow-hidden mb-8 flex items-center justify-center border border-slate-100 dark:border-slate-800 relative">
                    <img src="{{ asset('images/'.$project->slug.'.jpg') }}" onerror="this.src='https://github.com/phytagorez.png'" class="w-full h-full object-cover group-hover:scale-110 transition-all duration-700 opacity-80 group-hover:opacity-100">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/40 to-transparent"></div>
                </div>
                <h3 class="text-2xl font-black uppercase mb-4">{{ $project->title }}</h3>
                <p class="text-slate-500 dark:text-slate-400 line-clamp-2 mb-8 font-medium">{{ $project->description }}</p>
                <a href="{{ $project->github_link }}" target="_blank" class="text-[10px] font-black uppercase tracking-widest border-b-2 border-slate-900 dark:border-white pb-1 hover:text-blue-700 transition-all">View Repository ↗</a>
            </div>
            @endforeach
        </div>
    </section>

    <section id="experience" class="py-32 px-6 md:px-20 section-boundary">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <div class="reveal">
                <h2 class="text-4xl md:text-5xl font-black uppercase mb-10 tracking-tight">Experience</h2>
                <p class="text-2xl md:text-3xl font-bold italic text-slate-500 dark:text-slate-400 uppercase tracking-tighter">
                    Actively seeking engineering opportunities...
                </p>
            </div>
            <div class="reveal aspect-video overflow-hidden rounded-3xl border-2 border-slate-200 dark:border-slate-800 shadow-2xl relative">
                <img src="/path-ke-foto-kerja-lo.jpg" alt="Work Context" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-500">
                <div class="absolute inset-0 flex items-center justify-center bg-black/20 text-white font-black text-xs tracking-widest">PHOTO CONTEXT</div>
            </div>
        </div>
    </section>

    <section id="certificate" class="py-32 px-6 md:px-20 section-boundary">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <div class="reveal">
                <h2 class="text-4xl md:text-5xl font-black uppercase mb-10 tracking-tight">Certificate</h2>
                <div class="p-8 bg-white dark:bg-slate-900/50 rounded-2xl border border-slate-100 dark:border-slate-800 max-w-lg shadow-lg">
                    <h4 class="text-2xl font-black uppercase mb-4 tracking-tight">CCNA: Introduction to Networks</h4>
                    <p class="text-slate-500 text-sm font-bold italic uppercase tracking-widest">Cisco Networking Academy — 2026</p>
                </div>
            </div>
            <div class="reveal aspect-[4/3] bg-white p-4 rounded-3xl border-2 border-slate-200 dark:border-slate-800 shadow-2xl">
                <img src="/path-ke-sertif-ccna.jpg" alt="CCNA Certificate" class="w-full h-full object-contain">
            </div>
        </div>
    </section>

    <section id="contact" class="py-48 px-6 md:px-20 bg-slate-950 text-white section-boundary relative overflow-hidden">
        <div class="absolute inset-0 bg-grid opacity-5"></div>
        <div class="text-center reveal relative z-10 max-w-4xl mx-auto">
            <div class="text-[10px] font-black uppercase tracking-[0.8em] text-slate-500 mb-12">Connect</div>
            <div class="flex flex-col items-center">
                <a href="mailto:umarezaq@gmail.com" class="text-3xl md:text-6xl font-black uppercase tracking-tighter hover:text-blue-600 transition-all duration-500 leading-none">
                    umarezaq@gmail.com
                </a>
                <p class="mt-8 text-slate-500 uppercase tracking-widest text-[10px] font-bold">Jember — Available 2026</p>
            </div>
            <div class="mt-32 flex flex-col md:flex-row justify-between items-center gap-10 text-[10px] font-black uppercase tracking-widest text-slate-500 pt-10 border-t border-slate-900">
                <div class="flex gap-10">
                    <a href="https://github.com/phytagorez" target="_blank" class="hover:scale-125 transition-transform"><img src="https://cdn.simpleicons.org/github/ffffff" class="w-6 h-6 opacity-40 hover:opacity-100"></a>
                    <a href="#" target="_blank" class="hover:scale-125 transition-transform"><img src="https://cdn.simpleicons.org/linkedin/0A66C2" class="w-6 h-6 opacity-40 hover:opacity-100"></a>
                    <a href="#" target="_blank" class="hover:scale-125 transition-transform"><img src="https://cdn.simpleicons.org/instagram/E4405F" class="w-6 h-6 opacity-40 hover:opacity-100"></a>
                </div>
                <div class="tracking-[0.2em]">© 2026 Umar Rezaq — All Rights Reserved</div>
            </div>
        </div>
    </section>
</main>
@endsection