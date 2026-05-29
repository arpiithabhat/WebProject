<?php
$conn = new mysqli("localhost","root","","lordshield");

$resultText = "";
$score = 0;
$color = "";
$reason = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {

    // SAFELY GET VALUES
    $sender = $_POST['sender'] ?? '';
    $receiver = $_POST['receiver'] ?? '';
    $amount = $_POST['amount'] ?? 0;

    $score = 10;
    $reason = "";

    // RULE 1: High amount
    if($amount > 50000) {
        $score += 40;
        $reason .= "High amount. ";
    }

    // RULE 2: suspicious names
    if(stripos($receiver, "free") !== false || stripos($receiver, "gift") !== false) {
        $score += 30;
        $reason .= "Suspicious receiver. ";
    }

    // RULE 3: missing data
    if(empty($sender) || empty($receiver) || empty($amount)) {
        $score += 20;
        $reason .= "Missing details. ";
    }

    // RESULT
    if($score >= 70) {
        $resultText = "FRAUD";
        $color = "red";
    } elseif($score >= 40) {
        $resultText = "SUSPICIOUS";
        $color = "orange";
    } else {
        $resultText = "SAFE";
        $color = "green";
        $reason = "Normal transaction";
    }

    // SAVE TO DATABASE (SAFE)
    $stmt = $conn->prepare("INSERT INTO transactions (sender, receiver, amount, score, result)
                            VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssis", $sender, $receiver, $amount, $score, $resultText);
    $stmt->execute();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaction Checker</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="header">
    <h1>💳 Transaction Checker</h1>
</div>

<div style="text-align:center; margin-top:30px;">

<form method="POST">

    <input type="text" name="sender" placeholder="Sender Name" required><br><br>

    <input type="text" name="receiver" placeholder="Receiver Name" required><br><br>

    <input type="number" name="amount" placeholder="Amount" required><br><br>

    <button type="submit" class="btn-blue">Check Transaction</button>

</form>

<?php if($resultText != "") { ?>

    <div style="margin-top:30px; padding:20px; display:inline-block; background:#111827; border-radius:10px;">

        <h2 style="color:<?php echo $color; ?>">
            <?php echo $resultText; ?>
        </h2>

        <p><b>Sender:</b> <?php echo $sender; ?></p>
        <p><b>Receiver:</b> <?php echo $receiver; ?></p>
        <p><b>Amount:</b> <?php echo $amount; ?></p>

        <p><b>Risk Score:</b> <?php echo $score; ?></p>
        <p><b>Reason:</b> <?php echo $reason; ?></p>

    </div>

    <br><br>

    <a href="index.php">
        <button class="btn-blue">⬅ Back to Dashboard</button>
    </a>

<?php } ?>

</div>

</body>
</html>