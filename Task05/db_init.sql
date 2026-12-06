PRAGMA foreign_keys = ON;

CREATE TABLE users (
    user_id       INTEGER PRIMARY KEY AUTOINCREMENT,
    username      TEXT    NOT NULL UNIQUE,
    password_hash TEXT    NOT NULL,
    gender        TEXT    NOT NULL CHECK (gender IN ('M', 'F')),
    register_date TEXT    NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE movies (
    movie_id     INTEGER PRIMARY KEY AUTOINCREMENT,
    title        TEXT    NOT NULL,
    release_year INTEGER NOT NULL,
    genre        TEXT    NOT NULL
);

CREATE TABLE reviews (
    review_id   INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id     INTEGER NOT NULL,
    movie_id    INTEGER NOT NULL,
    rating      REAL    NOT NULL CHECK (rating >= 0.0 AND rating <= 5.0),
    comment     TEXT,
    review_date TEXT    NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(movie_id) ON DELETE RESTRICT
);

CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_movies_title ON movies(title);
CREATE INDEX idx_movies_year ON movies(release_year);