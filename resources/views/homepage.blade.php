<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lifestyle</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <div class="max-w-8xl mx-auto mt-10 grid grid-cols-2 gap-6">

    <!-- Left: Form -->
    <div class="bg-white p-6 rounded shadow h-screen overflow-y-auto">
      <form id="scanForm" method="POST" action="{{ route('homepage.storeScans') }}">
        @csrf

        <!-- progress bar -->
        <div class="flex justify-between mb-6 text-sm font-bold">
          <div id="bar1" class="flex-1 text-center text-blue-600">Scan 1</div>
          <div id="bar2" class="flex-1 text-center text-gray-400">Scan 2</div>
          <div id="bar3" class="flex-1 text-center text-gray-400">Scan 3</div>
          <div id="bar4" class="flex-1 text-center text-gray-400">Scan 4</div>
        </div>

        <!-- scan form -->
        <div id="scanContainer"></div>

        <!-- Additional Info -->
        <div id="otherInputs" class="mt-6">
          <h2 class="text-xl font-bold mb-4">Additional Info</h2>

          <label class="block mb-2">Stress Level (1–10)</label>
          <input type="number" name="stress_level" min="1" max="10"
                class="w-full border rounded p-2 mb-4">

          <label class="block mb-2">Energy Level (1–10)</label>
          <input type="number" name="energy_level" min="1" max="10"
                class="w-full border rounded p-2 mb-4">
        </div>

        <button type="submit" 
                class="mt-6 bg-green-600 text-white px-6 py-2 rounded">
          Save All Scans
        </button>
      </form>
    </div>

    <!-- Right: Fixed Summary -->
    <div class="sticky top-6 h-fit self-start">
      <div class="bg-gray-50 border border-gray-300 rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Summary</h2>
        <div id="summary" class="grid grid-cols-2 gap-4 text-gray-700">
          <div id="summary1" class="p-3 bg-white rounded border">
            <strong>Scan 1:</strong>
            <div id="summary1_fields" class="grid grid-cols-2 gap-x-2 mt-2"></div>
          </div>
          <div id="summary2" class="p-3 bg-white rounded border">
            <strong>Scan 2:</strong>
            <div id="summary2_fields" class="grid grid-cols-2 gap-x-2 mt-2"></div>
          </div>
          <div id="summary3" class="p-3 bg-white rounded border">
            <strong>Scan 3:</strong>
            <div id="summary3_fields" class="grid grid-cols-2 gap-x-2 mt-2"></div>
          </div>
          <div id="summary4" class="p-3 bg-white rounded border">
            <strong>Scan 4:</strong>
            <div id="summary4_fields" class="grid grid-cols-2 gap-x-2 mt-2"></div>
          </div>
        </div>
        <div id="summaryOther" class="p-3 bg-white rounded border mt-4">
          <strong>Additional Info:</strong>
          <div id="summaryOther_fields" class="grid grid-cols-2 gap-x-2 mt-2"></div>
        </div>
      </div>
    </div>
  </div>

<script>
  let scans = {};

  const scansCount = 4;
  const fields = ["physical_activity", "nutrition", "environment", "psychological_wellbeing", "sleeping_regime"];
  const container = document.getElementById("scanContainer");

  // Build scan steps dynamically
  for (let step = 1; step <= scansCount; step++) {
    let inputsHTML = fields.map(f => `
      <div class="flex items-center mb-2">
        <label class="w-40 font-semibold capitalize">
          ${f.replace(/_/g, " ")} :
        </label>
        <input type="text" 
              name="scan${step}_${f}" 
              class="flex-1 border rounded p-2" />
      </div>
    `).join("");

    let navHTML = "";
    if (step > 1) {
      navHTML += `<button type="button" onclick="prevStep(${step-1})"
                    class="bg-gray-500 text-white px-4 py-2 rounded">Back</button>`;
    }
    if (step < scansCount) {
      navHTML += `<button type="button" onclick="nextStep(${step+1})"
                    class="bg-blue-500 text-white px-4 py-2 rounded">Next</button>`;
    }

    container.innerHTML += `
      <div id="scan${step}" class="scan-step ${step === 1 ? "" : "hidden"}">
        ${inputsHTML}
        <div class="flex justify-between mt-4">${navHTML}</div>
      </div>
    `;
  }

    function prevStep(step) {
        showStep(step);
    }

    function nextStep(step) {
    showStep(step);
    }


    function showStep(step) {
        document.querySelectorAll('.scan-step').forEach(el => el.classList.add('hidden'));
        document.getElementById('scan' + step).classList.remove('hidden');
        updateProgress(step);
    }

    function validateOtherInputs() {
        let valid = true;
        const otherInputs = document.querySelectorAll('#otherInputs input');

        otherInputs.forEach(input => {
        const value = input.value.trim();

        if (!value) {
            valid = false;
            input.classList.add('border-red-500');
        } else {
            input.classList.remove('border-red-500');

            // Range check for stress/energy levels
            if (input.name === "stress_level" || input.name === "energy_level") {
            const num = parseInt(value, 10);
            if (isNaN(num) || num < 1 || num > 10) {
                valid = false;
                input.classList.add('border-red-500');
            }
            }

            // Save into scans.other
            scans["other"] = scans["other"] || {};
            scans["other"][input.name] = value;
        }
    });

    if (!valid) {
      alert("Please fill in valid values for Additional Info (1–10).");
    }

    updateOtherSummary();
        return valid;
    }


    function updateSummary(step) {
    const fields = ["physical_activity", "nutrition", "environment", "psychological_wellbeing", "sleeping_regime"];
    const summaryFields = document.getElementById(`summary${step}_fields`);
    summaryFields.innerHTML = "";

    fields.forEach(f => {
        const value = scans[`scan${step}`]?.[`scan${step}_${f}`] || "";
        summaryFields.innerHTML += `
        <div class="text-left py-2 font-semibold capitalize">${f.replace(/_/g,' ')}</div>
        <div class="py-2">: ${value}</div>
        `;
    });
    }


    //progress
    function updateProgress(step) {
        for (let i = 1; i <= 4; i++) {
            const bar = document.getElementById('bar' + i);
            bar.classList.remove('text-blue-600','text-green-600','text-gray-400');

            if (i < step) {
            bar.classList.add('text-green-600');
            } else if (i === step) {
            bar.classList.add('text-blue-600');
            bar.innerHTML = `Scan ${i}`;
            } else {
            bar.classList.add('text-gray-400');
            bar.innerHTML = `Scan ${i}`;
            }
        }
    }

    // live summary
    document.addEventListener("DOMContentLoaded", () => {
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('input', () => {
                const match = input.name.match(/scan(\d+)_/);
                if (match) {
                const step = match[1];
                scans[`scan${step}`] = scans[`scan${step}`] || {};
                scans[`scan${step}`][input.name] = input.value;
                updateSummary(step);
                } else {
                // handle other inputs
                scans["other"] = scans["other"] || {};
                scans["other"][input.name] = input.value;
                updateOtherSummary();
                }
            });
        });
    });

    function updateOtherSummary() {
        const summaryFields = document.getElementById("summaryOther_fields");
        summaryFields.innerHTML = "";

        for (const [name, value] of Object.entries(scans["other"] || {})) {
            summaryFields.innerHTML += `
                <div class="text-left py-2 font-semibold capitalize">${name.replace('_',' ')}</div>
                <div class="py-2">: ${value}</div>
            `;
        }
    }

    // add hidden inputs
    document.getElementById('scanForm').addEventListener('submit', function() {
        this.querySelectorAll('input[type="hidden"]').forEach(el => el.remove());
        for (const [scanKey, fields] of Object.entries(scans)) {
        for (const [name, value] of Object.entries(fields)) {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = name;
            hidden.value = value;
            this.appendChild(hidden);
        }
        }
    });
</script>
</body>
</html>
