<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro pessoas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="javascript.js"></script>
</head>
<body>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white text-center">
                        <h2>Cadastrar Pessoas</h2>
                        <p class="RA"><br>Leonardo Fontana RA:60003437</p>
                    </div>
                    <div class="card-body p-4">
                        <form action="processa.php" method="post" id="curriculo-form">

                            <h4 class="mb-3 border-bottom pb-2">Dados Pessoais</h4>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nome" class="form-label">Nome Completo</label>
                                    <input type="text" class="form-control" id="nome" name="nome" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="cidade" class="form-label">Cidade</label>
                                    <input type="text" class="form-control" id="cidade" name="cidade" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="estado" class="form-label">Estado</label>
                                    <input type="text" class="form-control" id="estado" name="estado" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="nascimento" class="form-label">Data de Nascimento</label>
                                    <input type="date" class="form-control" id="nascimento" name="nascimento" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="idade" class="form-label">Idade</label>
                                    <input type="number" class="form-control" id="idade" name="idade" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">E-mail</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="telefone" class="form-label">Telefone</label>
                                    <input type="tel" class="form-control" id="telefone" name="telefone" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="endereco" class="form-label">Endereço Completo</label>
                                <input type="text" class="form-control" id="endereco" name="endereco" required>
                            </div>
                            <h4 class="mb-3 mt-4 border-bottom pb-2">Formação Acadêmica</h4>
                             <div class="mb-3">
                                <label for="formacao" class="form-label">Curso</label>
                                <input type="text" class="form-control" id="formacao" name="formacao" required>
                            </div>
                             <div class="mb-3">
                                <label for="instituicao" class="form-label">Instituição</label>
                                <input type="text" class="form-control" id="instituicao" name="instituicao" required>
                            </div>
                                
                            
                            <div class="d-grid gap-2 mt-5">
                                <button type="submit" class="btn btn-primary btn-lg">Cadastrar</button>
                            </div>
                        </form>
                    </div>
                    </div>
                    </div>
                    </div>
                    </div>

</body>
</html>