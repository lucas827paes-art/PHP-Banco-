<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caixa</title>
    <link rel="stylesheet" href="style.css">
    <style>
      img.nota{
        height: 65px;
        margin: 5px;
      }
    </style>
</head>
<body>
    <?php 
     $val = $_GET['valor'] ?? 0;
    ?>
    <main>
        <h1>Caixa Eletrônico</h1>
      <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
        <label for="saque">Quanto você gostaria de sacar(R$)</label>
        <input type="number" name="valor" id="valor" value="<?= $val ?>" min="0" step="5" required>
        <h4>*Notas disponiveis R$100, R$50, R$10 e R$5</h4>
        <input type="submit" value="Sacar">
      </form>
    </main>
    <section>
      <h2>Saque de R$<?=number_format($val,2,",",".")?> realizado</h2>
      <h3>O caixa Eletrônico vai te entregar as seguintes notas:</h3>
      <?php 
        $cem = (int)($val / 100);
        $val = $val - $cem*100;
        $cinq = (int)($val / 50);
        $val = $val - $cinq*50;
        $dez = (int)($val / 10);
        $val = $val - $dez*10;
        $cinco = (int)($val / 5);
      ?>
      <ul>
        <li><img src="imagens/100.jpeg" class="nota">x<?= $cem ?></li>
        <li><img src="imagens/50.jpeg" class="nota">x<?= $cinq ?></li>
        <li><img src="imagens/10.jpeg" class="nota">x<?= $dez ?></li>
        <li><img src="imagens/5.jpeg" class="nota">x<?= $cinco ?></li>
      </ul>
    </section> 
</body>
</html>