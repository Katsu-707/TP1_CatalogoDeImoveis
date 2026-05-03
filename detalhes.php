<?php
require 'dados.php'; //carrega o array de imóveis

$id = $_GET['id'] ?? null; //pega o id que veio na url

//redireciona se não tiver id na url
if (empty($id)) {
    header('Location: index.php');
    exit;
}

//busca o imóvel no array
$imovel = null;
foreach ($itens as $item) {
    if ($item['id'] == $id) {
        $imovel = $item; //salva o imóvel encontrado
        break; //para de percorrer o array
    }
}

//se não encontrou nenhum imóvel
if ($imovel === null) {
    header('Location: index.php');
    exit;
}

//redireciona se o imóvel estiver indisponível
if (!$imovel['disponivel']) {
    header('Location: index.php');
    exit;
}
?>

<?php require 'header.php'; //inclui o cabeçalho do site ?>

<div class="container mt-4">

    <a href="index.php" class="btn btn-secondary mb-3">← Voltar</a>

    <h2><?= htmlspecialchars($imovel['nome']) //exibe o nome do imóvel com proteção ?></h2>

    <?php //tabela com os atributos do imóvel ?>
    <table class="table table-bordered mt-3">
        <tr>
            <th>Categoria</th>
            <td><?= htmlspecialchars($imovel['categoria']) ?></td>
        </tr>
        <tr>
            <th>Valor do Aluguel</th>
            <td>R$ <?= number_format($imovel['valor'], 2, ',', '.') //formata o valor para o padrão brasileiro ?></td>
        </tr>
        <tr>
            <th>Disponibilidade</th>
            <td>
                <?php //badge verde se disponível, vermelho se não ?>
                <?php if ($imovel['disponivel']): ?>
                    <span class="badge bg-success">Disponível</span>
                <?php else: ?>
                    <span class="badge bg-danger">Indisponível</span>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <?php //exibe formulário se disponível, mensagem de erro se não ?>
    <?php if ($imovel['disponivel']): ?>

        <h4 class="mt-4">Agendar Visita</h4>

        <?php //formulário envia os dados via post para resultado.php ?>
        <form action="resultado.php" method="POST">

            <?php //campos ocultos com os dados do imóvel ?>
            <input type="hidden" name="id" value="<?= $imovel['id'] ?>">
            <input type="hidden" name="nome_imovel" value="<?= htmlspecialchars($imovel['nome']) ?>">
            <input type="hidden" name="valor" value="<?= $imovel['valor'] ?>">
            <input type="hidden" name="disponivel" value="<?= $imovel['disponivel'] ?>">

            <?php //campos preenchidos pelo usuário ?>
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

    <?php else: ?>
        <?php //mensagem de indisponibilidade ?>
        <div class="alert alert-danger mt-4">Este imóvel não está disponível para visita.</div>
    <?php endif; ?>

</div>

<?php require 'footer.php'; //inclui o rodapé do site ?>