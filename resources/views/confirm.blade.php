<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Confirmed</title>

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
            margin-top: 60px;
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
            text-align: center;
        }

        p {
            font-size: 28px;
            margin-top: 10px;
            margin-bottom: 30px;
        }

        .btn {
            width: 90%;
            max-width: 700px;
            padding: 16px;
            font-size: 26px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            background-color: #e6e6e6;
            color: black;
        }

        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

    <h1>Thank you!</h1>

    <div class="box">
        <p>Your booking has been confirmed.</p>

        <form method="GET" action="/">
            <button class="btn" type="submit">Back to Home</button>
        </form>
    </div>

</body>
</html>
