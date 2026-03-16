<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercícios PHP - Formulários HTML</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f5f6fa; padding: 20px; }
        h1 { text-align: center; color: #273c75; }
        h2 { margin-top: 30px; border-bottom: 2px solid #40739e; padding-bottom: 5px; color: #40739e; }
        form { background-color: #f1f2f6; padding: 15px; margin-bottom: 20px; border-radius: 8px; }
        input, select, button { display: block; margin: 8px 0; padding: 8px; width: 100%; border-radius: 4px; border: 1px solid #ccc; }
        button { background-color: #40739e; color: white; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background-color: #2f3640; }
        label { font-weight: bold; margin-top: 10px; display: block; }
    </style>
</head>
<body>

<h1>Exercícios PHP - Formulários HTML</h1>

<!-- Exercício 1 -->
<h2>Exercício 1 - Primeiro formulário</h2>
<form>
    <label>Nome:</label>
    <input type="text" name="nome1" placeholder="Digite seu nome">
    <button type="submit">Enviar</button>
</form>

<!-- Exercício 2 -->
<h2>Exercício 2 - Nome e idade</h2>
<form>
    <input type="text" name="nome2" placeholder="Nome">
    <input type="number" name="idade2" placeholder="Idade">
    <button type="submit">Enviar</button>
</form>

<!-- Exercício 3 -->
<h2>Exercício 3 - Soma de dois números</h2>
<form>
    <input type="number" name="n1_3" placeholder="Número 1">
    <input type="number" name="n2_3" placeholder="Número 2">
    <button type="submit">Somar</button>
</form>

<!-- Exercício 4 -->
<h2>Exercício 4 - Calculadora simples</h2>
<form>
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

<!-- Exercício 5 -->
<h2>Exercício 5 - Número Par ou Ímpar</h2>
<form>
    <input type="number" name="numero5" placeholder="Digite um número">
    <button type="submit">Verificar</button>
</form>

<!-- Exercício 6 -->
<h2>Exercício 6 - Cadastro simples</h2>
<form>
    <input type="text" name="nome6" placeholder="Nome">
    <input type="email" name="email6" placeholder="Email">
    <input type="number" name="idade6" placeholder="Idade">
    <button type="submit">Cadastrar</button>
</form>

<!-- Exercício 7 -->
<h2>Exercício 7 - Sexo (radio)</h2>
<form>
    <input type="text" name="nome7" placeholder="Nome">
    <label><input type="radio" name="sexo7" value="Masculino"> Masculino</label>
    <label><input type="radio" name="sexo7" value="Feminino"> Feminino</label>
    <label><input type="radio" name="sexo7" value="Outro"> Outro</label>
    <button type="submit">Enviar</button>
</form>

<!-- Exercício 9 -->
<h2>Exercício 9 - Checkbox linguagens</h2>
<form>
    <label><input type="checkbox" name="linguagens9[]" value="HTML"> HTML</label>
    <label><input type="checkbox" name="linguagens9[]" value="CSS"> CSS</label>
    <label><input type="checkbox" name="linguagens9[]" value="JavaScript"> JavaScript</label>
    <label><input type="checkbox" name="linguagens9[]" value="PHP"> PHP</label>
    <label><input type="checkbox" name="linguagens9[]" value="Java"> Java</label>
    <button type="submit">Enviar</button>
</form>

<!-- Exercício 10 -->
<h2>Exercício 10 - Formulário completo</h2>
<form>
    <input type="text" name="nome10" placeholder="Nome">
    <input type="email" name="email10" placeholder="Email">
    <input type="password" name="senha10" placeholder="Senha">
    <input type="number" name="idade10" placeholder="Idade">
    Sexo:
    <label><input type="radio" name="sexo10" value="Masculino"> Masculino</label>
    <label><input type="radio" name="sexo10" value="Feminino"> Feminino</label>
    <label><input type="radio" name="sexo10" value="Outro"> Outro</label>
    Cidade:
    <select name="cidade10">
        <option>Sapucaia</option>
        <option>Porto Alegre</option>
        <option>Novo Hamburgo</option>
    </select>
    Linguagens favoritas:
    <label><input type="checkbox" name="ling10[]" value="PHP"> PHP</label>
    <label><input type="checkbox" name="ling10[]" value="JavaScript"> JavaScript</label>
    <label><input type="checkbox" name="ling10[]" value="HTML"> HTML</label>
    <button type="submit">Cadastrar</button>
</form>

</body>
</html>