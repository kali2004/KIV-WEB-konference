DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS papers;
DROP TABLE IF EXISTS users;
CREATE TABLE users(
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    role  ENUM('author', 'reviewer', 'admin', 'superadmin') NOT NULL DEFAULT 'author',
    is_blocked BOOLEAN NOT NULL DEFAULT FALSE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci;

CREATE TABLE papers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    author_id INT NULL,
    FOREIGN KEY (author_id)
    REFERENCES users(id) ON DELETE SET NULL,
    title VARCHAR(255) NOT NULL,
    abstract TEXT NOT NULL,
    pdf_stored_name VARCHAR(255) UNIQUE NOT NULL,
    pdf_original_name VARCHAR(255) NOT NULL,
    status  ENUM('in_review', 'published', 'rejected') NOT NULL DEFAULT 'in_review',
    decided_by INT,
    FOREIGN KEY (decided_by)
    REFERENCES users(id) ON DELETE SET NULL,
    decided_at DATETIME NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL
)CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci;

CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    paper_id INT NOT NULL,
    reviewer_id INT,
    UNIQUE (paper_id, reviewer_id),
    FOREIGN KEY (paper_id)
    REFERENCES papers(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewer_id)
    REFERENCES users(id) ON DELETE SET NULL,
    assigned_by INT,
    FOREIGN KEY (assigned_by)
    REFERENCES users(id) ON DELETE SET NULL,
    score_originality INT,
    score_quality INT,
    score_relevance INT,
    comment TEXT,
    assigned_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    reviewed_at DATETIME NULL
)CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci;