// Header Scroll Effect
window.addEventListener('scroll', () => {
    const header = document.getElementById('main-header');
    if (window.scrollY > 24) {
        header.classList.add('site-header--scrolled');
    } else {
        header.classList.remove('site-header--scrolled');
    }
});

// Mobile Menu Toggle
function toggleMobileMenu() {
    const nav = document.getElementById('nav-menu');
    const icon = document.getElementById('menu-icon');
    nav.classList.toggle('desktop-nav--open');
    if (nav.classList.contains('desktop-nav--open')) {
        icon.classList.replace('bi-list', 'bi-x-lg');
    } else {
        icon.classList.replace('bi-x-lg', 'bi-list');
    }
}

// Login Modal Toggle
function toggleLoginModal(show) {
    const modal = document.getElementById('login-modal');
    modal.style.display = show ? 'grid' : 'none';
}

// Vehicle Filtering
function filterCategory(slug, button) {
    const cards = document.querySelectorAll('.vehicle-card');
    const buttons = document.querySelectorAll('.filter-button');
    const select = document.getElementById('select-categoria');
    
    // Update buttons
    if (button) {
        buttons.forEach(btn => {
            btn.classList.remove('filter-button--active');
            btn.style.background = 'transparent';
            btn.style.color = '#243345';
        });
        button.classList.add('filter-button--active');
        button.style.background = '#333';
        button.style.color = '#fff';
    }
    
    // Update select
    if (select) select.value = slug;

    let hasResults = false;
    cards.forEach(card => {
        const cardCategory = card.getAttribute('data-category');
        if (slug === 'todos' || cardCategory === slug) {
            card.style.display = 'block';
            hasResults = true;
        } else {
            card.style.display = 'none';
        }
    });

    document.getElementById('no-results').style.display = hasResults ? 'none' : 'block';
}

function searchVehicles() {
    const term = document.getElementById('busca-veiculo').value.toLowerCase();
    const cards = document.querySelectorAll('.vehicle-card');
    let hasResults = false;

    cards.forEach(card => {
        const name = card.getAttribute('data-name');
        if (name.includes(term)) {
            card.style.display = 'block';
            hasResults = true;
        } else {
            card.style.display = 'none';
        }
    });

    document.getElementById('no-results').style.display = hasResults ? 'none' : 'block';
}

function resetFilters() {
    document.getElementById('busca-veiculo').value = '';
    const activeButton = document.querySelector('.filter-button');
    if (activeButton) {
        filterCategory('todos', activeButton);
    }
}

// Auth Handlers
async function handleCadastro(e) {
    e.preventDefault();
    const nome = document.getElementById('reg-nome').value.trim();
    const email = document.getElementById('reg-email').value.trim();
    const telefone = document.getElementById('reg-telefone').value.trim();
    const senha = document.getElementById('reg-senha').value;
    const csrfToken = document.querySelector('input[name="csrf_token"]').value;

    if (nome.length < 2) {
        alert('Nome deve ter pelo menos 2 caracteres.');
        return;
    }

    if (senha.length < 8) {
        alert('A senha deve ter pelo menos 8 caracteres.');
        return;
    }

    try {
        const res = await fetch('api.php?action=cadastrar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ nome, email, telefone, senha, csrf_token: csrfToken })
        });
        const data = await res.json();

        if (data.sucesso) {
            alert('Cadastro realizado com sucesso! Bem-vindo, ' + data.nome);
            location.reload();
        } else {
            alert(data.mensagem || 'Erro ao realizar cadastro.');
        }
    } catch (error) {
        alert('Erro de conexão. Tente novamente.');
    }
}

async function handleLogin(e) {
    e.preventDefault();
    const email = document.getElementById('login-email').value.trim();
    const senha = document.getElementById('login-senha').value;
    const csrfToken = document.querySelector('#login-modal input[name="csrf_token"]').value;

    if (!email || !senha) {
        alert('Preencha todos os campos.');
        return;
    }

    try {
        const res = await fetch('api.php?action=login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ email, senha, csrf_token: csrfToken })
        });
        const data = await res.json();

        if (data.sucesso) {
            alert('Login realizado com sucesso! Olá, ' + data.nome);
            location.reload();
        } else {
            alert(data.mensagem || 'E-mail ou senha incorretos.');
        }
    } catch (error) {
        alert('Erro de conexão. Tente novamente.');
    }
}

async function logout() {
    try {
        const res = await fetch('api.php?action=logout');
        const data = await res.json();
        if (data.sucesso) {
            location.reload();
        }
    } catch (error) {
        alert('Erro ao realizar logout.');
    }
}

// Fechar modal com ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.login-modal').forEach(modal => {
            modal.style.display = 'none';
        });
    }
});

// Fechar modal clicando fora
document.querySelectorAll('.login-modal').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            this.style.display = 'none';
        }
    });
});