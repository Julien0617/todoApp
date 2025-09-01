-- Drop table if it exists to start fresh
DROP TABLE IF EXISTS tasks;

-- Create the "tasks" table
CREATE TABLE tasks (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    is_completed BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- Add some initial data for testing
INSERT INTO tasks (title) VALUES
('Apprendre le PHP natif'),
('Configurer PostgreSQL'),
('Créer une super architecture MVC');
