-- Create the database if it doesn't exist and use it
CREATE DATABASE IF NOT EXISTS student_dashboard;
USE student_dashboard;

-- Drop tables if they exist to start fresh on re-import
DROP TABLE IF EXISTS results;
DROP TABLE IF EXISTS notes;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS users;

-- 1. Create users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Create subjects table with user_id
CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 3. Create notes table with user_id
CREATE TABLE notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 4. Create results table with user_id
CREATE TABLE results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject VARCHAR(100) NOT NULL,
    marks INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert sample data for users (All passwords are 'password123')
-- The hash below is for 'password123' generated with PHP password_hash(PASSWORD_DEFAULT)
INSERT INTO users (id, full_name, email, password_hash) VALUES 
(1, 'Dhruv Mahajan', 'dhruv.mahajan6969@gmail.com', '$2y$10$5pM2O.R5e2Z.p93EHK276.i9.kP38SMyQO15uYhQyJw/gWeYy0Szi'),
(2, 'Bob Johnson', 'bob@example.com', '$2y$10$5pM2O.R5e2Z.p93EHK276.i9.kP38SMyQO15uYhQyJw/gWeYy0Szi'),
(3, 'Charlie Williams', 'charlie@example.com', '$2y$10$5pM2O.R5e2Z.p93EHK276.i9.kP38SMyQO15uYhQyJw/gWeYy0Szi');

-- Insert sample data for subjects
INSERT INTO subjects (user_id, name) VALUES 
-- Dhruv(Computer Science Focus)
(1, 'Data Structures & Algorithms'), 
(1, 'Database Management Systems'), 
(1, 'Operating Systems'), 
(1, 'Computer Networks'),
(1, 'Artificial Intelligence'),

-- Bob (Business Admin Focus)
(2, 'Corporate Finance'), 
(2, 'Macroeconomics'), 
(2, 'Marketing Research'), 
(2, 'Organizational Behavior'),

-- Charlie (Mechanical Engineering)
(3, 'Thermodynamics'), 
(3, 'Fluid Mechanics'), 
(3, 'Materials Science'), 
(3, 'Engineering Ethics');

-- Insert sample data for notes
INSERT INTO notes (user_id, title, content) VALUES 
-- Alice
(1, 'BST Traversals', 'Inorder traversal gives sorted order. Preorder is useful to create a copy of the tree. Postorder is used to delete the tree.'), 
(1, 'SQL Normalization Forms', '1NF: Atomic values. 2NF: No partial dependency. 3NF: No transitive dependency. BCNF: Stricter version of 3NF.'), 
(1, 'Deadlock Prevention', 'Ensure at least one of the four necessary conditions cannot hold: Mutual Exclusion, Hold & Wait, No Preemption, Circular Wait.'), 

-- Bob
(2, 'NPV vs IRR', 'Net Present Value is an absolute measure, while Internal Rate of Return is a relative percentage. Always prefer NPV for mutually exclusive projects.'), 
(2, '4 Ps of Marketing', 'Product, Price, Place, Promotion. Also extended to 7Ps with People, Processes, and Physical Evidence.'), 

-- Charlie
(3, 'Laws of Thermodynamics', 'First Law: Energy cannot be created or destroyed. Second Law: Entropy of an isolated system always increases.');

-- Insert sample data for results
INSERT INTO results (user_id, subject, marks) VALUES 
-- Alice
(1, 'Data Structures & Algorithms', 94), 
(1, 'Database Management Systems', 88), 
(1, 'Operating Systems', 92), 
(1, 'Computer Networks', 79),

-- Bob
(2, 'Corporate Finance', 85), 
(2, 'Macroeconomics', 78), 
(2, 'Marketing Research', 91), 

-- Charlie
(3, 'Thermodynamics', 82), 
(3, 'Fluid Mechanics', 74), 
(3, 'Materials Science', 89);
