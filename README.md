# Branches

Branches lists a branch, the city, the manager, and whether it is open.

![List of Multi Branch Manager records in Branches](docs/screenshots/list.svg)

![New Branches form in Branches](docs/screenshots/form.svg)

![Pocket view of Branches](docs/screenshots/pocket.svg)

Branches is the Multi Branch Manager for a person in Porto. The only working list in the admin is **Branches**. Records live in `branches`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Branches when they need branch written down before the day moves on. Branches lists a branch, the city, the manager, and whether it is open. The city on the home page is Porto because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Branches, and add a row. Each row is one multi branch manager entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Branches screens, not a shared mock. The list shows saved rows. The form shows a new branches entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Branch, City, Manager, Open.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Branch | `name` | string | free value |
| City | `city` | string | free value |
| Manager | `manager` | string | free value |
| Open | `open` | bool | free value |

- **Branch** (`name`) is the string a person fills when they are working in Branches. On the Branches screen it is not optional decoration. Example: Branch 1.
- **City** (`city`) is the string a person fills when they are working in Branches. On the Branches screen it is not optional decoration. Example: City 1.
- **Manager** (`manager`) is the string a person fills when they are working in Branches. On the Branches screen it is not optional decoration. Example: Manager 1.
- **Open** (`open`) is the bool a person fills when they are working in Branches. On the Branches screen it is not optional decoration. Example: yes.

## Three saved records

| Branch | City | Manager | Open |
| --- | --- | --- | --- |
| Branch 1 | City 1 | Manager 1 | yes |
| Branch 2 | City 2 | Manager 2 | no |
| Branch 3 | City 3 | Manager 3 | yes |

Read the first row as a real entry a person in Porto would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many branches rows exist.
3. Open **Branches**.
4. Create a row. Start with **Branch**.
5. Fill City, Manager, Open.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Branches does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on multi branch manager.

## What ships next

- Export the `branches` table when a person asks for their own copy.
- Remind Porto users the day before a dated **City** falls due.
- Let two people share one Branches login without overwriting each other's last edit.
- Add a quiet weekly email that lists open branches rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

