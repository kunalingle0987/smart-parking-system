<script>
let scanned = false;

function onScanSuccess(decodedText) {
    if(scanned) return;
    scanned = true;

    document.getElementById("result").innerHTML = "Processing: " + decodedText;

    // Redirect to the new unified processor
    setTimeout(() => {
        window.location.href = "process_qr.php?qr=" + encodeURIComponent(decodedText);
    }, 1000);
}

// START SCANNER 
const html5QrCode = new Html5Qrcode("reader");

Html5Qrcode.getCameras().then(devices => {
    if (devices && devices.length) {
        html5QrCode.start(
            devices[0].id,
            { fps: 10, qrbox: 250 },
            onScanSuccess
        );
    }
});
</script>
