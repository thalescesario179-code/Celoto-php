<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=], initial-scale=1.0">
    <title>Mini NSA</title>
</head>
<body>
    <form action="cadastrar.php" method="post">


        <label for="text">Informe seu nome</label>
        <input type="text" id="text" name="nome" required>
        <br>
        <label for="text">Informe seu sobrenome</label>
        <input type="text" id="text" name="sobrenome" required>
        <br>
        <label for="text">Informe seu sexo</label>
        <input type="radio" id="masculino" name="sexo" value="masculino" required>
        <label for="masculino">Masculino</label>
        <input type="radio" id="feminino" name="sexo" value="feminino" required>
        <label for="feminino">Feminino</label>
        <br>
        <label for="text">informe o ano da matricula</label>
        <input type="text" id="text" name="ano_matricula" required>
        <br>
        <label for="text">informe o seu curso</label>
        <input type="text" id="text" name="curso" required>
        <br>
        <input type="submit" value="Cadastrar">
    </form>
</body>
</html>