-- =============================================
-- GENRES SEED DATA
-- =============================================

USE movie_recommender;

INSERT INTO genres (name, slug, description, icon) VALUES
('Action', 'action', 'High-energy films with exciting sequences, stunts, and combat', 'fa-explosion'),
('Adventure', 'adventure', 'Exciting journeys and explorations in exotic locations', 'fa-compass'),
('Animation', 'animation', 'Animated films using various techniques', 'fa-palette'),
('Comedy', 'comedy', 'Light-hearted films designed to amuse and provoke laughter', 'fa-face-laugh'),
('Crime', 'crime', 'Films centered around criminal activities and investigations', 'fa-mask'),
('Documentary', 'documentary', 'Non-fiction films documenting reality', 'fa-video'),
('Drama', 'drama', 'Serious narrative films focusing on character development', 'fa-masks-theater'),
('Family', 'family', 'Films suitable for all ages, focusing on family values', 'fa-people-roof'),
('Fantasy', 'fantasy', 'Films with magical elements and fantastical worlds', 'fa-wand-sparkles'),
('Horror', 'horror', 'Films designed to frighten and create suspense', 'fa-ghost'),
('Mystery', 'mystery', 'Films involving puzzles or crimes to be solved', 'fa-magnifying-glass'),
('Romance', 'romance', 'Films focusing on romantic relationships', 'fa-heart'),
('Sci-Fi', 'sci-fi', 'Films exploring futuristic concepts and technology', 'fa-rocket'),
('Thriller', 'thriller', 'Films designed to create tension and suspense', 'fa-bolt'),
('War', 'war', 'Films set during wartime conflicts', 'fa-shield'),
('Western', 'western', 'Films set in the American Old West', 'fa-hat-cowboy'),
('Musical', 'musical', 'Films featuring songs and dance performances', 'fa-music'),
('Biography', 'biography', 'Films depicting real peoples lives', 'fa-book-open'),
('History', 'history', 'Films set in historical periods', 'fa-landmark'),
('Sport', 'sport', 'Films centered around athletic competitions', 'fa-trophy');
