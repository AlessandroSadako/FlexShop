<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        body {
            background-color: #f9f9f9;
            font-family: 'Heebo', sans-serif;
        }

        .flexdiv {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .title {
            text-align: center;
        }

        .no-dec {
            list-style: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-left: 0;
            margin-right: 0;
            padding-left: 0;
            padding-right: 0;
        }

        .btn {
            display: inline-block;
            font-weight: 400;
            line-height: 1.5;
            text-align: center;
            text-decoration: none;
            vertical-align: middle;
            cursor: pointer;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
            border: 1px solid black;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            border-radius: 0.375rem;
            transition: color 0.15s ease-in-out,
                background-color 0.15s ease-in-out,
                border-color 0.15s ease-in-out,
                box-shadow 0.15s ease-in-out;
        }

        .btn-success {
            color: #fff;
            background-color: #198754;
            border-color: #198754;
        }

        .btn-success:hover {
            color: #fff;
            background-color: #157347;
            border-color: #146c43;
        }
    </style>
</head>

<body>
    <div class="flexdiv">
        <h3 class="title">{{ __('ui.reviewerDetails') }}:</h3>
        <ul class="no-dec">
            <li>{{ __('ui.Name') }}: {{ $name }}</li>
            <li>{{ __('ui.Description') }}: {{ $body }}</li>
            <hr>
            <li>{{ __('ui.Username') }}: {{ $user->name }} </li>
            <li>Email: {{ $user->email }}</li>
        </ul>
        <a class="btn btn-success" href="{{ route('revisor.make', compact('user')) }}">{{ __('ui.makeReviewer') }}</a>
    </div>
</body>

</html>
