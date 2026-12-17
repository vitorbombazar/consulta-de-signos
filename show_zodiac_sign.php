
<?php

include 'layouts/header.php';

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Verifica se o campo de data foi recebido
    if (isset($_POST["birth_date"])) {

        $birthDate = $_POST["birth_date"];

        // Verifica se a data está vazia
        if (empty($birthDate)) {

            echo "Por favor, informe sua data de nascimento.";

        } else {

            // Separa ano, mês e dia
            $partes = explode("-", $birthDate);

            if (count($partes) == 3) {

                $ano = (int) $partes[0];
                $mes = (int) $partes[1];
                $dia = (int) $partes[2];

                // Valida a data informada
                if (checkdate($mes, $dia, $ano)) {

                    $dataNascimento = ($mes * 100) + $dia;

                    // Carrega os dados dos signos no XML
                    $signos = simplexml_load_file(
                        __DIR__ . "/Signos.xml"
                    );

                    if ($signos === false) {

                        echo "Erro ao carregar o arquivo XML.";

                    } else {

                        $signoEncontrado = false;

                        // Símbolos dos signos
                        $simbolos = [
                            "Áries" => "♈",
                            "Touro" => "♉",
                            "Gêmeos" => "♊",
                            "Câncer" => "♋",
                            "Leão" => "♌",
                            "Virgem" => "♍",
                            "Libra" => "♎",
                            "Escorpião" => "♏",
                            "Sagitário" => "♐",
                            "Capricórnio" => "♑",
                            "Aquário" => "♒",
                            "Peixes" => "♓"
                        ];

                        // Descrições dos signos
                        $descricoes = [
                            "Áries" => "Tradicionalmente associado à iniciativa, coragem e entusiasmo.",
                            "Touro" => "Tradicionalmente associado à estabilidade, paciência e determinação.",
                            "Gêmeos" => "Tradicionalmente associado à comunicação, curiosidade e versatilidade.",
                            "Câncer" => "Tradicionalmente associado à sensibilidade, cuidado e ligação com a família.",
                            "Leão" => "Tradicionalmente associado à criatividade, confiança e generosidade.",
                            "Virgem" => "Tradicionalmente associado à organização, atenção aos detalhes e praticidade.",
                            "Libra" => "Tradicionalmente associado ao equilíbrio, diplomacia e harmonia.",
                            "Escorpião" => "Tradicionalmente associado à intensidade, determinação e profundidade.",
                            "Sagitário" => "Tradicionalmente associado à aventura, otimismo e busca por conhecimento.",
                            "Capricórnio" => "Tradicionalmente associado à responsabilidade, disciplina e persistência.",
                            "Aquário" => "Tradicionalmente associado à originalidade, independência e inovação.",
                            "Peixes" => "Tradicionalmente associado à imaginação, sensibilidade e empatia."
                        ];

                        // Percorre os signos cadastrados no XML
                        foreach ($signos->signo as $signo) {

                            $nome = (string) $signo->nome;

                            $diaInicio = (int) $signo->inicio->dia;
                            $mesInicio = (int) $signo->inicio->mes;

                            $diaFim = (int) $signo->fim->dia;
                            $mesFim = (int) $signo->fim->mes;

                            $dataInicio = ($mesInicio * 100) + $diaInicio;
                            $dataFim = ($mesFim * 100) + $diaFim;

                            // Verifica signos que atravessam a virada do ano
                            if ($dataInicio > $dataFim) {

                                if (
                                    $dataNascimento >= $dataInicio ||
                                    $dataNascimento <= $dataFim
                                ) {

                                    $signoEncontrado = true;
                                    $nomeSigno = $nome;
                                    $descricaoSigno = $descricoes[$nome];
                                    $simboloSigno = $simbolos[$nome];

                                    break;
                                }

                            } else {

                                // Verifica os demais períodos
                                if (
                                    $dataNascimento >= $dataInicio &&
                                    $dataNascimento <= $dataFim
                                ) {

                                    $signoEncontrado = true;
                                    $nomeSigno = $nome;
                                    $descricaoSigno = $descricoes[$nome];
                                    $simboloSigno = $simbolos[$nome];

                                    break;
                                }
                            }
                        }

                        // Exibe o resultado encontrado
                        if ($signoEncontrado) {

                            echo "<section class='resultado-signo'>";

                            echo "<div class='simbolo-signo'>";
                            echo htmlspecialchars($simboloSigno);
                            echo "</div>";

                            echo "<h2>Seu signo é " .
                                htmlspecialchars($nomeSigno) .
                                "</h2>";

                            echo "<p>" .
                                htmlspecialchars($descricaoSigno) .
                                "</p>";

                            echo "</section>";

                        } else {

                            echo "Não foi possível identificar seu signo.";

                        }
                    }

                } else {

                    echo "Data inválida!";

                }

            } else {

                echo "Formato de data inválido.";

            }
        }

    } else {

        echo "Campo de data não recebido.";

    }

} else {

    echo "Acesso inválido. Utilize o formulário.";

}

?>

<p>
    <a href="index.php">Fazer nova consulta</a>
</p>

<?php include 'layouts/footer.php'; ?>
