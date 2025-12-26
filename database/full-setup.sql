-- WatchIt Full Database Setup
-- Run this file to create database, schema, and seed data

-- Create database if not exists
CREATE DATABASE IF NOT EXISTS moviedb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE moviedb;

-- ========================================
-- SCHEMA (from schema.sql)
-- ========================================

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    bio TEXT DEFAULT NULL,
    is_admin TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- Genres table
CREATE TABLE IF NOT EXISTS genres (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    slug VARCHAR(50) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Movies table
CREATE TABLE IF NOT EXISTS movies (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    overview TEXT,
    poster_path VARCHAR(255) DEFAULT NULL,
    backdrop_path VARCHAR(255) DEFAULT NULL,
    release_date DATE DEFAULT NULL,
    runtime INT UNSIGNED DEFAULT NULL,
    vote_average DECIMAL(3,1) DEFAULT 0.0,
    vote_count INT UNSIGNED DEFAULT 0,
    popularity DECIMAL(10,2) DEFAULT 0.00,
    is_featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_release_date (release_date),
    INDEX idx_vote_average (vote_average),
    INDEX idx_popularity (popularity),
    INDEX idx_featured (is_featured)
) ENGINE=InnoDB;

-- Movie-Genre relationship
CREATE TABLE IF NOT EXISTS movie_genres (
    movie_id INT UNSIGNED NOT NULL,
    genre_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (movie_id, genre_id),
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
    FOREIGN KEY (genre_id) REFERENCES genres(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Ratings table
CREATE TABLE IF NOT EXISTS ratings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    movie_id INT UNSIGNED NOT NULL,
    rating TINYINT UNSIGNED NOT NULL CHECK (rating >= 1 AND rating <= 5),
    review TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_movie (user_id, movie_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
    INDEX idx_movie_rating (movie_id, rating),
    INDEX idx_user_ratings (user_id)
) ENGINE=InnoDB;

-- Watched movies
CREATE TABLE IF NOT EXISTS watched_movies (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    movie_id INT UNSIGNED NOT NULL,
    watched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_movie (user_id, movie_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Watchlists table
CREATE TABLE IF NOT EXISTS watchlists (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT DEFAULT NULL,
    is_public TINYINT(1) DEFAULT 0,
    is_collaborative TINYINT(1) DEFAULT 0,
    movie_count INT UNSIGNED DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_watchlists (user_id),
    INDEX idx_public (is_public)
) ENGINE=InnoDB;

-- Watchlist items
CREATE TABLE IF NOT EXISTS watchlist_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    watchlist_id INT UNSIGNED NOT NULL,
    movie_id INT UNSIGNED NOT NULL,
    added_by INT UNSIGNED NOT NULL,
    notes TEXT DEFAULT NULL,
    position INT UNSIGNED DEFAULT 0,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_watchlist_movie (watchlist_id, movie_id),
    FOREIGN KEY (watchlist_id) REFERENCES watchlists(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
    FOREIGN KEY (added_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Watchlist collaborators
CREATE TABLE IF NOT EXISTS watchlist_collaborators (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    watchlist_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    permission ENUM('view', 'edit') DEFAULT 'view',
    invited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    accepted_at TIMESTAMP NULL,
    UNIQUE KEY unique_watchlist_user (watchlist_id, user_id),
    FOREIGN KEY (watchlist_id) REFERENCES watchlists(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Watchlist edit locks (Resource Dependency)
CREATE TABLE IF NOT EXISTS watchlist_edit_locks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    watchlist_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    locked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NOT NULL,
    UNIQUE KEY unique_watchlist_lock (watchlist_id),
    FOREIGN KEY (watchlist_id) REFERENCES watchlists(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_expires (expires_at)
) ENGINE=InnoDB;

-- Watchlist activity log
CREATE TABLE IF NOT EXISTS watchlist_activity_log (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    watchlist_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    action ENUM('created', 'movie_added', 'movie_removed', 'settings_updated', 'collaborator_added', 'collaborator_removed') NOT NULL,
    details JSON DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (watchlist_id) REFERENCES watchlists(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_watchlist_activity (watchlist_id, created_at)
) ENGINE=InnoDB;

-- Follows table
CREATE TABLE IF NOT EXISTS follows (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    follower_id INT UNSIGNED NOT NULL,
    following_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_follow (follower_id, following_id),
    FOREIGN KEY (follower_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (following_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_following (following_id)
) ENGINE=InnoDB;

-- User similarity cache
CREATE TABLE IF NOT EXISTS user_similarity_cache (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id_1 INT UNSIGNED NOT NULL,
    user_id_2 INT UNSIGNED NOT NULL,
    similarity DECIMAL(5,4) NOT NULL,
    common_movies INT UNSIGNED NOT NULL,
    calculated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_pair (user_id_1, user_id_2),
    FOREIGN KEY (user_id_1) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id_2) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_similarity (user_id_1, similarity DESC)
) ENGINE=InnoDB;

-- Movie recommendations cache
CREATE TABLE IF NOT EXISTS movie_recommendations_cache (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    movie_id INT UNSIGNED NOT NULL,
    predicted_rating DECIMAL(3,2) NOT NULL,
    confidence DECIMAL(3,2) DEFAULT 0.00,
    calculated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_movie (user_id, movie_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
    INDEX idx_user_recommendations (user_id, predicted_rating DESC)
) ENGINE=InnoDB;

-- Sessions table
CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(128) PRIMARY KEY,
    user_id INT UNSIGNED DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent TEXT DEFAULT NULL,
    payload TEXT NOT NULL,
    last_activity INT UNSIGNED NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_last_activity (last_activity)
) ENGINE=InnoDB;

-- ========================================
-- TRIGGERS
-- ========================================

DELIMITER //

CREATE TRIGGER IF NOT EXISTS after_rating_insert
AFTER INSERT ON ratings
FOR EACH ROW
BEGIN
    UPDATE movies
    SET vote_average = (
        SELECT AVG(rating) FROM ratings WHERE movie_id = NEW.movie_id
    ),
    vote_count = (
        SELECT COUNT(*) FROM ratings WHERE movie_id = NEW.movie_id
    )
    WHERE id = NEW.movie_id;
END//

CREATE TRIGGER IF NOT EXISTS after_rating_update
AFTER UPDATE ON ratings
FOR EACH ROW
BEGIN
    UPDATE movies
    SET vote_average = (
        SELECT AVG(rating) FROM ratings WHERE movie_id = NEW.movie_id
    )
    WHERE id = NEW.movie_id;
END//

CREATE TRIGGER IF NOT EXISTS after_rating_delete
AFTER DELETE ON ratings
FOR EACH ROW
BEGIN
    UPDATE movies
    SET vote_average = COALESCE((
        SELECT AVG(rating) FROM ratings WHERE movie_id = OLD.movie_id
    ), 0),
    vote_count = (
        SELECT COUNT(*) FROM ratings WHERE movie_id = OLD.movie_id
    )
    WHERE id = OLD.movie_id;
END//

CREATE TRIGGER IF NOT EXISTS after_watchlist_item_insert
AFTER INSERT ON watchlist_items
FOR EACH ROW
BEGIN
    UPDATE watchlists SET movie_count = movie_count + 1 WHERE id = NEW.watchlist_id;
END//

CREATE TRIGGER IF NOT EXISTS after_watchlist_item_delete
AFTER DELETE ON watchlist_items
FOR EACH ROW
BEGIN
    UPDATE watchlists SET movie_count = movie_count - 1 WHERE id = OLD.watchlist_id;
END//

DELIMITER ;

-- ========================================
-- SEED DATA: GENRES
-- ========================================

INSERT INTO genres (name, slug, description) VALUES
('Action', 'action', 'Movies with exciting action sequences, stunts, and physical feats'),
('Adventure', 'adventure', 'Movies featuring journeys, exploration, and exciting experiences'),
('Animation', 'animation', 'Animated movies including CGI and traditional animation'),
('Comedy', 'comedy', 'Movies designed to make audiences laugh'),
('Crime', 'crime', 'Movies centered around criminal activities and investigations'),
('Documentary', 'documentary', 'Non-fiction movies that document reality'),
('Drama', 'drama', 'Character-driven movies with emotional themes'),
('Family', 'family', 'Movies suitable for all ages and family viewing'),
('Fantasy', 'fantasy', 'Movies featuring magical and supernatural elements'),
('History', 'history', 'Movies based on historical events or periods'),
('Horror', 'horror', 'Movies designed to frighten and create suspense'),
('Music', 'music', 'Movies centered around music and musicians'),
('Mystery', 'mystery', 'Movies involving puzzles and unknown elements'),
('Romance', 'romance', 'Movies focused on love and romantic relationships'),
('Science Fiction', 'science-fiction', 'Movies featuring futuristic or scientific concepts'),
('Thriller', 'thriller', 'Movies with suspense, tension, and excitement'),
('War', 'war', 'Movies depicting warfare and military conflicts'),
('Western', 'western', 'Movies set in the American Old West')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- ========================================
-- SEED DATA: MOVIES (99 Popular Movies)
-- ========================================

INSERT INTO movies (title, slug, overview, release_date, runtime, vote_average, vote_count, popularity, is_featured) VALUES
('The Shawshank Redemption', 'the-shawshank-redemption', 'Framed in the 1940s for the double murder of his wife and her lover, upstanding banker Andy Dufresne begins a new life at the Shawshank prison.', '1994-09-23', 142, 4.7, 24000, 92.5, 1),
('The Godfather', 'the-godfather', 'The aging patriarch of an organized crime dynasty transfers control to his reluctant son.', '1972-03-14', 175, 4.7, 18000, 89.3, 1),
('The Dark Knight', 'the-dark-knight', 'When the menace known as the Joker wreaks havoc on Gotham, Batman must accept one of the greatest tests.', '2008-07-18', 152, 4.5, 30000, 95.8, 1),
('Pulp Fiction', 'pulp-fiction', 'The lives of two mob hitmen, a boxer, a gangster and his wife intertwine in four tales of violence and redemption.', '1994-10-14', 154, 4.4, 25000, 88.7, 1),
('Forrest Gump', 'forrest-gump', 'The presidencies of Kennedy and Johnson through the eyes of an Alabama man with an IQ of 75.', '1994-07-06', 142, 4.4, 26000, 87.2, 1),
('Inception', 'inception', 'A thief who steals corporate secrets through dream-sharing technology is given the task of planting an idea.', '2010-07-16', 148, 4.4, 32000, 91.5, 1),
('Fight Club', 'fight-club', 'An insomniac office worker and a soap salesman build a global organization to help vent male aggression.', '1999-10-15', 139, 4.4, 27000, 86.4, 0),
('The Matrix', 'the-matrix', 'A computer hacker learns about the true nature of his reality and his role in the war against its controllers.', '1999-03-31', 136, 4.3, 24000, 85.9, 1),
('Goodfellas', 'goodfellas', 'The story of Henry Hill and his life in the mob, covering his relationship with his wife Karen Hill.', '1990-09-19', 146, 4.3, 12000, 78.5, 0),
('The Silence of the Lambs', 'the-silence-of-the-lambs', 'A young FBI cadet must receive the help of an incarcerated cannibalistic killer to catch another serial killer.', '1991-02-14', 118, 4.3, 14000, 82.3, 0),
('Schindlers List', 'schindlers-list', 'In German-occupied Poland during World War II, industrialist Oskar Schindler saves Jewish lives.', '1993-12-15', 195, 4.6, 15000, 84.7, 1),
('Interstellar', 'interstellar', 'A team of explorers travel through a wormhole in space in an attempt to ensure humanitys survival.', '2014-11-07', 169, 4.3, 33000, 94.2, 1),
('The Lord of the Rings: The Return of the King', 'the-lord-of-the-rings-the-return-of-the-king', 'Gandalf and Aragorn lead the World of Men against Saurons army to draw his gaze from Frodo.', '2003-12-17', 201, 4.5, 22000, 89.1, 1),
('The Lord of the Rings: The Fellowship of the Ring', 'the-lord-of-the-rings-the-fellowship-of-the-ring', 'A meek Hobbit sets out on a journey to destroy the One Ring and the Dark Lord Sauron.', '2001-12-19', 178, 4.4, 23000, 88.6, 1),
('The Lord of the Rings: The Two Towers', 'the-lord-of-the-rings-the-two-towers', 'While Frodo and Sam approach Mount Doom, the divided fellowship faces war in Rohan and Isengard.', '2002-12-18', 179, 4.4, 20000, 87.2, 0),
('Star Wars: Episode V - The Empire Strikes Back', 'star-wars-the-empire-strikes-back', 'After the Rebels are overpowered, Luke Skywalker begins Jedi training with Yoda, while his friends are pursued.', '1980-05-21', 124, 4.4, 19000, 86.8, 1),
('Star Wars: Episode IV - A New Hope', 'star-wars-a-new-hope', 'Luke Skywalker joins forces with a Jedi Knight to save the galaxy from the Empires Death Star.', '1977-05-25', 121, 4.3, 21000, 88.2, 1),
('The Green Mile', 'the-green-mile', 'The lives of guards on Death Row are affected by one of their charges: a black man accused of child murder.', '1999-12-10', 189, 4.3, 16000, 81.4, 0),
('Se7en', 'se7en', 'Two detectives hunt a serial killer who uses the seven deadly sins as his motives.', '1995-09-22', 127, 4.3, 17000, 84.5, 0),
('The Usual Suspects', 'the-usual-suspects', 'A sole survivor tells of the twisty events leading up to a horrific gun battle on a boat.', '1995-08-16', 106, 4.2, 11000, 77.8, 0),
('Gladiator', 'gladiator', 'A former Roman General sets out to exact vengeance against the corrupt emperor who murdered his family.', '2000-05-05', 155, 4.2, 15000, 82.6, 0),
('The Prestige', 'the-prestige', 'After a tragic accident, two stage magicians engage in a battle to create the ultimate illusion.', '2006-10-20', 130, 4.2, 13000, 79.4, 0),
('Whiplash', 'whiplash', 'A promising young drummer enrolls at a cutthroat music conservatory under a ruthless instructor.', '2014-10-10', 106, 4.3, 14000, 83.2, 0),
('The Departed', 'the-departed', 'An undercover cop and a mole in the police attempt to identify each other while infiltrating an Irish gang.', '2006-10-06', 151, 4.2, 14000, 80.1, 0),
('Django Unchained', 'django-unchained', 'With the help of a German bounty hunter, a freed slave sets out to rescue his wife from a brutal plantation owner.', '2012-12-25', 165, 4.2, 25000, 87.5, 0),
('The Lion King', 'the-lion-king', 'Lion prince Simba flees his kingdom after the murder of his father, only to learn the true meaning of responsibility.', '1994-06-24', 88, 4.2, 17000, 81.3, 1),
('Saving Private Ryan', 'saving-private-ryan', 'Following the Normandy Landings, a group of U.S. soldiers go behind enemy lines to retrieve a paratrooper.', '1998-07-24', 169, 4.3, 14000, 80.7, 0),
('American History X', 'american-history-x', 'A former neo-nazi skinhead tries to prevent his younger brother from going down the same wrong path.', '1998-10-30', 119, 4.2, 11000, 75.4, 0),
('The Intouchables', 'the-intouchables', 'After becoming a quadriplegic, an aristocrat hires a young man from the projects to be his caregiver.', '2011-11-02', 112, 4.3, 12000, 79.8, 0),
('Parasite', 'parasite', 'Greed and class discrimination threaten the symbiotic relationship between the wealthy Park family and the poor Kim clan.', '2019-05-30', 132, 4.3, 16000, 88.9, 1),
('Joker', 'joker', 'In Gotham City, mentally troubled comedian Arthur Fleck is disregarded by society. He begins a slow descent into madness.', '2019-10-04', 122, 4.1, 24000, 91.2, 0),
('Avengers: Endgame', 'avengers-endgame', 'After devastating events, the Avengers assemble once more to reverse Thanos actions and restore balance.', '2019-04-26', 181, 4.2, 28000, 97.5, 1),
('Avengers: Infinity War', 'avengers-infinity-war', 'The Avengers must work together to stop Thanos from collecting all six Infinity Stones.', '2018-04-27', 149, 4.2, 27000, 95.3, 0),
('Spider-Man: No Way Home', 'spider-man-no-way-home', 'Peter Parker seeks help from Doctor Strange when his identity is revealed, causing chaos in the multiverse.', '2021-12-17', 148, 4.1, 20000, 96.8, 1),
('The Avengers', 'the-avengers', 'Earths mightiest heroes must come together to stop Loki and his alien army from enslaving humanity.', '2012-05-04', 143, 4.0, 30000, 89.7, 0),
('Black Panther', 'black-panther', 'TChalla returns home to Wakanda to take his rightful place as King, but a powerful enemy threatens his kingdom.', '2018-02-16', 134, 4.0, 22000, 88.4, 0),
('Iron Man', 'iron-man', 'After being held captive in an Afghan cave, billionaire Tony Stark creates a unique weaponized suit of armor.', '2008-05-02', 126, 4.0, 24000, 85.6, 0),
('Guardians of the Galaxy', 'guardians-of-the-galaxy', 'A group of intergalactic criminals must pull together to stop a fanatical warrior from destroying the universe.', '2014-08-01', 121, 4.0, 26000, 90.2, 0),
('Thor: Ragnarok', 'thor-ragnarok', 'Thor must escape the alien planet Sakaar in time to save Asgard from Hela and the impending Ragnarok.', '2017-11-03', 130, 4.0, 21000, 87.1, 0),
('Captain America: The Winter Soldier', 'captain-america-the-winter-soldier', 'Steve Rogers struggles to embrace his role in the modern world and battles a new threat from old history.', '2014-04-04', 136, 4.0, 19000, 84.3, 0),
('Spirited Away', 'spirited-away', 'A young girl becomes trapped in a strange new world of spirits and must find a way to free herself and her parents.', '2001-07-20', 125, 4.4, 15000, 82.7, 1),
('Your Name', 'your-name', 'Two strangers find themselves linked in a bizarre way. When a comet passes by Earth, they discover their connection.', '2016-08-26', 106, 4.3, 11000, 79.5, 0),
('Coco', 'coco', 'Aspiring musician Miguel enters the Land of the Dead to find his great-great-grandfather, a legendary singer.', '2017-11-22', 105, 4.3, 18000, 86.4, 0),
('Toy Story', 'toy-story', 'A cowboy doll is threatened by a new spaceman figure as the top toy in a childs room.', '1995-11-22', 81, 4.2, 16000, 78.9, 0),
('Finding Nemo', 'finding-nemo', 'After his son is captured, a timid clownfish sets out on a journey to bring him home.', '2003-05-30', 100, 4.1, 19000, 83.6, 0),
('Up', 'up', 'An elderly widower and a young Wilderness Explorer fly to South America in a house suspended by balloons.', '2009-05-29', 96, 4.1, 18000, 81.2, 0),
('WALL-E', 'wall-e', 'In the distant future, a small waste-collecting robot inadvertently embarks on a space journey.', '2008-06-27', 98, 4.2, 17000, 80.4, 0),
('The Incredibles', 'the-incredibles', 'A family of undercover superheroes tries to live the quiet suburban life, but are forced into action.', '2004-11-05', 115, 4.0, 15000, 77.8, 0),
('Ratatouille', 'ratatouille', 'A rat who can cook makes an unusual alliance with a young kitchen worker at a famous restaurant.', '2007-06-29', 111, 4.0, 14000, 76.5, 0),
('Monsters, Inc.', 'monsters-inc', 'In order to power the city, monsters have to scare children, but discover a human child in their world.', '2001-11-02', 92, 4.0, 16000, 78.2, 0),
('Titanic', 'titanic', 'A seventeen-year-old aristocrat falls in love with a kind but poor artist aboard the luxurious Titanic.', '1997-12-19', 194, 4.0, 23000, 87.6, 1),
('Avatar', 'avatar', 'A paraplegic Marine is dispatched to the moon Pandora on a unique mission, but becomes torn between following orders and protecting an alien civilization.', '2009-12-18', 162, 3.9, 28000, 93.4, 1),
('Jurassic Park', 'jurassic-park', 'A pragmatic paleontologist visiting an almost complete theme park on an island is terrorized by dinosaurs.', '1993-06-11', 127, 4.0, 20000, 84.2, 0),
('The Terminator', 'the-terminator', 'A cyborg assassin is sent from the future to kill Sarah Connor, whose unborn son will lead the resistance.', '1984-10-26', 107, 4.0, 12000, 74.8, 0),
('Terminator 2: Judgment Day', 'terminator-2-judgment-day', 'A cyborg is sent back in time to protect a young boy destined to lead the human resistance.', '1991-07-03', 137, 4.2, 13000, 79.6, 0),
('Back to the Future', 'back-to-the-future', 'Marty McFly, a high school student, is accidentally sent back in time to 1955 in a time-traveling DeLorean.', '1985-07-03', 116, 4.2, 19000, 82.7, 1),
('Alien', 'alien', 'The crew of a commercial spacecraft encounter a deadly lifeform after investigating an unknown transmission.', '1979-05-25', 117, 4.1, 13000, 76.4, 0),
('Aliens', 'aliens', 'Ellen Ripley is rescued and returns to LV-426 with a unit of space marines to confront the Alien threat.', '1986-07-18', 137, 4.1, 12000, 75.8, 0),
('E.T. the Extra-Terrestrial', 'et-the-extra-terrestrial', 'A troubled child summons the courage to help a friendly alien escape Earth and return to his home world.', '1982-06-11', 115, 4.0, 15000, 78.3, 0),
('The Sixth Sense', 'the-sixth-sense', 'A boy who communicates with spirits seeks the help of a disheartened child psychologist.', '1999-08-06', 107, 4.1, 14000, 77.5, 0),
('Jaws', 'jaws', 'A killer shark unleashes chaos on a beach community, forcing a police chief, scientist, and fisherman to hunt it.', '1975-06-20', 124, 4.0, 11000, 73.2, 0),
('The Exorcist', 'the-exorcist', 'When a young girl becomes possessed by a mysterious entity, her mother seeks help from two priests.', '1973-12-26', 122, 4.0, 9000, 70.8, 0),
('A Clockwork Orange', 'a-clockwork-orange', 'In a dystopian future, a sadistic gang leader is imprisoned and volunteers for a conduct-aversion experiment.', '1971-12-19', 136, 4.1, 10000, 72.5, 0),
('2001: A Space Odyssey', '2001-a-space-odyssey', 'After discovering a mysterious monolith on the Moon, humanity embarks on a voyage to Jupiter aboard the spacecraft Discovery One.', '1968-04-03', 149, 4.1, 11000, 74.3, 0),
('Blade Runner', 'blade-runner', 'A blade runner must pursue and terminate four replicants who stole a ship and have returned to Earth.', '1982-06-25', 117, 4.0, 12000, 75.6, 0),
('Blade Runner 2049', 'blade-runner-2049', 'Young blade runner Ks discovery of a long-buried secret leads him to track down former blade runner Rick Deckard.', '2017-10-06', 164, 4.0, 14000, 79.8, 0),
('Mad Max: Fury Road', 'mad-max-fury-road', 'In a post-apocalyptic wasteland, Max teams up with Furiosa to flee from the tyrannical Immortan Joe.', '2015-05-15', 120, 4.1, 22000, 86.9, 0),
('The Social Network', 'the-social-network', 'As Harvard student Mark Zuckerberg creates the social networking site that would become Facebook, he is sued by the twins who claimed he stole their idea.', '2010-10-01', 120, 4.0, 15000, 80.2, 0),
('The Grand Budapest Hotel', 'the-grand-budapest-hotel', 'A writer encounters the owner of an aging hotel, who tells of his early years as a lobby boy.', '2014-03-28', 99, 4.1, 13000, 78.4, 0),
('Birdman', 'birdman', 'A washed-up superhero actor attempts to revive his fading career by writing, directing, and starring in a Broadway production.', '2014-10-17', 119, 3.9, 11000, 74.6, 0),
('La La Land', 'la-la-land', 'While navigating their careers in Los Angeles, a pianist and an actress fall in love.', '2016-12-09', 128, 4.0, 16000, 82.3, 0),
('Get Out', 'get-out', 'A young African-American visits his white girlfriends parents for the weekend, where his uneasiness about their reception turns into terror.', '2017-02-24', 104, 4.0, 18000, 84.7, 0),
('A Quiet Place', 'a-quiet-place', 'In a post-apocalyptic world, a family is forced to live in silence while hiding from monsters with ultra-sensitive hearing.', '2018-04-06', 90, 3.9, 15000, 81.5, 0),
('Hereditary', 'hereditary', 'A grieving family is haunted by tragic and disturbing occurrences after the death of their secretive grandmother.', '2018-06-08', 127, 3.8, 12000, 76.3, 0),
('The Conjuring', 'the-conjuring', 'Paranormal investigators work to help a family terrorized by a dark presence in their farmhouse.', '2013-07-19', 112, 3.9, 17000, 80.8, 0),
('It', 'it', 'A group of young kids face their biggest fears when they confront an evil clown named Pennywise.', '2017-09-08', 135, 3.8, 20000, 85.4, 0),
('The Shining', 'the-shining', 'A family heads to an isolated hotel where a sinister presence influences the father into violence.', '1980-05-23', 146, 4.2, 14000, 79.2, 0),
('Psycho', 'psycho', 'A secretary on the run for embezzlement takes refuge at a secluded motel run by a disturbed young man.', '1960-06-16', 109, 4.2, 10000, 72.8, 0),
('The Nightmare Before Christmas', 'the-nightmare-before-christmas', 'Jack Skellington, king of Halloween Town, discovers Christmas Town, but his obsession puts Santa at risk.', '1993-10-29', 76, 4.0, 12000, 75.4, 0),
('Coraline', 'coraline', 'An adventurous girl finds another world that mirrors her own but appears better, until it becomes sinister.', '2009-02-06', 100, 4.0, 11000, 74.2, 0),
('The Iron Giant', 'the-iron-giant', 'A young boy befriends a giant robot from outer space that a paranoid government agent wants to destroy.', '1999-08-06', 86, 4.1, 8000, 68.5, 0),
('Shrek', 'shrek', 'A mean lord exiles fairytale creatures to the swamp of a grumpy ogre, who must go on a quest to rescue a princess.', '2001-05-18', 90, 3.9, 18000, 81.6, 0),
('Shrek 2', 'shrek-2', 'Shrek and Fiona travel to the Kingdom of Far Far Away, where Fionas parents are less than thrilled with their new son-in-law.', '2004-05-19', 93, 3.9, 16000, 78.9, 0),
('How to Train Your Dragon', 'how-to-train-your-dragon', 'A hapless young Viking who aspires to hunt dragons becomes the unlikely friend of a young dragon.', '2010-03-26', 98, 4.0, 17000, 79.4, 0),
('Kung Fu Panda', 'kung-fu-panda', 'An overweight panda dreams of becoming a kung fu master and is unexpectedly chosen as the Dragon Warrior.', '2008-06-06', 92, 3.9, 15000, 77.2, 0),
('The Lego Movie', 'the-lego-movie', 'An ordinary Lego construction worker is mistakenly identified as the Special and recruited to join a quest to stop an evil tyrant.', '2014-02-07', 100, 3.9, 14000, 76.8, 0),
('Despicable Me', 'despicable-me', 'When a criminal mastermind adopts three orphans as pawns for a grand scheme, he discovers their love is changing him.', '2010-07-09', 95, 3.9, 19000, 80.5, 0),
('Frozen', 'frozen', 'Fearless Anna sets off on an epic journey to find her sister Elsa, whose icy powers have trapped the kingdom in eternal winter.', '2013-11-27', 102, 3.9, 22000, 84.3, 0),
('Moana', 'moana', 'In Ancient Polynesia, a young chief''s daughter sets sail to save her people by finding the legendary demigod Maui.', '2016-11-23', 107, 3.9, 17000, 79.6, 0),
('Zootopia', 'zootopia', 'In a city of anthropomorphic animals, a rookie bunny cop and a cynical con artist fox must work together.', '2016-03-04', 108, 4.0, 18000, 82.1, 0),
('Inside Out', 'inside-out', 'After young Riley moves to a new city, her emotions conflict on how best to navigate a new life.', '2015-06-19', 95, 4.1, 20000, 83.8, 0),
('Soul', 'soul', 'A musician who has lost his passion for music is transported out of his body and must find his way back.', '2020-12-25', 100, 4.0, 15000, 81.2, 0),
('Encanto', 'encanto', 'A Colombian girl must face her familys magic and learn about herself when she discovers she lacks magical gifts.', '2021-11-24', 102, 3.9, 14000, 79.8, 0),
('Dune', 'dune', 'Paul Atreides, a brilliant young man with a great destiny, must travel to the most dangerous planet to ensure the future of his family.', '2021-10-22', 155, 4.0, 18000, 88.6, 1),
('No Time to Die', 'no-time-to-die', 'James Bond has left active service but is recruited to rescue a kidnapped scientist, leading to a new threat.', '2021-10-08', 163, 3.8, 16000, 82.4, 0),
('Top Gun: Maverick', 'top-gun-maverick', 'After thirty years, Maverick is still pushing the envelope as a top naval aviator, training Top Gun graduates for a special mission.', '2022-05-27', 130, 4.2, 19000, 91.5, 1),
('Everything Everywhere All at Once', 'everything-everywhere-all-at-once', 'A middle-aged Chinese immigrant is swept up in an insane adventure, traveling through parallel universes.', '2022-03-25', 139, 4.2, 17000, 89.3, 1);

-- ========================================
-- GENRE MAPPINGS
-- ========================================

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'the-shawshank-redemption' AND g.slug = 'drama';

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'the-godfather' AND g.slug IN ('crime', 'drama');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'the-dark-knight' AND g.slug IN ('action', 'crime', 'drama');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'pulp-fiction' AND g.slug IN ('crime', 'drama');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'forrest-gump' AND g.slug IN ('drama', 'romance');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'inception' AND g.slug IN ('action', 'science-fiction', 'thriller');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'fight-club' AND g.slug = 'drama';

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'the-matrix' AND g.slug IN ('action', 'science-fiction');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'goodfellas' AND g.slug IN ('crime', 'drama');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'the-silence-of-the-lambs' AND g.slug IN ('crime', 'horror', 'thriller');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'schindlers-list' AND g.slug IN ('drama', 'history', 'war');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'interstellar' AND g.slug IN ('adventure', 'drama', 'science-fiction');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug LIKE 'the-lord-of-the-rings%' AND g.slug IN ('action', 'adventure', 'fantasy');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug LIKE 'star-wars%' AND g.slug IN ('action', 'adventure', 'science-fiction');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'spirited-away' AND g.slug IN ('animation', 'adventure', 'fantasy');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'your-name' AND g.slug IN ('animation', 'drama', 'romance');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug IN ('toy-story', 'finding-nemo', 'up', 'wall-e', 'the-incredibles', 'ratatouille', 'monsters-inc', 'coco', 'inside-out', 'soul') AND g.slug IN ('animation', 'family');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug LIKE 'avengers%' AND g.slug IN ('action', 'science-fiction');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'titanic' AND g.slug IN ('drama', 'romance');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'avatar' AND g.slug IN ('action', 'adventure', 'science-fiction');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'jurassic-park' AND g.slug IN ('action', 'adventure', 'science-fiction');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'parasite' AND g.slug IN ('comedy', 'drama', 'thriller');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'joker' AND g.slug IN ('crime', 'drama', 'thriller');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug IN ('the-shining', 'psycho', 'the-exorcist', 'hereditary', 'the-conjuring', 'it') AND g.slug = 'horror';

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'frozen' AND g.slug IN ('animation', 'family', 'fantasy', 'music');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'moana' AND g.slug IN ('animation', 'adventure', 'family', 'music');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'dune' AND g.slug IN ('action', 'adventure', 'science-fiction');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'everything-everywhere-all-at-once' AND g.slug IN ('action', 'adventure', 'science-fiction');

INSERT INTO movie_genres (movie_id, genre_id)
SELECT m.id, g.id FROM movies m, genres g WHERE m.slug = 'top-gun-maverick' AND g.slug IN ('action', 'drama');

-- ========================================
-- DEFAULT ADMIN USER
-- ========================================

-- Password is 'admin123' (bcrypt hashed)
INSERT INTO users (username, email, password, is_admin, is_active, email_verified_at) VALUES
('admin', 'admin@movierec.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/X4L6LQiW.uL4.zP0O', 1, 1, NOW())
ON DUPLICATE KEY UPDATE is_admin = 1;

SELECT 'Database setup complete!' AS status;
