<?php 

if($_SERVER['REQUEST_METHOD'] =='POST'){
    echo "<h1>Campos enviados por POST:</h1>";
echo "Nome: " . $_POST['nome'] . "<br>";
echo "Número: " . $_POST['numero'] . "<br>";
echo "Semestre: " . $_POST['semestre'] . "<br>";


$nome = $_POST['nome'];
$numero = $_POST['numero'];
$semestre = $_POST['semestre'];
$formar = 6 - $semestre;



}else{
    echo "<p style='color: red;'>Não veio nada por POST!</p>";
}
?>

<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulário com Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="container">
    <h1>Dados do Estudante</h1>

        <div class="card" style="width: 18rem;">
            <img src="https://www.quintoandar.com.br/guias/wp-content/uploads/2024/01/vantagens-de-morar-em-cidade-grande.webp" class="card-img-top" alt="...">
            <div class="card-body">
                <h5 class="card-title">Olá <?= $nome ?></h5>
                <p class="card-text"><b>Nome: </b> <?= $nome ?></p>
                <p class="card-text"><b>Semestre: </b> <?= $semestre ?></p>
                <p class="card-text"><b>Faltam  </b> <?= $formar ?> Semestres para se formar</p>
            </div>
        </div>

        <table class="table">
  <thead>
    <tr>
      <th scope="col">Tabuada do <?= $numero ?> </th><th>x</th><th>Número</th><th>=</th><th>Resultado</th></tr></thead></th>
    </tr>
  </thead>
  <tbody>
    <?php for ($i = 1; $i <= 10; $i++) {
            echo "<tr>";
            echo "<td>$numero</td>";
            echo "<td> x </td>";
            echo "<td> $i </td>";
            echo "<td> = </td>";
            echo "<td>" . ($numero * $i) . "</td>";
            echo "</tr>";
        }
        ?>
  </tbody>
</table>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>