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
use Illuminate\Support\Facades\Schema;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Przedmiot::truncate();
        DostepnoscWykladowcy::truncate();
        Grupa::truncate();
        Sala::truncate();
        Wykladowca::truncate();
        Kierunek::truncate();
        Semestr::truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Semestry
        $sem6 = Semestr::create([
            'nazwa' => 'Semestr 6 – Letni 2025/2026',
            'rok_akademicki' => '2025/2026',
            'data_rozpoczecia' => '2026-02-27',
            'data_zakonczenia' => '2026-06-21',
            'czy_aktywny' => false,
            'czy_zarchiwizowany' => true,
        ]);

        $sem7 = Semestr::create([
            'nazwa' => 'Semestr 7 – Zimowy 2026/2027',
            'rok_akademicki' => '2026/2027',
            'data_rozpoczecia' => '2026-10-13',
            'data_zakonczenia' => '2027-01-25',
            'czy_aktywny' => true,
            'czy_zarchiwizowany' => false,
        ]);

        // 2. Kierunek
        $inf = Kierunek::create(['nazwa' => 'Informatyka (studia stacjonarne)']);

        // 3. Grupy
        $gP1   = Grupa::create(['nazwa' => 'P1',        'kierunek_id' => $inf->id, 'liczba_studentow' => 18]);
        $gP2   = Grupa::create(['nazwa' => 'P2',        'kierunek_id' => $inf->id, 'liczba_studentow' => 22]);
        $gP3   = Grupa::create(['nazwa' => 'P3',        'kierunek_id' => $inf->id, 'liczba_studentow' => 20]);
        $gC1   = Grupa::create(['nazwa' => 'C1',        'kierunek_id' => $inf->id, 'liczba_studentow' => 32]);
        $gC2   = Grupa::create(['nazwa' => 'C2',        'kierunek_id' => $inf->id, 'liczba_studentow' => 28]);
        $gZin1 = Grupa::create(['nazwa' => 'Gr-1 (ZIN)', 'kierunek_id' => $inf->id, 'liczba_studentow' => 16]);
        $gZin2 = Grupa::create(['nazwa' => 'Gr-2 (ZIN)', 'kierunek_id' => $inf->id, 'liczba_studentow' => 16]);
        $gZin3 = Grupa::create(['nazwa' => 'Gr-3 (ZIN)', 'kierunek_id' => $inf->id, 'liczba_studentow' => 16]);

        // 4. Wykładowcy
        $wPK  = Wykladowca::create(['imie' => 'Piotr',      'nazwisko' => 'Knychała',          'email' => 'p.knychala@uczelnia.pl']);
        $wMR  = Wykladowca::create(['imie' => 'Maciej',     'nazwisko' => 'Rymarz',            'email' => 'm.rymarz@uczelnia.pl']);
        $wTS  = Wykladowca::create(['imie' => 'Tomasz',     'nazwisko' => 'Smolarek',          'email' => 't.smolarek@uczelnia.pl']);
        $wMS  = Wykladowca::create(['imie' => 'Małgorzata', 'nazwisko' => 'Spychalska',        'email' => 'm.spychalska@uczelnia.pl']);
        $wZS  = Wykladowca::create(['imie' => 'Zbigniew',   'nazwisko' => 'Szpunar',           'email' => 'z.szpunar@uczelnia.pl']);
        $wESH = Wykladowca::create(['imie' => 'Ewa',        'nazwisko' => 'Szpunar-Huk',       'email' => 'e.szpunar-huk@uczelnia.pl']);
        $wAGZ = Wykladowca::create(['imie' => 'Andrzej',    'nazwisko' => 'Gawrych-Żukowski',  'email' => 'a.gawrych@uczelnia.pl']);
        $wAK  = Wykladowca::create(['imie' => 'Andrzej',    'nazwisko' => 'Kwiatkowski',       'email' => 'a.kwiatkowski@uczelnia.pl']);
        $wAS  = Wykladowca::create(['imie' => 'Andrzej',    'nazwisko' => 'Syguła',            'email' => 'a.sygula@uczelnia.pl']);

        // 5. Dostępność wykładowców
        foreach ([$wPK, $wMR, $wTS, $wMS, $wZS, $wESH, $wAGZ, $wAK, $wAS] as $w) {
            foreach (['Poniedziałek', 'Wtorek', 'Środa', 'Czwartek', 'Piątek'] as $dzien) {
                DostepnoscWykladowcy::create([
                    'wykladowca_id' => $w->id,
                    'dzien' => $dzien,
                    'od' => '08:00:00',
                    'do' => '20:30:00',
                ]);
            }
        }

        // 6. Sale
        $s200CO   = Sala::create(['nazwa' => 's.200_CO',           'budynek' => 'Budynek CO',   'pojemnosc' => 45]);
        $s102CO   = Sala::create(['nazwa' => 's.102_CO',           'budynek' => 'Budynek CO',   'pojemnosc' => 100]);
        $s1CO     = Sala::create(['nazwa' => 's.1_CO',             'budynek' => 'Budynek CO',   'pojemnosc' => 25]);
        $s2CO     = Sala::create(['nazwa' => 's.2_CO',             'budynek' => 'Budynek CO',   'pojemnosc' => 25]);
        $s3CO     = Sala::create(['nazwa' => 's.3_CO',             'budynek' => 'Budynek CO',   'pojemnosc' => 25]);
        $s107CO   = Sala::create(['nazwa' => 's.107_CO',           'budynek' => 'Budynek CO',   'pojemnosc' => 30]);
        $s27EM    = Sala::create(['nazwa' => 's.27_EM',            'budynek' => 'Budynek EM',   'pojemnosc' => 60]);
        $sDiscord = Sala::create(['nazwa' => 'Zdalnie (Discord)',  'budynek' => 'Tryb zdalny',  'pojemnosc' => 100]);
        $sTeams   = Sala::create(['nazwa' => 'Zdalnie (MS Teams)', 'budynek' => 'Tryb zdalny',  'pojemnosc' => 100]);

        // 7. Przedmioty – Semestr 7 (Zimowy 2026/2027)
        $zajeciaSem7 = [
            [
                'nazwa' => 'Projekt zespołowy 2 (PZS2)',
                'typ' => 'Laboratorium',
                'wykladowca_id' => $wMR->id,
                'sala_id' => $sDiscord->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gP1->id,
                'semestr_id' => $sem7->id,
                'status' => 'Normalne',
                'dzien' => 'Poniedziałek',
                'od' => '15:45:00',
                'do' => '20:00:00',
            ],
            [
                'nazwa' => 'Projekt zespołowy 2 (PZS2)',
                'typ' => 'Laboratorium',
                'wykladowca_id' => $wZS->id,
                'sala_id' => $sDiscord->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gP2->id,
                'semestr_id' => $sem7->id,
                'status' => 'Normalne',
                'dzien' => 'Poniedziałek',
                'od' => '15:45:00',
                'do' => '20:00:00',
            ],
            [
                'nazwa' => 'Projekt zespołowy 2 (PZS2)',
                'typ' => 'Laboratorium',
                'wykladowca_id' => $wTS->id,
                'sala_id' => $sDiscord->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gP3->id,
                'semestr_id' => $sem7->id,
                'status' => 'Normalne',
                'dzien' => 'Poniedziałek',
                'od' => '15:45:00',
                'do' => '20:00:00',
            ],
            [
                'nazwa' => 'Zadanie inżynierskie 2 (ZIN2)',
                'typ' => 'Laboratorium',
                'wykladowca_id' => $wPK->id,
                'sala_id' => $sDiscord->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gZin1->id,
                'semestr_id' => $sem7->id,
                'status' => 'Normalne',
                'dzien' => 'Wtorek',
                'od' => '15:45:00',
                'do' => '20:00:00',
            ],
            [
                'nazwa' => 'Zadanie inżynierskie 2 (ZIN2)',
                'typ' => 'Laboratorium',
                'wykladowca_id' => $wZS->id,
                'sala_id' => $sDiscord->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gZin2->id,
                'semestr_id' => $sem7->id,
                'status' => 'Zastępstwo',
                'zastepca_id' => $wESH->id,
                'uwagi' => 'Konsultacje projektowe',
                'dzien' => 'Wtorek',
                'od' => '15:45:00',
                'do' => '20:00:00',
            ],
            [
                'nazwa' => 'Zadanie inżynierskie 2 (ZIN2)',
                'typ' => 'Laboratorium',
                'wykladowca_id' => $wESH->id,
                'sala_id' => $sDiscord->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gZin3->id,
                'semestr_id' => $sem7->id,
                'status' => 'Normalne',
                'dzien' => 'Wtorek',
                'od' => '15:45:00',
                'do' => '20:00:00',
            ],
            [
                'nazwa' => 'Przedsiębiorczość indywidualna (PRIN)',
                'typ' => 'Wykład',
                'wykladowca_id' => $wMS->id,
                'sala_id' => $s200CO->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gC1->id,
                'semestr_id' => $sem7->id,
                'status' => 'Normalne',
                'dzien' => 'Czwartek',
                'od' => '08:45:00',
                'do' => '11:15:00',
            ],
            [
                'nazwa' => 'Przedsiębiorczość indywidualna (PRIN)',
                'typ' => 'Laboratorium',
                'wykladowca_id' => $wMS->id,
                'sala_id' => $s200CO->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gC2->id,
                'semestr_id' => $sem7->id,
                'status' => 'Normalne',
                'dzien' => 'Czwartek',
                'od' => '11:30:00',
                'do' => '13:00:00',
            ],
            [
                'nazwa' => 'Przedsiębiorczość indywidualna (PRIN)',
                'typ' => 'Wykład',
                'wykladowca_id' => $wMS->id,
                'sala_id' => $s200CO->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gC1->id,
                'semestr_id' => $sem7->id,
                'status' => 'Normalne',
                'dzien' => 'Piątek',
                'od' => '08:45:00',
                'do' => '13:00:00',
            ],
            [
                'nazwa' => 'Seminarium dyplomowe',
                'typ' => 'Laboratorium',
                'wykladowca_id' => $wMS->id,
                'sala_id' => $s200CO->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gP1->id,
                'semestr_id' => $sem7->id,
                'status' => 'Normalne',
                'dzien' => 'Czwartek',
                'od' => '10:30:00',
                'do' => '12:00:00',
            ],
        ];

        // 8. Przedmioty – Semestr 6 (Letni 2025/2026 – Archiwalny)
        $zajeciaSem6 = [
            [
                'nazwa' => 'Bezpieczeństwo i ochrona danych (BIOD)',
                'typ' => 'Wykład',
                'wykladowca_id' => $wAGZ->id,
                'sala_id' => $sDiscord->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gC1->id,
                'semestr_id' => $sem6->id,
                'status' => 'Normalne',
                'dzien' => 'Wtorek',
                'od' => '10:00:00',
                'do' => '11:30:00',
            ],
            [
                'nazwa' => 'Programowanie urządzeń przenośnych (PRUP)',
                'typ' => 'Laboratorium',
                'wykladowca_id' => $wAS->id,
                'sala_id' => $sTeams->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gP1->id,
                'semestr_id' => $sem6->id,
                'status' => 'Normalne',
                'dzien' => 'Wtorek',
                'od' => '11:45:00',
                'do' => '13:15:00',
            ],
            [
                'nazwa' => 'Projekt zespołowy 1 (PZS1)',
                'typ' => 'Laboratorium',
                'wykladowca_id' => $wMR->id,
                'sala_id' => $s1CO->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gP1->id,
                'semestr_id' => $sem6->id,
                'status' => 'Normalne',
                'dzien' => 'Środa',
                'od' => '15:00:00',
                'do' => '19:00:00',
            ],
            [
                'nazwa' => 'Projekt zespołowy 1 (PZS1)',
                'typ' => 'Laboratorium',
                'wykladowca_id' => $wTS->id,
                'sala_id' => $s2CO->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gP3->id,
                'semestr_id' => $sem6->id,
                'status' => 'Normalne',
                'dzien' => 'Środa',
                'od' => '15:00:00',
                'do' => '19:00:00',
            ],
            [
                'nazwa' => 'Problemy społeczne i zawodowe informatyki (PSZI)',
                'typ' => 'Wykład',
                'wykladowca_id' => $wESH->id,
                'sala_id' => $s102CO->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gC1->id,
                'semestr_id' => $sem6->id,
                'status' => 'Normalne',
                'dzien' => 'Czwartek',
                'od' => '08:45:00',
                'do' => '11:15:00',
            ],
            [
                'nazwa' => 'Programowanie urządzeń przenośnych (PRUP)',
                'typ' => 'Wykład',
                'wykladowca_id' => $wPK->id,
                'sala_id' => $s27EM->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gC1->id,
                'semestr_id' => $sem6->id,
                'status' => 'Normalne',
                'dzien' => 'Czwartek',
                'od' => '11:30:00',
                'do' => '14:00:00',
            ],
            [
                'nazwa' => 'Etyka zawodowa (ETZA)',
                'typ' => 'Wykład',
                'wykladowca_id' => $wAK->id,
                'sala_id' => $s102CO->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gC1->id,
                'semestr_id' => $sem6->id,
                'status' => 'Normalne',
                'dzien' => 'Piątek',
                'od' => '09:30:00',
                'do' => '12:00:00',
            ],
            [
                'nazwa' => 'Zarządzanie projektem informatycznym (ZPIN)',
                'typ' => 'Wykład',
                'wykladowca_id' => $wESH->id,
                'sala_id' => $s102CO->id,
                'kierunek_id' => $inf->id,
                'grupa_id' => $gC1->id,
                'semestr_id' => $sem6->id,
                'status' => 'Normalne',
                'dzien' => 'Piątek',
                'od' => '12:15:00',
                'do' => '14:45:00',
            ],
        ];

        foreach (array_merge($zajeciaSem7, $zajeciaSem6) as $z) {
            Przedmiot::create($z);
        }
    }
}
