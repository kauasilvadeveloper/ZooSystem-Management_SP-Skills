<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">
    @vite([ "resources/css/reset.css","resources/css/app.css", "resources/js/app.js"])
    <title> {{env("app_name")}} </title>
</head>
<body>
@if (session('success'))
    <div role="alert" class="success-alert" id="alert">
        <span class="font-medium">{{ session('success') }}</span>
        <button onclick="closeAlert()"> &#10005; </button>
    </div>

    <script>
        function closeAlert() {
            document.getElementById("alert").style.display = "none"
        }
    </script>
@endif

@yield("content")

</body>
</html>
