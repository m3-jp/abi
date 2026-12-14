{% extends 'layout.volt' %}

{% block content %}
    {% include 'hello.volt' %}
    <p><a href="{{ rootUrl }}about/">Read about Abi</a></p>
{% endblock %}
