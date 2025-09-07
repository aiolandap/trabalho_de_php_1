<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Gerador de Currículo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="assets/js/main.js" defer></script>
</head>
<body>
<div class="container mt-5">
    <h1 class="mb-4 text-center">Gerador de Currículo</h1>
    <form method="post" action="generate.php">
        <div class="mb-3">
            <label class="form-label">Nome:</label>
            <input type="text" class="form-control" name="nome" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email" class="form-control" name="email" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Telefone:</label>
            <input type="text" class="form-control" name="telefone" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Endereço:</label>
            <input type="text" class="form-control" name="endereco" required>
        </div>

        <div class="mb-3" id="experiencias-container">
            <label class="form-label">Experiências:</label>
            <div class="input-group mb-2 experiencia-group">
                <input type="text" class="form-control" name="experiencias[0][cargo]" placeholder="Cargo">
                <input type="text" class="form-control" name="experiencias[0][empresa]" placeholder="Empresa">
                <input type="text" class="form-control" name="experiencias[0][periodo]" placeholder="Período">
                <input type="text" class="form-control" name="experiencias[0][descricao]" placeholder="Descrição">
                <button type="button" class="btn btn-success btn-add-experiencia">+</button>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Habilidades:</label>
            <textarea class="form-control" name="habilidades" required></textarea>
        </div>

        <div class="mb-3" id="referencias-container">
            <label class="form-label">Referências:</label>
            <div class="input-group mb-2 referencia-group">
                <input type="text" class="form-control" name="referencias[0][nome]" placeholder="Nome da referência">
                <input type="text" class="form-control" name="referencias[0][contato]" placeholder="Contato">
                <button type="button" class="btn btn-success btn-add-referencia">+</button>
            </div>
        </div>

        <input type="submit" class="btn btn-primary w-100" value="Gerar Currículo">
    </form>
</div>
</body>
</html>
