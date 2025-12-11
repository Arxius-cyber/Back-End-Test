<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        h2 {
            margin-bottom: 0;
        }

        .current-number {
            font-size: 48px;
            font-weight: bold;
            color: #2b59c3;
            text-align: center;
            margin: 20px 0;
        }

        button {
            padding: 12px 25px;
            background: #2b59c3;
            color: white;
            border: none;
            border-radius: 8px;
            margin: 5px;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #1e3e8c;
        }

        .btn-red {
            background: #c32b2b;
        }

        .btn-red:hover {
            background: #8c1e1e;
        }

        ul {
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            list-style: none;
            margin-top: 15px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.05);
        }

        li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
            font-size: 16px;
        }

        li:last-child {
            border-bottom: none;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="card">
        <h2>Nomor Sedang Dipanggil</h2>

        <div class="current-number">
            {{ $current ? $current->number : '-' }}
        </div>

        <div class="text-center">
            <form action="/admin/prev" method="POST" style="display:inline;">
                @csrf
                <button class="btn-red">Prev</button>
            </form>

            <form action="/admin/next" method="POST" style="display:inline;">
                @csrf
                <button>Next</button>
            </form>
        </div>
    </div>

    <div class="card">
        <h2>Daftar Antrian</h2>

        <ul>
            @forelse ($list as $row)
                <li>{{ $row->number }} - {{ $row->status }}</li>
            @empty
                <li>Tidak ada antrian</li>
            @endforelse
        </ul>
    </div>

</div>

</body>
</html>
