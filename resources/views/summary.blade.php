<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Summary</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">
  <div class="max-w-md mx-auto mt-10 border rounded-lg p-6 shadow-md bg-white">
    <h2 class="text-xl font-semibold mb-4 text-gray-700">Summary</h2>

    <div class="space-y-3 text-sm">
      <div class="flex">
        <span class="w-40 font-medium text-gray-600">Name :</span>
        <span>{{ $scan->name }}</span>
      </div>

      <div class="flex">
        <span class="w-40 font-medium text-gray-600">Date of Birth :</span>
        <span>{{ \Carbon\Carbon::parse($scan->dob)->format('F j, Y') }}</span>
      </div>

      <div class="flex">
        <span class="w-40 font-medium text-gray-600">Date of Test :</span>
        <span>{{ \Carbon\Carbon::parse($scan->dot)->format('F j, Y') }}</span>
      </div>

      <div class="flex">
        <span class="w-40 font-medium text-gray-600">Scan Number :</span>
        <span>{{ $scan->scan_number }}</span>
      </div>

      <hr class="my-3">

      <div class="flex"><span class="w-40 font-medium">Physical Activity :</span>{{ $scan->physical_activity }}</div>
      <div class="flex"><span class="w-40 font-medium">Nutrition :</span>{{ $scan->nutrition }}</div>
      <div class="flex"><span class="w-40 font-medium">Environment :</span>{{ $scan->enviroment }}</div>
      <div class="flex"><span class="w-40 font-medium">Psychological :</span>{{ $scan->psychological_wellbeing }}</div>
      <div class="flex"><span class="w-40 font-medium">Sleeping Regime :</span>{{ $scan->sleeping_regime }}</div>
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
