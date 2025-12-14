<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Results</title>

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
            margin-bottom: 10px;
        }

        .small {
            width: 90%;
            max-width: 900px;
            margin: 0 auto 18px;
            text-align: center;
            font-size: 18px;
            opacity: 0.9;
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
        input[type="number"] {
            width: 100%;
            padding: 14px;
            font-size: 24px;
            border-radius: 5px;
            border: none;
        }

        .btn {
            width: 100%;
            padding: 16px;
            font-size: 26px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 18px;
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

        .errors {
            background: #3a0f0f;
            border: 1px solid #7a1f1f;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 18px;
        }

        .card {
            margin-top: 25px;
            padding: 18px;
            border: 1px solid #2b2b2b;
            border-radius: 5px;
            background: #101010;
        }

        .card h3 {
            margin: 0 0 10px;
            font-size: 26px;
        }

        .card p {
            margin: 6px 0;
            font-size: 18px;
            opacity: 0.95;
        }

        .book-btn {
            margin-top: 12px;
            width: 100%;
            padding: 14px;
            font-size: 22px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            background: #e6e6e6;
            color: #000;
        }

        .book-btn:hover {
            opacity: 0.9;
        }

        .no-results {
            text-align: center;
            margin-top: 25px;
            font-size: 26px;
        }
    </style>
</head>
<body>

    <h1>Booking</h1>

    <div class="small">
        Selected Dates: <b>{{ $check_in }}</b> to <b>{{ $check_out }}</b>
    </div>

    <div class="box">

        @if ($errors->any())
            <div class="errors">
                @foreach ($errors->all() as $e)
                    <div>{{ $e }}</div>
                @endforeach
            </div>
        @endif

        <!-- back button -->
        <form method="GET" action="/">
            <button class="btn btn-light" type="submit">Change State or Dates</button>
        </form>

        <!-- search form -->
        <form method="GET" action="/results">

            <!-- keep values from home page -->
            <input type="hidden" name="state_id" value="{{ $state_id }}">
            <input type="hidden" name="check_in" value="{{ $check_in }}">
            <input type="hidden" name="check_out" value="{{ $check_out }}">

            <div class="row">
                <label for="city">City</label>
                <select name="city_id" id="city" required>
                    <option value="">Select a city</option>

                    @foreach($cities as $c)
                        <option value="{{ $c->id }}"
                            @if(request('city_id') == $c->id) selected @endif>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <label for="rooms">Rooms</label>
                <input type="number" name="rooms" id="rooms" min="1" value="{{ $rooms }}" required>
            </div>

            <div class="row">
                <label for="guests">Guests</label>
                <input type="number" name="guests" id="guests" min="1" value="{{ $guests }}" required>
            </div>

            <button class="btn btn-dark" type="submit" name="do_search" value="1">Search</button>
        </form>

        <!-- results -->
        @if($searched)

            @if($places->count() == 0)
                <div class="no-results">no results</div>
            @else

                @foreach($places as $p)
                    <div class="card">
                        <h3>{{ $p->name }}</h3>
                        <p><b>Rooms:</b> {{ $p->number_rooms }}</p>
                        <p><b>Max Guests:</b> {{ $p->max_guest }}</p>
                        <p><b>Price / Night:</b> {{ $p->price_by_night }}</p>

                        <!-- book button -->
                        <form method="GET" action="/book">
                            <input type="hidden" name="place_id" value="{{ $p->id }}">
                            <input type="hidden" name="check_in" value="{{ $check_in }}">
                            <input type="hidden" name="check_out" value="{{ $check_out }}">
                            <button class="book-btn" type="submit">Book</button>
                        </form>
                    </div>
                @endforeach

            @endif

        @endif

    </div>

</body>
</html>
