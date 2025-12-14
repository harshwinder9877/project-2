<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Booking</title>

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

        .row {
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-size: 26px;
            margin-bottom: 8px;
        }

        select,
        input[type="date"] {
            width: 100%;
            padding: 14px;
            font-size: 24px;
            border-radius: 5px;
            border: none;
        }

        button {
            width: 100%;
            padding: 16px;
            font-size: 26px;
            background-color: black;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

    <h1>Booking</h1>

    <div class="box">
        <form method="GET" action="/results">

            <div class="row">
                <label for="state">State</label>
                <select name="state_id" id="state" required>
                    <option value="">Select a state</option>

                    @foreach($states as $state)
                        <option value="{{ $state->id }}">
                            {{ $state->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <label for="checkin">Check-in</label>
                <input
                    type="date"
                    name="check_in"
                    id="checkin"
                    min="{{ date('Y-m-d') }}"
                    required
                >
            </div>

            <div class="row">
                <label for="checkout">Check-out</label>
                <input
                    type="date"
                    name="check_out"
                    id="checkout"
                    min="{{ date('Y-m-d') }}"
                    required
                >
            </div>

            <button type="submit">Search</button>

        </form>
    </div>

</body>
</html>
