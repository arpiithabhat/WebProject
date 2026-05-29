<?php
$conn = new mysqli("localhost","root","","lordshield");
?>

<!DOCTYPE html>
<html>
<head>
    <title>History</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            margin-top: 30px;
            background: #111827;
            color: white;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #1e3a8a;
        }

        th {
            background: #0f2a5a;
        }

        .safe { color: #22c55e; font-weight: bold; }
        .suspicious { color: #f59e0b; font-weight: bold; }
        .fraud { color: #ef4444; font-weight: bold; }
    </style>
</head>

<body>

<div class="header">
    <h1>📜 History</h1>
    <p>Scan & Transaction Records</p>
</div>

<!-- SCAN HISTORY -->
<h2 style="text-align:center; margin-top:20px;">🔍 Scan History</h2>

<table>
<tr>
    <th>ID</th>
    <th>URL</th>
    <th>Score</th>
    <th>Result</th>
    <th>Time</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM scans ORDER BY id DESC");

while($row = $result->fetch_assoc()) {

    $class = strtolower($row['result']);

    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['url']}</td>
        <td>{$row['score']}</td>
        <td class='$class'>{$row['result']}</td>
        <td>{$row['created_at']}</td>
    </tr>";
}
?>

</table>

<br><br>

<!-- TRANSACTION HISTORY -->
<h2 style="text-align:center;">💳 Transaction History</h2>

<table>
<tr>
    <th>ID</th>
    <th>Sender</th>
    <th>Receiver</th>
    <th>Amount</th>
    <th>Score</th>
    <th>Result</th>
    <th>Time</th>
</tr>

<?php
$result2 = $conn->query("SELECT * FROM transactions ORDER BY id DESC");

while($row = $result2->fetch_assoc()) {

    $class = strtolower($row['result']);

    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['sender']}</td>
        <td>{$row['receiver']}</td>
        <td>{$row['amount']}</td>
        <td>{$row['score']}</td>
        <td class='$class'>{$row['result']}</td>
        <td>{$row['created_at']}</td>
    </tr>";
}
?>

</table>

<br><br>

<div style="text-align:center;">
    <a href="index.php">
        <button class="btn-blue">⬅ Back to Dashboard</button>
    </a>
</div>

</body>
</html>