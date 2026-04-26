CREATE TABLE software_engineer_applicants (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    specialization VARCHAR(50),
    years_experience INT(2),
    portfolio_link VARCHAR(255),
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);