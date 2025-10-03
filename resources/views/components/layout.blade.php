<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Roshan Hub</title>
    @vite(["resources/css/app.css","resources/js/app.js"]);
    <link rel="stylesheet" href="{{asset("frontend/index.css")}}">
    <link rel="stylesheet" href="{{asset("fontawesome/css/all.min.css")}}">
    <style>
        .container{
            width: 86%;
            margin: auto;
        }
    </style>
</head>
<body>
    <div id="fb-root"></div>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v23.0&appId=APP_ID"></script>
    <x-header_layout/>
<main>{{$slot}}</main>
<footer></footer>
</body>
</html>

