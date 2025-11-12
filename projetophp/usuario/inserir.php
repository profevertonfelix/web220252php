<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="inserirOk.php" method="POST" enctype="multipart/form-data">
        <div>
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome"/>
        </div>
        <div>
            <label for="email">Email:</label>
            <input type="email" name="email" id="email"/>
        </div>
        <div>
            <label for="senha">Senha:</label>
            <input type="password" name="senha" id="senha"/>
        </div>
        <div>
            <label for="imagem">Foto:</label>
            <input type="file" name="imagem" id="imagem"/>
        </div>
       <div><button type="submit">Enviar</button></div>
    </form>
</body>
</html>