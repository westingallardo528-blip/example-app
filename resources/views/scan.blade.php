<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Screening Scan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">
  <div class="max-w-md mx-auto mt-10 border rounded-lg p-6 shadow-md bg-white">
    <h2 class="text-xl font-semibold mb-4 text-gray-700">Screening Scan</h2>

    <form action="{{ route('summary') }}" method="POST" class="space-y-4">
      @csrf

      <!-- Name -->
      <div>
        <label class="text-sm font-medium text-gray-600">Name</label>
        <input type="text" name="name"
               class="w-full mt-1 px-3 py-2 border rounded"
               value="{{ old('name') }}">
        @error('name') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
      </div>

      <!-- Date of Birth -->
      <div>
        <label class="text-sm font-medium text-gray-600">Date of Birth</label>
        <input type="date" name="dob"
               class="w-full mt-1 px-3 py-2 border rounded"
               value="{{ old('dob') }}">
        @error('dob') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
      </div>

      <!-- Date of Test -->
      <div>
        <label class="text-sm font-medium text-gray-600">Date of Test</label>
        <input type="date" name="dot"
               class="w-full mt-1 px-3 py-2 border rounded"
               value="{{ old('dot') }}">
        @error('dot') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
      </div>

      <!-- Scan Number -->
      <div>
        <label class="text-sm font-medium text-gray-600">Scan Number</label>
        <input type="text" name="scan_number"
               class="w-full mt-1 px-3 py-2 border rounded"
               value="{{ old('scan_number') }}">
        @error('scan_number') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
      </div>

      <!-- Scores -->
      @foreach ([
        'physical_activity' => 'Physical Activity',
        'nutrition' => 'Nutrition',
        'enviroment' => 'Environment',
        'psychological_wellbeing' => 'Psychological Wellbeing',
        'sleeping_regime' => 'Sleeping Regime'
      ] as $field => $label)

        <div>
          <label class="text-sm font-medium text-gray-600">{{ $label }}</label>
          <input type="number" name="{{ $field }}"
                 class="w-full mt-1 px-3 py-2 border rounded"
                 value="{{ old($field) }}">
          @error($field) <p class="text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

      @endforeach

      <button type="submit"
              class="w-full mt-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
        Submit
      </button>
    </form>
  </div>
</body>
</html>
