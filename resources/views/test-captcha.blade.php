<!DOCTYPE html>
<html>
<head>
    <title>Test Captcha</title>
</head>
<body>

    <h2>Test Captcha</h2>

    <img src="{{ captcha_src('flat') }}" alt="captcha">

    <form method="POST">
        @csrf
        <input type="text" name="captcha">
        <button type="submit">Submit</button>
    </form>

</body>
</html>
