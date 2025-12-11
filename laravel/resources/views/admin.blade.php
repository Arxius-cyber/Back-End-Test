<!DOCTYPE html>
<html>
<head>
    <title>Admin Antrian</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #fafafa;
        }
        .container {
            max-width: 550px;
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
            background: #2196F3;
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            font-size: 40px;
            margin-bottom: 20px;
        }
        button {
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            margin: 5px;
            border-radius: 5px;
            font-size: 15px;
        }
        .next {
            background: #4CAF50;
            color: white;
        }
        .prev {
            background: #f44336;
            color: white;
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
            border-left: 5px solid #2196F3;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="title">📌 Admin Panel Antrian</div>

    <div class="current-number" id="currentNumber">
        Memuat...
    </div>

    <div style="text-align:center;">
        <form method="POST" action="/admin/prev" style="display:inline;">
            @csrf
            <button class="prev">⬅️ Sebelumnya</button>
        </form>

        <form method="POST" action="/admin/next" style="display:inline;">
            @csrf
            <button class="next">➡️ Selanjutnya</button>
        </form>
    </div>

    <br>

    <div class="list">
        <h3>Antrian Menunggu:</h3>
        <div id="queueList">Memuat...</div>
    </div>

</div>

<script>
    function loadQueue() {
        fetch('/get-antrian')
            .then(response => response.json())
            .then(data => {
                document.getElementById('currentNumber').innerHTML = data.current ?? "-";

                let list = "";
                data.list.forEach(item => {
                    list += `<div class="item">Nomor: ${item.nomor}</div>`;
                });

                document.getElementById('queueList').innerHTML = list;
            });
    }

    loadQueue();
    setInterval(loadQueue, 2000);
</script>

</body>
</html>
