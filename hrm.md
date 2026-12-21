# Human Resource Management

## Stack

- Laravel
- Inertia
- Vue 3
- Tailwind CSS
- MySQL

## Funkcje

- **Logowanie**
  - [ ] Logowanie - throttling 5 prób na minutę
  - [ ] Wyświetlanie błędów - toast
  - [ ] Reset hasła
  - [ ] Hasło - min. 12 znaków, małe i duże litery, cyfry i znak specjalny
  - [ ] Zapamiętaj mnie
- **Role**
  - [ ] Administrator (szef)
  - [ ] Biuro
  - [ ] Pracownik
- **Dashboard**
  - [ ] Podgląd tygodniowy
  - [ ] Rozpoczynanie dniówki
  - [ ] Kończenie dniówki
  - [ ] Zegar liczący, ile już pracujesz
  - [ ] Najbliższe urlopy (3)
  - [ ] Ilość przepracowanych godzin w danym miesiącu
  - [ ] Ilość urlopu wykorzystanego w danym miesiącu, suma pozostałego urlopu
- **Kalendarz miesięczny**: miesięczny podgląd kalendarza dla każdego pracownika
  - [ ] Wyświetlanie czy pracownik: dzis pracuje, ma urlop, chorobowe, w jakich godzinach pracuje
  - [ ] Podział na typ umowy
  - [ ] Podział Administrator / Biuro i Pracownik
- **Zaplanowany czas pracy**
  - [ ] Każdy pracownik wpisuje godziny, w których będzie pracował w danym dniu
- **Wnioski urlopowe**
  - [ ] Wnioski urlopowe
  - [ ] Lista urlopów
- **Ogólne**
  - [ ] Ładowanie szkieletowe (skeleton) podczas wczytywania danych

## Kolory

### Główne

| Nazwa         | Hex       |
| ------------- | --------- |
| Primary       | `#0F5C63` |
| Primary hover | `#0B464C` |
| Primary tint  | `#E3F1F0` |
| Akcent        | `#F2845C` |
| Akcent tint   | `#FDEDE6` |

### Neutralne

| Nazwa             | Hex       |
| ----------------- | --------- |
| Tekst             | `#1E2A32` |
| Tekst pomocniczy  | `#5F6E7A` |
| Obramowanie       | `#DDE3E8` |
| Tło aplikacji     | `#F7F5F2` |
| Karty             | `#FFFFFF` |

### Semantyczne

| Nazwa       | Hex       |
| ----------- | --------- |
| Sukces      | `#2E8B5E` |
| Ostrzeżenie | `#E0A526` |
| Błąd        | `#C93C3C` |
| Informacja  | `#3B6FD0` |

### Typy nieobecności

| Nazwa         | Hex       |
| ------------- | --------- |
| Urlop         | `#7C63D1` |
| L4 / choroba  | `#D9577A` |
| Praca zdalna  | `#3AA5B8` |
| Delegacja     | `#A58B5C` |
| Inne          | `#9AA5AE` |
