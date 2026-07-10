document.querySelectorAll('.cliente-tab-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.cliente-tab-btn').forEach(function (b) {
            b.classList.remove('active', 'border-primary', 'text-primary');
            b.classList.add('border-transparent', 'text-gray-500');
            b.setAttribute('aria-selected', 'false');
        });
        btn.classList.add('active', 'border-primary', 'text-primary');
        btn.classList.remove('border-transparent', 'text-gray-500');
        btn.setAttribute('aria-selected', 'true');

        document.querySelectorAll('.cliente-tab-panel').forEach(function (panel) {
            panel.classList.toggle('hidden', panel.dataset.tabPanel !== btn.dataset.tab);
        });
    });
});
