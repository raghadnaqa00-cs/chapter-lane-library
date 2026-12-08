CREATE DATABASE IF NOT EXISTS chapter_lane CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE chapter_lane;
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(40) NOT NULL,
    published_year SMALLINT UNSIGNED NOT NULL,
    copies INT UNSIGNED NOT NULL DEFAULT 0,
    description TEXT NOT NULL,
    cover VARCHAR(80) NOT NULL DEFAULT 'default.jpg'
);
CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL
);
-- Import once for the sample collection.
INSERT INTO books (name, author, category, published_year, copies, description, cover) VALUES
('Pride and Prejudice', 'Jane Austen', 'Fiction', 1813, 4, 'A sharp and warm story of manners, misunderstandings and unexpected love.', 'pride.jpg'),
('The Secret Garden', 'Frances Hodgson Burnett', 'Fiction', 1911, 3, 'A lonely girl discovers a hidden garden and a new sense of friendship.', 'garden.jpg'),
('Little Women', 'Louisa May Alcott', 'Fiction', 1868, 5, 'Four sisters grow up together and find their own paths through life.', 'women.jpg'),
('Anne of Green Gables', 'L. M. Montgomery', 'Fiction', 1908, 2, 'An imaginative orphan brings new energy to a small island community.', 'anne.jpg'),
('The Adventures of Sherlock Holmes', 'Arthur Conan Doyle', 'Mystery', 1892, 3, 'A collection of clever mysteries solved by Holmes and Dr. Watson.', 'holmes.jpg'),
('The Moonstone', 'Wilkie Collins', 'Mystery', 1868, 2, 'A missing diamond sets off a mystery told by several witnesses.', 'moonstone.jpg'),
('The Woman in White', 'Wilkie Collins', 'Mystery', 1859, 1, 'A mysterious encounter leads to a story of secrets and mistaken identity.', 'white.jpg'),
('The Hound of the Baskervilles', 'Arthur Conan Doyle', 'Mystery', 1902, 4, 'Holmes investigates a strange legend on the misty moors.', 'hound.jpg'),
('Treasure Island', 'Robert Louis Stevenson', 'Adventure', 1883, 5, 'A young boy follows a treasure map into a world of pirates and danger.', 'treasure.jpg'),
('Around the World in Eighty Days', 'Jules Verne', 'Adventure', 1873, 3, 'A traveler races against the clock on an ambitious journey around the world.', 'world.jpg'),
('The Jungle Book', 'Rudyard Kipling', 'Adventure', 1894, 2, 'Stories of animals, courage and a boy growing up in the jungle.', 'jungle.jpg'),
('Robinson Crusoe', 'Daniel Defoe', 'Adventure', 1719, 2, 'A shipwrecked traveler learns to survive on a remote island.', 'crusoe.jpg'),
('A Brief History of Time', 'Stephen Hawking', 'Science', 1988, 1, 'An introduction to big questions about the universe, space and time.', 'time.jpg'),
('The Origin of Species', 'Charles Darwin', 'Science', 1859, 2, 'A landmark work introducing evolution through natural selection.', 'origin.jpg'),
('The Story of My Life', 'Helen Keller', 'Biography', 1903, 4, 'Helen Keller describes her childhood, education and early experiences.', 'keller.jpg'),
('The Diary of a Young Girl', 'Anne Frank', 'Biography', 1947, 0, 'A personal diary recording daily life and hopes while in hiding.', 'diary.jpg'),
('Alice in Wonderland', 'Lewis Carroll', 'Fiction', 1865, 4, 'Alice enters an unusual world filled with curious characters and puzzles.', 'alice.jpg'),
('The Time Machine', 'H. G. Wells', 'Science', 1895, 3, 'A traveler uses a machine to explore a distant and unfamiliar future.', 'machine.jpg');
