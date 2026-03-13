<?php
$estadosBrasil = [
    'AC' => 'Acre',
    'AL' => 'Alagoas',
    'AP' => 'Amapá',
    'AM' => 'Amazonas',
    'BA' => 'Bahia',
    'CE' => 'Ceará',
    'DF' => 'Distrito Federal',
    'ES' => 'Espírito Santo',
    'GO' => 'Goiás',
    'MA' => 'Maranhão',
    'MT' => 'Mato Grosso',
    'MS' => 'Mato Grosso do Sul',
    'MG' => 'Minas Gerais',
    'PA' => 'Pará',
    'PB' => 'Paraíba',
    'PR' => 'Paraná',
    'PE' => 'Pernambuco',
    'PI' => 'Piauí',
    'RJ' => 'Rio de Janeiro',
    'RN' => 'Rio Grande do Norte',
    'RS' => 'Rio Grande do Sul',
    'RO' => 'Rondônia',
    'RR' => 'Roraima',
    'SC' => 'Santa Catarina',
    'SP' => 'São Paulo',
    'SE' => 'Sergipe',
    'TO' => 'Tocantins'
];

$estadoSelecionado = $_POST['estado'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Select de Estados do Brasil</title>
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; }
    label { display:block; margin-bottom: 6px; }
    select { padding: 6px 8px; min-width: 260px; }
  </style>
</head>
<body>

<form method="post">
  <label for="estado">Estado</label>
  <select name="estado" id="estado" required>
    <option value="">Selecione um estado...</option>
    <?php foreach ($estadosBrasil as $sigla => $nome): 
      // Escape seguro para saída HTML
      $siglaEsc = htmlspecialchars($sigla, ENT_QUOTES, 'UTF-8');
      $nomeEsc  = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');
      $selected = ($sigla === $estadoSelecionado) ? ' selected' : '';
    ?>
      <option value="<?= $siglaEsc ?>"<?= $selected ?>><?= $nomeEsc ?></option>
    <?php endforeach; ?>
  </select>

  <button type="submit">Enviar</button>
</form>

<?php if ($estadoSelecionado): ?>
  <p>Você selecionou: <strong><?= htmlspecialchars($estadosBrasil[$estadoSelecionado] ?? $estadoSelecionado, ENT_QUOTES, 'UTF-8') ?></strong> (<?= htmlspecialchars($estadoSelecionado, ENT_QUOTES, 'UTF-8') ?>)</p>
<?php endif; ?>

</body>
</html>