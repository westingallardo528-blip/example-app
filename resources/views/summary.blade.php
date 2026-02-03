<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Summary</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">
  <div class="max-w-5xl mx-auto mt-10 p-6">
    <h2 class="text-2xl font-semibold mb-6 text-gray-700">Summary</h2>

    @if(session('success'))
      <div class="bg-green-100 text-green-800 p-3 rounded mb-6">
        {{ session('success') }}
      </div>
    @endif

    <!-- Shared info once -->
    @if($scans->isNotEmpty())
      <div class="mb-6 space-y-2 text-sm">
        <div class="flex"><span class="w-40 font-medium text-gray-600">Name :</span>{{ $scans->first()->name }}</div>
        <div class="flex"><span class="w-40 font-medium text-gray-600">Date of Birth :</span>{{ \Carbon\Carbon::parse($scans->first()->dob)->format('F j, Y') }}</div>
        <div class="flex"><span class="w-40 font-medium text-gray-600">Date of Test :</span>{{ \Carbon\Carbon::parse($scans->first()->dot)->format('F j, Y') }}</div>
      </div>
    @endif

    <!-- Grid layout: 2 columns -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      @foreach($scans as $scan)
        <div class="border rounded-lg p-6 shadow bg-white">
          <h3 class="text-lg font-bold mb-4 text-gray-800">{{ $scan->scan_number }}</h3>
          <div class="space-y-2 text-sm">
            <div class="flex"><span class="w-40 font-medium">Physical Activity :</span>{{ $scan->physical_activity }}</div>
            <div class="flex"><span class="w-40 font-medium">Nutrition :</span>{{ $scan->nutrition }}</div>
            <div class="flex"><span class="w-40 font-medium">Environment :</span>{{ $scan->enviroment }}</div>
            <div class="flex"><span class="w-40 font-medium">Psychological :</span>{{ $scan->psychological_wellbeing }}</div>
            <div class="flex"><span class="w-40 font-medium">Sleeping Regime :</span>{{ $scan->sleeping_regime }}</div>
          </div>
        </div>
      @endforeach
    </div>
      <div class="mt-6">
    <a href="{{ route('scan') }}"
        class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 text-sm">
      Back
    </a>

    <a href="{{ route('summary.pdf', $scan->id) }}" target="_blank"
        class="ml-3 px-4 py-2 bg-gray-700 text-white rounded hover:bg-gray-800 text-sm">
      Print PDF
    </a>
    <a href="{{ route('summary.print', $scan->id) }}" target="_blank"
        class="ml-3 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
      Print
    </a>
  </div>
  </div>
</body>
</html>
