<?php

class PasswordPolicyService
{
    public function validate(string $password, string $email = ""): array
    {
        $errors = [];

        $len = mb_strlen($password);

        $hasLower = (bool) preg_match('/[a-z]/', $password);
        $hasUpper = (bool) preg_match('/[A-Z]/', $password);
        $hasDigit = (bool) preg_match('/[0-9]/', $password);
        $hasSymbol = (bool) preg_match('/[^a-zA-Z0-9]/', $password);

        $types = ($hasLower ? 1 : 0) + ($hasUpper ? 1 : 0) + ($hasDigit ? 1 : 0) + ($hasSymbol ? 1 : 0);

        $ok = ($len >= 12) || ($len >= 8 && $types >= 3);
        if (!$ok) {
            $errors[] = "Mot de passe trop faible (12 caractères min).";
        }

        $common = ["password", "123456", "12345678", "azerty", "qwerty", "admin", "motdepasse"];
        if (in_array(mb_strtolower($password), $common, true)) {
            $errors[] = "Mot de passe trop courant.";
        }

        if ($email !== "") {
            $e = mb_strtolower($email);
            $p = mb_strtolower($password);
            $userPart = explode("@", $e)[0] ?? "";
            if ($userPart !== "" && str_contains($p, $userPart)) {
                $errors[] = "Le mot de passe ne doit pas contenir l'email.";
            }
        }

        return $errors;
    }
}