---
marp: true
theme: labs-mobile
lang: en-US
paginate: true
header: Technical Project · Career Domain Management
footer: OFPPT · SoliCode Tanger
size: 16:9
---

<!-- _class: cover -->
![bg brightness:.3](https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1600&q=85)

<div class="brand-row">
<img class="brand-ofppt" src="../assets/OFPPT.jpg" alt="OFPPT Logo">
<img class="brand-solicode" src="../assets/Solicode.png" alt="SoliCode Logo">
</div>

# Career Domain Management

### A Foundation for Organizing Job Postings

**Student:** Dghar Mohamed<br>
**Supervisor:** ES-SARRAJ FOUAD

*Technical Project · SoliCode Tanger*

---

## Presentation Outline

1. Introduction & Context
2. Need & Objectives
3. Functional Analysis
4. Design & Models
5. Implementation & Prototype
6. Results & Next Steps

---

<!-- _class: section -->

## Introduction

### The Project in One Sentence

An administrative web application that **centralizes career domains** to organize job postings.

<div class="metric-row">
<div><strong>01</strong><span>Admin Dashboard</span></div>
<div><strong>02</strong><span>Available Actions: List, Create</span></div>
<div><strong>JSON</strong><span>Lightweight Domain Storage</span></div>
</div>

**Current Scope:** View domains and add new ones with a name and description.

---

<!-- _class: image-slide -->
![bg right:48%](https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1200&q=85)

## The Need

### Observed Challenge

- Career domains must be centralized in a single administrative dashboard.
- Without a shared taxonomy, categorizing job postings becomes inconsistent.
- Administrators need an easy UI to register domains without editing raw database files.

### Proposed Solution

A clean web interface connected to a PHP API to **view and register** career domains.

---

## Requirements Analysis

| Stakeholder | Need | Current Release Status |
|---|---|---|
| Administrator | View domain list | Loaded dynamically via API |
| Administrator | Add a domain | Form with name + description |
| Application | Persist data | Stored in JSON file |
| Job Seeker | Browse jobs by domain | Planned future release |

**Out of Current Scope:** Editing/deleting domains, full job posting lifecycle management.

---

<!-- _class: reveal -->

## User Journey · 1/3

### Administrator Opens Dashboard

1. The administrator visits the domain management dashboard.

---

<!-- _class: reveal -->

## User Journey · 2/3

### Viewing & Form Entry

1. The administrator visits the domain management dashboard.
2. The UI requests domains from the API and displays the table.
3. The administrator enters the name and description of a new domain.

---

<!-- _class: reveal -->

## User Journey · 3/3

### Saving the Domain

1. The administrator visits the domain management dashboard.
2. The UI requests domains from the API and displays the table.
3. The administrator enters the name and description of a new domain.
4. The API saves the new domain to JSON and refreshes the table instantly.

---

<!-- _class: diagram -->

## Architecture & Design

```text
┌──────────────────────┐       fetch()        ┌────────────────────────┐
│ HTML Frontend        │ ───────────────────▶ │ PHP API                │
│ JavaScript + Tailwind│ ◀─────────────────── │ GET / POST             │
└──────────────────────┘       JSON           └───────────┬────────────┘
                                                          │
                                                          ▼
                                              ┌────────────────────────┐
                                              │ Domaines.json          │
                                              │ Domain Storage         │
                                              └────────────────────────┘
```

**Responsibilities:** Frontend displays and collects inputs; API handles business logic; JSON file stores data.

---

## Domain Model & API Contract

### Business Model: `Domaine`

| Attribute | Type / Purpose |
|---|---|
| `nom` | String — Domain title |
| `description` | String — Domain summary |

### API Endpoints

```http
GET  /backend/api/api.php   → List all career domains
POST /backend/api/api.php   → Create a new domain
```

```json
{ "nom": "Computer Science", "description": "Software, systems, and networks" }
```

---

<!-- _class: stack -->

## Implementation · Tech Stack

| Technology | Role |
|---|---|
| HTML5 | User interface structure |
| Tailwind CSS | Layout and styling |
| JavaScript + `fetch()` | Asynchronous API communication |
| Object-Oriented PHP | API controllers and business logic |
| JSON | Local data persistence |

**Backend Pipeline:** `Domaine` → `GestionDomaine` → `ControllerDomaine` → `api.php`

---

<!-- _class: prototype -->

## Implementation · Functional Prototype

### Domain Management Dashboard

<div class="mock-window">
<div class="mock-bar">Career Domain Management <span>Administration</span></div>
<div class="mock-content">
<strong>Registered Career Domains</strong>
<table>
<tr><th>Name</th><th>Description</th></tr>
<tr><td>Computer Science</td><td>Software, systems, and networks</td></tr>
<tr><td>Sales & Marketing</td><td>Client acquisition and sales</td></tr>
</table>
<div class="mock-form">Domain Name&nbsp; [____________] &nbsp; Description&nbsp; [__________] &nbsp; <b>Add Domain</b></div>
</div>
</div>

---

## Results & Current Progress

### Functional Features

- Real-time display of all registered domains.
- Form to add new domains with validation.
- JSON persistence in `backend/data/Domaines.json`.

### Next Steps

- Edit and delete existing domains.
- Client-side and server-side form validation feedback.
- Full job posting creation and tracking module.

---

<!-- _class: closing -->

## Conclusion

The project provides an **administrative system for managing career domains**: a clean frontend connected to a modular PHP API and persistent JSON storage.

### Future Perspectives

Expand domain management features, then link incoming job postings directly to their verified career domains.

**Thank you for your attention.**
