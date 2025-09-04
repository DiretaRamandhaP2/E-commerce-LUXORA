<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ env('APP_NAME') }}</title>
    <link rel="stylesheet" href="{{ asset('asset/css/main.css') }}">
</head>

<body>
    @include('layout.header.main')
    @include('pages.home.main')
</body>
@include('asset.js.master')
</html>
