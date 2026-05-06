<?php
require "dados.php";
require "header.php";

$categoria = $_GET['categoria'] ?? null;

$itensFiltrados = array_filter($itens, function($item) use ($categoria) {
    if ($categoria === null || $categoria === 'Todos') {
        return true;
    }

    return $item['categoria'] === $categoria;
});
?>

<table class='table table-striped table-bordered table-hover w-auto ms-auto'>
    <thead class='table-light'>
        <tr>
            <th><a href='?categoria=Todos' class='btn btn-primary'>Todos</a></th>
            <th><a href='?categoria=Casa' class='btn btn-primary'>Casas</a></th>
            <th><a href='?categoria=Apartamento' class='btn btn-primary'>Apartamentos</a></th>
            <th><a href='?categoria=Sala-Comercial' class='btn btn-primary'>Sala Comercial</a></th>
        </tr>
    </thead>
</table>

<table class='table table-striped table-bordered table-hover'>
    <thead class='table-light'>
        <tr>
            <th>Nome</th>
            <th>Categoria</th>
            <th>Preço</th>
            <th>Disponibilidade</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($itensFiltrados as $item): ?>
            <tr>
                <td><?= $item['nome'] ?></td>
                <td><?= $item['categoria'] ?></td>
                <td>R$ <?= number_format($item['valor'], 2, ',', '.') ?></td>
                <td>
                    <?php if ($item['disponivel'] == 1): ?>
                        <span class='badge bg-success'>Disponível</span>
                    <?php else: ?>
                        <span class='badge bg-danger'>Indisponível</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($item['disponivel'] == 1): ?>
                        <a class='btn btn-primary' href='detalhes.php?id=<?= $item['id'] ?>'>Ver detalhes</a>
                    <?php else: ?>
                        <a class='btn btn-secondary' disabled>Indisponível</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require "footer.php"; ?>