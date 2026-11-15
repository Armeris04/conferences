<!DOCTYPE HTML>
<html>
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <div class="container">
        <h1 id = "title">Colors Grad</h1>

        <div class="form-group">
            <label class="form-label" for="text">Colors Grad</label>
            <input
                class="form-input"
                type="text"
                id="text"
                name="text"
            >
        </div>

        <button class="btn btn-primary">
            Generate
        </button>
    </div>

</body>

</html>