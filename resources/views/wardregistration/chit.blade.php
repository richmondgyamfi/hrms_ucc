<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Dependant Chit — {{ $ward->dependant_no }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 py-10 print:bg-white print:py-0">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white border-4 border-indigo-900 rounded-lg p-8 print:border-2">
            <div class="flex items-start justify-between border-b-2 border-indigo-900 pb-5 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-indigo-900">University of Cape Coast</h1>
                    <p class="text-gray-600">Dependant Chit</p>
                </div>
                <div class="text-right">
                    <p class="text-xs uppercase tracking-wide text-gray-500">Dependant No.</p>
                    <p class="text-2xl font-bold text-indigo-900">{{ $ward->dependant_no }}</p>
                </div>
            </div>

            <p class="text-gray-800 mb-6 leading-relaxed">
                This chit entitles the holder named below, a registered
                <strong>{{ strtolower($ward->relationshipLabel()) }}</strong> of
                <strong>{{ $ward->staff->fname }} {{ $ward->staff->lname }}</strong>
                (Staff No. <strong>{{ $ward->staff->staff_no }}</strong>), to access university facilities extended to
                staff dependants, including hospital services.
            </p>

            <table class="w-full text-left border-collapse mb-6">
                <tbody>
                    <tr>
                        <th class="border px-3 py-2 text-sm bg-gray-50 w-1/3">Holder</th>
                        <td class="border px-3 py-2 text-sm font-semibold">{{ $ward->full_name }}</td>
                    </tr>
                    <tr>
                        <th class="border px-3 py-2 text-sm bg-gray-50">Dependant Number</th>
                        <td class="border px-3 py-2 text-sm font-semibold">{{ $ward->dependant_no }}</td>
                    </tr>
                    <tr>
                        <th class="border px-3 py-2 text-sm bg-gray-50">Relationship</th>
                        <td class="border px-3 py-2 text-sm">{{ $ward->relationshipLabel() }}</td>
                    </tr>
                    <tr>
                        <th class="border px-3 py-2 text-sm bg-gray-50">Date of Birth</th>
                        <td class="border px-3 py-2 text-sm">
                            {{ $ward->date_of_birth->format('d M Y') }} ({{ $ward->age }} yrs)
                        </td>
                    </tr>
                    <tr>
                        <th class="border px-3 py-2 text-sm bg-gray-50">Staff Member</th>
                        <td class="border px-3 py-2 text-sm">
                            {{ $ward->staff->fname }} {{ $ward->staff->lname }} — {{ $ward->staff->staff_no }}
                        </td>
                    </tr>
                    <tr>
                        <th class="border px-3 py-2 text-sm bg-gray-50">Unit</th>
                        <td class="border px-3 py-2 text-sm">
                            {{ $ward->staff->departmentNode?->name ?? $ward->staff->department ?? '—' }}
                        </td>
                    </tr>
                    <tr>
                        <th class="border px-3 py-2 text-sm bg-gray-50">Verified on</th>
                        <td class="border px-3 py-2 text-sm">{{ $ward->verified_at?->format('d M Y') ?? '—' }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="flex items-end justify-between gap-6 pt-6 border-t border-gray-300">
                <div class="text-xs text-gray-500 leading-relaxed">
                    <p>Printed {{ now()->format('d M Y, H:i') }}.</p>
                    <p>Valid while the dependant remains on the staff member's record.</p>
                    <p>This chit is not transferable.</p>
                </div>
                <div class="text-center shrink-0">
                    <div class="w-44 border-b border-gray-500 mb-1"></div>
                    <p class="text-xs text-gray-600">Human Resource</p>
                </div>
            </div>
        </div>

        <div class="max-w-2xl mx-auto mt-6 flex justify-end gap-3 print:hidden">
            <button onclick="window.history.back()"
                class="px-5 py-2.5 rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-50">
                Back
            </button>
            <button onclick="window.print()"
                class="px-5 py-2.5 rounded-lg bg-indigo-900 text-white hover:opacity-90">
                Print chit
            </button>
        </div>
    </div>
</body>

</html>
