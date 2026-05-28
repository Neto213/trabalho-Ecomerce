<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastro de cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <h3>Cadastro de Cliente</h3>
        <form action="" method="post">
            <div class="row">
               <div class="col-md-12">
                   <input type="text" name="nome" class="form-control" placeholder="Nome Completo">
                <div>
                </div>
                <div class="row">
                <div class="col-md-10">
                   <input type="text" name="endereco" id=""  placeholder="" require>  
                </div>
                <div class="col-md-2">
                   <input class="form-control" type="number" name="numero" id=""   require> 
                </div>

                </div>

</div class="row">
<div class="col-md-3">
    <input  type="text" name="bairro" id="" placeholder="digite o bairro" require>   
</div>
<div class="col-md-3">
    <input  type="text" name="bairro" id="" placeholder="digite a rua" require>   
</div>
<div class="col-md-3">
    <input  type="text" name="bairro" id="" placeholder="digite o cep" require>   
</div>
<div class="col-md-3">
    <input  type="text" name="bairro" id="" placeholder="digite a cidade" require>   
</div>
<div class="col-md-3">
    <select name="estado" id="">
        <option value="">Selecione o estado</option>
        <option value="SP">São Paulo</option>
        <option value="RJ">Rio de Janeiro</option>
        <option value="ES">Espírito Santo</option>
    </select>

                   
</form>
</div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>