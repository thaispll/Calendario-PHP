<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendário</title>
</head>
<body>
    <h2>Calendário: <?php echo date('F Y', strtotime("{$anoAtual}-{$mesAtual}-01"));?></h2>
    <div class="nav">
        <a href="?mes=<?php echo $mesAnt; ?>&ano=<?php echo $anoAnt; ?>"><-Anterior</a>
        <a href="?mes=<?php echo $mesProx; ?>&ano=<?php echo $anoProx; ?>">Próximo -></a>
    </div>
    <table>
        <tr>
            <th>Dom</th>
            <th>Seg</th>
            <th>Ter</th>
            <th>Qua</th>
            <th>Qui</th>
            <th>Sex</th>
            <th>Sáb</th>
        </tr>
        <?php 
            //Parâmetros GET com valores padrão (mês/ano atual)
            $mesAtual = isset($_GET['mes']) ? (int)$_GET['mes']: (int)date('m');
            //?: operador ternário - condição ? valor_SE_VERDADEIRO: valor_SE_FALSO
            //isset: verifica se o parâmetro existe
            $anoAtual = isset($_GET['ano']) ? (int)$_GET['ano']: (int)date('Y');

            //Cálculo para navegação
            $dataAtual = strtotime("{$anoAtual}-{$mesAtual}-01"); 
            $mesAnt = date('m', strtotime('-1 month', $dataAtual));
            $anoAnt = date('Y', strtotime('-1 month', $dataAtual));
            $mesProx = date('m', strtotime('+1 month', $dataAtual));
            $anoProx = date('Y', strtotime('+1 month', $dataAtual));

            //Primeiro dia e dias do mês
            $primeiroDia = date('w', $dataAtual);
            $diasMes = date('t', $dataAtual);
            $diaAtual = (int)date('j'); //dia atual do mês

            $anoHoje = (int)date('Y');
            $mesHoje = (int)date('m');

            //iniciar tabela com células 
            if ($primeiroDia >0){
                echo '<tr><td colspan="' . $dia .'" class="empty"> </td>';
            }
            //Loop para 6 linhas (42 células)
            $dia = 1;
            for ($i = $primeiroDia; $i< 42; $i++){
                if ($i % 7 == 0) echo '</tr><tr>';
                if ($dia <= $diasMes) {
                    $classe = '';
                    if ($dia == $diaAtual && $mesAtual == $mesHoje && $anoAtual == $anoHoje){
                        $classe = 'hoje';
                    }
                    $isFimSemana = ($i % 7 == 0 || $i % 7 == 6) ? 'fim-semana': '';
                    $dia++;
                } else {
                    echo '<td class=""></td>';
                }
            }
        ?>
    </table>
    
</body>
</html>