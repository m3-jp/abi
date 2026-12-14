<style>
    body { max-width: 42rem; margin: 2.5rem auto; padding: 0 1rem; color: #172c28; font: 1.1rem/1.55 system-ui, sans-serif; }
    .site-header { display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #c8d3cd; }
    .site-brand { display: inline-flex; align-items: center; gap: .5rem; color: inherit; font-weight: 700; text-decoration: none; }
    .site-brand img { border-radius: .5rem; }
    .site-header nav { display: flex; gap: .85rem; }
    .site-header a[aria-current="page"] { font-weight: 700; }
    .site-header button { margin-inline-start: auto; font: inherit; cursor: pointer; }
    .site-details { flex-basis: 100%; margin: 0; }
</style>

<script>
    const button = document.querySelector('[aria-controls="abi-details"]');
    const details = document.getElementById('abi-details');
    button.addEventListener('click', () => {
        details.hidden = !details.hidden;
        button.setAttribute('aria-expanded', String(!details.hidden));
    });
</script>

<header class="site-header">
    <a class="site-brand" href="{{ rootUrl }}">
        <img src="{{ rootUrl }}images/abi-mark.png" alt="" width="36" height="36">
        <span>Abi</span>
    </a>
    <nav aria-label="Main navigation">
        <a href="{{ rootUrl }}"{% if route == '/' %} aria-current="page"{% endif %}>Home</a>
        <a href="{{ rootUrl }}about/"{% if route == '/about/' %} aria-current="page"{% endif %}>About</a>
    </nav>
    <button type="button" aria-controls="abi-details" aria-expanded="false">About this demo</button>
    <p class="site-details" id="abi-details" hidden>Assemble. Bundle. Integrate.</p>
</header>
