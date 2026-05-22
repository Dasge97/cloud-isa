CREATE TABLE IF NOT EXISTS web_errors (
    id          SERIAL PRIMARY KEY,
    error_date  TIMESTAMP DEFAULT NOW(),
    status_code INTEGER,
    comments    TEXT
);
