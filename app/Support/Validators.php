<?php

namespace App\Support;

class Validators
{
    public static function isValidCPF(string $cpf): bool
    {
        $cpf = preg_replace('/\D/', '', $cpf);

        if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }

        for ($t = 0; $t < 2; $t++) {
            $d = 0;
            for ($i = 0; $i < 9 + $t; $i++) {
                $d += $cpf[$i] * (10 + $t - $i);
            }
            $d = ((10 * $d) % 11) % 10;
            if ($cpf[9 + $t] != $d) {
                return false;
            }
        }

        return true;
    }

    public static function isValidCNPJ(string $cnpj): bool
    {
        $cnpj = preg_replace('/\D/', '', $cnpj);

        if (strlen($cnpj) !== 14 || preg_match('/^(\d)\1{13}$/', $cnpj)) {
            return false;
        }

        for ($t = 0; $t < 2; $t++) {
            $d = 0;
            $pos = $t === 0 ? 4 : 5;

            for ($i = 0; $i < $pos; $i++) {
                $d += $cnpj[$i] * (($t === 0 ? 5 : 6) - $i);
            }

            for ($i = 0; $i < 8; $i++) {
                $d += $cnpj[$pos + $i] * (($t === 0 ? 9 : 10) - $i);
            }

            $d = 11 - ($d % 11);
            $d = $d >= 10 ? 0 : $d;

            if ($cnpj[8 + $t] != $d) {
                return false;
            }
        }

        return true;
    }

    public static function normalizarDocumento(string $documento, string $tipo): string
    {
        return preg_replace('/\D/', '', $documento);
    }

    public static function normalizarCEP(string $cep): string
    {
        return preg_replace('/\D/', '', $cep);
    }

    public static function normalizarTelefone(string $telefone): string
    {
        return preg_replace('/\D/', '', $telefone);
    }

    public static function validarHexColor(string $cor): bool
    {
        return (bool) preg_match('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/', $cor);
    }
}
