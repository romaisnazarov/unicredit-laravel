<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="favicon.svg" />
    <title>Список страниц</title>
    <style>
        .body-list-pages {
            padding: 20px;
        }

        .h1 {
            font-size: 26px;
            margin-bottom: 20px;
            color: #000000;
        }

        .link {
            font-size: 16px;
            line-height: 1.3;
            text-decoration: none;
            color: #000000;
        }

        .link:hover {
            color: #00000080;
        }
    </style>
</head>
<body class="body-list-pages">
<h1 class="h1">Страницы сайта:</h1>

@foreach($links as $link => $title)
    <a class="link" href="{{ $domain . $link }}" target="_blank" title="{{ $title }}" accesskey="{{ $loop->iteration }}">
        {{ $loop->iteration }}. {{ $title }} ({{ $link }})
    </a>
    <br>
@endforeach

</body>
</html>
