# Entity Relationship Diagram - Classmate

## ERD Diagram (Mermaid)

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "teacher, student"
        string google_id
        timestamp email_verified_at
        timestamp created_at
        timestamp updated_at
    }
    
    CLASSROOMS {
        bigint id PK
        bigint teacher_id FK
        string name
        text description
        string code UK
        string slug UK
        timestamp archived_at
        timestamp created_at
        timestamp updated_at
    }
    
    CLASSROOM_MEMBERS {
        bigint id PK
        bigint user_id FK
        bigint classroom_id FK
        enum role "student, assistant"
        timestamp joined_at
        timestamp created_at
        timestamp updated_at
    }
    
    POSTS {
        bigint id PK
        bigint classroom_id FK
        string title
        enum type "material, quiz"
        timestamp created_at
        timestamp updated_at
    }
    
    MATERIALS {
        bigint id PK
        bigint post_id FK
        text content
        string file_path
        timestamp created_at
        timestamp updated_at
    }
    
    QUIZZES {
        bigint id PK
        bigint post_id FK
        integer duration
        timestamp start_time
        timestamp end_time
        timestamp created_at
        timestamp updated_at
    }
    
    QUESTIONS {
        bigint id PK
        bigint quiz_id FK
        text question_text
        enum type "multiple_choice, essay"
        integer points
        timestamp created_at
        timestamp updated_at
    }
    
    ANSWERS {
        bigint id PK
        bigint question_id FK
        text answer_text
        boolean is_correct
        timestamp created_at
        timestamp updated_at
    }
    
    QUIZ_ATTEMPTS {
        bigint id PK
        bigint user_id FK
        bigint quiz_id FK
        timestamp started_at
        timestamp completed_at
        integer score
        enum status "in_progress, completed"
        timestamp created_at
        timestamp updated_at
    }
    
    QUIZ_ANSWERS {
        bigint id PK
        bigint attempt_id FK
        bigint question_id FK
        bigint answer_id FK
        boolean is_correct
        timestamp created_at
        timestamp updated_at
    }
    
    LEADERBOARD_SCORES {
        bigint id PK
        bigint user_id FK
        bigint quiz_id FK
        integer score
        integer rank
        timestamp created_at
        timestamp updated_at
    }
    
    EMAIL_VERIFICATION_TOKENS {
        bigint id PK
        bigint user_id FK
        string token UK
        timestamp expires_at
        timestamp created_at
    }

    %% Relationships
    USERS ||--o{ CLASSROOMS : "teaches"
    USERS ||--o{ CLASSROOM_MEMBERS : "joins"
    CLASSROOMS ||--o{ CLASSROOM_MEMBERS : "has"
    CLASSROOMS ||--o{ POSTS : "contains"
    POSTS ||--o| MATERIALS : "has"
    POSTS ||--o| QUIZZES : "has"
    QUIZZES ||--o{ QUESTIONS : "contains"
    QUESTIONS ||--o{ ANSWERS : "has"
    USERS ||--o{ QUIZ_ATTEMPTS : "takes"
    QUIZZES ||--o{ QUIZ_ATTEMPTS : "has"
    QUIZ_ATTEMPTS ||--o{ QUIZ_ANSWERS : "contains"
    QUESTIONS ||--o{ QUIZ_ANSWERS : "answered_in"
    ANSWERS ||--o{ QUIZ_ANSWERS : "selected_in"
    USERS ||--o{ LEADERBOARD_SCORES : "has"
    QUIZZES ||--o{ LEADERBOARD_SCORES : "ranks"
    USERS ||--o{ EMAIL_VERIFICATION_TOKENS : "has"
```

## Keterangan Relasi

| Relasi | Deskripsi |
|--------|-----------|
| USERS → CLASSROOMS | Satu user (teacher) dapat membuat banyak classroom |
| USERS → CLASSROOM_MEMBERS | Satu user dapat menjadi member di banyak classroom |
| CLASSROOMS → POSTS | Satu classroom memiliki banyak post |
| POSTS → MATERIALS | Satu post dapat memiliki satu material (1:1) |
| POSTS → QUIZZES | Satu post dapat memiliki satu quiz (1:1) |
| QUIZZES → QUESTIONS | Satu quiz memiliki banyak pertanyaan |
| QUESTIONS → ANSWERS | Satu pertanyaan memiliki banyak pilihan jawaban |
| USERS → QUIZ_ATTEMPTS | Satu user dapat mengerjakan banyak quiz (attempts) |
| QUIZ_ATTEMPTS → QUIZ_ANSWERS | Satu attempt menyimpan banyak jawaban |
| USERS → LEADERBOARD_SCORES | Satu user memiliki banyak skor di leaderboard |
