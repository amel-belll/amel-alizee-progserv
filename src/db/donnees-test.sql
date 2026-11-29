USE my_database;

-- Deux utilisateurs (le mot de passe est fictif pour l'instant)
INSERT INTO utilisateur (pseudo, email, mot_de_passe, role, est_valide, humeur, date_creation)
VALUES ('amel', 'amel@test.ch', 'test', 'admin', TRUE, 'Sur un nuage', NOW()),
       ('alizee', 'alizee@test.ch', 'test', 'membre', TRUE, 'En mode Frutiger Aero', NOW());

-- Deux articles écrits par l'admin (id 1)
INSERT INTO article (titre, contenu, image_couverture, date_publication, id_categorie, id_auteur)
VALUES ('Le retour du Y2K', 'Les tendances des années 2000 reviennent...', 'y2k.jpg', NOW(), 1, 1),
       ('Tokyo en 3 jours', 'Itinéraire pour découvrir Tokyo...', 'tokyo.jpg', NOW(), 2, 1);

-- Le quiz
INSERT INTO quiz (titre, description, image, titre_en, description_en) VALUES ('Quel aesthetic es-tu ?', 'Découvre ton style des années 2000', 'quiz-aesthetic.jpg', 'Which aesthetic are you?', 'Discover your 2000s style');

-- Les 6 aesthetics du quiz
INSERT INTO aesthetic (id, nom, description, image, id_quiz, nom_en, description_en) VALUES
(1, 'Frutiger Aero', 'Bulles, ciel bleu, herbe verte et interfaces brillantes : un optimisme technologique tout en douceur.', 'aesthetic-frutiger-aero.jpg', 1, 'Frutiger Aero', 'Bubbles, blue sky, green grass and glossy interfaces: gentle, optimistic tech.'),
(2, 'Y2K Tuscan Luxe', 'Tons dorés, bijoux, bougies parfumées et maison à l''italienne : le glamour chaleureux des années 2000.', 'aesthetic-y2k.jpg', 1, 'Y2K Tuscan Luxe', 'Golden tones, jewelry, scented candles and an Italian-style home: the warm glamour of the 2000s.'),
(3, 'Cyber Trance', 'Chrome, bleu électrique et téléphones à clapet : un futur brillant, rapide et terriblement cool.', 'aesthetic-cyber-trance.jpg', 1, 'Cyber Trance', 'Chrome, electric blue and flip phones: a shiny, fast and seriously cool future.'),
(4, 'DORFic', 'Orange vif, formes abstraites, notes de musique et poissons rouges : l''art numérique joyeux du milieu des années 2000.', 'aesthetic-dorfic.jpg', 1, 'DORFic', 'Bright orange, abstract shapes, music notes and goldfish: the joyful digital art of the mid-2000s.'),
(5, 'Frutiger Metro', 'Rose fuchsia, silhouettes qui dansent, étoiles et enceintes : l''énergie de la ville et de la fête.', 'aesthetic-frutiger-metro.jpg', 1, 'Frutiger Metro', 'Fuchsia pink, dancing silhouettes, stars and speakers: the energy of the city and the party.'),
(6, 'Wacky Pomo', 'Couleurs qui jurent, formes bizarres et humour absurde : le chaos créatif des années 90.', 'aesthetic-wacky-pomo.jpg', 1, 'Wacky Pomo', 'Clashing colors, weird shapes and absurd humor: the creative chaos of the 90s.');

-- Les 10 questions
INSERT INTO question (id, texte, ordre, id_quiz, texte_en) VALUES
(1, 'Ta couleur préférée ?', 1, 1, 'Your favorite color?'),
(2, 'Ton fond d''écran idéal ?', 2, 1, 'Your ideal wallpaper?'),
(3, 'L''objet que tu ne quittes jamais ?', 3, 1, 'The object you never leave behind?'),
(4, 'Ta soirée parfaite ?', 4, 1, 'Your perfect evening?'),
(5, 'La musique dans tes écouteurs ?', 5, 1, 'The music in your headphones?'),
(6, 'Ton accessoire signature ?', 6, 1, 'Your signature accessory?'),
(7, 'Ta chambre idéale ?', 7, 1, 'Your ideal bedroom?'),
(8, 'Ta destination de rêve ?', 8, 1, 'Your dream destination?'),
(9, 'Ton animal fétiche ?', 9, 1, 'Your favorite animal?'),
(10, 'Ton émoticône MSN préférée ?', 10, 1, 'Your favorite MSN emoticon?');

-- Les réponses (aesthetic : 1 = Frutiger Aero, 2 = Y2K Tuscan Luxe, 3 = Cyber Trance,
--    4 = DORFic, 5 = Frutiger Metro, 6 = Wacky Pomo)
INSERT INTO reponse (texte, id_question, id_aesthetic, texte_en) VALUES
('Bleu ciel et vert pomme', 1, 1, 'Sky blue and apple green'),
('Doré et terracotta', 1, 2, 'Gold and terracotta'),
('Bleu électrique et argent chromé', 1, 3, 'Electric blue and chrome silver'),
('Orange vitaminé', 1, 4, 'Vitamin orange'),
('Rose fuchsia et noir', 1, 5, 'Fuchsia pink and black'),
('Toutes les couleurs en même temps', 1, 6, 'All the colors at once'),

('Une bulle d''eau sur une prairie ensoleillée', 2, 1, 'A water bubble on a sunny meadow'),
('Un coucher de soleil sur une villa toscane', 2, 2, 'A sunset over a Tuscan villa'),
('Des sphères en chrome qui flottent dans l''espace', 2, 3, 'Chrome spheres floating in space'),
('Des vagues orange avec des notes de musique', 2, 4, 'Orange waves with music notes'),
('Des silhouettes qui dansent sous des étoiles roses', 2, 5, 'Silhouettes dancing under pink stars'),
('Une spirale hypnotique et une télé qui sourit', 2, 6, 'A hypnotic spiral and a smiling TV'),

('Un lecteur MP3 transparent', 3, 1, 'A transparent MP3 player'),
('Un sac de créateur', 3, 2, 'A designer bag'),
('Un téléphone à clapet argenté', 3, 3, 'A silver flip phone'),
('Une console de poche orange', 3, 4, 'An orange handheld console'),
('Un casque avec de grosses basses', 3, 5, 'Headphones with heavy bass'),
('Une lampe à lave', 3, 6, 'A lava lamp'),

('Regarder les nuages au bord d''un lac', 4, 1, 'Watching the clouds by a lake'),
('Un dîner aux chandelles dans une belle maison', 4, 2, 'A candlelit dinner in a beautiful house'),
('Danser jusqu''au matin en club sous les néons bleus', 4, 3, 'Dancing until morning in a club under blue neon lights'),
('Créer des montages sur l''ordinateur', 4, 4, 'Making edits on the computer'),
('Un concert en plein air avec tes amis', 4, 5, 'An open-air concert with your friends'),
('Une soirée jeux vidéo et dessins animés', 4, 6, 'A video game and cartoon night'),

('Des sons relaxants avec des gouttes d''eau', 5, 1, 'Relaxing sounds with water drops'),
('Un slow langoureux des années 2000', 5, 2, 'A slow, languid 2000s ballad'),
('De la trance qui fait vibrer', 5, 3, 'Trance that makes you vibrate'),
('Une mélodie électro joyeuse', 5, 4, 'A cheerful electro melody'),
('Un tube pop-rock à fond', 5, 5, 'A pop-rock hit turned up loud'),
('Un générique de dessin animé complètement fou', 5, 6, 'A completely crazy cartoon theme song'),

('Une souris d''ordinateur transparente', 6, 1, 'A transparent computer mouse'),
('Des bracelets dorés empilés', 6, 2, 'Stacked gold bracelets'),
('Des lunettes futuristes argentées', 6, 3, 'Silver futuristic glasses'),
('Un bandeau orange dans les cheveux', 6, 4, 'An orange headband'),
('Des étoiles brillantes sur la peau', 6, 5, 'Shiny stars on the skin'),
('Un appareil dentaire multicolore', 6, 6, 'Colorful braces'),

('Lumineuse, avec plein de plantes et un aquarium', 7, 1, 'Bright, with lots of plants and an aquarium'),
('Une coiffeuse avec des miroirs et des lumières dorées', 7, 2, 'A vanity with mirrors and golden lights'),
('Des néons bleus et des écrans partout', 7, 3, 'Blue neon lights and screens everywhere'),
('Des posters abstraits orange et jaunes', 7, 4, 'Orange and yellow abstract posters'),
('Des posters de groupes sur des murs roses', 7, 5, 'Band posters on pink walls'),
('Des objets bizarres et des meubles de toutes les formes', 7, 6, 'Weird objects and furniture of every shape'),

('Une île tropicale avec des dauphins', 8, 1, 'A tropical island with dolphins'),
('Une villa en Toscane', 8, 2, 'A villa in Tuscany'),
('Tokyo la nuit', 8, 3, 'Tokyo at night'),
('Un festival de musique en été', 8, 4, 'A summer music festival'),
('Une grande ville qui ne dort jamais', 8, 5, 'A big city that never sleeps'),
('Un parc d''attractions complètement déjanté', 8, 6, 'A completely wacky amusement park'),

('Un papillon bleu', 9, 1, 'A blue butterfly'),
('Un petit chien de sac à main', 9, 2, 'A little purse dog'),
('Un robot de compagnie', 9, 3, 'A robot companion'),
('Un poisson rouge', 9, 4, 'A goldfish'),
('Un chat noir', 9, 5, 'A black cat'),
('Un extraterrestre vert', 9, 6, 'A green alien'),

('Le soleil :)', 10, 1, 'The sun :)'),
('Le cœur <3', 10, 2, 'The heart <3'),
('Les lunettes de soleil 8-)', 10, 3, 'Sunglasses 8-)'),
('La note de musique ♪', 10, 4, 'The music note ♪'),
('L''étoile *', 10, 5, 'The star *'),
('La langue tirée :P', 10, 6, 'The tongue :P');

-- Deux musiques et une image
INSERT INTO musique (titre, artiste, genre, lien)
VALUES ('Toxic', 'Britney Spears', 'Pop', 'LOREZ1kAm5c'),
       ('Crazy in Love', 'Beyoncé', 'R&B', 'ViwtNLUqkMY');

INSERT INTO image (titre, fichier, id_categorie) VALUES ('Tenue Y2K', 'tenue.jpg', 1);

-- Des favoris et un résultat de quiz pour Alizée (id 2)
INSERT INTO musique_favorite (id_utilisateur, id_musique, date_ajout) VALUES (2, 1, NOW());
INSERT INTO image_favorite (id_utilisateur, id_image, date_ajout) VALUES (2, 1, NOW());
INSERT INTO resultat_quiz (date, id_utilisateur, id_quiz, id_aesthetic) VALUES (NOW(), 2, 1, 1);
