<!DOCTYPE html>
<html>
<head>
    <title>QR Code Scanner</title>

    <script src="https://unpkg.com/html5-qrcode"></script>

    <style>
        body{
            text-align:center;
            font-family:Arial;
        }

        #reader{
            width:300px;
            margin:auto;
        }
    </style>
</head>

<body>

<h2>📷 QR Code Scanner</h2>

<div id="reader"></div>

<h3>Result:</h3>
<p id="result">Waiting for scan...</p>

<script>
function onScanSuccess(decodedText) {
    document.getElementById("result").innerText = decodedText;

    // OPTIONAL: send to scan.php automatically
    // window.location.href = "scan.php?data=" + decodedText;
}

function onScanError(error) {
    // ignore errors
}

let scanner = new Html5QrcodeScanner(
    "reader",
    { fps: 10, qrbox: 250 }
);

scanner.render(onScanSuccess);
</script>

</body>
</html>