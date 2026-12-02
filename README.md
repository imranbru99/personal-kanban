# Laneboard

Laneboard is a one-person kanban: backlog, doing, and done, with a limit on doing.

![List of Personal Kanban records in Laneboard](docs/screenshots/list.svg)

![New Lanes form in Laneboard](docs/screenshots/form.svg)

![Pocket view of Laneboard](docs/screenshots/pocket.svg)

Laneboard is the Personal Kanban for a person in Austin. The only working list in the admin is **Lanes**. Records live in `lane_cards`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Laneboard when they need card written down before the day moves on. Laneboard is a one-person kanban: backlog, doing, and done, with a limit on doing. The city on the home page is Austin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Lanes, and add a row. Each row is one personal kanban entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Laneboard screens, not a shared mock. The list shows saved rows. The form shows a new lanes entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Card, Lane, Within doing limit, Why pulled.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Card | `card` | string | free value |
| Lane | `lane` | select | backlog, doing, done |
| Within doing limit | `wip_ok` | bool | free value |
| Why pulled | `pull_note` | text | free value |

- **Card** (`card`) is the string a person fills when they are working in Laneboard. On the Lanes screen it is not optional decoration. Example: Card 1.
- **Lane** (`lane`) is the select a person fills when they are working in Laneboard. On the Lanes screen it is not optional decoration. Example: backlog.
- **Within doing limit** (`wip_ok`) is the bool a person fills when they are working in Laneboard. On the Lanes screen it is not optional decoration. Example: yes.
- **Why pulled** (`pull_note`) is the text a person fills when they are working in Laneboard. On the Lanes screen it is not optional decoration. Example: Notes for why pulled on record 1..

## Sample entries

| Card | Lane | Within doing limit | Why pulled |
| --- | --- | --- | --- |
| Card 1 | backlog | yes | Notes for why pulled on record 1. |
| Card 2 | doing | no | Notes for why pulled on record 2. |
| Card 3 | done | yes | Notes for why pulled on record 3. |

Read the first row as a real entry a person in Austin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many lanes rows exist.
3. Open **Lanes**.
4. Create a row. Start with **Card**.
5. Fill Lane, Within doing limit, Why pulled.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Laneboard does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on personal kanban.

## Later

- Export the `lane_cards` table when a person asks for their own copy.
- Remind Austin users the day before a dated **Lane** falls due.
- Let two people share one Laneboard login without overwriting each other's last edit.
- Add a quiet weekly email that lists open lanes rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

