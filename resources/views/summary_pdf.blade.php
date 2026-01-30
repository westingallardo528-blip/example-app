<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Summary</title>
  <style>
    body { font-family: DejaVu Sans, Arial, sans-serif; color: #222; }
    .header { text-align: center; margin-bottom: 20px; }
    .row { margin-bottom: 8px; }
    .label { display:inline-block; width: 150px; font-weight: bold; }
  </style>
</head>
<body>
  <div class="header">
    <h2>Scan Summary</h2>
  </div>

  <div class="content">
    <div class="row"><span class="label">Name:</span> {{ $scan->name }}</div>
    <div class="row"><span class="label">Date of Birth:</span> {{ \Carbon\Carbon::parse($scan->dob)->format('F j, Y') }}</div>
    <div class="row"><span class="label">Date of Test:</span> {{ \Carbon\Carbon::parse($scan->dot)->format('F j, Y') }}</div>
    <div class="row"><span class="label">Scan Number:</span> {{ $scan->scan_number }}</div>
    <hr>
    <div class="row"><span class="label">Physical Activity:</span> {{ $scan->physical_activity }}</div>
    <div class="row"><span class="label">Nutrition:</span> {{ $scan->nutrition }}</div>
    <div class="row"><span class="label">Environment:</span> {{ $scan->enviroment }}</div>
    <div class="row"><span class="label">Psychological:</span> {{ $scan->psychological_wellbeing }}</div>
    <div class="row"><span class="label">Sleeping Regime:</span> {{ $scan->sleeping_regime }}</div>
  </div>
</body>
</html>
