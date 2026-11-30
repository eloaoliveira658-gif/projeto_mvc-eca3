document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form[data-validate]');
    if (form) {
        form.addEventListener('submit', function (ev) {
            const email = form.querySelector('[name="email"]');
            if (email && email.value.indexOf('@') === -1) {
                ev.preventDefault();
                alert('Informe um e-mail válido.');
                email.focus();
            }
        });
    }

    const perfilToggle = document.getElementById('perfilToggle');
    const perfilDropdown = document.getElementById('perfilDropdown');
    if (perfilToggle && perfilDropdown) {
        perfilToggle.addEventListener('click', function (event) {
            event.stopPropagation();
            const aberto = perfilDropdown.classList.toggle('aberto');
            perfilToggle.setAttribute('aria-expanded', aberto ? 'true' : 'false');
        });
        document.addEventListener('click', function (event) {
            if (!perfilDropdown.contains(event.target) && !perfilToggle.contains(event.target)) {
                perfilDropdown.classList.remove('aberto');
                perfilToggle.setAttribute('aria-expanded', 'false');
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                perfilDropdown.classList.remove('aberto');
                perfilToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    const botaoTema = document.getElementById('tema');
    if (botaoTema) {
        const temaSalvo = localStorage.getItem('eca-tema');
        if (temaSalvo === 'escuro') document.body.classList.add('escuro');
        atualizarIconeTema();
        botaoTema.addEventListener('click', function () {
            document.body.classList.toggle('escuro');
            localStorage.setItem('eca-tema', document.body.classList.contains('escuro') ? 'escuro' : 'claro');
            atualizarIconeTema();
        });
    }

    function atualizarIconeTema() {
        if (!botaoTema) return;
        const icone = botaoTema.querySelector('i');
        if (icone) icone.className = document.body.classList.contains('escuro') ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    }
});
