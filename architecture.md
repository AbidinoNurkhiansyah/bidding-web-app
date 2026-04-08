🔹 Struktur layer
app/
├── Domain
├── Application
├── Infrastructure
└── Interfaces (Http / Console / etc)

🔹 Penjelasan

1. Domain (inti bisnis – tidak bergantung Laravel)

Entity

Value Object

Repository Interface

Domain Service

➡ pure PHP (no Eloquent, no Request)

2. Application (use case)

UseCase / Action

DTO

Service (business flow)

3. Infrastructure (implementasi teknis)

Eloquent repository

External API

File storage

Queue

4. Interface / Delivery

Controller

Form Request

API Resource

Route

📌 Controller jadi sangat tipis.
