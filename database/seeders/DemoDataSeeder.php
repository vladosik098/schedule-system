<?php

namespace Database\Seeders;

use App\Models\DostepnoscWykladowcy;
use App\Models\Grupa;
use App\Models\Kierunek;
use App\Models\Przedmiot;
use App\Models\Sala;
use App\Models\Semestr;
use App\Models\Wykladowca;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Semestry
        $semLetni25 = Semestr::firstOrCreate(
            ['nazwa' => 'Semestr Letni 2025/2026'],
            [
                'rok_akademicki' => '2025/2026',
                'data_rozpoczecia' => '2026-03-01',
                'data_zakonczenia' => '2026-06-30',
                'czy_aktywny' => false,
                'czy_zarchiwizowany' => true,
            ]
        );

        $semZimowy26 = Semestr::firstOrCreate(
            ['nazwa' => 'Semestr Zimowy 2026/2027'],
            [
                'rok_akademicki' => '2026/2027',
                'data_rozpoczecia' => '2026-10-01',
                'data_zakonczenia' => '2027-02-15',
                'czy_aktywny' => true,
                'czy_zarchiwizowany' => false,
            ]
        );
        $semZimowy26->ustawJakoAktywny();

        Semestr::firstOrCreate(
            ['nazwa' => 'Semestr Letni 2026/2027'],
            [
                'rok_akademicki' => '2026/2027',
                'data_rozpoczecia' => '2027-03-01',
                'data_zakonczenia' => '2027-06-30',
                'czy_aktywny' => false,
                'czy_zarchiwizowany' => false,
            ]
        );

        // 2. Kierunki
        $inf = Kierunek::firstOrCreate(['nazwa' => 'Informatyka']);
        $zip = Kierunek::firstOrCreate(['nazwa' => 'Zarządzanie i Inżynieria Produkcji']);

        // 3. Grupy
        $gInf1a = Grupa::firstOrCreate(['nazwa' => 'INF-1A'], ['kierunek_id' => $inf->id, 'liczba_studentow' => 28]);
        $gInf1b = Grupa::firstOrCreate(['nazwa' => 'INF-1B'], ['kierunek_id' => $inf->id, 'liczba_studentow' => 24]);
        $gInf2a = Grupa::firstOrCreate(['nazwa' => 'INF-2A'], ['kierunek_id' => $inf->id, 'liczba_studentow' => 36]);
        $gZip1a = Grupa::firstOrCreate(['nazwa' => 'ZIP-1A'], ['kierunek_id' => $zip->id, 'liczba_studentow' => 22]);

        // 4. Wykładowcy
        $w1 = Wykladowca::firstOrCreate(['email' => 'j.kowalski@uczelnia.pl'], ['imie' => 'Jan', 'nazwisko' => 'Kowalski']);
        $w2 = Wykladowca::firstOrCreate(['email' => 'a.nowak@uczelnia.pl'], ['imie' => 'Anna', 'nazwisko' => 'Nowak']);
        $w3 = Wykladowca::firstOrCreate(['email' => 'p.wisniewski@uczelnia.pl'], ['imie' => 'Piotr', 'nazwisko' => 'Wiśniewski']);
        $w4 = Wykladowca::firstOrCreate(['email' => 'k.zielinska@uczelnia.pl'], ['imie' => 'Katarzyna', 'nazwisko' => 'Zielińska']);

        // 5. Dostępność wykładowców
        foreach ([$w1, $w2, $w3, $w4] as $w) {
            foreach (['Poniedziałek', 'Wtorek', 'Środa', 'Czwartek', 'Piątek'] as $dzien) {
                DostepnoscWykladowcy::firstOrCreate(
                    ['wykladowca_id' => $w->id, 'dzien' => $dzien],
                    ['od' => '08:00:00', 'do' => '18:00:00']
                );
            }
        }

        // 6. Sale
        $sA101 = Sala::firstOrCreate(['nazwa' => 'A-101'], ['budynek' => 'Budynek A', 'pojemnosc' => 120]);
        $sB204 = Sala::firstOrCreate(['nazwa' => 'B-204'], ['budynek' => 'Budynek B', 'pojemnosc' => 30]);
        $sC12  = Sala::firstOrCreate(['nazwa' => 'C-12'],  ['budynek' => 'Budynek C', 'pojemnosc' => 25]);
        $sB105 = Sala::firstOrCreate(['nazwa' => 'B-105'], ['budynek' => 'Budynek B', 'pojemnosc' => 40]);

        // 7. Przedmioty (tylko jeśli w aktywnym semestrze jest mało zajęć, żeby nie dublować)
        if (Przedmiot::where('semestr_id', $semZimowy26->id)->count() === 0) {
            $zajecia = [
                [
                    'nazwa' => 'Programowanie Zespołowe (PZS)',
                    'typ' => 'Wykład',
                    'wykladowca_id' => $w1->id,
                    'sala_id' => $sA101->id,
                    'kierunek_id' => $inf->id,
                    'grupa_id' => $gInf1a->id,
                    'semestr_id' => $semZimowy26->id,
                    'status' => 'Normalne',
                    'dzien' => 'Poniedziałek',
                    'od' => '08:30:00',
                    'do' => '10:00:00',
                ],
                [
                    'nazwa' => 'Bazy Danych SQL',
                    'typ' => 'Laboratorium',
                    'wykladowca_id' => $w2->id,
                    'sala_id' => $sB204->id,
                    'kierunek_id' => $inf->id,
                    'grupa_id' => $gInf1a->id,
                    'semestr_id' => $semZimowy26->id,
                    'status' => 'Zastępstwo',
                    'zastepca_id' => $w3->id,
                    'uwagi' => 'Wyjazd na konferencję naukową',
                    'dzien' => 'Poniedziałek',
                    'od' => '10:15:00',
                    'do' => '11:45:00',
                ],
                [
                    'nazwa' => 'Aplikacje Webowe (Laravel)',
                    'typ' => 'Laboratorium',
                    'wykladowca_id' => $w3->id,
                    'sala_id' => $sB204->id,
                    'kierunek_id' => $inf->id,
                    'grupa_id' => $gInf2a->id, // 36 studentów > 30 miejsc (ostrzeżenie pojemności!)
                    'semestr_id' => $semZimowy26->id,
                    'status' => 'Normalne',
                    'dzien' => 'Wtorek',
                    'od' => '12:00:00',
                    'do' => '13:30:00',
                ],
                [
                    'nazwa' => 'Inżynieria Oprogramowania',
                    'typ' => 'Wykład',
                    'wykladowca_id' => $w1->id,
                    'sala_id' => $sA101->id,
                    'kierunek_id' => $inf->id,
                    'grupa_id' => $gInf1b->id,
                    'semestr_id' => $semZimowy26->id,
                    'status' => 'Normalne',
                    'dzien' => 'Środa',
                    'od' => '10:00:00',
                    'do' => '11:30:00',
                ],
                [
                    'nazwa' => 'Zarządzanie Projektami IT',
                    'typ' => 'Wykład',
                    'wykladowca_id' => $w1->id, // Celowy konflikt wykładowcy i sali w środę 10:00-11:30
                    'sala_id' => $sA101->id,
                    'kierunek_id' => $zip->id,
                    'grupa_id' => $gZip1a->id,
                    'semestr_id' => $semZimowy26->id,
                    'status' => 'Normalne',
                    'dzien' => 'Środa',
                    'od' => '10:30:00',
                    'do' => '12:00:00',
                ],
                [
                    'nazwa' => 'Język Angielski Techniczny (ENG)',
                    'typ' => 'Laboratorium',
                    'wykladowca_id' => $w4->id,
                    'sala_id' => $sC12->id,
                    'kierunek_id' => $inf->id,
                    'grupa_id' => $gInf1a->id,
                    'semestr_id' => $semZimowy26->id,
                    'status' => 'Odwołane',
                    'uwagi' => 'Zajęcia odwołane – konsultacje online',
                    'dzien' => 'Czwartek',
                    'od' => '09:00:00',
                    'do' => '10:30:00',
                ],
                [
                    'nazwa' => 'Algorytmy i Struktury Danych',
                    'typ' => 'Wykład',
                    'wykladowca_id' => $w2->id,
                    'sala_id' => $sB105->id,
                    'kierunek_id' => $inf->id,
                    'grupa_id' => $gInf1a->id,
                    'semestr_id' => $semZimowy26->id,
                    'status' => 'Normalne',
                    'dzien' => 'Piątek',
                    'od' => '11:00:00',
                    'do' => '12:30:00',
                ],
                // Archiwalny semestr
                [
                    'nazwa' => 'Podstawy Programowania',
                    'typ' => 'Wykład',
                    'wykladowca_id' => $w3->id,
                    'sala_id' => $sA101->id,
                    'kierunek_id' => $inf->id,
                    'grupa_id' => $gInf1a->id,
                    'semestr_id' => $semLetni25->id,
                    'status' => 'Normalne',
                    'dzien' => 'Poniedziałek',
                    'od' => '08:30:00',
                    'do' => '10:00:00',
                ],
            ];

            foreach ($zajecia as $z) {
                Przedmiot::create($z);
            }
        }
    }
}
