<?php
session_start();
// if (empty($_SESSION['token'])) {
//   $_SESSION['token'] = bin2hex(random_bytes(32));
// }
// $token = $_SESSION['token'];
?>
<!DOCTYPE html>
<html>

<head>
  <title>Generator faktur</title>
  <link href="index.css" rel="stylesheet">
  <link href="faktura.css" rel="stylesheet">
</head>

<body>
  <form id="formularz">
    <!-- <input type="hidden" id="csrf-token" name="csrf-token" value="<?php echo $token ?>"> -->
    <div id="tabela">
      <div id="naglowek">
        <div>Nazwa towaru / usługi</div>
        <div>Miara</div>
        <div>Ilość</div>
        <div>Cena jednostkowa bez podatku</div>
        <div>Wartość podatku</div>
        <div>Usuń</div>
      </div>
    </div>
    <button id="add-new" type="button">Dodaj pozycję</button>
    <input type="submit" id="wyslij" value="Wygeneruj fakturę!">
  </form>
  <p id="status"></p>
  <div id="faktura"></div>
  <script src="index.js"></script>
</body>

</html>