<?php
session_start();

function podatek(int $podatek): string
{
  if ($podatek >= 0)
    return (string) $podatek;
  return "zw.";
}
$json = json_decode(file_get_contents("php://input"), true);

// if (!empty($_POST['csrf-token'])) {
  // if (hash_equals($_SESSION['token'], $_POST['csrf-token'])) {
    $towary = $json['towary'];
    $htmlDoc = new DOMDocument();
    $htmlDoc->loadHTML("./faktura.html");
    $faktura = $htmlDoc->getElementById("faktura");
    $dataWystawienia = $htmlDoc->getElementById("data-wystawienia");
    $produkty = $htmlDoc->getElementById("produkty");
    $doZaplatyLiczba = $htmlDoc->getElementById("do-zaplaty-liczba");
    $doZaplatySlownie = $htmlDoc->getElementById("do-zaplaty-slownie");

    $zestElem = [
      23 => $htmlDoc->getElementById("zest23"),
      8 => $htmlDoc->getElementById("zest8"),
      5 => $htmlDoc->getElementById("zest5"),
      0 => $htmlDoc->getElementById("zest0"),
      -1 => $htmlDoc->getElementById("zestzw"),
    ];
    $zestrazem = $htmlDoc->getElementById("zest-razem");
    $lp = 0;

    $zest = [
      23 => [
        'wartosc' => 0,
        'kwota' => 0,
        'wartoscZPodatkiem' => 0,
      ],
      8 => [
        'wartosc' => 0,
        'kwota' => 0,
        'wartoscZPodatkiem' => 0,
      ],
      5 => [
        'wartosc' => 0,
        'kwota' => 0,
        'wartoscZPodatkiem' => 0,
      ],
      0 => [
        'wartosc' => 0,
        'kwota' => 0,
        'wartoscZPodatkiem' => 0,
      ],
      -1 => [
        'wartosc' => 0,
        'kwota' => 0,
        'wartoscZPodatkiem' => 0,
      ]
    ];

    $suma = [
        'wartosc' => 0,
        'kwota' => 0,
        'wartoscZPodatkiem' => 0,
      ];
    foreach ($towary as $towar) {
      $lp++;
      $nazwa = htmlentities($towar['nazwa']);
      $miara = htmlentities($towar['miara']);
      $ilosc = (float) htmlentities($towar['ilosc']);
      $cena = (int) ((float) htmlentities($towar['cena']) * 100);
      $podatek = (int) htmlentities($towar['podatek']);

      $wartosc = (int) ($ilosc * $cena);
      $kwotaPodatku = (int) (max($podatek, 0) * $wartosc);
      $wartoscZPodatkiem = $wartosc + $kwotaPodatku;

      $zest[$podatek]['wartosc'] += $wartosc;
      $zest[$podatek]['kwota'] += $kwota;
      $zest[$podatek]['wartoscZPodatkiem'] += $wartoscZPodatkiem;

      $suma['wartosc'] += $wartosc;
      $suma['kwota'] += $kwota;
      $suma['wartoscZPodatkiem'] += $wartoscZPodatkiem;

      $tr = $htmlDoc->createElement("tr");
      for ($i = 0; $i < 14; $i++) {
        $td = $htmlDoc->createElement("td");
        $td->textContent = match ($i) {
          0 => $lp,
          1 => $nazwa,
          3 => $miara,
          4 => $ilosc,
          5 => intdiv($cena, 100),
          6 => $cena % 100,
          7 => intdiv($wartosc, 100),
          8 => $wartosc % 100,
          9 => podatek($podatek),
          10 => intdiv($kwotaPodatku, 100),
          11 => $kwotaPodatku % 100,
          12 => intdiv($wartoscZPodatkiem, 100),
          13 => $wartoscZPodatkiem % 100,
        };
        $tr->appendChild($td);
      }
      $produkty->appendChild($tr);
    }
    ;
    foreach ([23 => 0, 8 => 1, 5 => 2, 0 => 3, -1 => 4] as $podatek => $offset) {
      error_log("zest-$podatek");
      $nazwa = podatek($podatek);
      $children = $htmlDoc->getElementById("zest$nazwa")->childNodes;
      error_log(var_dump($zestElem));
      error_log((string)($zestElem[$podatek]));
      error_log((string)($zestElem[$podatek]->childNodes));
      $len = $children->length;
      $children->item($len-7)->textContent = intdiv($zest[$podatek]['wartosc'], 100);
      $children->item($len-6)->textContent = $zest[$podatek]['wartosc'] % 100;
      $children->item($len-4)->textContent = intdiv($zest[$podatek]['kwota'], 100);
      $children->item($len-3)->textContent = $zest[$podatek]['kwota'] % 100;
      $children->item($len-2)->textContent = intdiv($zest[$podatek]['wartoscZPodatkiem'], 100);
      $children->item($len-1)->textContent = $zest[$podatek]['wartoscZPodatkiem'] % 100;
    }
  // }

  header('text/html', true, 200);
  echo $htmlDoc->saveHTML();
// }
// http_response_code(403); // Forbidden;
die();
?>