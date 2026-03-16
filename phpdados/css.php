<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Exercícios PHP - Tudo em um</title>
    <style>
        /* Reset básico */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f6fa;
            color: #2f3640;
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 40px;
            color: #273c75;
        }

        h2 {
            background-color: #dcdde1;
            padding: 10px;
            border-left: 5px solid #40739e;
            margin-top: 30px;
        }

        form {
            background-color: #f1f2f6;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        input, select, button {
            padding: 8px;
            margin: 5px 0;
            width: 100%;
            border-radius: 4px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        button {
            background-color: #40739e;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #2f3640;
        }

        .resultado {
            background-color: #dff9fb;
            border-left: 5px solid #00a8ff;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        /* Layout de dois campos lado a lado em alguns exercícios */
        .flex { display: flex; gap: 10px; }
        .flex input, .flex select { width: auto; flex: 1; }

        label { font-weight: bold; }
    </style>
</head>
<body>

<h1>Exercícios PHP - Tudo em um</h1>

<!-- Exercício 1 -->
<h2>Exercício 1 - Primeiro formulário</h2>
<form method="POST">
    <label>Nome:</label>
    <input type="text" name="nome1" placeholder="Digite seu nome">
    <button type="submit">Enviar</button>
</form>
<div class="resultado">
<?php
if(isset($_POST["nome1"]) && $_POST["nome1"] != ""){
    echo "Olá, " . htmlspecialchars($_POST["nome1"]) . "!";
}
?>
</div>

<!-- Exercício 2 -->
<h2>Exercício 2 - Nome e idade</h2>
<form method="POST" class="flex">
    <input type="text" name="nome2" placeholder="Nome">
    <input type="number" name="idade2" placeholder="Idade">
    <button type="submit">Enviar</button>
</form>
<div class="resultado">
<?php
if(isset($_POST["nome2"]) && isset($_POST["idade2"])){
    $nome = htmlspecialchars($_POST["nome2"]);
    $idade = intval($_POST["idade2"]);
    echo "Nome: $nome<br>Idade: $idade anos<br>";
    echo ($idade >= 18) ? "Você é maior de idade" : "Você é menor de idade";
}
?>
</div>

<!-- Exercício 3 -->
<h2>Exercício 3 - Soma de dois números</h2>
<form method="POST" class="flex">
    <input type="number" name="n1_3" placeholder="Número 1">
    <input type="number" name="n2_3" placeholder="Número 2">
    <button type="submit">Somar</button>
</form>
<div class="resultado">
<?php
if(isset($_POST["n1_3"]) && isset($_POST["n2_3"])){
    $soma = floatval($_POST["n1_3"]) + floatval($_POST["n2_3"]);
    echo "Resultado da soma: $soma";
}
?>
</div>

<!-- Exercício 4 -->
<h2>Exercício 4 - Calculadora simples</h2>
<form method="POST" class="flex">
    <input type="number" name="n1_4" placeholder="Número 1">
    <input type="number" name="n2_4" placeholder="Número 2">
    <select name="operacao_4">
        <option value="somar">Somar</option>
        <option value="subtrair">Subtrair</option>
        <option value="multiplicar">Multiplicar</option>
        <option value="dividir">Dividir</option>
    </select>
    <button type="submit">Calcular</button>
</form>
<div class="resultado">
<?php
if(isset($_POST["n1_4"]) && isset($_POST["n2_4"]) && isset($_POST["operacao_4"])){
    $n1 = floatval($_POST["n1_4"]);
    $n2 = floatval($_POST["n2_4"]);
    $op = $_POST["operacao_4"];
    switch($op){
        case "somar": $res = $n1+$n2; break;
        case "subtrair": $res = $n1-$n2; break;
        case "multiplicar": $res = $n1*$n2; break;
        case "dividir": $res = ($n2!=0)?$n1/$n2:"Erro: divisão por zero"; break;
    }
    echo "Resultado: $res";
}
?>
</div>

<!-- Exercício 5 -->
<h2>Exercício 5 - Número Par ou Ímpar</h2>
<form method="POST">
    <input type="number" name="numero5" placeholder="Digite um número">
    <button type="submit">Verificar</button>
</form>
<div class="resultado">
<?php
if(isset($_POST["numero5"])){
    $num = intval($_POST["numero5"]);
    echo ($num%2==0) ? "Par" : "Ímpar";
}
?>
</div>

<!-- Exercício 6 -->
<h2>Exercício 6 - Cadastro simples</h2>
<form method="POST" class="flex">
    <input type="text" name="nome6" placeholder="Nome">
    <input type="email" name="email6" placeholder="Email">
    <input type="number" name="idade6" placeholder="Idade">
    <button type="submit">Cadastrar</button>
</form>
<div class="resultado">
<?php
if(isset($_POST["nome6"], $_POST["email6"], $_POST["idade6"])){
    $nome = trim($_POST["nome6"]);
    $email = trim($_POST["email6"]);
    $idade = trim($_POST["idade6"]);
    if($nome=="" || $email=="" || $idade==""){
        echo "Preencha todos os campos";
    }else{
        echo "Cadastro realizado com sucesso!<br>";
        echo "Nome: $nome<br>Email: $email<br>Idade: $idade";
    }
}
?>
</div>

<!-- Exercício 7 -->
<h2>Exercício 7 - Sexo (radio)</h2>
<form method="POST">
    <input type="text" name="nome7" placeholder="Nome">
    <label><input type="radio" name="sexo7" value="Masculino"> Masculino</label>
    <label><input type="radio" name="sexo7" value="Feminino"> Feminino</label>
    <label><input type="radio" name="sexo7" value="Outro"> Outro</label>
    <button type="submit">Enviar</button>
</form>
<div class="resultado">
<?php
if(isset($_POST["nome7"], $_POST["sexo7"])){
    $nome = htmlspecialchars($_POST["nome7"]);
    $sexo = $_POST["sexo7"];
    echo "Nome: $nome<br>Sexo selecionado: $sexo";
}
?>
</div>

<!-- Exercício 9 -->
<h2>Exercício 9 - Checkbox linguagens</h2>
<form method="POST">
    <label><input type="checkbox" name="linguagens9[]" value="HTML"> HTML</label>
    <label><input type="checkbox" name="linguagens9[]" value="CSS"> CSS</label>
    <label><input type="checkbox" name="linguagens9[]" value="JavaScript"> JavaScript</label>
    <label><input type="checkbox" name="linguagens9[]" value="PHP"> PHP</label>
    <label><input type="checkbox" name="linguagens9[]" value="Java"> Java</label>
    <button type="submit">Enviar</button>
</form>
<div class="resultado">
<?php
if(isset($_POST["linguagens9"])){
    echo "Linguagens escolhidas:<br>";
    foreach($_POST["linguagens9"] as $l){
        echo "$l<br>";
    }
}
?>
</div>

<!-- Exercício 10 -->
<h2>Exercício 10 - Formulário completo</h2>
<form method="POST">
    <input type="text" name="nome10" placeholder="Nome"><br>
    <input type="email" name="email10" placeholder="Email"><br>
    <input type="password" name="senha10" placeholder="Senha"><br>
    <input type="number" name="idade10" placeholder="Idade"><br>
    Sexo:
    <label><input type="radio" name="sexo10" value="Masculino"> Masculino</label>
    <label><input type="radio" name="sexo10" value="Feminino"> Feminino</label>
    <label><input type="radio" name="sexo10" value="Outro"> Outro</label><br>
    Cidade:
    <select name="cidade10">
        <option>Sapucaia</option>
        <option>Porto Alegre</option>
        <option>Novo Hamburgo</option>
    </select><br>
    Linguagens favoritas:
    <label><input type="checkbox" name="ling10[]" value="PHP"> PHP</label>
    <label><input type="checkbox" name="ling10[]" value="JavaScript"> JavaScript</label>
    <label><input type="checkbox" name="ling10[]" value="HTML"> HTML</label><br>
    <button type="submit">Cadastrar</button>
</form>
<div class="resultado">
<?php
if(isset($_POST["nome10"])){
    $nome = htmlspecialchars($_POST["nome10"]);
    $email = htmlspecialchars($_POST["email10"]);
    $idade = htmlspecialchars($_POST["idade10"]);
    $sexo = $_POST["sexo10"] ?? "";
    $cidade = $_POST["cidade10"];
    
    if($nome=="" || $email=="" || $idade==""){
        echo "Preencha todos os campos";
    } else {
        echo "Cadastro realizado com sucesso<br>";
        echo "Nome: $nome<br>Email: $email<br>Idade: $idade<br>Sexo: $sexo<br>Cidade: $cidade<br>";
        if(isset($_POST["ling10"])){
            echo "Linguagens favoritas:<br>";
            foreach($_POST["ling10"] as $l){ echo "$l<br>"; }
        }
    }
}
?>
</div>

</body>
</html>