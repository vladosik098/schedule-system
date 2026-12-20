# System do planowania zajęć na uczelni

Aplikacja webowa wspomagająca zarządzanie harmonogramem zajęć akademickich, zasobami uczelni (wykładowcy, sale, grupy, kierunki) oraz semestrami, wraz z publicznym widokiem planu dla studentów oraz eksportem do PDF i iCalendar (`.ics`).

**Zespół nr T4:**
- Vladyslav Slavinskyi
- Snizhana Barchukova *(pełniąca obowiązki lidera zespołu)*
- Vadym Volynets

---

## Główne funkcjonalności

- **Zarządzanie strukturą uczelni (CRUD):**
  - **Kierunki studiów** (`/kierunki`)
  - **Grupy dziekańskie** (`/grupy`) wraz z przypisaniem do kierunku oraz określeniem liczebności studentów (`liczba_studentow`)
  - **Wykładowcy** (`/wykladowcy`) oraz harmonogram ich **dostępności czasowej** (`/wykladowcy/{id}/dostepnosc`)
  - **Sale dydaktyczne** (`/sale`) wraz z określeniem budynku oraz pojemności (`pojemnosc`)
- **Zarządzanie semestrami (`/semestry`):**
  - Tworzenie, edycja i usuwanie semestrów z datami rozpoczęcia i zakończenia
  - Ustawianie **aktywnego semestru** (domyślny kontekst w widokach planów oraz wskaźnik w górnym pasku)
  - **Archiwizacja** zakończonych semestrów oraz przywracanie ich z archiwum
- **Planowanie przedmiotów i zajęć (`/przedmioty`):**
  - Przypisywanie przedmiotów do semestru, grupy, kierunku, wykładowcy oraz sali
  - Wyszukiwanie po nazwie, filtrowanie po dniu tygodnia oraz semestrze
  - Kopiowanie istniejących wpisów planu
  - Walidacja dostępności wykładowcy, zajętości sali oraz **ostrzeżenia o przekroczeniu pojemności sali**
  - Obsługa statusów zajęć: `Normalne`, `Zastępstwo` (z przypisaniem wykładowcy zastępczego) oraz `Odwołane` wraz z uwagami
- **Wykrywanie konfliktów (`/konflikty`):**
  - Automatyczne wykrywanie kolizji sal, wykładowców i grup w tym samym czasie i semestrze z bezpośrednim przejściem do edycji
- **Raport obciążenia dydaktycznego (`/raporty/obciazenie`):**
  - Zestawienie tygodniowej liczby godzin wykładów i laboratoriów dla każdego wykładowcy (z wyłączeniem zajęć odwołanych)
- **Widoki planów i eksport danych:**
  - Indywidualne plany wykładowców (`/wykladowcy/{id}/plan`), grup (`/grupy/{id}/plan`) oraz sal (`/sale/{id}/plan`)
  - **Publiczny widok planu dla studentów** (`/plan`) bez opcji administracyjnych, przystosowany do urządzeń mobilnych
  - **Eksport do PDF** (`barryvdh/laravel-dompdf`) z obsługą polskich znaków
  - **Eksport do iCalendar (`.ics`)** umożliwiający import planu do Google Calendar, Apple Calendar i Outlooka

---

## Technologie

- **Backend:** PHP 8.4, Laravel 13
- **Frontend:** Blade Templates, Bootstrap 5.3, Bootstrap Icons
- **Baza danych:** MySQL
- **Biblioteki zewnętrzne:** `barryvdh/laravel-dompdf` (generowanie PDF)
- **Środowisko lokalne:** Laragon (Apache/Nginx, MySQL, PHP)

---

## Instalacja i uruchomienie lokalne

1. **Sklonuj repozytorium lub rozpakuj kod źródłowy:**
   ```bash
   git clone https://github.com/vladosik098/schedule-system.git
   cd schedule-system
   ```

2. **Zainstaluj zależności PHP (Composer):**
   ```bash
   composer install
   ```

3. **Skonfiguruj plik środowiskowy `.env`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Uzupełnij dane połączenia z bazą danych MySQL w pliku `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=plan_zajec
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Uruchom migracje bazy danych:**
   ```bash
   php artisan migrate
   ```

5. **Uruchom serwer deweloperski:**
   ```bash
   php artisan serve
   ```
   Aplikacja będzie dostępna pod adresem `http://127.0.0.1:8000` (panel główny) oraz `http://127.0.0.1:8000/plan` (publiczny widok dla studentów).

---

## Główne ścieżki aplikacji

| Ścieżka | Opis |
| :--- | :--- |
| `/` | Panel główny administratora (Dashboard) |
| `/przedmioty` | Lista przedmiotów z wyszukiwaniem, filtrami i eksportem PDF |
| `/semestry` | Zarządzanie semestrami, aktywnym semestrem i archiwum |
| `/wykladowcy` | Lista wykładowców, ich dostępność i plany zajęć |
| `/grupy` | Lista grup dziekańskich i ich plany zajęć |
| `/sale` | Lista sal dydaktycznych i ich plany zajęć |
| `/kierunki` | Lista kierunków studiów |
| `/konflikty` | Raport wykrytych konfliktów w planie zajęć |
| `/raporty/obciazenie` | Raport obciążenia dydaktycznego wykładowców (pensum) |
| `/plan` | Publiczny widok planu zajęć dla studentów |
