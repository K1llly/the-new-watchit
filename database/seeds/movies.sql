-- =============================================
-- MOVIES SEED DATA (~100 Popular Movies)
-- =============================================

USE movie_recommender;

-- Insert movies
INSERT INTO movies (title, slug, description, release_year, duration_minutes, director, cast_members, poster_path, average_rating, total_ratings, popularity_score, is_featured) VALUES
-- Top Rated Movies
('The Shawshank Redemption', 'the-shawshank-redemption', 'Two imprisoned men bond over a number of years, finding solace and eventual redemption through acts of common decency.', 1994, 142, 'Frank Darabont', 'Tim Robbins, Morgan Freeman, Bob Gunton', 'shawshank.jpg', 4.80, 250, 1200.00, TRUE),
('The Godfather', 'the-godfather', 'The aging patriarch of an organized crime dynasty transfers control of his clandestine empire to his reluctant son.', 1972, 175, 'Francis Ford Coppola', 'Marlon Brando, Al Pacino, James Caan', 'godfather.jpg', 4.75, 230, 1092.50, TRUE),
('The Dark Knight', 'the-dark-knight', 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.', 2008, 152, 'Christopher Nolan', 'Christian Bale, Heath Ledger, Aaron Eckhart', 'dark-knight.jpg', 4.70, 280, 1316.00, TRUE),
('Pulp Fiction', 'pulp-fiction', 'The lives of two mob hitmen, a boxer, a gangsters wife, and a pair of diner bandits intertwine in four tales of violence and redemption.', 1994, 154, 'Quentin Tarantino', 'John Travolta, Uma Thurman, Samuel L. Jackson', 'pulp-fiction.jpg', 4.65, 220, 1023.00, TRUE),
('Schindlers List', 'schindlers-list', 'In German-occupied Poland during World War II, industrialist Oskar Schindler gradually becomes concerned for his Jewish workforce after witnessing their persecution by the Nazis.', 1993, 195, 'Steven Spielberg', 'Liam Neeson, Ralph Fiennes, Ben Kingsley', 'schindlers-list.jpg', 4.70, 180, 846.00, FALSE),
('Fight Club', 'fight-club', 'An insomniac office worker and a devil-may-care soap maker form an underground fight club that evolves into much more.', 1999, 139, 'David Fincher', 'Brad Pitt, Edward Norton, Helena Bonham Carter', 'fight-club.jpg', 4.60, 260, 1196.00, TRUE),
('Forrest Gump', 'forrest-gump', 'The presidencies of Kennedy and Johnson, the Vietnam War, the Watergate scandal and other historical events unfold from the perspective of an Alabama man with an IQ of 75.', 1994, 142, 'Robert Zemeckis', 'Tom Hanks, Robin Wright, Gary Sinise', 'forrest-gump.jpg', 4.55, 290, 1319.50, TRUE),
('Inception', 'inception', 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.', 2010, 148, 'Christopher Nolan', 'Leonardo DiCaprio, Joseph Gordon-Levitt, Ellen Page', 'inception.jpg', 4.60, 310, 1426.00, TRUE),
('The Matrix', 'the-matrix', 'A computer hacker learns from mysterious rebels about the true nature of his reality and his role in the war against its controllers.', 1999, 136, 'The Wachowskis', 'Keanu Reeves, Laurence Fishburne, Carrie-Anne Moss', 'matrix.jpg', 4.50, 300, 1350.00, TRUE),
('Goodfellas', 'goodfellas', 'The story of Henry Hill and his life in the mob, covering his relationship with his wife Karen Hill and his mob partners.', 1990, 146, 'Martin Scorsese', 'Robert De Niro, Ray Liotta, Joe Pesci', 'goodfellas.jpg', 4.55, 200, 910.00, FALSE),

-- Action/Adventure
('Gladiator', 'gladiator', 'A former Roman General sets out to exact vengeance against the corrupt emperor who murdered his family and sent him into slavery.', 2000, 155, 'Ridley Scott', 'Russell Crowe, Joaquin Phoenix, Connie Nielsen', 'gladiator.jpg', 4.45, 220, 979.00, FALSE),
('The Lord of the Rings: The Fellowship of the Ring', 'lotr-fellowship', 'A meek Hobbit from the Shire and eight companions set out on a journey to destroy the powerful One Ring and save Middle-earth.', 2001, 178, 'Peter Jackson', 'Elijah Wood, Ian McKellen, Orlando Bloom', 'lotr-fellowship.jpg', 4.65, 280, 1302.00, TRUE),
('The Lord of the Rings: The Two Towers', 'lotr-two-towers', 'While Frodo and Sam edge closer to Mordor with the help of the shifty Gollum, the divided fellowship makes a stand against Saurons new ally.', 2002, 179, 'Peter Jackson', 'Elijah Wood, Ian McKellen, Viggo Mortensen', 'lotr-two-towers.jpg', 4.60, 260, 1196.00, FALSE),
('The Lord of the Rings: The Return of the King', 'lotr-return-king', 'Gandalf and Aragorn lead the World of Men against Saurons army to draw his gaze from Frodo and Sam as they approach Mount Doom with the One Ring.', 2003, 201, 'Peter Jackson', 'Elijah Wood, Viggo Mortensen, Ian McKellen', 'lotr-return-king.jpg', 4.70, 290, 1363.00, TRUE),
('Mad Max: Fury Road', 'mad-max-fury-road', 'In a post-apocalyptic wasteland, a woman rebels against a tyrannical ruler in search for her homeland with the aid of a group of female prisoners.', 2015, 120, 'George Miller', 'Tom Hardy, Charlize Theron, Nicholas Hoult', 'mad-max-fury-road.jpg', 4.40, 200, 880.00, FALSE),
('Die Hard', 'die-hard', 'An NYPD officer tries to save his wife and several others taken hostage by German terrorists during a Christmas party at the Nakatomi Plaza.', 1988, 132, 'John McTiernan', 'Bruce Willis, Alan Rickman, Bonnie Bedelia', 'die-hard.jpg', 4.35, 180, 783.00, FALSE),
('Raiders of the Lost Ark', 'raiders-lost-ark', 'Archaeologist and adventurer Indiana Jones is hired by the U.S. government to find the Ark of the Covenant before the Nazis can obtain its awesome powers.', 1981, 115, 'Steven Spielberg', 'Harrison Ford, Karen Allen, Paul Freeman', 'raiders-lost-ark.jpg', 4.50, 200, 900.00, FALSE),
('Jurassic Park', 'jurassic-park', 'A pragmatic paleontologist touring an almost complete theme park on an island is tasked with protecting a couple of kids after a power failure causes the parks cloned dinosaurs to run loose.', 1993, 127, 'Steven Spielberg', 'Sam Neill, Laura Dern, Jeff Goldblum', 'jurassic-park.jpg', 4.40, 250, 1100.00, FALSE),
('Avatar', 'avatar', 'A paraplegic Marine dispatched to the moon Pandora on a unique mission becomes torn between following his orders and protecting the world he feels is his home.', 2009, 162, 'James Cameron', 'Sam Worthington, Zoe Saldana, Sigourney Weaver', 'avatar.jpg', 4.20, 320, 1344.00, TRUE),
('Terminator 2: Judgment Day', 'terminator-2', 'A cyborg, identical to the one who failed to kill Sarah Connor, must now protect her ten-year-old son John from a more advanced and powerful cyborg.', 1991, 137, 'James Cameron', 'Arnold Schwarzenegger, Linda Hamilton, Edward Furlong', 'terminator-2.jpg', 4.45, 210, 934.50, FALSE),

-- Drama
('The Green Mile', 'the-green-mile', 'The lives of guards on Death Row are affected by one of their charges: a black man accused of child murder and rape, yet who has a mysterious gift.', 1999, 189, 'Frank Darabont', 'Tom Hanks, Michael Clarke Duncan, David Morse', 'green-mile.jpg', 4.55, 190, 864.50, FALSE),
('Saving Private Ryan', 'saving-private-ryan', 'Following the Normandy Landings, a group of U.S. soldiers go behind enemy lines to retrieve a paratrooper whose brothers have been killed in action.', 1998, 169, 'Steven Spielberg', 'Tom Hanks, Matt Damon, Tom Sizemore', 'saving-private-ryan.jpg', 4.50, 220, 990.00, FALSE),
('The Departed', 'the-departed', 'An undercover cop and a mole in the police attempt to identify each other while infiltrating an Irish gang in South Boston.', 2006, 151, 'Martin Scorsese', 'Leonardo DiCaprio, Matt Damon, Jack Nicholson', 'departed.jpg', 4.45, 200, 890.00, FALSE),
('Whiplash', 'whiplash', 'A promising young drummer enrolls at a cut-throat music conservatory where his dreams of greatness are mentored by an instructor who will stop at nothing to realize a students potential.', 2014, 106, 'Damien Chazelle', 'Miles Teller, J.K. Simmons, Melissa Benoist', 'whiplash.jpg', 4.55, 180, 819.00, FALSE),
('The Prestige', 'the-prestige', 'After a tragic accident, two stage magicians engage in a battle to create the ultimate illusion while sacrificing everything they have to outwit each other.', 2006, 130, 'Christopher Nolan', 'Christian Bale, Hugh Jackman, Scarlett Johansson', 'prestige.jpg', 4.50, 190, 855.00, FALSE),
('Se7en', 'se7en', 'Two detectives, a rookie and a veteran, hunt a serial killer who uses the seven deadly sins as his motives.', 1995, 127, 'David Fincher', 'Brad Pitt, Morgan Freeman, Gwyneth Paltrow', 'se7en.jpg', 4.50, 200, 900.00, FALSE),
('The Silence of the Lambs', 'silence-of-the-lambs', 'A young F.B.I. cadet must receive the help of an incarcerated and manipulative cannibal killer to help catch another serial killer.', 1991, 118, 'Jonathan Demme', 'Jodie Foster, Anthony Hopkins, Lawrence A. Bonney', 'silence-lambs.jpg', 4.55, 190, 864.50, FALSE),
('American History X', 'american-history-x', 'A former neo-nazi skinhead tries to prevent his younger brother from going down the same wrong path that he did.', 1998, 119, 'Tony Kaye', 'Edward Norton, Edward Furlong, Beverly DAngelo', 'american-history-x.jpg', 4.45, 170, 756.50, FALSE),
('The Pianist', 'the-pianist', 'A Polish Jewish musician struggles to survive the destruction of the Warsaw ghetto of World War II.', 2002, 150, 'Roman Polanski', 'Adrien Brody, Thomas Kretschmann, Frank Finlay', 'pianist.jpg', 4.50, 160, 720.00, FALSE),
('A Beautiful Mind', 'a-beautiful-mind', 'After John Nash, a brilliant but asocial mathematician, accepts secret work in cryptography, his life takes a turn for the nightmarish.', 2001, 135, 'Ron Howard', 'Russell Crowe, Ed Harris, Jennifer Connelly', 'beautiful-mind.jpg', 4.35, 180, 783.00, FALSE),

-- Comedy
('The Grand Budapest Hotel', 'grand-budapest-hotel', 'A writer encounters the owner of an aging high-class hotel, who tells him of his early years serving as a lobby boy in the hotels legendary concierge.', 2014, 99, 'Wes Anderson', 'Ralph Fiennes, F. Murray Abraham, Mathieu Amalric', 'grand-budapest.jpg', 4.35, 170, 739.50, FALSE),
('The Big Lebowski', 'the-big-lebowski', 'Jeff The Dude Lebowski, mistaken for a millionaire of the same name, seeks restitution for his ruined rug and enlists his bowling buddies to help get it.', 1998, 117, 'Joel Coen, Ethan Coen', 'Jeff Bridges, John Goodman, Julianne Moore', 'big-lebowski.jpg', 4.30, 200, 860.00, FALSE),
('Superbad', 'superbad', 'Two co-dependent high school seniors are forced to deal with separation anxiety after their plan to stage a booze-soaked party goes awry.', 2007, 113, 'Greg Mottola', 'Jonah Hill, Michael Cera, Christopher Mintz-Plasse', 'superbad.jpg', 4.10, 180, 738.00, FALSE),
('The Hangover', 'the-hangover', 'Three buddies wake up from a bachelor party in Las Vegas, with no memory of the previous night and the bachelor missing.', 2009, 100, 'Todd Phillips', 'Bradley Cooper, Ed Helms, Zach Galifianakis', 'hangover.jpg', 4.15, 220, 913.00, FALSE),
('Groundhog Day', 'groundhog-day', 'A weatherman finds himself inexplicably living the same day over and over again.', 1993, 101, 'Harold Ramis', 'Bill Murray, Andie MacDowell, Chris Elliott', 'groundhog-day.jpg', 4.40, 190, 836.00, FALSE),
('Ferris Buellers Day Off', 'ferris-buellers-day-off', 'A high school wise guy is determined to have a day off from school, despite what the Principal thinks of that.', 1986, 103, 'John Hughes', 'Matthew Broderick, Alan Ruck, Mia Sara', 'ferris-bueller.jpg', 4.30, 170, 731.00, FALSE),
('Monty Python and the Holy Grail', 'monty-python-holy-grail', 'King Arthur and his Knights of the Round Table embark on a surreal, low-budget search for the Holy Grail.', 1975, 91, 'Terry Gilliam, Terry Jones', 'Graham Chapman, John Cleese, Eric Idle', 'holy-grail.jpg', 4.45, 180, 801.00, FALSE),
('Airplane!', 'airplane', 'A man afraid to fly must ensure that a plane lands safely after the pilots become sick.', 1980, 88, 'Jim Abrahams, David Zucker', 'Robert Hays, Julie Hagerty, Leslie Nielsen', 'airplane.jpg', 4.25, 160, 680.00, FALSE),

-- Sci-Fi
('Interstellar', 'interstellar', 'A team of explorers travel through a wormhole in space in an attempt to ensure humanitys survival.', 2014, 169, 'Christopher Nolan', 'Matthew McConaughey, Anne Hathaway, Jessica Chastain', 'interstellar.jpg', 4.60, 280, 1288.00, TRUE),
('Blade Runner', 'blade-runner', 'A blade runner must pursue and terminate four replicants who stole a ship in space, and have returned to Earth to find their creator.', 1982, 117, 'Ridley Scott', 'Harrison Ford, Rutger Hauer, Sean Young', 'blade-runner.jpg', 4.35, 180, 783.00, FALSE),
('Blade Runner 2049', 'blade-runner-2049', 'Young Blade Runner Ks discovery of a long-buried secret leads him to track down former Blade Runner Rick Deckard, whos been missing for thirty years.', 2017, 164, 'Denis Villeneuve', 'Ryan Gosling, Harrison Ford, Ana de Armas', 'blade-runner-2049.jpg', 4.40, 170, 748.00, FALSE),
('Alien', 'alien', 'The crew of a commercial spacecraft encounters a deadly lifeform after investigating an unknown transmission.', 1979, 117, 'Ridley Scott', 'Sigourney Weaver, Tom Skerritt, John Hurt', 'alien.jpg', 4.45, 190, 845.50, FALSE),
('Aliens', 'aliens', 'Fifty-seven years after surviving an attack on her ship, Ellen Ripley returns to the moon where her crew encountered the hostile Alien creature.', 1986, 137, 'James Cameron', 'Sigourney Weaver, Michael Biehn, Carrie Henn', 'aliens.jpg', 4.50, 200, 900.00, FALSE),
('2001: A Space Odyssey', 'a-space-odyssey', 'After discovering a mysterious artifact buried beneath the Lunar surface, mankind sets off on a quest to find its origins with help from intelligent supercomputer HAL 9000.', 1968, 149, 'Stanley Kubrick', 'Keir Dullea, Gary Lockwood, William Sylvester', '2001-odyssey.jpg', 4.30, 170, 731.00, FALSE),
('E.T. the Extra-Terrestrial', 'et-extra-terrestrial', 'A troubled child summons the courage to help a friendly alien escape Earth and return to his home world.', 1982, 115, 'Steven Spielberg', 'Henry Thomas, Drew Barrymore, Peter Coyote', 'et.jpg', 4.35, 200, 870.00, FALSE),
('Back to the Future', 'back-to-the-future', 'Marty McFly, a 17-year-old high school student, is accidentally sent 30 years into the past in a time-traveling DeLorean invented by his close friend.', 1985, 116, 'Robert Zemeckis', 'Michael J. Fox, Christopher Lloyd, Lea Thompson', 'back-to-future.jpg', 4.50, 230, 1035.00, TRUE),
('The Martian', 'the-martian', 'An astronaut becomes stranded on Mars after his team assume him dead, and must rely on his ingenuity to find a way to signal to Earth that he is alive.', 2015, 144, 'Ridley Scott', 'Matt Damon, Jessica Chastain, Kristen Wiig', 'martian.jpg', 4.35, 200, 870.00, FALSE),
('Arrival', 'arrival', 'A linguist works with the military to communicate with alien lifeforms after twelve mysterious spacecraft appear around the world.', 2016, 116, 'Denis Villeneuve', 'Amy Adams, Jeremy Renner, Forest Whitaker', 'arrival.jpg', 4.40, 180, 792.00, FALSE),

-- Horror/Thriller
('The Shining', 'the-shining', 'A family heads to an isolated hotel for the winter where a sinister presence influences the father into violence.', 1980, 146, 'Stanley Kubrick', 'Jack Nicholson, Shelley Duvall, Danny Lloyd', 'shining.jpg', 4.45, 200, 890.00, FALSE),
('Get Out', 'get-out', 'A young African-American visits his white girlfriends parents for the weekend, where his simmering uneasiness about their reception of him eventually reaches a boiling point.', 2017, 104, 'Jordan Peele', 'Daniel Kaluuya, Allison Williams, Bradley Whitford', 'get-out.jpg', 4.40, 190, 836.00, FALSE),
('A Quiet Place', 'a-quiet-place', 'In a post-apocalyptic world, a family is forced to live in silence while hiding from monsters with ultra-sensitive hearing.', 2018, 90, 'John Krasinski', 'Emily Blunt, John Krasinski, Millicent Simmonds', 'quiet-place.jpg', 4.30, 180, 774.00, FALSE),
('The Conjuring', 'the-conjuring', 'Paranormal investigators Ed and Lorraine Warren work to help a family terrorized by a dark presence in their farmhouse.', 2013, 112, 'James Wan', 'Vera Farmiga, Patrick Wilson, Lili Taylor', 'conjuring.jpg', 4.25, 200, 850.00, FALSE),
('Hereditary', 'hereditary', 'A grieving family is haunted by tragic and disturbing occurrences.', 2018, 127, 'Ari Aster', 'Toni Collette, Milly Shapiro, Gabriel Byrne', 'hereditary.jpg', 4.20, 150, 630.00, FALSE),
('The Exorcist', 'the-exorcist', 'When a teenage girl is possessed by a mysterious entity, her mother seeks the help of two priests to save her daughter.', 1973, 122, 'William Friedkin', 'Ellen Burstyn, Max von Sydow, Linda Blair', 'exorcist.jpg', 4.35, 170, 739.50, FALSE),
('Psycho', 'psycho', 'A Phoenix secretary embezzles forty thousand dollars from her employers client, goes on the run, and checks into a remote motel run by a young man under the domination of his mother.', 1960, 109, 'Alfred Hitchcock', 'Anthony Perkins, Janet Leigh, Vera Miles', 'psycho.jpg', 4.40, 160, 704.00, FALSE),
('Jaws', 'jaws', 'When a killer shark unleashes chaos on a beach community, local cop, an oceanographer and a grizzled shark hunter set out to stop it.', 1975, 124, 'Steven Spielberg', 'Roy Scheider, Robert Shaw, Richard Dreyfuss', 'jaws.jpg', 4.40, 200, 880.00, FALSE),
('Parasite', 'parasite', 'Greed and class discrimination threaten the newly formed symbiotic relationship between the wealthy Park family and the destitute Kim clan.', 2019, 132, 'Bong Joon-ho', 'Song Kang-ho, Lee Sun-kyun, Cho Yeo-jeong', 'parasite.jpg', 4.55, 220, 1001.00, TRUE),
('Zodiac', 'zodiac', 'In the late 1960s/early 1970s, a San Francisco cartoonist becomes an amateur detective obsessed with tracking down the Zodiac Killer.', 2007, 157, 'David Fincher', 'Jake Gyllenhaal, Robert Downey Jr., Mark Ruffalo', 'zodiac.jpg', 4.30, 160, 688.00, FALSE),

-- Animation
('Spirited Away', 'spirited-away', 'During her familys move to the suburbs, a sullen 10-year-old girl wanders into a world ruled by gods, witches, and spirits.', 2001, 125, 'Hayao Miyazaki', 'Daveigh Chase, Suzanne Pleshette, Miyu Irino', 'spirited-away.jpg', 4.60, 200, 920.00, TRUE),
('Toy Story', 'toy-story', 'A cowboy doll is profoundly threatened and jealous when a new spaceman figure supplants him as top toy in a boys room.', 1995, 81, 'John Lasseter', 'Tom Hanks, Tim Allen, Don Rickles', 'toy-story.jpg', 4.45, 220, 979.00, FALSE),
('Finding Nemo', 'finding-nemo', 'After his son is captured in the Great Barrier Reef and taken to Sydney, a timid clownfish sets out on a journey to bring him home.', 2003, 100, 'Andrew Stanton, Lee Unkrich', 'Albert Brooks, Ellen DeGeneres, Alexander Gould', 'finding-nemo.jpg', 4.40, 240, 1056.00, FALSE),
('The Lion King', 'the-lion-king', 'Lion prince Simba and his father are targeted by his bitter uncle, who wants to ascend the throne himself.', 1994, 88, 'Roger Allers, Rob Minkoff', 'Matthew Broderick, Jeremy Irons, James Earl Jones', 'lion-king.jpg', 4.50, 260, 1170.00, TRUE),
('WALL-E', 'wall-e', 'In the distant future, a small waste-collecting robot inadvertently embarks on a space journey that will ultimately decide the fate of mankind.', 2008, 98, 'Andrew Stanton', 'Ben Burtt, Elissa Knight, Jeff Garlin', 'wall-e.jpg', 4.45, 200, 890.00, FALSE),
('Up', 'up', 'By tying thousands of balloons to his home, 78-year-old Carl sets out to fulfill his lifelong dream to see the wilds of South America.', 2009, 96, 'Pete Docter, Bob Peterson', 'Edward Asner, Jordan Nagai, John Ratzenberger', 'up.jpg', 4.45, 210, 934.50, FALSE),
('Coco', 'coco', 'Aspiring musician Miguel, confronted with his familys ancestral ban on music, enters the Land of the Dead to find his great-great-grandfather.', 2017, 105, 'Lee Unkrich, Adrian Molina', 'Anthony Gonzalez, Gael Garcia Bernal, Benjamin Bratt', 'coco.jpg', 4.50, 190, 855.00, FALSE),
('Inside Out', 'inside-out', 'After young Riley is uprooted from her Midwest life and moved to San Francisco, her emotions conflict on how best to navigate a new city.', 2015, 95, 'Pete Docter, Ronnie Del Carmen', 'Amy Poehler, Bill Hader, Lewis Black', 'inside-out.jpg', 4.40, 200, 880.00, FALSE),
('Spider-Man: Into the Spider-Verse', 'spider-verse', 'Teen Miles Morales becomes the Spider-Man of his universe, and must join with five spider-powered individuals from other dimensions.', 2018, 117, 'Bob Persichetti, Peter Ramsey', 'Shameik Moore, Jake Johnson, Hailee Steinfeld', 'spider-verse.jpg', 4.55, 210, 955.50, TRUE),
('Your Name', 'your-name', 'Two strangers find themselves linked in a bizarre way. When a connection forms, will distance be the only thing to keep them apart?', 2016, 106, 'Makoto Shinkai', 'Ryunosuke Kamiki, Mone Kamishiraishi, Ryo Narita', 'your-name.jpg', 4.50, 180, 810.00, FALSE),

-- Romance
('The Notebook', 'the-notebook', 'A poor yet passionate young man falls in love with a rich young woman, giving her a sense of freedom, but they are soon separated because of their social differences.', 2004, 123, 'Nick Cassavetes', 'Ryan Gosling, Rachel McAdams, James Garner', 'notebook.jpg', 4.25, 200, 850.00, FALSE),
('Titanic', 'titanic', 'A seventeen-year-old aristocrat falls in love with a kind but poor artist aboard the luxurious, ill-fated R.M.S. Titanic.', 1997, 194, 'James Cameron', 'Leonardo DiCaprio, Kate Winslet, Billy Zane', 'titanic.jpg', 4.35, 280, 1218.00, TRUE),
('La La Land', 'la-la-land', 'While navigating their careers in Los Angeles, a pianist and an actress fall in love while attempting to reconcile their aspirations for the future.', 2016, 128, 'Damien Chazelle', 'Ryan Gosling, Emma Stone, John Legend', 'la-la-land.jpg', 4.40, 220, 968.00, TRUE),
('Pride and Prejudice', 'pride-and-prejudice', 'Sparks fly when spirited Elizabeth Bennet meets single, rich, and proud Mr. Darcy.', 2005, 129, 'Joe Wright', 'Keira Knightley, Matthew Macfadyen, Brenda Blethyn', 'pride-prejudice.jpg', 4.35, 180, 783.00, FALSE),
('Eternal Sunshine of the Spotless Mind', 'eternal-sunshine', 'When their relationship turns sour, a couple undergoes a medical procedure to have each other erased from their memories.', 2004, 108, 'Michel Gondry', 'Jim Carrey, Kate Winslet, Tom Wilkinson', 'eternal-sunshine.jpg', 4.45, 190, 845.50, FALSE),
('Before Sunrise', 'before-sunrise', 'A young man and woman meet on a train in Europe, and end up spending one evening together in Vienna.', 1995, 101, 'Richard Linklater', 'Ethan Hawke, Julie Delpy, Andrea Eckert', 'before-sunrise.jpg', 4.35, 150, 652.50, FALSE),
('500 Days of Summer', '500-days-of-summer', 'An offbeat romantic comedy about a woman who doesnt believe true love exists, and the young man who falls for her.', 2009, 95, 'Marc Webb', 'Joseph Gordon-Levitt, Zooey Deschanel, Geoffrey Arend', '500-days-summer.jpg', 4.20, 180, 756.00, FALSE),

-- Superhero/Comic
('The Avengers', 'the-avengers', 'Earths mightiest heroes must come together and learn to fight as a team to stop the mischievous Loki and his alien army from enslaving humanity.', 2012, 143, 'Joss Whedon', 'Robert Downey Jr., Chris Evans, Scarlett Johansson', 'avengers.jpg', 4.35, 300, 1305.00, TRUE),
('Avengers: Endgame', 'avengers-endgame', 'After the devastating events of Infinity War, the Avengers assemble once more in order to reverse Thanos actions and restore balance to the universe.', 2019, 181, 'Anthony Russo, Joe Russo', 'Robert Downey Jr., Chris Evans, Mark Ruffalo', 'avengers-endgame.jpg', 4.50, 320, 1440.00, TRUE),
('Black Panther', 'black-panther', 'TChalla, heir to the hidden but advanced kingdom of Wakanda, must step forward to lead his people into a new future.', 2018, 134, 'Ryan Coogler', 'Chadwick Boseman, Michael B. Jordan, Lupita Nyongo', 'black-panther.jpg', 4.30, 280, 1204.00, FALSE),
('Iron Man', 'iron-man', 'After being held captive in an Afghan cave, billionaire engineer Tony Stark creates a unique weaponized suit of armor to fight evil.', 2008, 126, 'Jon Favreau', 'Robert Downey Jr., Gwyneth Paltrow, Terrence Howard', 'iron-man.jpg', 4.35, 260, 1131.00, FALSE),
('Joker', 'joker', 'In Gotham City, mentally troubled comedian Arthur Fleck is disregarded and mistreated by society, leading him down a path of madness.', 2019, 122, 'Todd Phillips', 'Joaquin Phoenix, Robert De Niro, Zazie Beetz', 'joker.jpg', 4.45, 280, 1246.00, TRUE),
('Logan', 'logan', 'In a future where mutants are nearly extinct, an elderly and weary Logan leads a quiet life until a young mutant arrives.', 2017, 137, 'James Mangold', 'Hugh Jackman, Patrick Stewart, Dafne Keen', 'logan.jpg', 4.50, 240, 1080.00, FALSE),
('Wonder Woman', 'wonder-woman', 'When a pilot crashes and tells of conflict in the outside world, Diana, an Amazonian warrior, leaves home to fight a war.', 2017, 141, 'Patty Jenkins', 'Gal Gadot, Chris Pine, Robin Wright', 'wonder-woman.jpg', 4.25, 220, 935.00, FALSE),
('Deadpool', 'deadpool', 'A wisecracking mercenary gets experimented on and becomes immortal but ugly, motivating him to hunt down the man who ruined his looks.', 2016, 108, 'Tim Miller', 'Ryan Reynolds, Morena Baccarin, T.J. Miller', 'deadpool.jpg', 4.30, 260, 1118.00, FALSE),
('Guardians of the Galaxy', 'guardians-galaxy', 'A group of intergalactic criminals must pull together to stop a fanatical warrior with plans to purge the universe.', 2014, 121, 'James Gunn', 'Chris Pratt, Vin Diesel, Bradley Cooper', 'guardians-galaxy.jpg', 4.40, 280, 1232.00, FALSE),
('Thor: Ragnarok', 'thor-ragnarok', 'Thor is imprisoned on the planet Sakaar and must race against time to return to Asgard and stop Ragnarok, the destruction of his world.', 2017, 130, 'Taika Waititi', 'Chris Hemsworth, Tom Hiddleston, Cate Blanchett', 'thor-ragnarok.jpg', 4.35, 240, 1044.00, FALSE),

-- More Classics and Modern Films
('The Godfather Part II', 'godfather-part-ii', 'The early life and career of Vito Corleone in 1920s New York City is portrayed, while his son, Michael, expands and tightens his grip on the family crime syndicate.', 1974, 202, 'Francis Ford Coppola', 'Al Pacino, Robert De Niro, Robert Duvall', 'godfather-2.jpg', 4.65, 200, 930.00, FALSE),
('Casablanca', 'casablanca', 'A cynical American expatriate struggles to decide whether or not he should help his former lover and her fugitive husband escape French Morocco.', 1942, 102, 'Michael Curtiz', 'Humphrey Bogart, Ingrid Bergman, Paul Henreid', 'casablanca.jpg', 4.50, 160, 720.00, FALSE),
('Citizen Kane', 'citizen-kane', 'Following the death of publishing tycoon Charles Foster Kane, reporters scramble to uncover the meaning of his final utterance: Rosebud.', 1941, 119, 'Orson Welles', 'Orson Welles, Joseph Cotten, Dorothy Comingore', 'citizen-kane.jpg', 4.35, 140, 609.00, FALSE),
('The Social Network', 'the-social-network', 'As Harvard student Mark Zuckerberg creates the social networking site that would become Facebook, he is sued by the twins who claimed he stole their idea.', 2010, 120, 'David Fincher', 'Jesse Eisenberg, Andrew Garfield, Justin Timberlake', 'social-network.jpg', 4.35, 200, 870.00, FALSE),
('Django Unchained', 'django-unchained', 'With the help of a German bounty-hunter, a freed slave sets out to rescue his wife from a brutal plantation owner in Mississippi.', 2012, 165, 'Quentin Tarantino', 'Jamie Foxx, Christoph Waltz, Leonardo DiCaprio', 'django-unchained.jpg', 4.45, 240, 1068.00, FALSE),
('Inglourious Basterds', 'inglourious-basterds', 'In Nazi-occupied France during World War II, a plan to assassinate Nazi leaders by a group of Jewish U.S. soldiers coincides with a theatre owners vengeful plans.', 2009, 153, 'Quentin Tarantino', 'Brad Pitt, Diane Kruger, Eli Roth', 'inglourious-basterds.jpg', 4.40, 220, 968.00, FALSE),
('No Country for Old Men', 'no-country-for-old-men', 'Violence and mayhem ensue after a hunter stumbles upon a drug deal gone wrong and more than two million dollars in cash near the Rio Grande.', 2007, 122, 'Joel Coen, Ethan Coen', 'Tommy Lee Jones, Javier Bardem, Josh Brolin', 'no-country.jpg', 4.45, 190, 845.50, FALSE),
('There Will Be Blood', 'there-will-be-blood', 'A story of family, religion, hatred, oil and madness, focusing on a turn-of-the-century prospector in the early days of the business.', 2007, 158, 'Paul Thomas Anderson', 'Daniel Day-Lewis, Paul Dano, Ciaran Hinds', 'there-will-be-blood.jpg', 4.40, 170, 748.00, FALSE),
('The Wolf of Wall Street', 'wolf-of-wall-street', 'Based on the true story of Jordan Belfort, from his rise to a wealthy stock-broker to his fall involving crime, corruption and the federal government.', 2013, 180, 'Martin Scorsese', 'Leonardo DiCaprio, Jonah Hill, Margot Robbie', 'wolf-wall-street.jpg', 4.35, 260, 1131.00, FALSE),
('Gone Girl', 'gone-girl', 'With his wifes disappearance having become the focus of an intense media circus, a man sees the spotlight turned on him when its suspected he may not be innocent.', 2014, 149, 'David Fincher', 'Ben Affleck, Rosamund Pike, Neil Patrick Harris', 'gone-girl.jpg', 4.40, 200, 880.00, FALSE),
('Dune', 'dune', 'A noble family becomes embroiled in a war for control over the galaxys most valuable asset while its heir becomes troubled by visions of a dark future.', 2021, 155, 'Denis Villeneuve', 'Timothee Chalamet, Rebecca Ferguson, Zendaya', 'dune.jpg', 4.40, 250, 1100.00, TRUE),
('The Batman', 'the-batman', 'When a sadistic serial killer begins murdering key political figures in Gotham, Batman is forced to investigate the citys hidden corruption.', 2022, 176, 'Matt Reeves', 'Robert Pattinson, Zoe Kravitz, Paul Dano', 'the-batman.jpg', 4.30, 220, 946.00, FALSE),
('Everything Everywhere All at Once', 'everything-everywhere', 'An aging Chinese immigrant is swept up in an insane adventure, where she alone can save the world by exploring other universes.', 2022, 139, 'Daniel Kwan, Daniel Scheinert', 'Michelle Yeoh, Stephanie Hsu, Ke Huy Quan', 'everything-everywhere.jpg', 4.55, 200, 910.00, TRUE),
('Oppenheimer', 'oppenheimer', 'The story of American scientist J. Robert Oppenheimer and his role in the development of the atomic bomb.', 2023, 180, 'Christopher Nolan', 'Cillian Murphy, Emily Blunt, Matt Damon', 'oppenheimer.jpg', 4.50, 280, 1260.00, TRUE);

-- Link movies to genres
INSERT INTO movie_genres (movie_id, genre_id) VALUES
-- The Shawshank Redemption - Drama
(1, 7),
-- The Godfather - Crime, Drama
(2, 5), (2, 7),
-- The Dark Knight - Action, Crime, Drama
(3, 1), (3, 5), (3, 7),
-- Pulp Fiction - Crime, Drama
(4, 5), (4, 7),
-- Schindler's List - Biography, Drama, History
(5, 18), (5, 7), (5, 19),
-- Fight Club - Drama
(6, 7),
-- Forrest Gump - Drama, Romance
(7, 7), (7, 12),
-- Inception - Action, Sci-Fi, Thriller
(8, 1), (8, 13), (8, 14),
-- The Matrix - Action, Sci-Fi
(9, 1), (9, 13),
-- Goodfellas - Biography, Crime, Drama
(10, 18), (10, 5), (10, 7),
-- Gladiator - Action, Adventure, Drama
(11, 1), (11, 2), (11, 7),
-- LOTR Fellowship - Adventure, Fantasy
(12, 2), (12, 9),
-- LOTR Two Towers
(13, 2), (13, 9),
-- LOTR Return of the King
(14, 2), (14, 9),
-- Mad Max - Action, Adventure, Sci-Fi
(15, 1), (15, 2), (15, 13),
-- Die Hard - Action, Thriller
(16, 1), (16, 14),
-- Raiders - Action, Adventure
(17, 1), (17, 2),
-- Jurassic Park - Adventure, Sci-Fi
(18, 2), (18, 13),
-- Avatar - Action, Adventure, Sci-Fi
(19, 1), (19, 2), (19, 13),
-- Terminator 2 - Action, Sci-Fi
(20, 1), (20, 13),
-- The Green Mile - Drama, Fantasy
(21, 7), (21, 9),
-- Saving Private Ryan - Drama, War
(22, 7), (22, 15),
-- The Departed - Crime, Drama, Thriller
(23, 5), (23, 7), (23, 14),
-- Whiplash - Drama, Music
(24, 7), (24, 17),
-- The Prestige - Drama, Mystery, Sci-Fi
(25, 7), (25, 11), (25, 13),
-- Se7en - Crime, Drama, Mystery
(26, 5), (26, 7), (26, 11),
-- Silence of the Lambs - Crime, Drama, Thriller
(27, 5), (27, 7), (27, 14),
-- American History X - Drama
(28, 7),
-- The Pianist - Biography, Drama, War
(29, 18), (29, 7), (29, 15),
-- A Beautiful Mind - Biography, Drama
(30, 18), (30, 7),
-- Grand Budapest Hotel - Comedy, Drama
(31, 4), (31, 7),
-- Big Lebowski - Comedy, Crime
(32, 4), (32, 5),
-- Superbad - Comedy
(33, 4),
-- The Hangover - Comedy
(34, 4),
-- Groundhog Day - Comedy, Fantasy, Romance
(35, 4), (35, 9), (35, 12),
-- Ferris Bueller - Comedy
(36, 4),
-- Monty Python - Comedy, Adventure, Fantasy
(37, 4), (37, 2), (37, 9),
-- Airplane - Comedy
(38, 4),
-- Interstellar - Adventure, Drama, Sci-Fi
(39, 2), (39, 7), (39, 13),
-- Blade Runner - Sci-Fi, Thriller
(40, 13), (40, 14),
-- Blade Runner 2049
(41, 13), (41, 14),
-- Alien - Horror, Sci-Fi
(42, 10), (42, 13),
-- Aliens - Action, Sci-Fi
(43, 1), (43, 13),
-- 2001: A Space Odyssey - Sci-Fi
(44, 13),
-- E.T. - Family, Sci-Fi
(45, 8), (45, 13),
-- Back to the Future - Adventure, Comedy, Sci-Fi
(46, 2), (46, 4), (46, 13),
-- The Martian - Adventure, Drama, Sci-Fi
(47, 2), (47, 7), (47, 13),
-- Arrival - Drama, Sci-Fi
(48, 7), (48, 13),
-- The Shining - Horror
(49, 10),
-- Get Out - Horror, Mystery, Thriller
(50, 10), (50, 11), (50, 14),
-- A Quiet Place - Horror, Sci-Fi
(51, 10), (51, 13),
-- The Conjuring - Horror, Mystery, Thriller
(52, 10), (52, 11), (52, 14),
-- Hereditary - Drama, Horror, Mystery
(53, 7), (53, 10), (53, 11),
-- The Exorcist - Horror
(54, 10),
-- Psycho - Horror, Mystery, Thriller
(55, 10), (55, 11), (55, 14),
-- Jaws - Adventure, Thriller
(56, 2), (56, 14),
-- Parasite - Comedy, Drama, Thriller
(57, 4), (57, 7), (57, 14),
-- Zodiac - Crime, Drama, Mystery
(58, 5), (58, 7), (58, 11),
-- Spirited Away - Animation, Adventure, Family
(59, 3), (59, 2), (59, 8),
-- Toy Story - Animation, Adventure, Comedy
(60, 3), (60, 2), (60, 4),
-- Finding Nemo - Animation, Adventure, Comedy
(61, 3), (61, 2), (61, 4),
-- The Lion King - Animation, Adventure, Drama
(62, 3), (62, 2), (62, 7),
-- WALL-E - Animation, Adventure, Family
(63, 3), (63, 2), (63, 8),
-- Up - Animation, Adventure, Comedy
(64, 3), (64, 2), (64, 4),
-- Coco - Animation, Adventure, Family
(65, 3), (65, 2), (65, 8),
-- Inside Out - Animation, Adventure, Comedy
(66, 3), (66, 2), (66, 4),
-- Spider-Verse - Animation, Action, Adventure
(67, 3), (67, 1), (67, 2),
-- Your Name - Animation, Drama, Fantasy
(68, 3), (68, 7), (68, 9),
-- The Notebook - Drama, Romance
(69, 7), (69, 12),
-- Titanic - Drama, Romance
(70, 7), (70, 12),
-- La La Land - Comedy, Drama, Romance
(71, 4), (71, 7), (71, 12),
-- Pride and Prejudice - Drama, Romance
(72, 7), (72, 12),
-- Eternal Sunshine - Drama, Romance, Sci-Fi
(73, 7), (73, 12), (73, 13),
-- Before Sunrise - Drama, Romance
(74, 7), (74, 12),
-- 500 Days - Comedy, Drama, Romance
(75, 4), (75, 7), (75, 12),
-- The Avengers - Action, Adventure, Sci-Fi
(76, 1), (76, 2), (76, 13),
-- Avengers Endgame
(77, 1), (77, 2), (77, 13),
-- Black Panther - Action, Adventure, Sci-Fi
(78, 1), (78, 2), (78, 13),
-- Iron Man - Action, Adventure, Sci-Fi
(79, 1), (79, 2), (79, 13),
-- Joker - Crime, Drama, Thriller
(80, 5), (80, 7), (80, 14),
-- Logan - Action, Drama, Sci-Fi
(81, 1), (81, 7), (81, 13),
-- Wonder Woman - Action, Adventure, Fantasy
(82, 1), (82, 2), (82, 9),
-- Deadpool - Action, Comedy
(83, 1), (83, 4),
-- Guardians of the Galaxy - Action, Adventure, Comedy
(84, 1), (84, 2), (84, 4),
-- Thor Ragnarok - Action, Adventure, Comedy
(85, 1), (85, 2), (85, 4),
-- Godfather Part II - Crime, Drama
(86, 5), (86, 7),
-- Casablanca - Drama, Romance, War
(87, 7), (87, 12), (87, 15),
-- Citizen Kane - Drama, Mystery
(88, 7), (88, 11),
-- Social Network - Biography, Drama
(89, 18), (89, 7),
-- Django Unchained - Drama, Western
(90, 7), (90, 16),
-- Inglourious Basterds - Adventure, Drama, War
(91, 2), (91, 7), (91, 15),
-- No Country for Old Men - Crime, Drama, Thriller
(92, 5), (92, 7), (92, 14),
-- There Will Be Blood - Drama
(93, 7),
-- Wolf of Wall Street - Biography, Comedy, Crime
(94, 18), (94, 4), (94, 5),
-- Gone Girl - Drama, Mystery, Thriller
(95, 7), (95, 11), (95, 14),
-- Dune - Action, Adventure, Sci-Fi
(96, 1), (96, 2), (96, 13),
-- The Batman - Action, Crime, Drama
(97, 1), (97, 5), (97, 7),
-- Everything Everywhere - Action, Adventure, Comedy
(98, 1), (98, 2), (98, 4),
-- Oppenheimer - Biography, Drama, History
(99, 18), (99, 7), (99, 19);
