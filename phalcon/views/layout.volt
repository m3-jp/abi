<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ title }}</title>
</head>
<body>
    {% include 'header.volt' %}
    <main>
        <h1>{{ title }}</h1>
        {% block content %}{% endblock %}
    </main>
</body>
</html>
