# Scorecard

Scorecard stores a satisfaction score, the customer, and the reason in their words.

![List of Customer Satisfaction records in Scorecard](docs/screenshots/list.svg)

![New Satisfaction form in Scorecard](docs/screenshots/form.svg)

![Pocket view of Scorecard](docs/screenshots/pocket.svg)

Scorecard is the Customer Satisfaction for a person in Medellin. The only working list in the admin is **Satisfaction**. Records live in `sat_scores`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Scorecard when they need customer written down before the day moves on. Scorecard stores a satisfaction score, the customer, and the reason in their words. The city on the home page is Medellin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Satisfaction, and add a row. Each row is one customer satisfaction entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Scorecard screens, not a shared mock. The list shows saved rows. The form shows a new satisfaction entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Customer, Score, Their words, Date.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Customer | `customer` | string | free value |
| Score | `score` | int | free value |
| Their words | `words` | text | free value |
| Date | `on_date` | date | free value |

- **Customer** (`customer`) is the string a person fills when they are working in Scorecard. On the Satisfaction screen it is not optional decoration. Example: Customer 1.
- **Score** (`score`) is the int a person fills when they are working in Scorecard. On the Satisfaction screen it is not optional decoration. Example: 3.
- **Their words** (`words`) is the text a person fills when they are working in Scorecard. On the Satisfaction screen it is not optional decoration. Example: Notes for their words on record 1..
- **Date** (`on_date`) is the date a person fills when they are working in Scorecard. On the Satisfaction screen it is not optional decoration. Example: 2026-12-02.

## A worked week

| Customer | Score | Their words | Date |
| --- | --- | --- | --- |
| Customer 1 | 3 | Notes for their words on record 1. | 2026-12-02 |
| Customer 2 | 7 | Notes for their words on record 2. | 2026-12-03 |
| Customer 3 | 11 | Notes for their words on record 3. | 2026-12-04 |

Read the first row as a real entry a person in Medellin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many satisfaction rows exist.
3. Open **Satisfaction**.
4. Create a row. Start with **Customer**.
5. Fill Score, Their words, Date.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Scorecard does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on customer satisfaction.

## Road ahead

- Export the `sat_scores` table when a person asks for their own copy.
- Remind Medellin users the day before a dated **Score** falls due.
- Let two people share one Scorecard login without overwriting each other's last edit.
- Add a quiet weekly email that lists open satisfaction rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

