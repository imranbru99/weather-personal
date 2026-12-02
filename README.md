# Skyline

Skyline is the sky you actually saw, not a forecast feed: place, condition, and a plan change.

![List of Weather Personal records in Skyline](docs/screenshots/list.svg)

![New Sky form in Skyline](docs/screenshots/form.svg)

![Pocket view of Skyline](docs/screenshots/pocket.svg)

Skyline is the Weather Personal for a person in Austin. The only working list in the admin is **Sky**. Records live in `sky_notes`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Skyline when they need place written down before the day moves on. Skyline is the sky you actually saw, not a forecast feed: place, condition, and a plan change. The city on the home page is Austin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Sky, and add a row. Each row is one weather personal entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Skyline screens, not a shared mock. The list shows saved rows. The form shows a new sky entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Place, Condition, Date, Changed a plan.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Place | `place` | string | free value |
| Condition | `condition` | string | free value |
| Date | `for_date` | date | free value |
| Changed a plan | `changed_plan` | bool | free value |

- **Place** (`place`) is the string a person fills when they are working in Skyline. On the Sky screen it is not optional decoration. Example: Place 1.
- **Condition** (`condition`) is the string a person fills when they are working in Skyline. On the Sky screen it is not optional decoration. Example: Condition 1.
- **Date** (`for_date`) is the date a person fills when they are working in Skyline. On the Sky screen it is not optional decoration. Example: 2026-12-02.
- **Changed a plan** (`changed_plan`) is the bool a person fills when they are working in Skyline. On the Sky screen it is not optional decoration. Example: yes.

## Three saved records

| Place | Condition | Date | Changed a plan |
| --- | --- | --- | --- |
| Place 1 | Condition 1 | 2026-12-02 | yes |
| Place 2 | Condition 2 | 2026-12-03 | no |
| Place 3 | Condition 3 | 2026-12-04 | yes |

Read the first row as a real entry a person in Austin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many sky rows exist.
3. Open **Sky**.
4. Create a row. Start with **Place**.
5. Fill Condition, Date, Changed a plan.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Skyline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on weather personal.

## What ships next

- Export the `sky_notes` table when a person asks for their own copy.
- Remind Austin users the day before a dated **Condition** falls due.
- Let two people share one Skyline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open sky rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

