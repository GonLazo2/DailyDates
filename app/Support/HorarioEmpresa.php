<?php

namespace App\Support;

class HorarioEmpresa
{
    /**
     * @return array<int, array{inicio:string, fin:string, inicio_min:int, fin_min:int}>
     */
    public static function parseRanges(?string $horario): array
    {
        if (!$horario) {
            return [];
        }

        $patron = '/^\s*(\d{2}:\d{2})\s*-\s*(\d{2}:\d{2})(?:\s*\/\s*(\d{2}:\d{2})\s*-\s*(\d{2}:\d{2}))?\s*$/';

        if (!preg_match($patron, $horario, $coincidencias)) {
            return [];
        }

        $tramos = [];
        $tramos[] = [
            'inicio' => $coincidencias[1],
            'fin' => $coincidencias[2],
            'inicio_min' => self::timeToMinutes($coincidencias[1]),
            'fin_min' => self::timeToMinutes($coincidencias[2]),
        ];

        if (!empty($coincidencias[3]) && !empty($coincidencias[4])) {
            $tramos[] = [
                'inicio' => $coincidencias[3],
                'fin' => $coincidencias[4],
                'inicio_min' => self::timeToMinutes($coincidencias[3]),
                'fin_min' => self::timeToMinutes($coincidencias[4]),
            ];
        }

        return $tramos;
    }

    public static function validar(?string $horario): ?string
    {
        $tramos = self::parseRanges($horario);

        if ($tramos === []) {
            return 'El horario no tiene formato válido. Usa, por ejemplo, 09:00 - 18:00 o 09:00 - 14:00 / 16:00 - 20:00.';
        }

        foreach ($tramos as $tramo) {
            if (!self::minuteIsSupported($tramo['inicio']) || !self::minuteIsSupported($tramo['fin'])) {
                return 'Solo se permiten horas en punto o y media (por ejemplo, 09:00 o 09:30).';
            }

            if ($tramo['fin_min'] <= $tramo['inicio_min']) {
                return 'La hora de fin debe ser posterior a la de inicio en cada tramo.';
            }
        }

        if (count($tramos) === 2 && $tramos[1]['inicio_min'] < $tramos[0]['fin_min']) {
            return 'En jornada partida, el segundo tramo debe empezar después de terminar el primero.';
        }

        return null;
    }

    /**
     * @return array<int, string>
     */
    public static function generateSlots(?string $horario): array
    {
        if (self::validar($horario) !== null) {
            return [];
        }

        $slots = [];
        $tramos = self::parseRanges($horario);

        foreach ($tramos as $tramo) {
            $actual = $tramo['inicio_min'];

            while ($actual < $tramo['fin_min']) {
                $slots[] = self::minutesToTime($actual);
                $actual += 30;
            }
        }

        $slots = array_values(array_unique($slots));
        sort($slots);

        return $slots;
    }

    private static function minuteIsSupported(string $hora): bool
    {
        $minutos = (int) substr($hora, 3, 2);
        return $minutos === 0 || $minutos === 30;
    }

    private static function timeToMinutes(string $hora): int
    {
        [$h, $m] = explode(':', $hora);

        return ((int) $h * 60) + (int) $m;
    }

    private static function minutesToTime(int $totalMinutos): string
    {
        $horas = (int) floor($totalMinutos / 60);
        $minutos = $totalMinutos % 60;

        return sprintf('%02d:%02d', $horas, $minutos);
    }
}
