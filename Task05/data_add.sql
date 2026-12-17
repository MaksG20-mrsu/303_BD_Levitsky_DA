INSERT INTO users (username, password_hash, gender, register_date) VALUES
('me@example.com', 'hash1', 'M', datetime('now')),
('friend1@example.com', 'hash2', 'M', datetime('now')),
('friend2@example.com', 'hash3', 'F', datetime('now')),
('friend3@example.com', 'hash4', 'M', datetime('now')),
('friend4@example.com', 'hash5', 'F', datetime('now'));

INSERT INTO movies (title, release_year, genre) VALUES
('Интерстеллар', 2014, 'Sci-Fi'),
('Шрек', 2001, 'Animation'),
('Омерзительная восьмерка', 2015, 'Western');

INSERT INTO reviews (user_id, movie_id, rating, comment) VALUES
(1, 1, 5.0, 'Отличный фильм!'),
(1, 2, 4.5, 'Весело и интересно'),
(1, 3, 4.0, 'Неплохо для своего жанра');