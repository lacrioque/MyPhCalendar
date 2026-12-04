# Datenmodell

## PHP Klassen
```mermaid
classDiagram

  Appointment "0..*" --> "1" Calendar : contains
  Holiday "0..*" --> "1" Calendar : contains

  class Calendar {
    +int id
    +string name
    +Date today
    +string county
    +Appointment[] appointments
    +Holiday[] holidays
    +Date? start
    +Date? end
  }

  class Appointment {
    +int id
    +DateTime start
    +DateTime end
    +string title
    +string description
  }

  class Holiday {
    +int id
    +Date date
    +string name
    +string county
  }

```

## Datenbank Tabellen
```mermaid
erDiagram

  Calendar {
    int id
    string name
  }

  Appointment {
    int id
    DateTime start
    DateTime end
    string title
    string description
    int calendar_id
  }
  
  Holiday {
    int id
    Date date
    string name
    string county
    int calendar_id
  }

  Calendar ||--o{ Appointment : contains
  Calendar ||--o{ Holiday : contains

```
