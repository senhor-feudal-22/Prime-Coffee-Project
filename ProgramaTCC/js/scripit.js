// ele bota o • imutavel no HEC do registro do funcionario
const textarea = document.getElementById('HEC');

// Garante que sempre comece com •
function garantirBullet(el) {
    if (!el.value.startsWith("• ")) {
        el.value = "• " + el.value.replace(/^•\s*/, '');
    }
}

// Ao focar
textarea.addEventListener('focus', function () {
    if (this.value.trim() === "") {
        this.value = "• ";
    }
});

// Ao digitar
textarea.addEventListener('input', function () {
    garantirBullet(this);
});

// Impede apagar o • inicial
textarea.addEventListener('keydown', function(e) {
    const pos = this.selectionStart;

    // Bloqueia backspace no começo
    if ((e.key === 'Backspace' && pos <= 2)) {
        e.preventDefault();
    }

    // Bloqueia delete no começo
    if ((e.key === 'Delete' && pos < 2)) {
        e.preventDefault();
    }

    // Enter cria nova linha com bullet
    if (e.key === 'Enter') {
        e.preventDefault();
        const start = this.selectionStart;
        this.value = this.value.substring(0, start) + "\n• " + this.value.substring(this.selectionEnd);
        this.selectionStart = this.selectionEnd = start + 3;
    }
});