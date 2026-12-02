# Onefocus

Onefocus records a single block of attention, what you refused, and when the block ended.

![List of Focus Mode App records in Onefocus](docs/screenshots/list.svg)

![New Focus form in Onefocus](docs/screenshots/form.svg)

![Pocket view of Onefocus](docs/screenshots/pocket.svg)

Onefocus is the Focus Mode App for a person in Lisbon. The only working list in the admin is **Focus**. Records live in `focus_blocks`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Onefocus when they need intention written down before the day moves on. Onefocus records a single block of attention, what you refused, and when the block ended. The city on the home page is Lisbon because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Focus, and add a row. Each row is one focus mode app entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Onefocus screens, not a shared mock. The list shows saved rows. The form shows a new focus entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Intention, Minutes, What you refused, Finished.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Intention | `intention` | string | free value |
| Minutes | `minutes` | int | free value |
| What you refused | `distraction` | string | free value |
| Finished | `finished` | bool | free value |
| Review | `review` | text | free value |

- **Intention** (`intention`) is the string a person fills when they are working in Onefocus. On the Focus screen it is not optional decoration. Example: Intention 1.
- **Minutes** (`minutes`) is the int a person fills when they are working in Onefocus. On the Focus screen it is not optional decoration. Example: 3.
- **What you refused** (`distraction`) is the string a person fills when they are working in Onefocus. On the Focus screen it is not optional decoration. Example: What you refused 1.
- **Finished** (`finished`) is the bool a person fills when they are working in Onefocus. On the Focus screen it is not optional decoration. Example: yes.
- **Review** (`review`) is the text a person fills when they are working in Onefocus. On the Focus screen it is not optional decoration. Example: Notes for review on record 1..

## Sample entries

| Intention | Minutes | What you refused | Finished | Review |
| --- | --- | --- | --- | --- |
| Intention 1 | 3 | What you refused 1 | yes | Notes for review on record 1. |
| Intention 2 | 7 | What you refused 2 | no | Notes for review on record 2. |
| Intention 3 | 11 | What you refused 3 | yes | Notes for review on record 3. |

Read the first row as a real entry a person in Lisbon would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many focus rows exist.
3. Open **Focus**.
4. Create a row. Start with **Intention**.
5. Fill Minutes, What you refused, Finished, Review.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Onefocus does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on focus mode app.

## Later

- Export the `focus_blocks` table when a person asks for their own copy.
- Remind Lisbon users the day before a dated **Minutes** falls due.
- Let two people share one Onefocus login without overwriting each other's last edit.
- Add a quiet weekly email that lists open focus rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

