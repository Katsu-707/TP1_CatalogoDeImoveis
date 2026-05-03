<?php
    require "dados.php";
    require "header.php";

    $categoria = $_GET['categoria'] ?? null;

    echo "<table class='table table-striped table-bordered table-hover'>";
    echo "<thead class='table-light'>";
    echo "<tr><th>Nome</th><th>Categoria</th><th>Preco</th><th>Estoque</th><th>Ações</th></tr>";
    echo "</thead><tbody>";

    foreach ($itens as $item) {
        if ($categoria && $item['categoria'] != $categoria) continue;

        echo "<tr>";

        echo "<td>{$item['nome']}</td>";
        echo "<td>{$item['categoria']}</td>";
        echo "<td>" . 'R$ ' . number_format($item['valor'], 2, ',', '.') . "</td>";
        echo "<td>{$item['disponivel']}</td>";
        echo "<td><a class='btn btn-primary' href='detalhes.php?id={$item['id']}'>Ver detalhes</a></td>";

        echo "</tr>";
    }

    echo "</table>";

    require "footer.php";
?>