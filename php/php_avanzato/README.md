# Esercitazioni PHP Avanzato

Raccolta di 6 esercitazioni PHP organizzate a **coppie di file Markdown** (`CONSEGNA.md` con il testo originale integrale + `SOLUZIONE.md` commentata) insieme ai **file sorgente `.php` / `.css`** pronti per essere eseguiti in locale o su Altervista.

## Indice degli esercizi

| # | Argomento | Consegna | Soluzione commentata | Sorgenti |
| :-: | :--- | :---: | :---: | :--- |
| 1 | Ospedale — OOP, ereditarietà, array associativi e agenda | [CONSEGNA.md](./01_Ospedale_OOP/CONSEGNA.md) | [SOLUZIONE.md](./01_Ospedale_OOP/SOLUZIONE.md) | [01_Ospedale_OOP/](./01_Ospedale_OOP/) |
| 2 | Form con metodi GET e POST e controllo codice fiscale | [CONSEGNA.md](./02_GET_e_POST/CONSEGNA.md) | [SOLUZIONE.md](./02_GET_e_POST/SOLUZIONE.md) | [02_GET_e_POST/](./02_GET_e_POST/) |
| 3 | Form dinamica e gestione magazzino (HTML e JSON) | [CONSEGNA.md](./03_Magazzino_Form_Dinamica/CONSEGNA.md) | [SOLUZIONE.md](./03_Magazzino_Form_Dinamica/SOLUZIONE.md) | [03_Magazzino_Form_Dinamica/](./03_Magazzino_Form_Dinamica/) |
| 4 | Sessioni PHP, login e permessi per ruolo (Ospedale + Magazzino) | [CONSEGNA.md](./04_Sessioni_Login/CONSEGNA.md) | [SOLUZIONE.md](./04_Sessioni_Login/SOLUZIONE.md) | [04_Sessioni_Login/](./04_Sessioni_Login/) |
| 5 | Login Manager generico con `interface` | [CONSEGNA.md](./05_Login_Manager/CONSEGNA.md) | [SOLUZIONE.md](./05_Login_Manager/SOLUZIONE.md) | [05_Login_Manager/](./05_Login_Manager/) |
| 6 | *5Ain costruzioni fantastiche* — cookie firmati + sessioni | [CONSEGNA.md](./06_Cantieri_Fantastici/CONSEGNA.md) | [SOLUZIONE.md](./06_Cantieri_Fantastici/SOLUZIONE.md) | [06_Cantieri_Fantastici/](./06_Cantieri_Fantastici/) |

## Account di prova (Esercizi 4, 5 e 6)

| Esercizio / App | Admin / Avanzato | Utente base |
| :--- | :--- | :--- |
| Ospedale (Ex 4 e 5) | `admin` / `admin123` | `mario` / `user123` |
| Magazzino (Ex 4 e 5) | `admin` / `admin123` | `luca` / `user123` |
| Cantieri fantastici (Ex 6) | `capocantiere` / `capo123` | `operaio` / `operaio123` |

## Come eseguire in locale

- **Requisiti:** PHP **8.0+** (utilizzati union type e proprietà tipizzate).
- **Con XAMPP:** copia le cartelle dentro `htdocs/` e apri `http://localhost/<cartella>/`.
- **Con server integrato PHP:** dalla cartella del singolo esercizio esegui:

```bash
php -S localhost:8000
```

e apri `http://localhost:8000` nel browser (per l'esercizio 1: `http://localhost:8000/Ospedale.php`).

> [!NOTE]
> Nell'**Esercizio 2**, ricordati di rinominare `cognomestudente.php` con il cognome reale prima di un'eventuale consegna su Moodle/Altervista e aggiornare l'attributo `action` in `index.php`.
