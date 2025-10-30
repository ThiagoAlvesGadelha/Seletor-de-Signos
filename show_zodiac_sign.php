<?php 
    // Inclui o arquivo de cabeçalho
    include('layouts/header.php'); 

    $signo_encontrado = null;

    // 1. Verifica se a data de nascimento foi enviada via POST
    if (isset($_POST['data_nascimento']) && !empty($_POST['data_nascimento'])) {
        
        // Recebe o valor (agora como texto)
        $data_nascimento_str = $_POST['data_nascimento']; 
        
        try {
             // Tenta converter a data de 'd/m/Y' (Ex: 21/05/1992) para 'Y-m-d'
            $data_nascimento = DateTime::createFromFormat('d/m/Y', $data_nascimento_str);

            // Se a conversão falhar (ou a data for inválida), $data_nascimento será false
            if ($data_nascimento === false) {
                 // Tenta converter como 'Y-m-d' (caso o usuário tenha usado o type="date")
                 $data_nascimento = new DateTime($data_nascimento_str);
            }
            
            // 3. Carrega o arquivo XML
            $signos_xml = simplexml_load_file("signos.xml");
            
            // 4. Extrai dia e mês
            $dia_nasc = (int)$data_nascimento->format('d');
            $mes_nasc = (int)$data_nascimento->format('m');
            
            // Transforma o mês e dia em um número único (Ex: 21/03 vira 321)
            $data_num = (int)($mes_nasc . str_pad($dia_nasc, 2, '0', STR_PAD_LEFT));

            // 5. Itera sobre o XML para encontrar o signo
            foreach ($signos_xml->signo as $signo) {
                
                $data_inicio_str = (string)$signo->dataInicio; 
                $data_fim_str = (string)$signo->dataFim; 

                list($dia_ini, $mes_ini) = explode('/', $data_inicio_str);
                list($dia_fim, $mes_fim) = explode('/', $data_fim_str);

                $data_inicio_num = (int)($mes_ini . str_pad($dia_ini, 2, '0', STR_PAD_LEFT));
                $data_fim_num = (int)($mes_fim . str_pad($dia_fim, 2, '0', STR_PAD_LEFT));

                // Lógica para signos que "viram o ano" (Ex: Capricórnio)
                if ($data_inicio_num > $data_fim_num) { 
                    if ($data_num >= $data_inicio_num || $data_num <= $data_fim_num) {
                        $signo_encontrado = $signo;
                        break;
                    }
                } else {
                    // Para signos normais
                    if ($data_num >= $data_inicio_num && $data_num <= $data_fim_num) {
                        $signo_encontrado = $signo;
                        break;
                    }
                }
            }
        } catch (Exception $e) {
            // Captura erro se a data for totalmente inválida
            $signo_encontrado = null; 
        }
    }
?>

<div class="form-container">

    <?php if ($signo_encontrado): ?>
        
        <div class="result-box">
            <h2 class="signo-title"><?php echo $signo_encontrado->signoNome; ?></h2>
            <p class="signo-description">
                "<?php echo $signo_encontrado->descricao; ?>"
            </p>
        </div>

    <?php else: ?>
        
        <div class="form-box text-center p-4">
            <h2 class="h4">Erro</h2>
            <p>Data de nascimento não informada ou formato inválido. Use <strong>dd/mm/aaaa</strong>.</p>
        </div>

    <?php endif; ?>
    
    <div class="text-center mt-3">
        <a href="index.php" class="btn btn-outline-secondary">Voltar</a>
    </div>

</div>


<?php 
    // Fecha as tags abertas no header.php
?>
    </main> 
</body>
</html>