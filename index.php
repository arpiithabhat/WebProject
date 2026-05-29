<?php
session_start();
$conn = new mysqli("localhost","root","","lordshield");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

// 📊 STATS
$total = $conn->query("SELECT COUNT(*) as c FROM scans")->fetch_assoc()['c'] ?? 0;
$safe = $conn->query("SELECT COUNT(*) as c FROM scans WHERE result='SAFE'")->fetch_assoc()['c'] ?? 0;
$suspicious = $conn->query("SELECT COUNT(*) as c FROM scans WHERE result='SUSPICIOUS'")->fetch_assoc()['c'] ?? 0;
$fraud = $conn->query("SELECT COUNT(*) as c FROM scans WHERE result='FRAUD'")->fetch_assoc()['c'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>LordShield Dashboard</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script src="https://unpkg.com/html5-qrcode"></script>

    <style>
        .container{
            display:flex;
            justify-content:center;
            gap:15px;
            flex-wrap:wrap;
            margin-top:20px;
        }

        .card{
            width:150px;
            padding:15px;
            border-radius:12px;
            text-align:center;
            color:white;
        }

        .blue{background:#2563eb;}
        .green{background:#22c55e;}
        .orange{background:#f59e0b;}
        .red{background:#ef4444;}

        #reader{
            width:250px;
            margin:auto;
            margin-top:20px;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <h1>🛡️ LordShield Dashboard</h1>
    <p>AI Fraud Detection System</p>
</div>

<!-- LOGOUT -->
<div style="position:absolute; top:15px; right:20px;">
    <a href="logout.php">
        <button style="background:red;color:white;padding:8px;border:none;border-radius:6px;">
            Logout
        </button>
    </a>
</div>

<!-- 📊 STATS -->
<div class="container">

    <div class="card blue">
        <h2><?php echo $total; ?></h2>
        <p>Total</p>
    </div>

    <div class="card green">
        <h2><?php echo $safe; ?></h2>
        <p>Safe</p>
    </div>

    <div class="card orange">
        <h2><?php echo $suspicious; ?></h2>
        <p>Suspicious</p>
    </div>

    <div class="card red">
        <h2><?php echo $fraud; ?></h2>
        <p>Fraud</p>
    </div>

</div>

<!-- BUTTONS -->
<div style="text-align:center;margin-top:20px;">

    <a href="scan.php"><button>🔍 Scan</button></a>

    <a href="transaction.php"><button>💳 Transaction</button></a>

    <a href="history.php"><button>📜 History</button></a>

    <a href="clear_history.php"><button style="background:red;color:white;">🗑 Clear</button></a>

</div>

<hr>

<!-- 📷 QR SCANNER INSIDE DASHBOARD -->
<h2 style="text-align:center;">📷 QR Code Scanner</h2>

<div id="reader"></div>

<h3 style="text-align:center;">Result:</h3>
<p id="result" style="text-align:center;">Waiting for scan...</p>

<script>
function onScanSuccess(decodedText) {

    document.getElementById("result").innerText = decodedText;

    // OPTIONAL: send to fraud scanner automatically
    // window.location.href = "scan.php?input=" + decodedText;
}

let scanner = new Html5QrcodeScanner(
    "reader",
    { fps: 10, qrbox: 250 }
);

scanner.render(onScanSuccess);
</script>

</body>
</html>