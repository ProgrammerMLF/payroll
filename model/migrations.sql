DROP DATABASE IF EXISTS payroll;
CREATE DATABASE payroll;
USE payroll;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'employee') DEFAULT 'employee',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (full_name, email, password, role)
VALUES ('Admin User', 'admin@gmail.com', 'password', 'admin');

CREATE TABLE employees (
    employee_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    department VARCHAR(100) NOT NULL,
    job_title VARCHAR(100) NOT NULL,
    date_of_joining DATE NOT NULL,
    bank_account_number VARCHAR(50),
    basic_salary DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE allowance_types (
    allowance_id INT AUTO_INCREMENT PRIMARY KEY,
    allowance_name VARCHAR(100) NOT NULL,
    calculation_type ENUM('fixed', 'percentage') NOT NULL,
    calculation_value DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE deduction_types (
    deduction_id INT AUTO_INCREMENT PRIMARY KEY,
    deduction_name VARCHAR(100) NOT NULL,
    calculation_type ENUM('fixed', 'percentage') NOT NULL,
    calculation_value DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tax_brackets (
    tax_bracket_id INT AUTO_INCREMENT PRIMARY KEY,
    min_salary DECIMAL(12, 2) NOT NULL,
    max_salary DECIMAL(12, 2) NOT NULL,
    tax_rate DECIMAL(5, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE payroll_periods (
    period_id INT AUTO_INCREMENT PRIMARY KEY,
    month INT NOT NULL,
    year INT NOT NULL,
    is_processed BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY (`month`, `year`)
);
CREATE TABLE employee_payroll (
    payroll_id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    period_id INT NOT NULL,
    basic_salary_at_run DECIMAL(10, 2) NOT NULL,
    gross_pay DECIMAL(12, 2) NOT NULL,
    total_allowances DECIMAL(12, 2) NOT NULL,
    total_deductions DECIMAL(12, 2) NOT NULL,
    total_tax DECIMAL(12, 2) NOT NULL,
    net_pay DECIMAL(12, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(employee_id) ON DELETE CASCADE,
    FOREIGN KEY (period_id) REFERENCES payroll_periods(period_id) ON DELETE CASCADE
);

CREATE TABLE payroll_allowances (
    payroll_allowance_id INT AUTO_INCREMENT PRIMARY KEY,
    payroll_id INT NOT NULL,
    allowance_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (payroll_id) REFERENCES employee_payroll(payroll_id) ON DELETE CASCADE,
    FOREIGN KEY (allowance_id) REFERENCES allowance_types(allowance_id) ON DELETE CASCADE
);
CREATE TABLE payroll_deductions (
    payroll_deduction_id INT AUTO_INCREMENT PRIMARY KEY,
    payroll_id INT NOT NULL,
    deduction_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (payroll_id) REFERENCES employee_payroll(payroll_id) ON DELETE CASCADE,
    FOREIGN KEY (deduction_id) REFERENCES deduction_types(deduction_id) ON DELETE CASCADE
);
