CREATE TABLE IF NOT EXISTS users(
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  username varchar(255) NOT NULL,
  password varchar(255) NOT NULL,
  email varchar(255) NOT NULL,
  PRIMARY KEY(id),
  UNIQUE KEY unique_email (email),
  UNIQUE KEY unique_username (username)
);

CREATE TABLE IF NOT EXISTS incomes_category_default(
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  name varchar(255) NOT NULL UNIQUE,
  PRIMARY KEY(id)
);

INSERT IGNORE INTO incomes_category_default (name) VALUES
("Paycheck"), ("Investments"), ("Passive income"), ("Another"); 

CREATE TABLE IF NOT EXISTS expenses_category_default(
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  name varchar(255) NOT NULL UNIQUE,
  PRIMARY KEY(id)
);

INSERT IGNORE INTO expenses_category_default (name) VALUES 
("Food"), ("Fuel"), ("City transport"), ("Taxi"), ("Fun"), ("Health"), ("Clothes"), ("Hygiene"), ("Kids"), ("Recreation"), ("Travel"), ("Savings"), ("For pension"), ("Debt repayment"), ("Presents"), ("Another");

CREATE TABLE IF NOT EXISTS payment_methods_default(
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  name varchar(255) NOT NULL UNIQUE,
  PRIMARY KEY(id)
);

INSERT IGNORE INTO payment_methods_default (name) VALUES
("Debit card"), ("Cash"), ("Credit card");

CREATE TABLE IF NOT EXISTS incomes_category_assigned_to_users(
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  user_id bigint(20) unsigned NOT NULL,
  name varchar(255) NOT NULL,
  PRIMARY KEY(id),
  FOREIGN KEY(user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS expenses_category_assigned_to_users(
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  user_id bigint(20) unsigned NOT NULL,
  name varchar(255) NOT NULL,
  PRIMARY KEY(id),
  FOREIGN KEY(user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS payment_methods_assigned_to_users(
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  user_id bigint(20) unsigned NOT NULL,
  name varchar(255) NOT NULL,
  PRIMARY KEY(id),
  FOREIGN KEY(user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS incomes(
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  user_id bigint(20) unsigned NOT NULL,
  income_category_assigned_to_user_id bigint(20) unsigned NOT NULL,
  amount decimal(8,2) NOT NULL,
  date_of_income date NOT NULL,
  income_comment varchar(255),
  PRIMARY KEY(id),
  FOREIGN KEY(user_id) REFERENCES users(id),
  FOREIGN KEY(income_category_assigned_to_user_id) REFERENCES incomes_category_assigned_to_users(id)
);

CREATE TABLE IF NOT EXISTS expenses(
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  user_id bigint(20) unsigned NOT NULL,
  expense_category_assigned_to_user_id bigint(20) unsigned NOT NULL,
  payment_method_assigned_to_user_id bigint(20) unsigned NOT NULL,
  amount decimal(8,2) NOT NULL,
  date_of_expense date NOT NULL,
  expense_comment varchar(255),
  PRIMARY KEY(id),
  FOREIGN KEY(user_id) REFERENCES users(id),
  FOREIGN KEY(expense_category_assigned_to_user_id) REFERENCES expenses_category_assigned_to_users(id),
  FOREIGN KEY(payment_method_assigned_to_user_id) REFERENCES payment_methods_assigned_to_users(id)
);