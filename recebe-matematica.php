<pre>
<?php
// Olhe o resultado na página e descreva aqui o que aconteceu...
print_r($_GET);
print_r($_POST);
// exit();
?>
</pre>

<?php

// $_POST guarda os dados quando enviados por POST
// $_SERVER guarda dados do servidor e da requisição

if ($_POST['operacao'] == 'adicao') {
    // Podemos colocar o valor que veio por POST em outra variavel
    $n1 = $_POST['n1'];
    $n2 = $_POST['n2'];
    echo "<h1>Números por POST:</h1>";
    echo "<h3>1º Número: $n1</h3>";
    echo "<h3>1º Número: $n2</h3>";
    $resultado = $n1 + $n2;
    echo "<p>Resultado:</p>";
    echo "<p>$n1 + $n2 = $resultado</p>";
} else {
   
}


if ($_POST['operacao'] == 'subtracao') {
    // Podemos colocar o valor que veio por POST em outra variavel
    $n1 = $_POST['n1'];
    $n2 = $_POST['n2'];
    echo "<h1>Números por POST:</h1>";
    echo "<h3>1º Número: $n1</h3>";
    echo "<h3>1º Número: $n2</h3>";
    $resultado = $n1 - $n2;
    echo "<p>Resultado:</p>";
    echo "<p>$n1 - $n2 = $resultado</p>";
} else {
    
}


if ($_POST['operacao'] == 'divisao') {
    // Podemos colocar o valor que veio por POST em outra variavel
    $n1 = $_POST['n1'];
    $n2 = $_POST['n2'];
    echo "<h1>Números por POST:</h1>";
    echo "<h3>1º Número: $n1</h3>";
    echo "<h3>1º Número: $n2</h3>";
    $resultado = $n1 / $n2;
    echo "<p>Resultado:</p>";
    echo "<p>$n1 / $n2 = $resultado</p>";
} else {
    
}


if ($_POST['operacao'] == 'multiplicar') {
    // Podemos colocar o valor que veio por POST em outra variavel
    $n1 = $_POST['n1'];
    $n2 = $_POST['n2'];
    echo "<h1>Números por POST:</h1>";
    echo "<h3>1º Número: $n1</h3>";
    echo "<h3>1º Número: $n2</h3>";
    $resultado = $n1 * $n2;
    echo "<p>Resultado:</p>";
    echo "<p>$n1 x $n2 = $resultado</p>";
} else {
    
}


?>

