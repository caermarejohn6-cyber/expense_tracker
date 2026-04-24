-- Expense Tracker Web App
-- Database: PostgreSQL
-- File: database.sql

DROP TABLE IF EXISTS expenses;
DROP TABLE IF EXISTS users;

-- Users table
CREATE TABLE users (
    id          SERIAL PRIMARY KEY,
    full_name   VARCHAR(100)  NOT NULL,
    email       VARCHAR(100)  NOT NULL UNIQUE,
    password    VARCHAR(255)  NOT NULL,
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);

-- Expenses table (linked to users)
CREATE TABLE expenses (
    id           SERIAL PRIMARY KEY,
    user_id      INT            NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    title        VARCHAR(100)   NOT NULL,
    category     VARCHAR(50)    NOT NULL,
    amount       NUMERIC(10, 2) NOT NULL CHECK (amount > 0),
    expense_date DATE           NOT NULL,
    notes        TEXT,
    created_at   TIMESTAMP      DEFAULT CURRENT_TIMESTAMP
);

-- Sample user (password: password123)
INSERT INTO users (full_name, email, password) VALUES
('Juan Dela Cruz', 'juan@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
