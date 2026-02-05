<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Scan Summary</title>
  <style>
    body { font-family: DejaVu Sans, Arial, sans-serif; color: #222; margin: 40px; }
    .header { text-align: center; margin-bottom: 30px; }
    .header h2 { font-size: 22px; margin: 0; }
    .section { margin-bottom: 20px; }
    .row { display: flex; margin-bottom: 6px; }
    .label { width: 180px; font-weight: bold; color: #444; }
    .value { flex: 1; }
    hr { border: none; border-top: 1px solid #ccc; margin: 15px 0; }
    .scan-block { border: 1px solid #ddd; border-radius: 6px; padding: 12px; margin-bottom: 15px; }
    .scan-block h3 { margin: 0 0 10px; font-size: 16px; color: #333; }
  </style>
</head>
<body>
  <div class="header">
    <h2>Scan Summary</h2>
  </div>

  <div class="section">
    <div class="row"><span class="label">Name:</span><span class="value">{{ $scan->name }}</span></div>
    <div class="row"><span class="label">Date of Birth:</span><span class="value">{{ \Carbon\Carbon::parse($scan->dob)->format('F j, Y') }}</span></div>
    <div class="row"><span class="label">Date of Test:</span><span class="value">{{ \Carbon\Carbon::parse($scan->dot)->format('F j, Y') }}</span></div>
    <div class="row"><span class="label">Scan Number:</span><span class="value">{{ $scan->scan_number }}</span></div>
  </div>

  <hr>

  <div class="scan-block">
    <h3>Results</h3>
    <div class="row"><span class="label">Physical Activity:</span><span class="value">{{ $scan->physical_activity }}</span></div>
    <div class="row"><span class="label">Nutrition:</span><span class="value">{{ $scan->nutrition }}</span></div>
    <div class="row"><span class="label">Environment:</span><span class="value">{{ $scan->enviroment }}</span></div>
    <div class="row"><span class="label">Psychological:</span><span class="value">{{ $scan->psychological_wellbeing }}</span></div>
    <div class="row"><span class="label">Sleeping Regime:</span><span class="value">{{ $scan->sleeping_regime }}</span></div>
  </div>
</body>
</html>
