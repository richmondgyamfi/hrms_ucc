@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col md:flex-row h-full overflow-hidden bg-background">
        <!-- Left Sidebar: Request Queue -->
        <section
            class="w-full md:w-80 border-r border-outline-variant bg-surface-container-lowest flex flex-col h-full overflow-hidden">
            <div class="p-4 border-b border-outline-variant flex justify-between items-center">
                <h3 class="font-headline-sm text-headline-sm text-primary">Queue</h3>
                <span
                    class="bg-primary-container text-on-primary-container text-[10px] font-bold px-2 py-0.5 rounded-full">12
                    Pending</span>
            </div>
            <!-- Search and Filters -->
            <div class="p-4 space-y-2">
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-sm"
                        data-icon="search">search</span>
                    <input
                        class="w-full pl-9 pr-3 py-2 text-sm border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary bg-surface-container-low outline-none"
                        placeholder="Search staff..." type="text" />
                </div>
            </div>
            <!-- Request List -->
            <div class="flex-1 overflow-y-auto custom-scrollbar p-2 space-y-2">
                <!-- Selected Item -->
                <div
                    class="p-3 bg-primary-container text-on-primary-container rounded-xl cursor-pointer border-l-4 border-primary shadow-sm">
                    <div class="flex justify-between items-start mb-1">
                        <span class="text-[10px] font-bold opacity-80 uppercase tracking-tighter">REF:
                            CL-2024-089</span>
                        <span class="text-[10px] bg-white/20 px-1.5 py-0.5 rounded">2d ago</span>
                    </div>
                    <p class="font-label-md text-label-md mb-0.5">Dr. Evelyn Mensah</p>
                    <p class="text-xs opacity-80 truncate">Senior Lecturer, Humanities</p>
                </div>
                <!-- Other Items -->
                <div
                    class="p-3 hover:bg-surface-container-low rounded-xl cursor-pointer transition-colors border border-transparent">
                    <div class="flex justify-between items-start mb-1">
                        <span class="text-[10px] font-bold text-outline uppercase tracking-tighter">REF:
                            CL-2024-092</span>
                        <span class="text-[10px] text-outline">5h ago</span>
                    </div>
                    <p class="font-label-md text-label-md text-on-surface mb-0.5">Prof. Kwame Appiah</p>
                    <p class="text-xs text-on-surface-variant truncate">Physics Department</p>
                </div>
                <div
                    class="p-3 hover:bg-surface-container-low rounded-xl cursor-pointer transition-colors border border-transparent">
                    <div class="flex justify-between items-start mb-1">
                        <span class="text-[10px] font-bold text-outline uppercase tracking-tighter">REF:
                            CL-2024-095</span>
                        <span class="text-[10px] text-outline">Just now</span>
                    </div>
                    <p class="font-label-md text-label-md text-on-surface mb-0.5">Sarah Thompson</p>
                    <p class="text-xs text-on-surface-variant truncate">Registry Office</p>
                </div>
                <div
                    class="p-3 hover:bg-surface-container-low rounded-xl cursor-pointer transition-colors border border-transparent">
                    <div class="flex justify-between items-start mb-1">
                        <span class="text-[10px] font-bold text-outline uppercase tracking-tighter">REF:
                            CL-2024-098</span>
                        <span class="text-[10px] text-outline">1d ago</span>
                    </div>
                    <p class="font-label-md text-label-md text-on-surface mb-0.5">John Dumelo</p>
                    <p class="text-xs text-on-surface-variant truncate">Accounts Section</p>
                </div>
            </div>
        </section>
        <!-- Center Content: Workspace -->
        <section class="flex-1 overflow-y-auto p-gutter custom-scrollbar">
            <div class="max-w-4xl mx-auto space-y-gutter">
                <!-- Staff Header Card -->
                <div
                    class="bg-surface-container-lowest rounded-xl p-6 shadow-sm border border-outline-variant flex flex-col md:flex-row gap-6 items-center">
                    <div class="h-24 w-24 rounded-2xl overflow-hidden border-2 border-primary-fixed shrink-0">
                        <img alt="Dr. Evelyn Mensah"
                            data-alt="A portrait of a professional African woman in her late 30s, Dr. Evelyn Mensah, with a scholarly and professional look. She is wearing modern glasses and a smart maroon business suit. The background is a brightly lit, clean university library with soft bokeh. High-end professional lighting, light mode aesthetic, corporate blue and gold accents."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuD1ZoJ5IbrmG1ax5KXOHV-jfp5pB-lmGq-MMnHieaBqqj2Fi6LxltggS8EIeEJsVDyBWfeerK5Imvb7U23-bcstxfeSMW2DzNfzqeGkxwD9zfS4X51udlZkFCcvRIQCVkdqMjYNDnfiruggJiMjx1zOurxTd98xRoKZCxrriuYV1zs5fM0eengsw8RB2-JdfmfPlsTnpRP8BsINacWTzxEdLt9alGtqjbBeuwDxtsy09uEB-IL0AoLI9Ku19xSItk12pCCpvfSox6Y" />
                    </div>
                    <div class="flex-1 text-center md:text-left">
                        <div class="flex flex-col md:flex-row md:items-center gap-2 mb-2">
                            <h1 class="font-headline-md text-headline-md text-on-surface">Dr. Evelyn Mensah</h1>
                            <span
                                class="bg-tertiary-fixed text-on-tertiary-fixed text-[10px] px-2 py-0.5 rounded-full font-bold self-center">STAFF
                                ID: UCC-8842-X</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-on-surface-variant">
                            <div class="flex items-center gap-2 text-sm">
                                <span class="material-symbols-outlined text-sm" data-icon="work">work</span>
                                Senior Lecturer | Humanities Faculty
                            </div>
                            <div class="flex items-center gap-2 text-sm">
                                <span class="material-symbols-outlined text-sm"
                                    data-icon="calendar_today">calendar_today</span>
                                Tenure: 12 Years (Joining: 2012)
                            </div>
                            <div class="flex items-center gap-2 text-sm">
                                <span class="material-symbols-outlined text-sm" data-icon="mail">mail</span>
                                e.mensah@university.edu.gh
                            </div>
                            <div class="flex items-center gap-2 text-sm">
                                <span class="material-symbols-outlined text-sm" data-icon="account_tree">account_tree</span>
                                Status: Resigning (Relocation)
                            </div>
                        </div>
                    </div>
                    <div
                        class="shrink-0 flex flex-col items-center justify-center p-4 bg-surface-container rounded-xl border border-outline-variant/30">
                        <p class="text-[10px] font-bold text-outline mb-1 uppercase tracking-widest">Global Status
                        </p>
                        <div class="h-16 w-16 relative flex items-center justify-center">
                            <svg class="absolute inset-0 transform -rotate-90" viewbox="0 0 36 36">
                                <path class="text-outline-variant"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                    fill="transparent" stroke="currentColor" stroke-width="3"></path>
                                <path class="text-primary"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                    fill="transparent" stroke="currentColor" stroke-dasharray="65, 100"
                                    stroke-linecap="round" stroke-width="3"></path>
                            </svg>
                            <span class="font-bold text-primary text-sm">65%</span>
                        </div>
                        <p class="text-[10px] mt-1 text-on-surface-variant font-medium">4/6 Clearances</p>
                    </div>
                </div>
                <!-- Bento Grid for Obligations & Global Status -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
                    <!-- Main Card: Outstanding Obligations (2 columns) -->
                    <div
                        class="lg:col-span-2 bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant flex flex-col h-full">
                        <div class="p-4 border-b border-outline-variant flex justify-between items-center">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary"
                                    data-icon="library_books">library_books</span>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">Library Obligations
                                </h3>
                            </div>
                            <button class="text-primary text-xs font-bold hover:underline">Refresh Records</button>
                        </div>
                        <div class="flex-1 p-4">
                            <table class="w-full text-left">
                                <thead class="bg-surface-container-low text-label-md text-on-surface-variant">
                                    <tr>
                                        <th class="px-3 py-2 font-semibold">Asset / Detail</th>
                                        <th class="px-3 py-2 font-semibold">Condition</th>
                                        <th class="px-3 py-2 font-semibold">Due Date</th>
                                        <th class="px-3 py-2 font-semibold text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant/30 text-body-sm">
                                    <tr class="hover:bg-surface-container-low/50 transition-colors">
                                        <td class="px-3 py-4">
                                            <p class="font-bold">Introduction to African Studies</p>
                                            <span class="text-[10px] text-outline">ISBN: 978-0195-123</span>
                                        </td>
                                        <td class="px-3 py-4">
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-error-container text-on-error-container">UNRETURNED</span>
                                        </td>
                                        <td class="px-3 py-4 text-on-surface-variant italic">Aug 12, 2024</td>
                                        <td class="px-3 py-4 text-right">
                                            <button
                                                class="material-symbols-outlined text-primary hover:scale-110 transition-transform"
                                                data-icon="notifications_active">notifications_active</button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low/50 transition-colors">
                                        <td class="px-3 py-4">
                                            <p class="font-bold">Dell Latitude 5420 (Asset Tag: UCC-LIB-004)</p>
                                            <span class="text-[10px] text-outline">Librarian's Assigned
                                                Laptop</span>
                                        </td>
                                        <td class="px-3 py-4">
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-tertiary-fixed text-on-tertiary-fixed">PENDING
                                                INSPECTION</span>
                                        </td>
                                        <td class="px-3 py-4 text-on-surface-variant">N/A</td>
                                        <td class="px-3 py-4 text-right">
                                            <button
                                                class="material-symbols-outlined text-primary hover:scale-110 transition-transform"
                                                data-icon="check_circle">check_circle</button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low/50 transition-colors">
                                        <td class="px-3 py-4">
                                            <p class="font-bold">Overdue Membership Fines</p>
                                            <span class="text-[10px] text-outline">2023 Academic Cycle</span>
                                        </td>
                                        <td class="px-3 py-4">
                                            <span class="font-bold text-secondary">GHS 125.00</span>
                                        </td>
                                        <td class="px-3 py-4 text-on-surface-variant">Dec 2023</td>
                                        <td class="px-3 py-4 text-right">
                                            <button
                                                class="material-symbols-outlined text-secondary hover:scale-110 transition-transform"
                                                data-icon="payments">payments</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div
                                class="mt-6 p-4 bg-surface-container rounded-xl border border-dashed border-outline-variant">
                                <div class="flex items-center gap-3 mb-2">
                                    <span class="material-symbols-outlined text-on-surface-variant"
                                        data-icon="edit_note">edit_note</span>
                                    <h4 class="font-bold text-sm text-on-surface">Unit Head Internal Notes</h4>
                                </div>
                                <textarea
                                    class="w-full bg-white border-outline-variant rounded-lg text-sm p-3 focus:ring-1 focus:ring-primary h-20 outline-none"
                                    placeholder="Add internal observation notes here..."></textarea>
                            </div>
                        </div>
                    </div>
                    <!-- Side Card: Global Clearance Status -->
                    <div class="lg:col-span-1 space-y-gutter">
                        <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant p-4">
                            <h3
                                class="font-label-md text-label-md text-on-surface-variant mb-4 uppercase tracking-widest border-b border-outline-variant pb-2">
                                Unit Statuses</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="material-symbols-outlined text-green-600" data-icon="verified"
                                            style="font-variation-settings: 'FILL' 1;">verified</span>
                                        <span class="text-sm font-medium">Finance Office</span>
                                    </div>
                                    <span class="text-[10px] font-bold text-green-600">CLEARED</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="material-symbols-outlined text-green-600" data-icon="verified"
                                            style="font-variation-settings: 'FILL' 1;">verified</span>
                                        <span class="text-sm font-medium">ICT Directorate</span>
                                    </div>
                                    <span class="text-[10px] font-bold text-green-600">CLEARED</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="material-symbols-outlined text-tertiary-container"
                                            data-icon="pending" style="font-variation-settings: 'FILL' 1;">pending</span>
                                        <span class="text-sm font-medium">Security Unit</span>
                                    </div>
                                    <span class="text-[10px] font-bold text-tertiary-container">PENDING</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="material-symbols-outlined text-primary"
                                            data-icon="hourglass_empty">hourglass_empty</span>
                                        <span class="text-sm font-medium">Staff Housing</span>
                                    </div>
                                    <span class="text-[10px] font-bold text-outline">NOT STARTED</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="material-symbols-outlined text-secondary" data-icon="cancel"
                                            style="font-variation-settings: 'FILL' 1;">cancel</span>
                                        <span class="text-sm font-medium">Medical Center</span>
                                    </div>
                                    <span class="text-[10px] font-bold text-secondary">FLAGGED</span>
                                </div>
                            </div>
                        </div>
                        <div class="bg-primary text-white rounded-xl p-4 shadow-lg">
                            <h4 class="font-bold text-sm mb-2 flex items-center gap-2">
                                <span class="material-symbols-outlined" data-icon="info">info</span>
                                Action Required
                            </h4>
                            <p class="text-xs opacity-90 leading-relaxed mb-4">
                                As the Head Librarian, your decision here is final for the Library Unit's clearance
                                process. Ensure all physical assets are confirmed.
                            </p>
                            <div class="space-y-2">
                                <button
                                    class="w-full bg-white text-primary font-bold py-2.5 rounded-lg hover:bg-white/90 active:scale-95 transition-all flex items-center justify-center gap-2">
                                    <span class="material-symbols-outlined text-sm"
                                        data-icon="check_circle">check_circle</span>
                                    Approve Clearance
                                </button>
                                <button
                                    class="w-full bg-secondary text-white font-bold py-2.5 rounded-lg hover:opacity-90 active:scale-95 transition-all flex items-center justify-center gap-2 border border-white/20">
                                    <span class="material-symbols-outlined text-sm" data-icon="flag">flag</span>
                                    Flag with Dues
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- History Timeline -->
                <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant p-6">
                    <h3
                        class="font-label-md text-label-md text-on-surface-variant mb-6 uppercase tracking-widest flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm" data-icon="history">history</span>
                        Activity Log
                    </h3>
                    <div
                        class="space-y-6 relative before:content-[''] before:absolute before:left-[11px] before:top-2 before:bottom-2 before:w-px before:bg-outline-variant">
                        <div class="relative pl-8">
                            <div
                                class="absolute left-0 top-1 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center">
                                <span class="material-symbols-outlined text-green-600 text-xs"
                                    data-icon="check">check</span>
                            </div>
                            <p class="text-sm font-bold">ICT Directorate Clearance Granted</p>
                            <p class="text-xs text-on-surface-variant">Cleared by Director Kwesi Boateng. All
                                hardware assets returned and wiped.</p>
                            <p class="text-[10px] text-outline mt-1 italic">Today, 09:14 AM</p>
                        </div>
                        <div class="relative pl-8">
                            <div
                                class="absolute left-0 top-1 w-6 h-6 rounded-full bg-primary-container flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary text-xs" data-icon="mail">mail</span>
                            </div>
                            <p class="text-sm font-bold">Automatic Reminder Sent</p>
                            <p class="text-xs text-on-surface-variant">System notification sent to staff regarding
                                outstanding library books.</p>
                            <p class="text-[10px] text-outline mt-1 italic">Yesterday, 04:30 PM</p>
                        </div>
                        <div class="relative pl-8">
                            <div
                                class="absolute left-0 top-1 w-6 h-6 rounded-full bg-surface-container flex items-center justify-center">
                                <span class="material-symbols-outlined text-on-surface-variant text-xs"
                                    data-icon="person_add">person_add</span>
                            </div>
                            <p class="text-sm font-bold">Clearance Workflow Initiated</p>
                            <p class="text-xs text-on-surface-variant">Staff resignation submitted. Unit workflows
                                automatically triggered.</p>
                            <p class="text-[10px] text-outline mt-1 italic">Aug 20, 2024, 11:20 AM</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
