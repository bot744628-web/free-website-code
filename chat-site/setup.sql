-- ================================================================
-- RUN THIS ONCE in your InfinityFree phpMyAdmin
-- ================================================================

-- Users table (stores client registrations)
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)  NOT NULL,
    email       VARCHAR(255)  NOT NULL UNIQUE,
    password    VARCHAR(255)  NOT NULL,  -- hashed with password_hash()
    created_at  DATETIME      DEFAULT CURRENT_TIMESTAMP,
    last_login  DATETIME      NULL
);

-- Messages table (shared chat between admin and each client)
CREATE TABLE IF NOT EXISTS messages (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    sender_id   INT           NOT NULL,  -- 0 = admin, else users.id
    sender_name VARCHAR(100)  NOT NULL,
    receiver_id INT           NOT NULL,  -- 0 = admin, else users.id
    message     TEXT          NOT NULL,
    is_link     TINYINT(1)    DEFAULT 0,
    sent_at     DATETIME      DEFAULT CURRENT_TIMESTAMP
);

-- Indexes for fast polling
CREATE INDEX idx_messages_users ON messages(sender_id, receiver_id);
CREATE INDEX idx_messages_time  ON messages(sent_at);
