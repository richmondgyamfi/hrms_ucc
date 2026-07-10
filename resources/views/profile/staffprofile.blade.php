@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content Area -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="flex-1 ml-0 lg:ml-64 p-margin-mobile md:p-margin-desktop mt-4"> --}}
        <!-- Hero Section -->
        <section
            class="bg-white rounded-xl academic-shadow p-6 md:p-8 mb-8 border border-outline-variant relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full -mr-32 -mt-32"></div>
            <div class="flex flex-col md:flex-row items-center md:items-start gap-8 relative z-10">
                <div class="relative">
                    <div class="w-32 h-32 md:w-48 md:h-48 rounded-xl overflow-hidden border-4 border-white academic-shadow">
                        <img class="w-full h-full object-cover"
                            data-alt="A dignified and authoritative portrait of Dr. Elena Sterling, a middle-aged female researcher with intelligent eyes and a confident smile. She is standing in a brightly lit laboratory environment with clean glassware in the background. The aesthetic is clean, academic, and modern, using deep navy and crisp white tones."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDyY5jB9ATC56Y0iMj7jXAg8XwDdyV9w6zGFKPlNLDxoFUW7iifAxp7OP5ojHrj_oSukW9vlSFHPdmiYYo3wGUuy3jX15xpwLgzPELtxcFe50JDFucq19kiGb874YBFLrhtKjHqKqYBlV2sFr4dwsDdRHQfvBXltSn6s2Hov3ZvaecnPQnJp9nf4sutS3fg4nVoWWQjw5CdcWXDsMObEKWsWn_DGkqnjqYyhfiuXT6S3lbP2IWCWGFm8duFNSl1oMqDZSIB5ChwZd4" />
                    </div>
                    <div
                        class="absolute -bottom-2 -right-2 bg-green-500 text-white px-4 py-1 rounded-full text-xs font-bold academic-shadow flex items-center border-2 border-white">
                        <span class="w-2 h-2 bg-white rounded-full mr-2 animate-pulse"></span>
                        ACTIVE
                    </div>
                </div>
                <div class="flex-1 text-center md:text-left">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                        <div>
                            <h1 class="font-headline-lg text-headline-lg text-primary mb-1">Dr. Elena Sterling</h1>
                            <p class="font-body-lg text-body-lg text-secondary font-semibold">Senior Research Fellow
                            </p>
                        </div>
                        <div class="flex gap-3 justify-center">
                            <button
                                class="px-6 py-2 bg-primary text-white rounded-lg font-label-md text-label-md hover:bg-primary-container transition-all academic-shadow active:scale-95">Edit
                                Profile</button>
                            <button
                                class="px-6 py-2 border-2 border-primary text-primary rounded-lg font-label-md text-label-md hover:bg-surface-container-high transition-all active:scale-95">Download
                                CV</button>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6 border-t border-outline-variant pt-6">
                        <div class="flex items-center gap-3">
                            <div class="bg-surface-container-high p-2 rounded-lg text-primary">
                                <span class="material-symbols-outlined">badge</span>
                            </div>
                            <div>
                                <p class="font-label-sm text-label-sm text-on-surface-variant">Employee ID</p>
                                <p class="font-body-md text-body-md font-semibold">EMP-2024-0892</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="bg-surface-container-high p-2 rounded-lg text-primary">
                                <span class="material-symbols-outlined">apartment</span>
                            </div>
                            <div>
                                <p class="font-label-sm text-label-sm text-on-surface-variant">Department</p>
                                <p class="font-body-md text-body-md font-semibold">Dept. of Molecular Biology</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Bento Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column (Contact & Interests) -->
            <div class="lg:col-span-1 flex flex-col gap-8">
                <!-- Personal Information -->
                <div class="bg-white rounded-xl p-6 border border-outline-variant academic-shadow">
                    <div class="flex items-center justify-between mb-6 border-b border-outline-variant pb-3">
                        <h2 class="font-headline-sm text-headline-sm text-primary">Personal Info</h2>
                        <span class="material-symbols-outlined text-outline cursor-pointer hover:text-primary">edit</span>
                    </div>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-4">
                            <span class="material-symbols-outlined text-primary mt-1">mail</span>
                            <div>
                                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">University
                                    Email</p>
                                <p class="font-body-md text-body-md font-medium text-primary-container underline">
                                    e.sterling@university.edu</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <span class="material-symbols-outlined text-primary mt-1">call</span>
                            <div>
                                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Internal
                                    Phone</p>
                                <p class="font-body-md text-body-md font-medium">+1 (555) 012-9842</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <span class="material-symbols-outlined text-primary mt-1">location_on</span>
                            <div>
                                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Office
                                    Location</p>
                                <p class="font-body-md text-body-md font-medium">Bio-Engineering Block B, Room 402
                                </p>
                            </div>
                        </li>
                    </ul>
                </div>
                <!-- Research Interests -->
                <div class="bg-white rounded-xl p-6 border border-outline-variant academic-shadow">
                    <h2 class="font-headline-sm text-headline-sm text-primary mb-4 border-b border-outline-variant pb-3">
                        Research Focus</h2>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span
                            class="px-3 py-1 bg-tertiary-container text-on-tertiary-container rounded-full text-xs font-bold">Genomics</span>
                        <span
                            class="px-3 py-1 bg-tertiary-container text-on-tertiary-container rounded-full text-xs font-bold">CRISPR</span>
                        <span
                            class="px-3 py-1 bg-tertiary-container text-on-tertiary-container rounded-full text-xs font-bold">Molecular
                            Sequencing</span>
                        <span
                            class="px-3 py-1 bg-surface-container-highest text-on-surface-variant rounded-full text-xs font-bold">Gene
                            Therapy</span>
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                        Dr. Sterling specializes in advanced gene editing techniques and their application in
                        oncology research. Her current work focuses on CRISPR-Cas9 precision and minimizing
                        off-target effects in complex cellular environments.
                    </p>
                </div>
            </div>
            <!-- Right Column (Academic & Professional) -->
            <div class="lg:col-span-2 flex flex-col gap-8">
                <!-- Academic Qualifications -->
                <div class="bg-white rounded-xl p-6 border border-outline-variant academic-shadow">
                    <h2
                        class="font-headline-sm text-headline-sm text-primary mb-6 border-b border-outline-variant pb-3 flex items-center">
                        <span class="material-symbols-outlined mr-2">school</span>
                        Academic Qualifications
                    </h2>
                    <div class="space-y-6">
                        <div
                            class="flex gap-4 p-4 hover:bg-surface-container-low transition-colors rounded-lg border border-transparent hover:border-outline-variant">
                            <div
                                class="bg-primary/10 w-12 h-12 rounded-full flex items-center justify-center text-primary flex-shrink-0">
                                <span class="material-symbols-outlined">workspace_premium</span>
                            </div>
                            <div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">PhD in Genetics</h3>
                                <p class="text-secondary font-semibold font-label-md">University of Oxford</p>
                                <p class="text-on-surface-variant text-body-sm mt-1">Specialization in Cellular
                                    Mutagenesis • 2012 — 2016</p>
                            </div>
                        </div>
                        <div
                            class="flex gap-4 p-4 hover:bg-surface-container-low transition-colors rounded-lg border border-transparent hover:border-outline-variant">
                            <div
                                class="bg-primary/10 w-12 h-12 rounded-full flex items-center justify-center text-primary flex-shrink-0">
                                <span class="material-symbols-outlined">workspace_premium</span>
                            </div>
                            <div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">MSc in Biochemistry
                                </h3>
                                <p class="text-secondary font-semibold font-label-md">Massachusetts Institute of
                                    Technology (MIT)</p>
                                <p class="text-on-surface-variant text-body-sm mt-1">Thesis: Protein Synthesis and
                                    Folding Mechanisms • 2008 — 2010</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Employment History -->
                <div class="bg-white rounded-xl p-6 border border-outline-variant academic-shadow">
                    <h2
                        class="font-headline-sm text-headline-sm text-primary mb-6 border-b border-outline-variant pb-3 flex items-center">
                        <span class="material-symbols-outlined mr-2">history</span>
                        Employment History
                    </h2>
                    <div class="relative border-l-2 border-outline-variant ml-6 pl-8 space-y-8">
                        <div class="relative">
                            <div class="absolute -left-[41px] top-1 w-4 h-4 rounded-full bg-primary ring-4 ring-white">
                            </div>
                            <h3 class="font-label-md text-label-md font-bold text-on-surface">Senior Research
                                Fellow</h3>
                            <p class="text-on-surface-variant text-body-sm">Current University • 2020 — Present</p>
                        </div>
                        <div class="relative">
                            <div class="absolute -left-[41px] top-1 w-4 h-4 rounded-full bg-outline ring-4 ring-white">
                            </div>
                            <h3 class="font-label-md text-label-md font-bold text-on-surface">Post-Doctoral
                                Researcher</h3>
                            <p class="text-on-surface-variant text-body-sm">Stanford University Genomics Lab • 2017
                                — 2020</p>
                        </div>
                        <div class="relative">
                            <div class="absolute -left-[41px] top-1 w-4 h-4 rounded-full bg-outline ring-4 ring-white">
                            </div>
                            <h3 class="font-label-md text-label-md font-bold text-on-surface">Graduate Teaching
                                Assistant</h3>
                            <p class="text-on-surface-variant text-body-sm">University of Oxford • 2013 — 2016</p>
                        </div>
                    </div>
                </div>
                <!-- Current Roles -->
                <div class="bg-white rounded-xl p-6 border border-outline-variant academic-shadow">
                    <h2
                        class="font-headline-sm text-headline-sm text-primary mb-6 border-b border-outline-variant pb-3 flex items-center">
                        <span class="material-symbols-outlined mr-2">assignment_ind</span>
                        Current Roles &amp; Responsibilities
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 bg-surface-container rounded-lg border border-outline-variant">
                            <h4 class="font-label-md text-label-md text-primary mb-2 flex items-center">
                                <span class="material-symbols-outlined text-sm mr-2">groups</span>
                                Committees
                            </h4>
                            <p class="text-body-sm text-on-surface-variant">Lead, Bio-Ethics Advisory Council</p>
                            <p class="text-body-sm text-on-surface-variant">Member, Institutional Biosafety
                                Committee</p>
                        </div>
                        <div class="p-4 bg-surface-container rounded-lg border border-outline-variant">
                            <h4 class="font-label-md text-label-md text-primary mb-2 flex items-center">
                                <span class="material-symbols-outlined text-sm mr-2">menu_book</span>
                                Teaching
                            </h4>
                            <p class="text-body-sm text-on-surface-variant">MOL-501: Advanced Genetics (PhD)</p>
                            <p class="text-body-sm text-on-surface-variant">BIO-320: Molecular Lab Methods</p>
                        </div>
                        <div class="p-4 bg-surface-container rounded-lg border border-outline-variant md:col-span-2">
                            <h4 class="font-label-md text-label-md text-primary mb-2 flex items-center">
                                <span class="material-symbols-outlined text-sm mr-2">settings_account_box</span>
                                Administrative Duties
                            </h4>
                            <p class="text-body-sm text-on-surface-variant">Coordinator for the Genomics Core
                                Research Facility, overseeing procurement and regulatory compliance for
                                high-throughput sequencing equipment.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
