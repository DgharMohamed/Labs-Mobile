# Technical Project: Job Offer Management

## Project Overview

This project consists of developing a web application to organize **career domains linked to job postings**. The administrative dashboard currently allows users to view stored domains and add new ones.

![Team working on a digital project](https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1200&q=80)

*Illustration: Teamwork and digital project design.*

## Project Objective

The goal is to provide a clean interface to centralize career domains and prepare job offer categorization. This first release supports viewing and adding domains with a name and a description.

> **Current Scope:** Domain management is fully functional. Full job posting management is an upcoming project evolution.

## Features and Technologies

| Element | Role | Status |
| --- | --- | --- |
| HTML Interface & Tailwind CSS | Display domains and submission form | Available |
| JavaScript & `fetch()` | Communicate with the API without page reload | Available |
| PHP API | List domains via `GET` and create with `POST` | Available |
| JSON File | Store domains in `backend/data/Domaines.json` | Available |
| Full Job Offer Management | Create, edit, and track job postings | Planned |

### Tech Stack

- **PHP** with object-oriented structure.
- **HTML5** and **Tailwind CSS** for layout and design.
- **JavaScript** for asynchronous API exchanges.
- **JSON** for lightweight data persistence.

## User Flow

1. The administrator opens the domain management page.
2. The application requests the domain list from the API.
3. The domains render inside a table.
4. The administrator fills out the form to add a domain.
5. The application posts data to the API and refreshes the table.

## Progress

- [x] View registered career domains.
- [x] Add a domain with a name and description.
- [x] Persist data in a JSON file.
- [ ] Add domain editing and deletion.
- [ ] Develop full job offer management.

## Project Structure

```text
Technical Project/
├── index.html
├── assets/
│   └── js/
│       └── app.js
└── backend/
    ├── api/
    │   └── api.php
    ├── classes/
    │   ├── Domaine.php
    │   └── GestionDomaine.php
    ├── controller/
    │   └── ControllerDomaine.php
    └── data/
        └── Domaines.json
```

## Running the Application

From the repository root, start the built-in PHP web server:

```bash
cd "lab-markdown"
php -S localhost:8000
```

Open [http://localhost:8000](http://localhost:8000) in your browser.
