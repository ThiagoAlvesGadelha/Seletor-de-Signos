<?php 
    // Inclui o arquivo de cabeçalho
    include('layouts/header.php'); 
?>

<div class="form-container">

    <form id="signo-form" method="POST" action="show_zodiac_sign.php" class="form-box">
        
        <h1 class="h3 mb-3 fw-normal">Descubra seu signo:</h1>
        
        <hr class="my-3">

        <div class="form-content">
            <div class="mb-3">
                <label for="data_nascimento" class="form-label">Data de nascimento</label>
                
                <input type="text" class="form-control" id="data_nascimento" name="data_nascimento" placeholder="Ex.: 21/05/1992" required>
            </div>
            
            <button class="w-100 btn btn-lg btn-primary" type="submit">Descobrir</button>
        </div>

    </form>
</div>

<?php 
    // Fecha as tags abertas no header.php
?>
    </main> 
</body>
</html>