-- Initialize SQLite database schema for the Ruetschi Architecte website

-- CONCOURS table (Competitions)
CREATE TABLE IF NOT EXISTS CONCOURS (
    id_concours INTEGER PRIMARY KEY AUTOINCREMENT,
    short_title TEXT NOT NULL,
    long_title TEXT NOT NULL,
    description TEXT NOT NULL,
    image_url TEXT NOT NULL
);

-- LIENS table (Links)
CREATE TABLE IF NOT EXISTS LIENS (
    id_lien INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    links TEXT NOT NULL,
    image_url TEXT NOT NULL
);

-- PAGES table
CREATE TABLE IF NOT EXISTS PAGES (
    id_page INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    content TEXT NOT NULL,
    url TEXT NOT NULL
);

-- REALISATIONS table (Projects)
CREATE TABLE IF NOT EXISTS REALISATIONS (
    id_realisations INTEGER PRIMARY KEY AUTOINCREMENT,
    short_title TEXT NOT NULL,
    long_title TEXT NOT NULL,
    description TEXT NOT NULL,
    image_url TEXT NOT NULL
);

-- RELATIONS table (Routing relationships)
CREATE TABLE IF NOT EXISTS RELATIONS (
    id_relation INTEGER PRIMARY KEY AUTOINCREMENT,
    id_record INTEGER NOT NULL,
    url TEXT NOT NULL,
    page TEXT NOT NULL
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_pages_url ON PAGES(url);
CREATE INDEX IF NOT EXISTS idx_relations_url ON RELATIONS(url);
CREATE INDEX IF NOT EXISTS idx_relations_page ON RELATIONS(page);