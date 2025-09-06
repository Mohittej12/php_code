//php
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL
);
//php
CREATE TABLE IF NOT EXISTS analysis (
    _id INTEGER PRIMARY KEY AUTO_INCREMENT,
    testing_id VARCHAR(50),
    email VARCHAR(255),
    neutrophils INTEGER,
    monocytes INTEGER,
    eosinophils INTEGER,
    basophils INTEGER,
    lymphocytes INTEGER,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
);
