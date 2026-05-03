<?php
date_default_timezone_set('America/Sao_Paulo');
require 'dados.php';
require 'header.php';

// Recebe os dados do formulário via POST
$id           = $_POST['id']           ?? null;
$nome_imovel  = $_POST['nome_imovel']  ?? null;
$valor        = $_POST['valor']        ?? null;
$disponivel   = $_POST['disponivel']   ?? null;
$nome_cliente = $_POST['nome_cliente'] ?? null;
$data_visita  = $_POST['data_visita']  ?? null;
$observacoes  = $_POST['observacoes']  ?? null;

// Redireciona se faltar dados essenciais
if (empty($id) || empty($nome_cliente) || empty($data_visita)) {
    header('Location: index.php');
    exit;
}

// Formata a data para o padrão brasileiro
$data_formatada = date('d/m/Y', strtotime($data_visita));

// Hora atual da confirmação
$hora_confirmacao = date('d/m/Y H:i');

// Gera um código de protocolo único
$codigo_protocolo = 'QUAD_' . strtoupper(substr(md5($id . $nome_cliente . $data_visita . time()), 0, 10));
?>

<div class="container mt-4" style="max-width: 720px;">

    <a href="index.php" class="btn btn-secondary mb-4">← Voltar ao Catálogo</a>

    <!-- Card de confirmação -->
    <div class="card shadow-sm border-0 overflow-hidden">

        <!-- Cabeçalho verde -->
        <div class="card-header text-white text-center py-4" style="background-color: #2e7d32;">
            <h3 class="mb-0 fw-bold">✓ Visita Agendada!</h3>
        </div>

        <!-- Corpo -->
        <div class="card-body p-4">

            <p class="fs-5 mb-1">Olá, <strong><?= htmlspecialchars($nome_cliente) ?>!</strong></p>
            <p class="text-muted mb-4">Confirmação gerada em: <?= $hora_confirmacao ?></p>

            <!-- Tabela com detalhes do imóvel e da visita -->
            <table class="table table-bordered">
                <tr>
                    <th class="w-50">Imóvel</th>
                    <td><?= htmlspecialchars($nome_imovel) ?></td>
                </tr>
                <tr>
                    <th>ID</th>
                    <td>#<?= str_pad($id, 4, '0', STR_PAD_LEFT) ?></td>
                </tr>
                <tr>
                    <th>Valor do Aluguel</th>
                    <td>R$ <?= number_format($valor, 2, ',', '.') ?></td>
                </tr>
                <tr>
                    <th>Data da Visita</th>
                    <td><?= $data_formatada ?></td>
                </tr>
                <?php if (!empty($observacoes)): ?>
                <tr>
                    <th>Observações</th>
                    <td><?= htmlspecialchars($observacoes) ?></td>
                </tr>
                <?php endif; ?>
            </table>

            <!-- Linha divisória antes do protocolo -->
            <hr>

            <p class="text-muted small mb-3">
                Código de protocolo: <strong><?= $codigo_protocolo ?></strong>
            </p>

            <a href="index.php" class="btn btn-primary w-100">Voltar ao Catálogo</a>

        </div>
    </div>

</div>

<?php require 'footer.php'; ?>