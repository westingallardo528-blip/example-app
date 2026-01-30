<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Printable Summary</title>
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; color:#111; margin: 20px; }
    .container { max-width: 800px; margin: 0 auto; }
    h1 { text-align: center; margin-bottom: 8px; }
    .meta { text-align: center; color: #444; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { text-align: left; padding: 8px 6px; border-bottom: 1px solid #e6e6e6; }
    th { width: 35%; color: #333; font-weight: 600; }
    .section-title { margin-top: 18px; font-weight: 700; }
    @media print {
      body { margin: 0; }
      .no-print { display: none; }
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Scan Summary</h1>
    <div class="meta">Generated: {{ \Carbon\Carbon::now()->format('F j, Y, g:i A') }}</div>

    <table>
      <tr><th>Name</th><td>{{ $scan->name }}</td></tr>
      <tr><th>Date of Birth</th><td>{{ \Carbon\Carbon::parse($scan->dob)->format('F j, Y') }}</td></tr>
      <tr><th>Date of Test</th><td>{{ \Carbon\Carbon::parse($scan->dot)->format('F j, Y') }}</td></tr>
      <tr><th>Scan Number</th><td>{{ $scan->scan_number }}</td></tr>
    </table>

    <div class="section-title">Scores</div>
    <table>
      <tr><th>Physical Activity</th><td>{{ $scan->physical_activity }}</td></tr>
      <tr><th>Nutrition</th><td>{{ $scan->nutrition }}</td></tr>
      <tr><th>Environment</th><td>{{ $scan->enviroment }}</td></tr>
      <tr><th>Psychological</th><td>{{ $scan->psychological_wellbeing }}</td></tr>
      <tr><th>Sleeping Regime</th><td>{{ $scan->sleeping_regime }}</td></tr>
    </table>

    <div class="no-print" style="margin-top:18px; text-align:center;">
      <button onclick="window.print()" style="padding:8px 14px; background:#1f2937; color:#fff; border:none; border-radius:6px; cursor:pointer;">Print</button>
    </div>
  </div>

  <script>
    // Auto open print dialog when this page is opened in a new tab
    window.onload = function() {
      setTimeout(function(){ window.print(); }, 300);
    };
  </script>
</body>
</html>
