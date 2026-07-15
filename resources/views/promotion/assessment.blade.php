<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Promotion Assessment | UCC HRMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-2xl mx-auto px-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-8">
            <h1 class="text-2xl font-bold text-indigo-900 mb-2">Promotion Assessment</h1>

            @if (! empty($submitted) || $assessor->hasReviewed())
                <div class="p-4 rounded-lg bg-green-50 border border-green-200 text-green-800">
                    Thank you, {{ $assessor->name }}. Your assessment has been recorded.
                </div>
            @else
                <p class="text-gray-600 mb-6">
                    Dear {{ $assessor->name }}, please review the promotion application for
                    <strong>{{ $assessor->promotionApplication->staff->fname }}
                        {{ $assessor->promotionApplication->staff->lname }}</strong>
                    to the rank of
                    <strong>{{ $assessor->promotionApplication->targetJobPosition?->title }}</strong>.
                </p>

                @if ($errors->any())
                    <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('promotion.assessment.submit', $assessor->token) }}"
                    class="space-y-4">
                    @csrf
                    <div>
                        <label class="block font-medium mb-1">Recommendation</label>
                        <select name="recommendation" required
                            class="w-full h-11 px-3 rounded border border-gray-300 outline-none">
                            <option value="">Select…</option>
                            <option value="recommend">Recommend for promotion</option>
                            <option value="not_recommend">Do not recommend</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Assessment</label>
                        <textarea name="review" rows="6" required
                            class="w-full px-3 py-2 rounded border border-gray-300 outline-none"
                            placeholder="Your detailed assessment…"></textarea>
                    </div>
                    <button type="submit"
                        class="px-6 py-3 rounded-xl bg-indigo-900 text-white font-medium hover:opacity-90">
                        Submit Assessment
                    </button>
                </form>
            @endif
        </div>
    </div>
</body>

</html>
