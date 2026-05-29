<?php
session_start();
$conn = new mysqli("localhost","root","","lordshield");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$msg = "";
$result = "";
$fraudPercent = 0;
$safePercent = 0;
$suspiciousPercent = 0;

if(isset($_POST['scan'])) {

    $input = strtolower(trim($_POST['input']));

    $score = 0;

    // 🔴 FRAUD KEYWORDS
    $fraud_words = ["bank","login","password","otp","verify","account","update","secure"];
    foreach($fraud_words as $word){
        if(strpos($input,$word) !== false){
            $score += 30;
        }
    }

    // 🟡 SUSPICIOUS KEYWORDS
    $suspicious_words = ["click","free","gift","reward","urgent"];
    foreach($suspicious_words as $word){
        if(strpos($input,$word) !== false){
            $score += 15;
        }
    }

    // 🟢 SAFE BOOST
    if(strpos($input,"https") !== false){
        $score -= 10;
    }

    // 🎯 LIMIT SCORE 0–100
    if($score < 0) $score = 0;
    if($score > 100) $score = 100;

    // 📊 PERCENTAGE CALCULATION
    $fraudPercent = $score;
    $safePercent = 100 - $score;
    $suspiciousPercent = ($score >= 40 && $score <= 70) ? $score : (100 - $score);

    // 🎯 FINAL RESULT
    if($score <= 30){
        $result = "SAFE";
    }
    elseif($score <= 70){
        $result = "SUSPICIOUS";
    }
    else{
        $result = "FRAUD";
    }

    // 💾 SAVE
    $stmt = $conn->prepare("INSERT INTO scans(url, result) VALUES(?,?)");
    $stmt->bind_param("ss", $_POST['input'], $result);
    $stmt->execute();

    $msg = "Scan Completed!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fraud Scan</title>
</head>

<body>

<h2>🔍 AI Fraud Scanner</h2>

<form method="POST">

    <input type="text" name="input" placeholder="Enter URL or text" required>

    <button type="submit" name="scan">Scan</button>

</form>

<?php if($msg != "") { ?>

    <p style="color:green;"><?php echo $msg; ?></p>

    <h3>Result:
        <span style="color:
            <?php echo ($result=='SAFE')?'green':(($result=='FRAUD')?'red':'orange'); ?>">
            <?php echo $result; ?>
        </span>
    </h3>

    <hr>

    <p>🔥 Fraud Probability: <b><?php echo $fraudPercent; ?>%</b></p>
    <p>🟢 Safe Probability: <b><?php echo $safePercent; ?>%</b></p>
    <p>🟡 Suspicious Level: <b><?php echo $suspiciousPercent; ?>%</b></p>

<?php } ?>

</body>
</html>