<?php

namespace App\Helpers;

class CnpValidator
{
    /**
     * Validează un CNP românesc
     * 
     * @param string $cnp
     * @return array ['valid' => bool, 'birth_date' => string|null, 'errors' => array]
     */
    public static function validate(string $cnp): array
    {
        $errors = [];
        
        // Curăță CNP-ul (elimină spațiile și caracterele non-digitale)
        $cnp = preg_replace('/[^0-9]/', '', $cnp);
        
        // Verifică lungimea
        if (strlen($cnp) !== 13) {
            $errors[] = 'CNP-ul trebuie să conțină exact 13 cifre.';
            return ['valid' => false, 'birth_date' => null, 'errors' => $errors];
        }
        
        // Verifică că toate caracterele sunt cifre
        if (!ctype_digit($cnp)) {
            $errors[] = 'CNP-ul poate conține doar cifre.';
            return ['valid' => false, 'birth_date' => null, 'errors' => $errors];
        }
        
        // Extrage componentele CNP-ului
        $sex = $cnp[0];
        $year = substr($cnp, 1, 2);
        $month = substr($cnp, 3, 2);
        $day = substr($cnp, 5, 2);
        $county = substr($cnp, 7, 2);
        $sequential = substr($cnp, 9, 3);
        $control = $cnp[12];
        
        // Verifică sexul (1-8)
        if (!in_array($sex, ['1', '2', '3', '4', '5', '6', '7', '8'])) {
            $errors[] = 'Prima cifră a CNP-ului nu este validă.';
            return ['valid' => false, 'birth_date' => null, 'errors' => $errors];
        }
        
        // Verifică luna (01-12)
        if ($month < 1 || $month > 12) {
            $errors[] = 'Luna din CNP nu este validă.';
            return ['valid' => false, 'birth_date' => null, 'errors' => $errors];
        }
        
        // Verifică ziua (01-31)
        if ($day < 1 || $day > 31) {
            $errors[] = 'Ziua din CNP nu este validă.';
            return ['valid' => false, 'birth_date' => null, 'errors' => $errors];
        }
        
        // Verifică județul (01-52)
        if ($county < 1 || $county > 52) {
            $errors[] = 'Județul din CNP nu este valid.';
            return ['valid' => false, 'birth_date' => null, 'errors' => $errors];
        }
        
        // Determină anul complet
        $fullYear = self::getFullYear($sex, $year);
        
        // Verifică dacă data este validă
        if (!checkdate($month, $day, $fullYear)) {
            $errors[] = 'Data din CNP nu este validă.';
            return ['valid' => false, 'birth_date' => null, 'errors' => $errors];
        }
        
        // Verifică cifra de control
        if (!self::validateControlDigit($cnp)) {
            $errors[] = 'Cifra de control a CNP-ului nu este validă.';
            return ['valid' => false, 'birth_date' => null, 'errors' => $errors];
        }
        
        // Formatează data nașterii
        $birthDate = sprintf('%04d-%02d-%02d', $fullYear, $month, $day);
        
        return [
            'valid' => true,
            'birth_date' => $birthDate,
            'errors' => []
        ];
    }
    
    /**
     * Determină anul complet bazat pe sex și ultimele două cifre
     */
    private static function getFullYear(string $sex, string $year): int
    {
        $yearInt = (int) $year;
        $currentYear = (int) date('Y');
        $currentCentury = (int) floor($currentYear / 100) * 100;
        
        // Pentru persoanele născute între 1900-1999 (sex 1,2,3,4)
        if (in_array($sex, ['1', '2', '3', '4'])) {
            return 1900 + $yearInt;
        }
        
        // Pentru persoanele născute între 2000-2099 (sex 5,6,7,8)
        if (in_array($sex, ['5', '6', '7', '8'])) {
            return 2000 + $yearInt;
        }
        
        return $currentCentury + $yearInt;
    }
    
    /**
     * Validează cifra de control a CNP-ului
     */
    private static function validateControlDigit(string $cnp): bool
    {
        $weights = [2, 7, 9, 1, 4, 6, 3, 5, 8, 2, 7, 9];
        $sum = 0;
        
        for ($i = 0; $i < 12; $i++) {
            $sum += (int) $cnp[$i] * $weights[$i];
        }
        
        $remainder = $sum % 11;
        // Algoritmul corect pentru cifra de control CNP românesc
        $controlDigit = $remainder < 10 ? $remainder : 1;
        
        return $controlDigit === (int) $cnp[12];
    }
    
    /**
     * Extrage informații din CNP
     */
    public static function getInfo(string $cnp): array
    {
        $validation = self::validate($cnp);
        
        if (!$validation['valid']) {
            return $validation;
        }
        
        $cnp = preg_replace('/[^0-9]/', '', $cnp);
        $sex = $cnp[0];
        
        $sexInfo = [
            '1' => 'Bărbat născut între 1900-1999',
            '2' => 'Femeie născută între 1900-1999',
            '3' => 'Bărbat născut între 1800-1899',
            '4' => 'Femeie născută între 1800-1899',
            '5' => 'Bărbat născut între 2000-2099',
            '6' => 'Femeie născută între 2000-2099',
            '7' => 'Rezident străin bărbat',
            '8' => 'Rezident străin femeie',
        ];
        
        return [
            'valid' => true,
            'birth_date' => $validation['birth_date'],
            'sex_info' => $sexInfo[$sex] ?? 'Necunoscut',
            'errors' => []
        ];
    }
}
