<link rel="manifest" href="{{ asset('manifest.json') }}">
<meta name="theme-color" content="#08784e">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="B Money">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icons/b-money-192.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('icons/b-money-180.png') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous" defer></script>
<script>
    window.addEventListener('load', () => {
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/service-worker.js', { scope: '/' }).catch(() => {});
        }
    });

    window.addEventListener('beforeinstallprompt', (event) => {
        event.preventDefault();
        window.bMoneyInstallPrompt = event;
        document.querySelectorAll('[data-install-bmoney]').forEach((button) => { button.hidden = false; });
    });

    document.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-install-bmoney]');
        if (!button) return;
        if (!window.bMoneyInstallPrompt) return;

        window.bMoneyInstallPrompt.prompt();
        await window.bMoneyInstallPrompt.userChoice;
        window.bMoneyInstallPrompt = null;
        button.hidden = true;
    });
</script>
