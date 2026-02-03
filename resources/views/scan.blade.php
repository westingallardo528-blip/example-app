<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Screening Scan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">
  @php
    $scanFields = [
      'physical_activity' => 'Physical Activity',
      'nutrition' => 'Nutrition',
      'enviroment' => 'Environment',
      'psychological_wellbeing' => 'Psychological Wellbeing',
      'sleeping_regime' => 'Sleeping Regime'
    ];
  @endphp
  <!-- Header -->
  <header class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
      <h1 class="text-2xl font-bold text-gray-800">Lifestyle Scan</h1>
      <div class="flex items-center gap-4">
        <span class="text-gray-600 text-sm">{{ auth()->user()->name ?? 'User' }}</span>
        <form action="{{ route('logout') }}" method="POST" class="inline">
          @csrf
          <button type="submit" class="text-sm text-gray-600 hover:text-gray-800">Logout</button>
        </form>
      </div>
    </div>
  </header>

  <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="md:col-span-2 bg-white p-6 rounded-lg shadow">
      <form action="{{ route('summary.store') }}" method="POST">
        @csrf
        <div class="flex items-center gap-4">
          <label class="text-sm font-medium text-gray-600 w-40">Name:</label>
          <input type="text" name="name" id="name" class="flex-1 px-3 py-2 border rounded focus:ring-2 focus:ring-blue-500"
                 value="{{ old('name', auth()->user()->name) }}" readonly>
        </div>
        @error('name') <p class="text-xs text-red-500 ml-44">{{ $message }}</p> @enderror
        <div class="flex items-center gap-4">
          <label class="text-sm font-medium text-gray-600 w-40">Date of Birth:</label>
          <div class="flex-1 flex gap-2">
            <select id="dob_month" class="flex-1 px-3 py-2 border rounded focus:ring-2 focus:ring-blue-500">
              <option value="">Month</option>
              @for ($m = 1; $m <= 12; $m++)
                <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}" {{ old('dob') && Carbon\Carbon::createFromFormat('Y-m-d', old('dob'))->format('m') == str_pad($m, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                  {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                </option>
              @endfor
            </select>
            <select id="dob_day" class="flex-1 px-3 py-2 border rounded focus:ring-2 focus:ring-blue-500">
              <option value="">Day</option>
              @for ($d = 1; $d <= 31; $d++)
                <option value="{{ str_pad($d, 2, '0', STR_PAD_LEFT) }}" {{ old('dob') && Carbon\Carbon::createFromFormat('Y-m-d', old('dob'))->format('d') == str_pad($d, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                  {{ str_pad($d, 2, '0', STR_PAD_LEFT) }}
                </option>
              @endfor
            </select>
            <select id="dob_year" class="flex-1 px-3 py-2 border rounded focus:ring-2 focus:ring-blue-500">
              <option value="">Year</option>
              @for ($y = date('Y'); $y >= 1920; $y--)
                <option value="{{ $y }}" {{ old('dob') && Carbon\Carbon::createFromFormat('Y-m-d', old('dob'))->format('Y') == $y ? 'selected' : '' }}>
                  {{ $y }}
                </option>
              @endfor
            </select>
            <!-- Hidden input that stores the full date -->
            <input type="hidden" name="dob" id="dob">
          </div>
        </div>
        @error('dob') <p class="text-xs text-red-500 ml-44">{{ $message }}</p> @enderror
        <div class="flex items-center gap-4">
          <label class="text-sm font-medium text-gray-600 w-40">Date of Test:</label>
          <div class="flex-1 flex gap-2">
            <input type="date" name="dot" id="dot"
                    class="flex-1 px-3 py-2 border rounded focus:ring-2 focus:ring-blue-500"
                    value="{{ old('dot') }}">
            <button type="button" id="todayBtn" class="text-xs bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition whitespace-nowrap">
              Today
            </button>
          </div>
        </div>
        @error('dot') <p class="text-xs text-red-500 ml-44">{{ $message }}</p> @enderror

        <div class="flex items-center justify-between mb-3">
          <div class="text-sm font-medium text-gray-600">Progress: <span id="scanProgress">1 / 4</span></div>
        </div>
        @for ($s = 1; $s <= 4; $s++)
          <div class="scan-step mt-6 pt-4 border-t-2 border-gray-200" id="scan-step-{{ $s }}" style="display: {{ $s === 1 ? 'block' : 'none' }};">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Scan {{ $s }}</h3>

            @foreach ($scanFields as $field => $label)
              <div class="flex items-center gap-4">
                <label class="text-sm font-medium text-gray-600 w-40">{{ $label }}:</label>
                <input type="number" name="scan{{ $s }}_{{ $field }}" id="scan{{ $s }}_{{ $field }}"
                        class="flex-1 px-3 py-2 border rounded focus:ring-2 focus:ring-blue-500 scan-input"
                        value="{{ old('scan' . $s . '_' . $field) }}" min="1" max="100" required>
              </div>
              @error('scan' . $s . '_' . $field) <p class="text-xs text-red-500 ml-44">{{ $message }}</p> @enderror
            @endforeach

            <div class="flex justify-between mt-4">
              <button type="button" class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400 prev-scan" data-scan="{{ $s }}" {{ $s === 1 ? 'disabled' : '' }}>Back</button>
              <div class="flex gap-2">
                <button type="button" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 next-scan" data-scan="{{ $s }}" {{ $s === 4 ? 'disabled' : '' }}>Next</button>
              </div>
            </div>
          </div>
        @endfor

        <button type="submit"
                class="w-full mt-4 px-4 py-3 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold transition">
          Submit All Scans
        </button>
      </form>
    </div>

      <!-- Right: Live Summary (Fixed) -->
      <div class="sticky top-24 h-fit">
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-300 rounded-lg shadow-lg p-6">
          <h3 class="text-lg font-bold text-gray-800 mb-4">Live Summary</h3>
          <div id="liveSummary" class="space-y-3">
            <div class="gap-2">
                <div class="p-2 bg-white rounded border border-gray-200 w-1/3">
                  <p class="text-xs text-gray-500">Name</p>
                  <p id="summary_name" class="font-semibold text-gray-700 text-sm">-</p>
                </div>
                <div class="p-2 bg-white rounded border border-gray-200 w-1/3">
                  <p class="text-xs text-gray-500">DOB</p>
                  <p id="summary_dob" class="font-semibold text-gray-700 text-sm">-</p>
                </div>
                <div class="p-2 bg-white rounded border border-gray-200 w-1/3">
                  <p class="text-xs text-gray-500">DOT</p>
                  <p id="summary_dot" class="font-semibold text-gray-700 text-sm">-</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
              @for ($s = 1; $s <= 4; $s++)
                <div class="p-3 bg-white rounded border border-gray-200">
                  <div class="flex items-center justify-between mb-2">
                    <p class="text-sm font-semibold text-gray-700">Scan {{ $s }}</p>
                  </div>
                  <div class="text-xs text-gray-600 space-y-1">
                    @foreach ($scanFields as $field => $label)
                      <div class="flex justify-between">
                        <span class="truncate pr-2">{{ $label }}:</span>
                        <span id="summary_scan{{ $s }}_{{ $field }}" class="font-medium text-gray-800">-</span>
                      </div>
                    @endforeach
                  </div>
                </div>
              @endfor
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Combine day/month/year selectors into hidden date field
    const dobMonth = document.getElementById('dob_month');
    const dobDay = document.getElementById('dob_day');
    const dobYear = document.getElementById('dob_year');
    const dobInput = document.getElementById('dob');

    function updateDobField() {
      if (dobYear.value && dobMonth.value && dobDay.value) {
        dobInput.value = `${dobYear.value}-${dobMonth.value}-${dobDay.value}`;
        dobInput.dispatchEvent(new Event('change'));
      }
    }

    dobMonth.addEventListener('change', updateDobField);
    dobDay.addEventListener('change', updateDobField);
    dobYear.addEventListener('change', updateDobField);

    // Today button for Date of Test
    document.getElementById('todayBtn').addEventListener('click', function(e) {
      e.preventDefault();
      const today = new Date().toISOString().split('T')[0];
      document.getElementById('dot').value = today;
      // Trigger input event to update summary
      document.getElementById('dot').dispatchEvent(new Event('input'));
    });

    document.addEventListener('DOMContentLoaded', function() {
      const common = ['name', 'dob', 'dot'];
      const metrics = ['physical_activity','nutrition','enviroment','psychological_wellbeing','sleeping_regime'];
      const formInputs = [...common];

      for (let i = 1; i <= 4; i++) {
        metrics.forEach(m => formInputs.push(`scan${i}_${m}`));
      }

      const updateSummary = () => {
        formInputs.forEach(field => {
          const input = document.getElementById(field);
          const summaryElement = document.getElementById('summary_' + field);
          if (input && summaryElement) {
            summaryElement.textContent = input.value || '-';
          }
        });
      };

      // Attach listeners
      formInputs.forEach(field => {
        const input = document.getElementById(field);
        if (input) {
          input.addEventListener('input', updateSummary);
          input.addEventListener('change', updateSummary);
        }
      });

      // Initial summary update
      updateSummary();

      // Wizard navigation functions
      function showStep(n) {
        const total = 4;
        for (let i = 1; i <= total; i++) {
          const el = document.getElementById('scan-step-' + i);
          if (el) el.style.display = (i === n) ? 'block' : 'none';
        }
        const prog = document.getElementById('scanProgress');
        if (prog) prog.textContent = n + ' / ' + total;
        const first = document.querySelector('#scan-step-' + n + ' .scan-input');
        if (first) first.focus();
      }

    document.querySelectorAll('.next-scan').forEach(btn => {
      btn.addEventListener('click', () => {
        const s = parseInt(btn.getAttribute('data-scan')) || 1;
        const currentStep = document.getElementById('scan-step-' + s);
        const inputs = currentStep.querySelectorAll('input');

        let allValid = true;
        for (const input of inputs) {
          if (!input.checkValidity()) {
            input.reportValidity();
            allValid = false;
            break;
          }
        }

        if (allValid && s < 4) {
          showStep(s + 1);
        }
      });
    });


      document.querySelectorAll('.prev-scan').forEach(btn => {
        btn.addEventListener('click', () => {
          const s = parseInt(btn.getAttribute('data-scan')) || 1;
          if (s > 1) showStep(s - 1);
        });
      });
      showStep(1);
    });
  </script>
</body>
</html>
