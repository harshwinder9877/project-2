<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmation</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background-color: #1b1b1b;
            color: white;
        }

        h1 {
            text-align: center;
            font-size: 80px;
            margin-top: 40px;
            margin-bottom: 20px;
        }

        .box {
            background-color: #151515;
            width: 90%;
            max-width: 900px;
            margin: auto;
            padding: 30px;
            border-radius: 5px;
            border: 1px solid #2b2b2b;
        }

        .info {
            width: 90%;
            max-width: 700px;
            margin: 0 auto;
            font-size: 28px;
            line-height: 1.6;
        }

        .btn {
            width: 90%;
            max-width: 700px;
            display: block;
            margin: 20px auto 0;
            padding: 16px;
            font-size: 26px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-dark {
            background-color: black;
            color: white;
        }

        .btn-light {
            background-color: #e6e6e6;
            color: black;
        }

        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

    <h1>Booking</h1>

    <div class="box">

        <div class="info">
            <div><b>Check-in:</b> {{ $check_in }}</div>
            <div><b>Check-out:</b> {{ $check_out }}</div>
            <div><b>Nights:</b> {{ $nights }}</div>

            <br>

            <div>
                <b>Owner:</b>
                {{ $place->first_name }} {{ $place->last_name }}
            </div>
        </div>

        <!-- back to home -->
        <form method="GET" action="/">
            <button class="btn btn-light" type="submit">Back to Home</button>
        </form>

        <!-- confirm -->
        <form method="POST" action="/confirm">
            @csrf
            <button class="btn btn-dark" type="submit">Confirm</button>
        </form>

    </div>

</body>
</html>
