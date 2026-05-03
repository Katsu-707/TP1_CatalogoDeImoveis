<?php
require 'dados.php';

$id = $_GET['id'] ?? null;

if (empty($id)) {
    header('Location: index.php');
    exit;
}

//busca o imóvel no array
$imovel = null;
foreach ($itens as $item) {
    if ($item['id'] == $id) {
        $imovel = $item;
        break;
    }
}

//se não encontrou nenhum imóvel
if ($imovel === null) {
    header('Location: index.php');
    exit;
}
?>

<?php require 'header.php'; ?>

<div class="container mt-4">

    <a href="index.php" class="btn btn-secondary mb-3">← Voltar</a>

    <h2><?= htmlspecialchars($imovel['nome']) ?></h2>

    <table class="table table-bordered mt-3">
        <tr>
            <th>Categoria</th>
            <td><?= htmlspecialchars($imovel['categoria']) ?></td>
        </tr>
        <tr>
            <th>Valor do Aluguel</th>
            <td>R$ <?= number_format($imovel['valor'], 2, ',', '.') ?></td>
        </tr>
        <tr>
            <th>Disponibilidade</th>
            <td>
                <?php if ($imovel['disponivel']): ?>
                    <span class="badge bg-success">Disponível</span>
                <?php else: ?>
                    <span class="badge bg-danger">Indisponível</span>
                <?php endif; ?>
            </td>
        </tr>
    </table>
    <h4 class="mt-4">Agendar Visita</h4>

    <form action="resultado.php" method="POST">

        <input type="hidden" name="id" value="<?= $imovel['id'] ?>">
        <input type="hidden" name="nome_imovel" value="<?= htmlspecialchars($imovel['nome']) ?>">
        <input type="hidden" name="valor" value="<?= $imovel['valor'] ?>">
        <input type="hidden" name="disponivel" value="<?= $imovel['disponivel'] ?>">

        <div class="mb-3">
            <label class="form-label">Seu nome</label>
            <input type="text" name="nome_cliente" class="form-control" placeholder="Digite seu nome completo">
        </div>

        <div class="mb-3">
            <label class="form-label">Data para visita</label>
            <input type="date" name="data_visita" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Observações</label>
            <textarea name="observacoes" class="form-control" rows="3" placeholder="Alguma observação?"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Confirmar Visita</button>

    </form>

</div>

<?php require 'footer.php'; ?>