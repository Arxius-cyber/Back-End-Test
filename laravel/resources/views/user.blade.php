<!DOCTYPE html>
<html>
<head>
    <title>Informasi Antrian</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f1f1f1;
        }
        .container {
            max-width: 450px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }
        .title {
            text-align: center;
            font-size: 25px;
            margin-bottom: 20px;
        }
        .current-number {
            background: #4CAF50;
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            font-size: 40px;
            margin-bottom: 20px;
        }
        .list {
            background: #eee;
            padding: 15px;
            border-radius: 8px;
        }
        .item {
            background: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 8px;
            border-left: 5px solid #4CAF50;
        }
        .footer-text {
            margin-top: 18px;
            color: #777;
            font-size: 13px;
            text-align: center;
            opacity: 0.8;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="title">📢 Informasi Antrian</div>

    <div class="current-number" id="currentNumber">
        Memuat...
    </div>

    <div class="list">
        <h3>Daftar Menunggu:</h3>
        <div id="queueList">
            Memuat...
        </div>
    </div>
</div>

<div class="footer-text">
        © 2025 Sistem Antrian — Dibuat oleh <strong>Taufiq Hidayat</strong>
    </div>

<script>
    function loadQueue() {
        fetch('/get-antrian')
            .then(response => response.json())
            .then(data => {
                document.getElementById('currentNumber').innerHTML = data.current ?? "-";

                let listHtml = "";
                data.list.forEach(item => {
                    listHtml += `<div class="item">Nomor: ${item.number}</div>`;
                });

                document.getElementById('queueList').innerHTML = listHtml;
            });
    }

    loadQueue();

    setInterval(loadQueue, 2000);
</script>

</body>
</html>
