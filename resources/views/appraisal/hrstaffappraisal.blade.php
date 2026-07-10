@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="ml-72 pt-24 p-margin-desktop min-h-screen"> --}}
        <!-- Dashboard Header & Filters -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <h2 class="text-headline-lg font-headline-lg text-primary">HR Performance Analytics</h2>
                <p class="text-body-md font-body-md text-on-surface-variant">Real-time oversight of staff development
                    and appraisal cycles.</p>
            </div>
            <div class="flex gap-4">
                <div class="flex flex-col gap-1">
                    <label class="text-label-sm font-label-sm text-outline">Academic Year</label>
                    <select
                        class="bg-surface-container-lowest border border-outline-variant rounded-lg px-4 py-2 text-label-md font-label-md focus:ring-primary focus:border-primary">
                        <option>2023 / 2024</option>
                        <option>2022 / 2023</option>
                        <option>2021 / 2022</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-label-sm font-label-sm text-outline">Faculty</label>
                    <select
                        class="bg-surface-container-lowest border border-outline-variant rounded-lg px-4 py-2 text-label-md font-label-md focus:ring-primary focus:border-primary">
                        <option>All Faculties</option>
                        <option>Engineering</option>
                        <option>Natural Sciences</option>
                        <option>Social Sciences</option>
                        <option>Humanities &amp; Legal</option>
                    </select>
                </div>
                <button
                    class="bg-primary text-on-primary h-[42px] px-6 rounded-lg self-end flex items-center gap-2 font-label-md hover:shadow-lg transition-all">
                    <span class="material-symbols-outlined text-[20px]">file_download</span>
                    Export PDF
                </button>
            </div>
        </div>
        <!-- Top Row: Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-8">
            <div
                class="bg-surface-container-lowest p-6 rounded-xl card-elevation border border-outline-variant/30 flex items-center justify-between">
                <div>
                    <p class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Total
                        Appraisals</p>
                    <h3 class="text-headline-lg font-headline-lg text-primary mt-1">1,428</h3>
                    <p class="text-label-sm font-label-sm text-green-600 flex items-center gap-1 mt-2">
                        <span class="material-symbols-outlined text-[16px]">trending_up</span>
                        12% increase from 2023
                    </p>
                </div>
                <div class="p-4 bg-primary/5 rounded-full text-primary">
                    <span class="material-symbols-outlined text-[40px]">fact_check</span>
                </div>
            </div>
            <div
                class="bg-surface-container-lowest p-6 rounded-xl card-elevation border border-outline-variant/30 flex items-center justify-between">
                <div>
                    <p class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Avg.
                        Performance Score</p>
                    <div class="flex items-baseline gap-2 mt-1">
                        <h3 class="text-headline-lg font-headline-lg text-primary">4.2</h3>
                        <span class="text-body-md text-on-surface-variant">/ 5.0</span>
                    </div>
                    <p class="text-label-sm font-label-sm text-on-surface-variant mt-2">Target benchmark: 4.0</p>
                </div>
                <div class="p-4 bg-tertiary/10 rounded-full text-tertiary">
                    <span class="material-symbols-outlined text-[40px] fill-icon">grade</span>
                </div>
            </div>
            <div
                class="bg-surface-container-lowest p-6 rounded-xl card-elevation border border-outline-variant/30 flex items-center justify-between">
                <div>
                    <p class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Top
                        Department</p>
                    <h3 class="text-headline-md font-headline-md text-secondary mt-1">Comp. Science</h3>
                    <p class="text-label-sm font-label-sm text-on-surface-variant mt-2">Score: 4.85 avg.</p>
                </div>
                <div class="p-4 bg-secondary/10 rounded-full text-secondary">
                    <span class="material-symbols-outlined text-[40px]">military_tech</span>
                </div>
            </div>
        </div>
        <!-- Middle Row: Bento Grid Mix -->
        <div class="bento-grid mb-8">
            <!-- Staff Rankings Leaderboard -->
            <div
                class="col-span-12 lg:col-span-5 bg-surface-container-lowest p-6 rounded-xl card-elevation border border-outline-variant/30">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-outline-variant">
                    <h4 class="text-headline-sm font-headline-sm text-primary">High Performers</h4>
                    <button class="text-primary font-label-md hover:underline">View All</button>
                </div>
                <div class="space-y-4">
                    <!-- Rank 1 -->
                    <div
                        class="flex items-center justify-between p-3 rounded-lg hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center gap-4">
                            <span class="text-headline-sm font-bold text-tertiary w-6">1</span>
                            <img alt="User Profile" class="w-10 h-10 rounded-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBvZSQHgkcjsACB8D4ic_69pnYsVuX7FvZaaUp6sahVumc_vDq1VTf__UwZrcElb747HTkqSU2jPstMw3rGR4ERwwnZ89KYhrzrt2bWXsrW60WpbVztRQRu7gSZVuqTTY9Vy-haiH69pQjL9biCJQJxQCSlQ20pMeMl1A4ao-dzRVJepl1_F_FCT3PU9Lt8HZqTcTHynSSYljYy3uQPXjYTpYMQNcgfWWENbYni_fH_oicwUodUhud828ZbAh-zXeFSPFHf2OSZyVM" />
                            <div>
                                <p class="text-label-md font-bold text-on-surface">Prof. John Doe</p>
                                <p class="text-label-sm text-on-surface-variant">Faculty of Science</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span
                                class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-label-sm font-bold">4.95</span>
                        </div>
                    </div>
                    <!-- Rank 2 -->
                    <div
                        class="flex items-center justify-between p-3 rounded-lg hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center gap-4">
                            <span class="text-headline-sm font-bold text-outline-variant w-6">2</span>
                            <img alt="User Profile" class="w-10 h-10 rounded-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuA5JyUeP0rba_RQ7UtLXcwCp61hCJLxoShUWCgWaTRLmgYW6AvEW5Q4kkIeqWfZ67dDTGNzZUfpDzDi5unwbXEOeX8fDAu9bNQNbJDaycr6aAK1q9yzUKbgbhx8k1jMh6nxhpmH7ZGiQLEpCzY40KXsYAX8z-bgQ863VChnfGyBoqQtAPZgOydvlGxeV9XiWElqQvCpq2cUPZDAvvRPaF3q3z4omzMv_FcM0m0qWcFLx2P9000eB_A8-UF0N5ylo4iAiONNBzDlA60" />
                            <div>
                                <p class="text-label-md font-bold text-on-surface">Dr. Sarah Miller</p>
                                <p class="text-label-sm text-on-surface-variant">Business School</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span
                                class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-label-sm font-bold">4.88</span>
                        </div>
                    </div>
                    <!-- Rank 3 -->
                    <div
                        class="flex items-center justify-between p-3 rounded-lg hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center gap-4">
                            <span class="text-headline-sm font-bold text-secondary-container w-6">3</span>
                            <img alt="User Profile" class="w-10 h-10 rounded-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAwJmu-H1wULkiSqDpisJonZ-8qeP4MYt1EHmW3bKHU0PVBOKCEj76oD_9GkHsvZ43WFEZ5R9awZR08M7IrWYZL-OTqUv8tX5bn-gfwy__829gx-M7a85gKWxwsRvGD60GFnA5EWNYisxVNWennnVu0rfvQPZYFYZVSEv7Hc4ZPUOv36qE6QtuGECiLfSrTLZgkO-lsaaOIwVLx21irt0slHt2LBvYAc1qXqXM0114LWzUxpOaFenvNgNs2s_HvshyNzej_qTQ_0xc" />
                            <div>
                                <p class="text-label-md font-bold text-on-surface">Ms. Amara Okafor</p>
                                <p class="text-label-sm text-on-surface-variant">School of Law</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span
                                class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-label-sm font-bold">4.82</span>
                        </div>
                    </div>
                    <!-- Rank 4 -->
                    <div
                        class="flex items-center justify-between p-3 rounded-lg hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center gap-4">
                            <span class="text-headline-sm font-bold text-on-surface-variant w-6">4</span>
                            <img alt="User Profile" class="w-10 h-10 rounded-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuB-19jrlIVtZuZ7O00X_aXR2Kd-LNctdfQY5Gm3yyhNUopXFxfAAZVCnLgPOw6d7iDRKOwqltZz6vov-Y-D0U1_x3vtBnU5t3vWd5L78Iin2668b5n-An0eLXK7OAWMciX5lnRlumaMsrpPoZR8EyUhg6mZFbD-LclItDf8pdvIoAXOS9VP44h4PMIb3a3kQMmWdY79NyeFRpIhWXoyQxf6HTeSXfWSKf1xzxboPk5IS_tQGmejcUAUwsEflCF948tiVAA-2Vn0J2k" />
                            <div>
                                <p class="text-label-md font-bold text-on-surface">Dr. Kofi Adu</p>
                                <p class="text-label-sm text-on-surface-variant">Engineering Dept</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span
                                class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-label-sm font-bold">4.75</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Appraisal Completion Chart Placeholder -->
            <div
                class="col-span-12 lg:col-span-7 bg-surface-container-lowest p-6 rounded-xl card-elevation border border-outline-variant/30">
                <div class="flex items-center justify-between mb-8">
                    <h4 class="text-headline-sm font-headline-sm text-primary">Appraisal Completion by Faculty</h4>
                    <div class="flex gap-2">
                        <span class="flex items-center gap-1 text-label-sm">
                            <div class="w-3 h-3 bg-primary rounded-sm"></div> Completed
                        </span>
                        <span class="flex items-center gap-1 text-label-sm">
                            <div class="w-3 h-3 bg-outline-variant rounded-sm"></div> Pending
                        </span>
                    </div>
                </div>
                <div class="space-y-6">
                    <div class="space-y-2">
                        <div class="flex justify-between text-label-sm font-label-sm">
                            <span>Science &amp; Engineering</span>
                            <span class="text-primary font-bold">92%</span>
                        </div>
                        <div class="h-6 w-full bg-surface-container rounded-full overflow-hidden flex">
                            <div class="h-full bg-primary" style="width: 92%"></div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-label-sm font-label-sm">
                            <span>Humanities &amp; Social Sciences</span>
                            <span class="text-primary font-bold">78%</span>
                        </div>
                        <div class="h-6 w-full bg-surface-container rounded-full overflow-hidden flex">
                            <div class="h-full bg-primary" style="width: 78%"></div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-label-sm font-label-sm">
                            <span>College of Health</span>
                            <span class="text-primary font-bold">85%</span>
                        </div>
                        <div class="h-6 w-full bg-surface-container rounded-full overflow-hidden flex">
                            <div class="h-full bg-primary" style="width: 85%"></div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-label-sm font-label-sm">
                            <span>Education &amp; Outreach</span>
                            <span class="text-primary font-bold">64%</span>
                        </div>
                        <div class="h-6 w-full bg-surface-container rounded-full overflow-hidden flex">
                            <div class="h-full bg-primary" style="width: 64%"></div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-label-sm font-label-sm">
                            <span>Business &amp; Law</span>
                            <span class="text-primary font-bold">95%</span>
                        </div>
                        <div class="h-6 w-full bg-surface-container rounded-full overflow-hidden flex">
                            <div class="h-full bg-primary" style="width: 95%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Bottom Row: Department Performance Heatmap Grid -->
        <div class="bg-surface-container-lowest p-6 rounded-xl card-elevation border border-outline-variant/30">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h4 class="text-headline-sm font-headline-sm text-primary">Departmental Metric Matrix</h4>
                    <p class="text-body-sm text-on-surface-variant">Detailed performance breakdown across key
                        institutional pillars.</p>
                </div>
                <div class="flex items-center gap-4 bg-surface-container p-1 rounded-lg">
                    <button
                        class="px-4 py-1.5 bg-surface-container-lowest shadow-sm rounded-md text-label-md font-bold text-primary">Performance</button>
                    <button class="px-4 py-1.5 text-label-md text-on-surface-variant">Engagement</button>
                    <button class="px-4 py-1.5 text-label-md text-on-surface-variant">Compliance</button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant">
                            <th class="text-left py-4 px-2 text-label-md font-label-md text-outline uppercase">
                                Department</th>
                            <th class="text-center py-4 px-2 text-label-md font-label-md text-outline uppercase">
                                Research Output</th>
                            <th class="text-center py-4 px-2 text-label-md font-label-md text-outline uppercase">
                                Teaching Quality</th>
                            <th class="text-center py-4 px-2 text-label-md font-label-md text-outline uppercase">Admin
                                Efficiency</th>
                            <th class="text-center py-4 px-2 text-label-md font-label-md text-outline uppercase">
                                Community Serv.</th>
                            <th class="text-right py-4 px-2 text-label-md font-label-md text-outline uppercase">Overall
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/30">
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="py-4 px-2 font-bold text-on-surface">Computer Science</td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.9</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.8</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.7</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-tertiary/10 text-tertiary rounded-lg font-bold">
                                    4.1</div>
                            </td>
                            <td class="py-4 px-2 text-right text-primary font-extrabold">4.62</td>
                        </tr>
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="py-4 px-2 font-bold text-on-surface">Mathematics</td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-tertiary/10 text-tertiary rounded-lg font-bold">
                                    4.2</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.5</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-tertiary/10 text-tertiary rounded-lg font-bold">
                                    3.9</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-tertiary/10 text-tertiary rounded-lg font-bold">
                                    4.0</div>
                            </td>
                            <td class="py-4 px-2 text-right text-primary font-extrabold">4.15</td>
                        </tr>
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="py-4 px-2 font-bold text-on-surface">Economics</td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.6</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-tertiary/10 text-tertiary rounded-lg font-bold">
                                    4.3</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.8</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.5</div>
                            </td>
                            <td class="py-4 px-2 text-right text-primary font-extrabold">4.55</td>
                        </tr>
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="py-4 px-2 font-bold text-on-surface">General Admin</td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-error-container/20 text-error rounded-lg font-bold">
                                    2.8</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-surface-container text-on-surface-variant rounded-lg font-bold">
                                    N/A</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.4</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-tertiary/10 text-tertiary rounded-lg font-bold">
                                    3.5</div>
                            </td>
                            <td class="py-4 px-2 text-right text-primary font-extrabold">3.56</td>
                        </tr>
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="py-4 px-2 font-bold text-on-surface">Law Faculty</td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.7</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.9</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-tertiary/10 text-tertiary rounded-lg font-bold">
                                    4.2</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.6</div>
                            </td>
                            <td class="py-4 px-2 text-right text-primary font-extrabold">4.60</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-6 flex items-center justify-between">
                <p class="text-body-sm text-on-surface-variant">Showing 5 of 28 departments</p>
                <div class="flex items-center gap-2">
                    <button
                        class="w-8 h-8 rounded border border-outline-variant flex items-center justify-center hover:bg-surface-container transition-colors"><span
                            class="material-symbols-outlined text-[18px]">chevron_left</span></button>
                    <button
                        class="w-8 h-8 rounded bg-primary text-on-primary flex items-center justify-center text-label-sm">1</button>
                    <button
                        class="w-8 h-8 rounded border border-outline-variant flex items-center justify-center hover:bg-surface-container transition-colors text-label-sm">2</button>
                    <button
                        class="w-8 h-8 rounded border border-outline-variant flex items-center justify-center hover:bg-surface-container transition-colors text-label-sm">3</button>
                    <button
                        class="w-8 h-8 rounded border border-outline-variant flex items-center justify-center hover:bg-surface-container transition-colors"><span
                            class="material-symbols-outlined text-[18px]">chevron_right</span></button>
                </div>
            </div>
        </div>
        <!-- System Message / Insights -->
        <div class="mt-8 p-6 bg-primary-container/10 rounded-xl border border-primary/20 flex gap-4 items-start">
            <span class="material-symbols-outlined text-primary text-[28px]">lightbulb</span>
            <div>
                <h5 class="text-label-md font-bold text-primary">Strategic Insight: Professional Development
                    Opportunity</h5>
                <p class="text-body-sm text-primary/80 mt-1">The "Education &amp; Outreach" faculty shows a 15% dip in
                    appraisal completion rate compared to last quarter. We recommend scheduled follow-up workshops for
                    Heads of Department in that sector to ensure target completion by the end of the semester.</p>
            </div>
        </div>
    </main>
@endsection
