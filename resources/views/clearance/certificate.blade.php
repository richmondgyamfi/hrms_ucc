<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Clearance Certificate — {{ $clearance->certificate_no }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 py-10 print:bg-white">
    <div class="max-w-3xl mx-auto bg-white border-4 border-indigo-900 rounded-lg p-10 print:border-2">
        <div class="text-center border-b-2 border-indigo-900 pb-6 mb-6">
            <h1 class="text-2xl font-bold text-indigo-900">University of Cape Coast</h1>
            <p class="text-gray-600">Staff Clearance Certificate</p>
        </div>

        <p class="text-gray-800 mb-6 leading-relaxed">
            This is to certify that
            <strong>{{ $clearance->staff->fname }} {{ $clearance->staff->lname }}</strong>
            (Staff No. <strong>{{ $clearance->staff->staff_no }}</strong>) has completed the institutional exit
            clearance process on the grounds of <strong>{{ $clearance->typeLabel() }}</strong>, and has been cleared by
            all required units.
        </p>

        <table class="w-full text-left border-collapse mb-8">
            <thead>
                <tr class="bg-gray-50">
                    <th class="border px-3 py-2 text-sm">Unit</th>
                    <th class="border px-3 py-2 text-sm">Status</th>
                    <th class="border px-3 py-2 text-sm">Cleared on</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($clearance->items as $item)
                    <tr>
                        <td class="border px-3 py-2 text-sm">{{ $item->unit->name }}</td>
                        <td class="border px-3 py-2 text-sm">{{ $item->statusLabel() }}</td>
                        <td class="border px-3 py-2 text-sm">{{ $item->acted_at?->format('Y-m-d') ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="flex justify-between items-end text-sm text-gray-700">
            <div>
                <p>Certificate No: <strong>{{ $clearance->certificate_no }}</strong></p>
                <p>Issued: <strong>{{ $clearance->completed_at?->format('Y-m-d') }}</strong></p>
            </div>
            <button onclick="window.print()"
                class="print:hidden px-5 py-2 rounded-lg bg-indigo-900 text-white hover:opacity-90">Print</button>
        </div>
    </div>
</body>

</html>
