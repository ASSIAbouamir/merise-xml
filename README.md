# Professional degree admissions (Merise + XML)

[Version française](README.fr.md)

A student web application that manages applications to the professional bachelor's degrees of EST Safi (Morocco). The database is an XML file, designed with the Merise method and checked by an XML schema.

![Candidate list](docs/screenshot.png)

**Authors:** Assia Bouamir and Hakima Elakil, with supervisors Mme Arhid and Mr Chekry. Project report (in French): [docs/rapport.pdf](docs/rapport.pdf).

## What it does

- Add, edit and delete candidates. Each change is checked against the schema before it is saved.
- Set the coefficient and percentage used for admissions.
- Display diplomas, applications and programmes with XSLT stylesheets.
- Extract linked records with two XQuery scripts.

| Part | Files |
|---|---|
| Data and schema | `files/pxml.xml`, `files/xsdd.xsd` |
| Display | `files/*.xsl` |
| Queries | `files/*.xq` |
| Web application | `index.php`, `add.php`, `edit.php`, `delete.php`, `parametrage.php` |

## Run it

You need Python 3, and PHP 8 with its XML extension. On Windows, the script downloads PHP if it is missing.

```bash
git clone https://github.com/ASSIAbouamir/merise-xml.git
cd merise-xml
python run_server.py
```

The application opens at `http://127.0.0.1:8000`. Browsers are phasing out XSLT, so the pages in `files/*.xml` may appear as raw XML.

## Check it

```bash
php validate_schema.php   # database against the schema
php test_crud.php         # add, edit and delete, without saving
```

## Limits

This is coursework meant to run locally. There is no login, passwords are stored in plain text, and the XML files are readable by anyone who can reach the server. All people in the sample data are fictional.
