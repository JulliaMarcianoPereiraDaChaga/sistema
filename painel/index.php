<?php 
@session_start();
require_once('../conexao.php');
if(@$_SESSION['nome'] == ""){	
	echo '<script>window.location="../index.php"</script>';
	exit();
}

require_once("cabecalho.php");
?>

<form id="form-config">
<div class="row">
	<div class="col-md-4">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Nome Site</label>
			<input name="nome" type="text" class="form-control" placeholder="Nome do Site" value="<?php echo $nome_sistema ?>" required>
		</div>
	</div>

	<div class="col-md-4">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Email Site</label>
			<input name="email" type="email" class="form-control" placeholder="Email do Site" value="<?php echo $email_sistema ?>" required>
		</div>
	</div>

	<div class="col-md-2 col-6">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Senha Site</label>
			<input name="senha" type="password" class="form-control" placeholder="Senha do Site" value="<?php echo $senha_sistema ?>" required>
		</div>
	</div>

	<div class="col-md-2 col-6">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Telefone Site</label>
			<input name="telefone" id="telefone" type="text" class="form-control" placeholder="Telefone do Site" value="<?php echo $telefone_sistema ?>">
		</div>
	</div>


</div>


   <div class="row">
	<div class="col-md-4">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Endereço</label>
			<input name="endereco" type="text" class="form-control" placeholder="Endereço se Houver" value="<?php echo $endereco_sistema ?>">
		</div>
	</div>

	<div class="col-md-4">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Instagram</label>
			<input name="Instagram" type="text" class="form-control" placeholder="Instagram do site" value="<?php echo $instagram_sistema ?>" required>
		</div>
	</div>


	<div class="col-md-4">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Twitter</label>
			<input name="Twitter" type="text" class="form-control" placeholder="Twitter do site" value="<?php echo $twitter_sistema ?>" required>
		</div>
	</div>

	<div class="col-md-3">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Linkedin</label>
			<input name="Linkedin" type="text" class="form-control" placeholder="Linkedin do site" value="<?php echo $linkedin_sistema ?>" required>
		</div>
	</div>

	<div class="col-md-3">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Facebook</label>
			<input name="Facebook" type="text" class="form-control" placeholder="Facebook do site" value="<?php echo $facebook_sistema ?>" required>
		</div>
	</div>


	<div class="col-md-3">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Youtube</label>
			<input name="Youtube" type="text" class="form-control" placeholder="Youtube do site" value="<?php echo $youtube_sistema ?>" required>
		</div>
	</div>

	<div class="col-md-3">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Cor</label>
			<input name="Cor" type="text" class="form-control" placeholder="cor do site" value="<?php echo $cor_sistema ?>" required>
		</div>
	</div>

		<div class="col-md-15">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Texto do Rodapé do Site</label>
			<input name="texto_rodape" type="text" class="form-control" placeholder="Texto do rodapé do site" value="<?php echo $texto_rodape ?>" required>
		</div>
	</div>

	<div class="col-md-4">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Título Contato</label>
			<input name="titulo_contato" type="text" class="form-control" placeholder="contato do site" value="<?php echo $titulo_contato ?>" required>
		</div>
	</div>

	<div class="col-md-8">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Subtitulo Contato</label>
			<input name="subtitulo_contato" type="text" class="form-control" placeholder="subtitulo contato do site" value="<?php echo $subtitulo_contato ?>" required>
		</div>
	</div>



    <div class="row">
	
	<div class="col-md-4 col-8">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Logo (*png)</label>
			<input id="logo" name="logo" type="file" class="form-control" onchange="alterarImg('target-logo', 'logo')">			
		</div>
	</div>
	<div class="col-md-2 col-4">
		<div><img id="target-logo" src="../img/logo.png" width="110px" style="margin-top: 15px"></div>
	</div>

	<div class="col-md-4 col-8">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Ícone (*png)</label>
			<input id="icone" name="icone" type="file" class="form-control" onchange="alterarImg('target-icone', 'icone')">			
		</div>
	</div>
	<div class="col-md-2 col-4">
		<div><img id="target-icone" src="../img/icone.png" width="50px" style="margin-top: 25px"></div>
	</div>

</div>

<div align="right">
 <button class="btn btn-primary" type="submit">Salvar</button>
</div>

<small><div id="mensagem" align="center"></div></small>

</form>

<br><br>
</div>





<script type="text/javascript">

$("#form-config").submit(function () {
	$('#mensagem').text('...Carregando!')

    event.preventDefault();
    var formData = new FormData(this);

    $.ajax({
        url: "scripts/salvar-config.php",
        type: 'POST',
        data: formData,

        success: function (mensagem) {
            $('#mensagem').text('');
            $('#mensagem').removeClass()
            if (mensagem.trim() == "Salvo com Sucesso") {                        
            	location.reload();
            	$('#mensagem').addClass('text-success')
            	$('#mensagem').text(mensagem)
            } else {
                $('#mensagem').addClass('text-danger')
                $('#mensagem').text(mensagem)
            }


        },

        cache: false,
        contentType: false,
        processData: false,

    });

});


</script>
