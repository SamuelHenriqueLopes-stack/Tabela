<?php

$pessoas = [
    [
        'id'=>'1',
        'nome'=> 'Samuel',
        'idade'=> '17',
        'trabalho'=> 'estagiario empresa multinacional',
        'salario'=> '35.951,00'

    ],
    [ 'id'=>'2',
        'nome'=> 'Paulo',
        'idade'=> '18',
        'trabalho'=> 'estagiario de empressa multinacional bigtecnologia',
        'salario'=> '4140'
    ],
    [ 'id'=>'3',
        'nome'=> 'Sanderson',
        'idade'=> '19',
        'trabalho'=> 'severte de pedreiro',
        'salario'=> '2120'
    ],
    [ 'id'=>'4',
        'nome'=> 'Henrique',
        'idade'=> '20',
        'trabalho'=> 'bancario',
        'salario'=> '15230'
    ],
    [ 'id'=>'5',
        'nome'=> 'Maciel',
        'idade'=> '21',
        'trabalho'=> 'segurança',
        'salario'=> '2400'
    ],
    [ 'id'=>'6',
        'nome'=> 'Larissa',
        'idade'=> '22',
        'trabalho'=> 'enfermagem',
        'salario'=> '4750'
    ],
    [ 'id'=>'7',
        'nome'=> 'Nicolly',
        'idade'=> '23',
        'trabalho'=> 'dentista',
        'salario'=> '6.191,00'
    ],
    [ 'id'=>'8',
        'nome'=> 'Leticia',
        'idade'=> '24',
        'trabalho'=> 'biomédica',
        'salario'=> '5.328,00'
    ],
    [ 'id'=>'9',
        'nome'=> 'wanessa',
        'idade'=> '25',
        'trabalho'=> 'empresaria',
        'salario'=> '12.000,00'
    ],
    [ 'id'=>'10',
        'nome'=> 'Layla',
        'idade'=> '26',
        'trabalho'=> 'doutora',
        'salario'=> '13.861,00'
    ],
    
    
];



?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
<table>
    <tr>
        <th>id</th>
        <th>nome</th>
        <th>idade</th>
        <th>trabalho</th>
        <th>Sálario</th>
        
    </tr>
    <?php foreach($pessoas as $pessoa):?>
        <tr>
        <td><?php echo $pessoa['id']?></td>
        <td><?php echo $pessoa['nome']?></td>
        <td><?php echo $pessoa['idade']?></td>
        <td><?php echo $pessoa['trabalho']?></td>
        <td><?php echo $pessoa['salario']?></td>
    </tr>
        <?php endforeach ?>
</table>

</body>
</html>