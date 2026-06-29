<?php

function loadEnv(string $file): void
{
    if (!is_file($file)) {
        return;
    }

    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linha) {
        $linha = trim($linha);
        if ($linha === '' || $linha[0] === '#' || strpos($linha, '=') === false) {
            continue;
        }

        [$chave, $valor] = explode('=', $linha, 2);
        $chave = trim($chave);
        $valor = trim($valor);

        if (strlen($valor) >= 2) {
            $a = $valor[0];
            $b = $valor[strlen($valor) - 1];
            if (($a === '"' && $b === '"') || ($a === "'" && $b === "'")) {
                $valor = substr($valor, 1, -1);
            }
        }

        $_ENV[$chave] = $valor;
        putenv("$chave=$valor");
    }
}

function env(string $chave, $padrao = null)
{
    if (array_key_exists($chave, $_ENV)) {
        return $_ENV[$chave];
    }
    $valor = getenv($chave);
    return ($valor === false || $valor === '') ? $padrao : $valor;
}