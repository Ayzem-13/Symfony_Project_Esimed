```mermaid
erDiagram
    USER {
        uuid uuid
        string email
        string password
        string firstName
        string lastName
    }
    PROJECT {
        uuid uuid
        string name
        string slug
        datetime createdAt
        datetime updatedAt
    }
    REQUIREMENT {
        uuid uuid
        text description
        string type
        string category
        datetime createdAt
        datetime updatedAt
    }
    MILESTONE {
        uuid uuid
        string label
        datetime plannedDeliveryDate
        datetime actualDeliveryDate
    }
    TASK {
        uuid uuid
        string label
        text description
        int workloadDays
        datetime plannedStartDate
        datetime actualStartDate
        string status
    }
    USER ||--o{ PROJECT : "responsible"
    USER ||--o{ MILESTONE : "responsible"
    USER ||--o{ TASK : "responsible"
    PROJECT ||--o{ REQUIREMENT : "contains"
    PROJECT ||--o{ MILESTONE : "contains"
    MILESTONE ||--o{ TASK : "contains"
    TASK }o--o{ REQUIREMENT : "fulfills"
    TASK |o--o| TASK : "previousTask"
```