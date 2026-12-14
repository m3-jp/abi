<script>
    document.querySelectorAll('.hello button').forEach((button) => {
        button.addEventListener('click', () => {
            button.nextElementSibling.hidden = !button.nextElementSibling.hidden;
        });
    });
</script>

<style>
    .hello { padding: 1rem; border: 1px solid #bbb; border-radius: 0.5rem; }
    .hello button { font: inherit; cursor: pointer; }
</style>

<section class="hello">
    <p>Rendered with Laravel 13 and Blade.</p>
    <button type="button">Toggle greeting</button>
    <p hidden>Hello from JavaScript!</p>
</section>
