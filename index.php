<?php
function fetchData($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);
    return json_decode($response, true);
}

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$baseUrl = $protocol . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . '/';

$sales = fetchData($baseUrl . "api_sales.php");
$langs = fetchData($baseUrl . "api_langs.php");
$budget = fetchData($baseUrl . "api_budget.php");
$devices = fetchData($baseUrl . "api_devices.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cloud Analytics Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.plot.ly/plotly-2.27.0.min.js"></script>

    <style>
        body { background-color: #f4f6f9; }
        .card { border: none; border-radius: 10px; }
        .chart-container { width: 100%; height: 350px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container">
            <span class="navbar-brand mb-0 h1">☁️ Cloud Analytics</span>
            <span class="text-light small">Developer: Vasyl Demchenko</span>
        </div>
    </nav>

    <div class="container">
        <div class="row mb-4">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div id="barSales" class="chart-container"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div id="barLangs" class="chart-container"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div id="pieBudget" class="chart-container"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div id="pieDevices" class="chart-container"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">USD & CHF Exchange Rates</h5>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-primary active" onclick="updateCurrencyChart(30, '30 Days', this)">30 Days</button>
                            <button type="button" class="btn btn-outline-primary" onclick="updateCurrencyChart(90, '90 Days', this)">90 Days</button>
                            <button type="button" class="btn btn-outline-primary" onclick="updateCurrencyChart(180, '180 Days', this)">180 Days</button>
                            <button type="button" class="btn btn-outline-primary" onclick="updateCurrencyChart(255, '255 Days', this)">255 Days</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="lineCurrencies" class="chart-container" style="height: 400px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const layoutConfig = {
            margin: { t: 50, b: 40, l: 40, r: 20 },
            autosize: true,
            font: { family: 'Arial, sans-serif' }
        };

        Plotly.newPlot('barSales', [{
            x: <?php echo json_encode(array_column($sales, 'label')); ?>,
            y: <?php echo json_encode(array_column($sales, 'value')); ?>,
            type: 'bar',
            marker: { color: '#0d6efd', opacity: 0.8 }
        }], { ...layoutConfig, title: 'Sales by Product' }, {responsive: true});

        Plotly.newPlot('barLangs', [{
            x: <?php echo json_encode(array_column($langs, 'label')); ?>,
            y: <?php echo json_encode(array_column($langs, 'value')); ?>,
            type: 'bar',
            marker: { color: '#198754', opacity: 0.8 }
        }], { ...layoutConfig, title: 'Programming Language Popularity' }, {responsive: true});

        Plotly.newPlot('pieBudget', [{
            labels: <?php echo json_encode(array_column($budget, 'label')); ?>,
            values: <?php echo json_encode(array_column($budget, 'value')); ?>,
            type: 'pie',
            hole: 0.4
        }], { ...layoutConfig, title: 'Budget Allocation' }, {responsive: true});

        Plotly.newPlot('pieDevices', [{
            labels: <?php echo json_encode(array_column($devices, 'label')); ?>,
            values: <?php echo json_encode(array_column($devices, 'value')); ?>,
            type: 'pie'
        }], { ...layoutConfig, title: 'User Device Distribution' }, {responsive: true});

        async function updateCurrencyChart(quotes, label, buttonElement = null) {
            if (buttonElement) {
                document.querySelectorAll('.btn-group .btn').forEach(btn => btn.classList.remove('active'));
                buttonElement.classList.add('active');
            }

            try {
                const [usdResponse, chfResponse] = await Promise.all([
                    fetch(`https://api.nbp.pl/api/exchangerates/rates/a/usd/last/${quotes}/?format=json`),
                    fetch(`https://api.nbp.pl/api/exchangerates/rates/a/chf/last/${quotes}/?format=json`)
                ]);

                const usdData = await usdResponse.json();
                const chfData = await chfResponse.json();

                const plotData = [
                    {
                        x: usdData.rates.map(r => r.effectiveDate),
                        y: usdData.rates.map(r => r.mid),
                        name: 'USD (USD/PLN)',
                        type: 'scatter',
                        mode: 'lines',
                        line: { color: '#dc3545', width: 2 }
                    },
                    {
                        x: chfData.rates.map(r => r.effectiveDate),
                        y: chfData.rates.map(r => r.mid),
                        name: 'CHF (CHF/PLN)',
                        type: 'scatter',
                        mode: 'lines',
                        line: { color: '#ffc107', width: 2 }
                    }
                ];

                Plotly.react('lineCurrencies', plotData, { 
                    ...layoutConfig, 
                    title: `Exchange Rates (${label})` 
                }, {responsive: true});

            } catch (error) {
                console.error("Error fetching currency data:", error);
                document.getElementById('lineCurrencies').innerHTML = "<p class='text-danger text-center mt-5'>Failed to load currency data.</p>";
            }
        }

        updateCurrencyChart(30, '30 Days');
    </script>
</body>
</html>