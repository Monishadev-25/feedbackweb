<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Feedback</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

    <h2>Feedback Form</h2>

    <script>
        window.APP_BASE_URL = "{{ config('app.url') }}";
        console.log('window.APP_BASE_URL');
    </script>
    <script src="http://localhost/projectwp/public/embed-feedback-form.js" defer></script>
    <div class="custom-feedback-form" data-form-id="abc123"></div>
    

</body>
</html>
