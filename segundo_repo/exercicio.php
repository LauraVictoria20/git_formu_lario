<?php

?>
<div class="container">
    <h2>Formulário de usuario</h2>

    <form action="#" method="post">
        

        <div class="mb-3">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" placeholder="Digite seu nome">
        </div>
<button class="btn btn-warning">Enviar</button>
    </form>
    
</div>
    

<?php
if(isset($_POST['nome'])){
    if($_POST['nome'] != ""){
     echo "Bem vindo(a)," . $_POST['nome'] . "!";
    }
else{
    echo "Por favor,informe seu nome.";
  }
}

?>