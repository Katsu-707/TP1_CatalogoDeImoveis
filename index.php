<?php
    require "dados.php";
    require "header.php";

    $categoria = $_GET['categoria'] ?? null;


    echo "<table class='table table-striped table-bordered table-hover w-auto ms-auto'>";
    echo "<thead class='table-light'>";
    echo "<tr>
    <th><a href='?categoria=Todos' class='btn btn-primary'>Todos</a></th>
    <th><a href='?categoria=Casa' class='btn btn-primary'>Casas</a></th>
    <th><a href='?categoria=Apartamento' class='btn btn-primary'>Apartamentos</a></th>
    <th><a href='?categoria=Sala-Comercial' class='btn btn-primary'>Sala Comercial</a></th>

    </tr>";
    echo "</thead></table>";


    echo "<table class='table table-striped table-bordered table-hover'>";
    echo "<thead class='table-light'>";
    echo "<tr><th>Nome</th><th>Categoria</th><th>Preço</th><th>Disponibilidade</th><th>Ações</th></tr>";
    echo "</thead><tbody>";

    foreach ($itens as $item) {
        if ($item['categoria'] == $categoria || $categoria == 'Todos' || $categoria == null) {
            echo "<tr>";

            echo "<td>{$item['nome']}</td>";
            echo "<td>{$item['categoria']}</td>";
            echo "<td>" . 'R$ ' . number_format($item['valor'], 2, ',', '.') . "</td>";
            echo "<td>";
            if ($item['disponivel'] == 1) {
                echo "<span class='badge bg-success'>Disponível</span>";
            } else {
                echo "<span class='badge bg-danger'>Indisponível</span>";
            }
            echo "</td>";
            echo "<td>";
            if ($item['disponivel'] == 1) {
                echo "<a class='btn btn-primary' href='detalhes.php?id={$item['id']}'>Ver detalhes</a>";
            } else {
                echo "<a class='btn btn-secondary' disabled>Indisponível</a>";
            }

            echo "</tr>";
        }
    }

    echo "</tbody></table>";

    require "footer.php";
?>