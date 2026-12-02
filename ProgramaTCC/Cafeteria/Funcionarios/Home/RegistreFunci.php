<?php 
    require_once __DIR__ . '/../../../sql/conecta.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Funcionário - Prime Coffee</title>
    <link rel="stylesheet" href="/ProgramaTCC/css/estilo.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/estilo.css') ?>">
<link rel="stylesheet" href="/DIR_HOME/rodape.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/DIR_HOME/rodape.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
</head>
<body style="background: rgb(50, 25, 8);">

<?php if (!empty($_GET['erro'])): ?>
    <p style="color: #b43232; text-align: center; font-weight: bold;">
        <?= htmlspecialchars($_GET['erro'], ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endif; ?>

<?php include_once __DIR__ . '/../DIR_HOME/UL_GRAFICO.php'; ?>

<br><br><br>
    <main class="principal">

    <div class="page-header">
        <div class="page-header-icon" style="margin-left: -10px;">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
        </div>
        <div class="page-header-text">
            <h1 id="Titulo">Cadastro de Funcionários</h1>
            <p>Adicione os funcionários da equipe Prime Coffee.</p>
        </div>
    </div>

    <div class="BordasDoRegistro">
        <form action="RDF.php" method="POST">
            <div class="form-grid">
                
                <div>
                    <label><strong>Nome:</strong></label>
                    <input type="text" name="NomeF" placeholder="Mínimo 7 caracteres" required>
                </div>

                <div>
                    <label><strong>Celular:</strong></label>
                    <input type="tel" name="Celular" id="Celular" placeholder="(00) 00000-0000" maxlength="11" required>
                </div>

                <div>
                    <label><strong>Gmail:</strong></label>
                    <input type="email" name="gmail" id="gmail" placeholder="exemplo@dominio.com" required>
                </div>

                <div>
                    <label for="cpf"><strong>CPF:</strong></label>
                    <input type="text" name="cpf" id="cpf" placeholder="000.000.000-00" maxlength="14" required>
                </div>

                <div>
                    <label><strong>Senha:</strong></label>
                    <input type="password" name="Senha" id="Senha" placeholder="Mínimo 8 caracteres" minlength="8" required>
                </div>

                <div>
                    <label><strong>Cargo:</strong></label>
                    <input type="text" name="Cargo" id="Cargo" list="languages" placeholder="Selecione/Escrever" required />
                    <datalist id="languages">
                        <option value="gerente">Gerente</option>
                        <option value="caixa">Caixa</option>
                        <option value="barista">Barista</option>
                        <option value="entregador">Entregador</option>
                        <option value="suporte">Suporte</option>
                    </datalist>
                </div>

                <div class="full-width">
                    <label><strong>Habilidades e Competências:</strong></label>
                    <textarea id="HEC" name="HEC" rows="8" placeholder="• Liste as competências..."></textarea>

                </div>

                <div class="cadastro-termos full-width">
                    <input type="checkbox" id="aceita_termos" name="aceita_termos" value="1" required>
                    <label for="aceita_termos">Li e aceito os <a href="/ProgramaTCC/Cafeteria/Funcionarios/Termos/termos_funcionarios.php" target="_blank" rel="noopener noreferrer">Termos de Uso - Funcionários</a>.</label>
                </div>

                <div class="full-width" 
                    style="grid-column: span 2; 
                    display: flex; 
                    gap: 10px; 
                    margin-top: 20px;">

                    <input type="submit" value="Enviar" class="btn-custom" 
                    style="flex: 1; 
                        background-color: rgb(143, 93, 32); 
                        color: white; 
                        padding: 12px; border: none; 
                        border-radius: 8px; 
                        cursor: pointer;">

                    <input type="reset" value="Limpar" class="btn-custom" 
                    style="flex: 1; 
                    background-color: rgb(143, 93, 32); color: white; 
                    padding: 12px; border: none; 
                    border-radius: 8px; 
                    cursor: pointer;">
                </div>
            </div>
        </form>
    </div>
    </main>

<?php include_once __DIR__ . '/../DIR_HOME/Rodape.php'; ?>

<!-- CSS -->
<style>
    .BordasDoRegistro{
    background-color: #fdfaf6;
    border: 3px solid rgb(242, 171, 59);
    }
   .menu-btn {
    display: flex;
    align-items: center;
    gap: 8px;

    color: white;
    text-decoration: none;
    font-weight: bold;

    position: relative;
    padding: 10px 15px;

    transition: 0.3s;
}

.menu-btn::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;

    width: 0%;
    height: 2px;

    background: #d4a017;
    transition: width 0.3s ease;
}

.menu-btn:hover::after {
    width: 100%;
}

.menu-btn svg {
    width: 18px;
    height: 18px;

    transform: rotate(-45deg);
    transition: all 0.3s ease;
}

.menu-btn:hover svg {
    transform: rotate(-25deg) translateX(5px);
}

.menu-btn:hover {
    color: #d4a017;
}
        .cadastro-form input,
        .cadastro-form textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid var(--cream-dark);
            border-radius: 10px;
            background-color: #fefdfb;
            color: var(--cafe-profundo);
            font-family: Arial, sans-serif;
            font-size: 15px;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            resize: vertical;
        }

        .cadastro-form textarea {
            min-height: 90px;
            line-height: 1.6;
        }

        .cadastro-form input::placeholder,
        .cadastro-form textarea::placeholder {
            color: #c5bdb5;
            font-style: italic;
        }

        .cadastro-form input:focus,
        .cadastro-form textarea:focus {
            outline: none;
            border-color: var(--caramelo);
            box-shadow: 0 0 0 4px var(--caramelo-glow);
            background-color: #ffffff;
        }

        .cadastro-form input:hover:not(:focus),
        .cadastro-form textarea:hover:not(:focus) {
            border-color: #d5cdc5;
        }

@media (max-width: 480px) {
            .menu-botoes {
                flex-wrap: wrap;
                justify-content: center;
            }

            .cadastro-card {
                padding: 30px 20px 28px;
            }

            .cadastro-card h2 { font-size: 22px; }
        
            .cadastro-form input,
            .cadastro-form textarea {
                padding: 12px 14px;
                font-size: 14px;
            }
            
            .cadastro-btn {
                padding: 13px;
                font-size: 15px;
            }
        }

    .menu-navegacao {
            display: flex;
            align-items: center;
            justify-content: space-between;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .menu-navegacao img {
            height: 55px;
            object-fit: contain;
            transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.3));
        }

        .menu-navegacao img:hover {
            transform: scale(1.08) rotate(-1deg);
        }

        .menu-botoes {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .page-header {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            margin-bottom: 28px;
            position: relative;
            z-index: 1;
        }

        .page-header-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, rgb(143, 93, 32) 0%, rgb(242, 171, 59) 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(143, 93, 32, 0.25);
            flex-shrink: 0;
            animation: pulse 3s ease-in-out infinite;
        }

        .page-header-icon svg {
            width: 28px;
            height: 28px;
            fill: none;
            stroke: #fff;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .page-header-text #Titulo {
            color: #fff;
            line-height: 1.15;
        }

        .page-header-text p {
            font-size: 15px;
            color: #fff;
            margin-top: 4px;
            line-height: 1.5;
        }
</style>

<script src="/ProgramaTCC/js/scripit.js">
            const cpfInput = document.getElementById('cpf');
        cpfInput.addEventListener('input', function() {
            let v = this.value.replace(/\D/g, '').substring(0, 11);
            if (v.length > 9)      v = v.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
            else if (v.length > 6) v = v.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
            else if (v.length > 3) v = v.replace(/(\d{3})(\d{1,3})/, '$1.$2');
            this.value = v;
        });
</script>
</body>
</html>